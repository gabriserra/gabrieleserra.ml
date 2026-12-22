# gabrieleserra.ml

My personal (fancy) webpage repository!

## Overview

This repository contains all the files needed to generate my personal webpage. The webpage is hosted at [gabrieleserra.ml](https://gabrieleserra.ml)

The webpage is built using [Jekyll](https://jekyllrb.com/). Jekyll is a tool that helps you transform your static website in a blog.

## Styles and templating

Do you want to take a look at pages and styles? Take inspiration freely!

## Local build

Use Ruby 3.4 and Bundler, then run `bundle install` and `bundle exec jekyll build`. The generated static site is in `_site/`.
Use `JEKYLL_ENV=production bundle exec jekyll build` to enable Google Analytics.

## Projects

Edit `collections/_pages/projects.markdown` to update the selected software projects and 3D designs.

## Events and photos

Edit `_data/events.yml` to add or update entries. Each entry has a `title`, `location`, `start` and `end` date (YYYY-MM-DD), and optional `description` and `link`. To add a photo, put it under `assets/img/` and add, for example:

```yaml
  image: /assets/img/my-event.jpg
  image_alt: A description of the photo
```

Rebuild and deploy the site after editing. Upcoming and ongoing events are shown earliest first; past events are newest first. Browsers update the groups using the visitor's local date; without JavaScript, the groups reflect the date of the last site build.

Edit `collections/_pages/moments.markdown` to add achievements, interviews, talks, and other highlights to the Moments page.

## Public counter

The site remains static except for the optional PHP counter. Without it, the counter explicitly displays "unavailable". Online is an approximate count of active browser tabs, not unique people: visible pages send a heartbeat every minute and expire after three minutes. Page views are GA4 `screenPageViews` for the property from 2005 onward; GA4 reporting can be delayed, and the counter caches the result for an hour. This is a property-wide count, so it includes all streams in the property. The GA4 measurement ID is not the numeric property ID needed below.

On the VPS, use PHP 8.1 or later with PHP-FPM and the SQLite3, cURL, OpenSSL and JSON extensions.
Keep `server/counter.php`, the SQLite database directory, and the service account key outside the web root; only `_site/` should be served as static files. Set these environment variables in the PHP-FPM pool (PHP-FPM commonly clears the shell environment):

- `COUNTER_DB`: absolute path to the SQLite database in a directory writable by the PHP-FPM user. The directory must also permit SQLite journal files.
- `COUNTER_GA_KEY`: absolute path to a Google service account JSON key, readable only by the PHP-FPM user.
- `COUNTER_GA_PROPERTY`: numeric GA4 property ID.

For example, in the pool configuration, use `env[COUNTER_DB] =
/srv/private/counter-data/counter.sqlite`, `env[COUNTER_GA_KEY] =
/srv/private/ga-key.json`, and `env[COUNTER_GA_PROPERTY] = 123456789`.

Enable the Google Analytics Data API in the Google Cloud project, create a service account and key, and grant the service account Viewer access to the GA4 property. Never commit or place the key under the web root. GA4 only has data collected by that property; it does not automatically include the old Universal Analytics property. Check PHP-FPM logs if the page-view count is unavailable.

Configure an exact Nginx location for `/counter.php`, pointing `SCRIPT_FILENAME` to the separately deployed PHP file and forwarding requests to your PHP-FPM socket. For example, adapting paths and socket to your server:

```nginx
location = /counter.php {
    client_max_body_size 1k;
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME /srv/private/counter.php;
    fastcgi_pass unix:/run/php/php-fpm.sock;
}
```

Apply an Nginx request rate limit suitable for your traffic to this public endpoint, and restart/reload Nginx and PHP-FPM after configuration. The PHP file is excluded from Jekyll output and must be deployed separately. No credentials should be sent to the browser. Review the privacy policy and applicable consent requirements for your deployment.