---
layout: page
style: page
permalink: /events/
title: Events and visits
---

<p>Conferences, business meetings, and places I have visited. Want to meet up? <a href="mailto:gabriele_serra@hotmail.it">Get in touch</a>.</p>

{% assign events = site.data.events | sort: "start" %}
{% assign today = site.time | date: "%Y%m%d" | plus: 0 %}
{% assign has_upcoming = false %}
<h2>Upcoming</h2>
<ul class="events-list" id="upcoming-events">
  {% for event in events %}
    {% assign event_end = event.end | date: "%Y%m%d" | plus: 0 %}
    {% if event_end >= today %}
      {% assign has_upcoming = true %}
      {% include event-item.html %}
    {% endif %}
  {% endfor %}
</ul>
<p id="upcoming-empty"{% if has_upcoming %} hidden{% endif %}>No upcoming events listed yet.</p>

{% assign has_past = false %}
<h2>Past events and visits</h2>
<ul class="events-list" id="past-events">
  {% for event in events reversed %}
    {% assign event_end = event.end | date: "%Y%m%d" | plus: 0 %}
    {% if event_end < today %}
      {% assign has_past = true %}
      {% include event-item.html %}
    {% endif %}
  {% endfor %}
</ul>
<p id="past-empty"{% if has_past %} hidden{% endif %}>No past events listed yet.</p>

<script src="{{ '/assets/js/events.js' | relative_url }}" defer></script>

<p id="moments">For highlights from my work and travels, visit <a href="{{ '/moments/' | relative_url }}">Moments</a>.</p>
