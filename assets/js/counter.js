(function () {
  const online = document.getElementById('counter-online');
  const pageviews = document.getElementById('counter-pageviews');

  function showUnavailable() {
    if (online) online.textContent = 'Online: unavailable';
    if (pageviews) pageviews.textContent = 'Page views: unavailable';
  }

  let visitor;
  try {
    visitor = sessionStorage.getItem('counter-visitor');
    if (!visitor || !/^[a-f0-9]{32}$/.test(visitor)) {
      visitor = Array.from(crypto.getRandomValues(new Uint8Array(16)), byte => byte.toString(16).padStart(2, '0')).join('');
      sessionStorage.setItem('counter-visitor', visitor);
    }
  } catch (error) {
    console.error('Counter unavailable:', error);
    showUnavailable();
    return;
  }

  async function update() {
    if (document.hidden) return;
    try {
      const response = await fetch(window.counterUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ visitor: visitor }),
        cache: 'no-store'
      });
      if (!response.ok) throw new Error('HTTP ' + response.status);
      const data = await response.json();
      if (!Number.isInteger(data.online) || (data.pageviews !== null && !Number.isInteger(data.pageviews))) {
        throw new Error('Invalid counter response');
      }
      if (online) online.textContent = 'Online (approx.): ' + data.online.toLocaleString();
      if (pageviews) pageviews.textContent = data.pageviews === null ? 'Page views: unavailable' : 'Page views: ' + data.pageviews.toLocaleString();
    } catch (error) {
      console.error('Counter unavailable:', error);
      showUnavailable();
    }
  }

  update();
  setInterval(update, 60000);
  document.addEventListener('visibilitychange', function () {
    if (!document.hidden) update();
  });
}());
