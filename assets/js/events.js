(() => {
  const upcoming = document.getElementById("upcoming-events");
  const past = document.getElementById("past-events");
  const now = new Date();
  const today = [
    now.getFullYear(),
    String(now.getMonth() + 1).padStart(2, "0"),
    String(now.getDate()).padStart(2, "0")
  ].join("-");
  const events = [...upcoming.children, ...past.children];

  events.sort((a, b) => a.dataset.start.localeCompare(b.dataset.start));
  events.filter(event => event.dataset.end >= today).forEach(event => upcoming.append(event));
  events.filter(event => event.dataset.end < today).reverse().forEach(event => past.append(event));

  document.getElementById("upcoming-empty").hidden = upcoming.children.length > 0;
  document.getElementById("past-empty").hidden = past.children.length > 0;
})();
