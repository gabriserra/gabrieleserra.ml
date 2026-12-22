---
layout: post
title: "Reworking the electrics on our Gabbianella 550"
date: 2026-12-22 15:56:00 +0100
categories: electrical
style: blog
---

In 2022, we started renewing our small Gabbianella 550 in Livorno. Alongside the work on the boat, I took on another project: its electrical system. The existing wiring was a complete mess, so I reworked it.

<figure class="boat-figure">
  <img src="{{ '/assets/img/photos/gabbianella-boat.webp' | relative_url }}" alt="The Gabbianella 550 ashore at a boatyard at sunset" width="900" loading="lazy">
  <figcaption>Our Gabbianella 550 during the renewal.</figcaption>
</figure>

## A small DC system

Everything on board runs on direct current (DC). Working on the electrics gave me an opportunity to make sense of the system and document how its pieces fit together.

My revision 1 drawing shows the battery and engine, the navigation lights, dashboard instruments, and a float switch in the stern locker. It was useful to have the system on paper rather than relying on a collection of wires to explain itself.

The battery breaker provides a way to disconnect the battery from the circuits it controls, for example when working on the system. The dashboard has a voltmeter to help monitor battery voltage and a fuel indicator to check the fuel level. Voltage is useful information, although it does not by itself give an exact battery state of charge.

In the stern locker, the motor marked **M** is the bilge pump. When the water rises above the float switch's threshold, the switch activates the pump to remove it.

<figure class="boat-figure">
  <a href="{{ '/assets/documents/projects/gabbianella-electrical-system.pdf' | relative_url }}"><img src="{{ '/assets/img/photos/gabbianella-electrical-system.png' | relative_url }}" alt="Revision 1 drawing of the boat's battery, engine, navigation lights, dashboard, and stern locker circuits" width="800" loading="lazy"></a>
  <figcaption>My revision 1 electrical drawing. <a href="{{ '/assets/documents/projects/gabbianella-electrical-system.pdf' | relative_url }}">Open the PDF</a>.</figcaption>
</figure>

The drawing does not show the newer echosounder and the additions I am considering below.

<figure class="boat-figure">
  <img src="{{ '/assets/img/photos/gabbianella-helm.webp' | relative_url }}" alt="The Gabbianella's helm and dashboard during the renewal" width="800" loading="lazy">
  <figcaption>The helm during the renewal.</figcaption>
</figure>

## An echosounder and what comes next

In 2026, we added an echosounder, which gives us a view of the depth and what is below the boat.

<figure class="boat-figure">
  <img src="{{ '/assets/img/photos/gabbianella-echosounder.webp' | relative_url }}" alt="The echosounder display showing depth and sonar readings" width="600" loading="lazy">
  <figcaption>The echosounder in use.</figcaption>
</figure>

The next step I have in mind is a two-battery setup. The idea is to use a switch to connect both batteries for charging from the engine and separate them again when running small DC loads, such as phone chargers and music, from one battery.

Once we install a T-top, I would also like to add a solar panel and suitable charging equipment. There are no plans for an inverter for now: the appliances I have in mind use DC.

These are ideas for a future upgrade, not additions shown in the drawing. The battery switching, charging, and protection still need to be designed and checked for the boat. I will share an update when I get around to them.

Stay tuned!

## Back on the water

A couple of views from Livorno, my hometown, and a short clip from a trip on the boat.

<div class="boat-photo-grid">
  <figure class="boat-figure">
    <img src="{{ '/assets/img/photos/livorno-harbor.webp' | relative_url }}" alt="A canal in Livorno at sunset, with boats moored along both sides" width="600" loading="lazy">
    <figcaption>Livorno at sunset.</figcaption>
  </figure>
  <figure class="boat-figure">
    <img src="{{ '/assets/img/photos/gabbianella-moored.webp' | relative_url }}" alt="The Gabbianella moored in Livorno" width="600" loading="lazy">
    <figcaption>The Gabbianella back at its mooring.</figcaption>
  </figure>
</div>

<figure class="boat-figure">
  <video class="boat-video" controls playsinline preload="metadata" poster="{{ '/assets/img/photos/gabbianella-video-poster.webp' | relative_url }}" aria-label="A short trip on the Gabbianella">
    <source src="{{ '/assets/video/gabbianella-on-the-water.mp4' | relative_url }}" type="video/mp4">
    Your browser cannot play this video.
  </video>
  <figcaption>Out on the water!</figcaption>
</figure>
