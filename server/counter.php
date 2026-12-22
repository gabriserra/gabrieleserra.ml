<?php
declare(strict_types=1);

ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

/** Stores visitor heartbeats and cached analytics results in SQLite. */
final class CounterDatabase
{
    private const VISITOR_TTL_SECONDS = 180;
    private const PAGEVIEW_CACHE_TTL_SECONDS = 3600;
    private const PAGEVIEW_CACHE_KEY = 'pageviews';

    private const CREATE_VISITORS = 'CREATE TABLE IF NOT EXISTS visitors (id TEXT PRIMARY KEY, seen INTEGER NOT NULL)';
    private const CREATE_CACHE = 'CREATE TABLE IF NOT EXISTS cache (key TEXT PRIMARY KEY, value INTEGER NOT NULL, updated INTEGER NOT NULL)';
    private const DELETE_EXPIRED_VISITORS = 'DELETE FROM visitors WHERE seen < :oldest';
    private const SAVE_VISITOR = 'INSERT OR REPLACE INTO visitors (id, seen) VALUES (:id, :seen)';
    private const COUNT_VISITORS = 'SELECT COUNT(*) AS count FROM visitors';
    private const READ_CACHE = 'SELECT value, updated FROM cache WHERE key = :key';
    private const SAVE_CACHE = 'INSERT OR REPLACE INTO cache (key, value, updated) VALUES (:key, :value, :updated)';

    private readonly SQLite3 $db;

    /** Open the database and create its tables if this is the first request. */
    public function __construct(string $path)
    {
        $this->db = new SQLite3($path);
        $this->db->enableExceptions(true);
        $this->db->busyTimeout(5000);
        $this->execute($this->prepare(self::CREATE_VISITORS));
        $this->execute($this->prepare(self::CREATE_CACHE));
    }

    /** Remove expired heartbeats and store only a hash of the current visitor ID. */
    public function recordVisitor(string $visitor, int $now): void
    {
        $delete = $this->prepare(self::DELETE_EXPIRED_VISITORS);
        $delete->bindValue(':oldest', $now - self::VISITOR_TTL_SECONDS, SQLITE3_INTEGER);
        $this->execute($delete);

        $save = $this->prepare(self::SAVE_VISITOR);
        $save->bindValue(':id', hash('sha256', $visitor), SQLITE3_TEXT);
        $save->bindValue(':seen', $now, SQLITE3_INTEGER);
        $this->execute($save);
    }

    /** Count the heartbeats remaining after expired entries have been removed. */
    public function countVisitors(): int
    {
        $result = $this->execute($this->prepare(self::COUNT_VISITORS));
        $row = $result->fetchArray(SQLITE3_ASSOC);
        if ($row === false) {
            throw new RuntimeException('Could not read visitor count');
        }
        return (int) $row['count'];
    }

    /** Return a fresh cached count, including zero, or null if absent or expired. */
    public function readPageviews(int $now): ?int
    {
        $query = $this->prepare(self::READ_CACHE);
        $query->bindValue(':key', self::PAGEVIEW_CACHE_KEY, SQLITE3_TEXT);
        $cache = $this->execute($query)->fetchArray(SQLITE3_ASSOC);
        if ($cache === false || $cache['updated'] < $now - self::PAGEVIEW_CACHE_TTL_SECONDS) {
            return null;
        }
        return (int) $cache['value'];
    }

    /** Save a successful Analytics result and the time it was requested. */
    public function savePageviews(int $pageviews, int $now): void
    {
        $save = $this->prepare(self::SAVE_CACHE);
        $save->bindValue(':key', self::PAGEVIEW_CACHE_KEY, SQLITE3_TEXT);
        $save->bindValue(':value', $pageviews, SQLITE3_INTEGER);
        $save->bindValue(':updated', $now, SQLITE3_INTEGER);
        $this->execute($save);
    }

    /** Prepare a statement from the SQL maintained by this class. */
    private function prepare(string $sql): SQLite3Stmt
    {
        $statement = $this->db->prepare($sql);
        if ($statement === false) {
            throw new RuntimeException('Could not prepare counter database statement');
        }
        return $statement;
    }

    /** Execute a prepared statement, surfacing failures to the request handler. */
    private function execute(SQLite3Stmt $statement): SQLite3Result
    {
        $result = $statement->execute();
        if ($result === false) {
            throw new RuntimeException('Could not execute counter database statement');
        }
        return $result;
    }
}

/** Combines the online count with cached Google Analytics page views. */
final class Counter
{
    /** Use the supplied database for heartbeats and the pageview cache. */
    public function __construct(private readonly CounterDatabase $database)
    {
    }

    /**
     * Record this visitor and return the public counter response.
     *
     * @return array{online: int, pageviews: ?int}
     */
    public function getCounts(string $visitor): array
    {
        $now = time();
        $this->database->recordVisitor($visitor, $now);
        $online = $this->database->countVisitors();
        return ['online' => $online, 'pageviews' => $this->getPageviews($now)];
    }

    /** Refresh an expired cache; report unavailable Analytics without losing the online count. */
    private function getPageviews(int $now): ?int
    {
        $cached = $this->database->readPageviews($now);
        if ($cached !== null) {
            return $cached;
        }

        $pageviews = null;
        try {
            $pageviews = $this->fetchAnalyticsPageviews();
            $this->database->savePageviews($pageviews, $now);
        } catch (Throwable $error) {
            error_log('Counter analytics: ' . $error->getMessage());
        }
        return $pageviews;
    }

    /** Fetch the GA4 screenPageViews metric using the configured service account. */
    private function fetchAnalyticsPageviews(): int
    {
        $keyPath = getenv('COUNTER_GA_KEY');
        $property = getenv('COUNTER_GA_PROPERTY');
        if (!$keyPath || !$property || !ctype_digit($property)) {
            throw new RuntimeException('COUNTER_GA_KEY and numeric COUNTER_GA_PROPERTY must be configured');
        }

        $key = $this->readServiceAccount($keyPath);
        $assertion = $this->createServiceAccountAssertion($key['client_email'], $key['private_key'], time());
        $accessToken = $this->fetchAnalyticsAccessToken($assertion);
        return $this->fetchAnalyticsReport($property, $accessToken);
    }

    /**
     * Read the fields needed to authenticate, without exposing key contents.
     *
     * @return array{client_email: string, private_key: string}
     */
    private function readServiceAccount(string $path): array
    {
        $contents = file_get_contents($path);
        if ($contents === false) {
            throw new RuntimeException('Could not read service account key');
        }
        $key = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
        if (empty($key['client_email']) || !is_string($key['client_email'])
            || empty($key['private_key']) || !is_string($key['private_key'])) {
            throw new RuntimeException('Invalid service account key');
        }

        return ['client_email' => $key['client_email'], 'private_key' => $key['private_key']];
    }

    /** Sign the short-lived assertion used to request an Analytics access token. */
    private function createServiceAccountAssertion(string $email, string $privateKey, int $now): string
    {
        $header = $this->base64url(json_encode(['alg' => 'RS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
        $claims = $this->base64url(json_encode([
            'iss' => $email,
            'scope' => 'https://www.googleapis.com/auth/analytics.readonly',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ], JSON_THROW_ON_ERROR));
        $assertion = "$header.$claims";
        if (!openssl_sign($assertion, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Could not sign service account assertion');
        }
        return $assertion . '.' . $this->base64url($signature);
    }

    /** Encode an assertion component using the JWT base64url format. */
    private function base64url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    /** Exchange the signed service-account assertion for an access token. */
    private function fetchAnalyticsAccessToken(string $assertion): string
    {
        $token = $this->requestJson('https://oauth2.googleapis.com/token', http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $assertion,
        ]), ['Content-Type: application/x-www-form-urlencoded']);
        if (empty($token['access_token']) || !is_string($token['access_token'])) {
            throw new RuntimeException('Analytics access token missing');
        }
        return $token['access_token'];
    }

    /** Request and validate the property-wide pageview count. */
    private function fetchAnalyticsReport(string $property, string $accessToken): int
    {
        $report = $this->requestJson(
            "https://analyticsdata.googleapis.com/v1beta/properties/$property:runReport",
            json_encode([
                'dateRanges' => [['startDate' => '2005-01-01', 'endDate' => 'today']],
                'metrics' => [['name' => 'screenPageViews']],
            ], JSON_THROW_ON_ERROR),
            ['Content-Type: application/json', 'Authorization: Bearer ' . $accessToken]
        );
        if (!isset($report['metricHeaders'][0]['name']) || $report['metricHeaders'][0]['name'] !== 'screenPageViews') {
            throw new RuntimeException('Invalid Analytics report');
        }
        if (empty($report['rows'])) {
            return 0;
        }
        $value = $report['rows'][0]['metricValues'][0]['value'] ?? null;
        if (!is_string($value) || !ctype_digit($value)) {
            throw new RuntimeException('Invalid Analytics pageview count');
        }
        return (int) $value;
    }

    /**
     * POST to an Analytics endpoint and decode its JSON response.
     *
     * @param list<string> $headers
     * @return array<int|string, mixed>
     */
    private function requestJson(string $url, string $body, array $headers): array
    {
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
        ]);
        $response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        if ($response === false || $status < 200 || $status >= 300) {
            $error = curl_error($curl);
            curl_close($curl);
            throw new RuntimeException("Analytics request failed (HTTP $status): $error");
        }
        curl_close($curl);

        $data = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($data)) {
            throw new RuntimeException('Invalid Analytics response');
        }
        return $data;
    }
}

/**
 * Send a JSON response and terminate request processing.
 *
 * @param array<string, mixed> $data
 */
function respond(int $status, array $data): never
{
    http_response_code($status);
    echo json_encode($data, JSON_THROW_ON_ERROR);
    exit;
}

/** Read the heartbeat's visitor ID, or return null if the request is invalid. */
function readVisitorId(): ?string
{
    $body = file_get_contents('php://input');
    if ($body === false) {
        throw new RuntimeException('Could not read request body');
    }

    $input = json_decode($body, true);
    $visitor = $input['visitor'] ?? '';
    return is_string($visitor) && preg_match('/\A[a-f0-9]{32}\z/', $visitor)
        ? $visitor
        : null;
}

/** Validate the HTTP request and return counts or an explicit error. */
function handleCounterRequest(): never
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        respond(405, ['error' => 'Method not allowed']);
    }

    try {
        $visitor = readVisitorId();
        if ($visitor === null) {
            respond(400, ['error' => 'Invalid visitor ID']);
        }

        $databasePath = getenv('COUNTER_DB');
        if (!$databasePath) {
            throw new RuntimeException('COUNTER_DB must be configured outside the web root');
        }
        $counter = new Counter(new CounterDatabase($databasePath));
        respond(200, $counter->getCounts($visitor));
    } catch (Throwable $error) {
        error_log('Counter: ' . $error->getMessage());
        respond(503, ['error' => 'Counter unavailable']);
    }
}

handleCounterRequest();
