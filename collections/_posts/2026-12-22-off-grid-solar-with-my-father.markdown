---
layout: post
title: "A 2020 throwback: an off-grid solar project with my father"
date: 2026-12-22 12:00:00 +0100
categories: electrical
style: blog
---

During the COVID-19 period in 2020, I helped my father with an off-grid photovoltaic plant. I recently came across the original schematic and some photos, and thought it would be nice to share this small hands-on project. The system has been working since 2020.

The idea was to use a solar panel, batteries, and an inverter to provide electricity independently of the grid. It was a chance to work together on something a little different from my usual software and embedded systems projects.

<figure class="pv-figure">
  <img src="{{ '/assets/img/photos/off-grid-pv-panel.webp' | relative_url }}" alt="Solar panel on its green metal support" width="450" loading="lazy">
  <figcaption>The solar panel and its support, in 2020.</figcaption>
</figure>

## How an off-grid system works

A photovoltaic panel produces direct current (DC) when sunlight reaches it. A charge controller manages the energy going into the battery, while the battery stores energy for times when the panel cannot supply enough power. An inverter converts DC into alternating current (AC) for AC appliances.

The available energy depends on sunlight, panel orientation, weather, battery condition, and the loads being powered. A panel's rated power is not a promise that it will produce that power all day.

## Our original plan

The schematic reflects the installation: one 300 W, 24 V nominal panel, two 12 V, 80 Ah batteries, and a 24 V inverter with a built-in PWM solar charge controller. It also shows the DC-side switching and protection components. The all-in-one inverter/controller combines charging and AC conversion in one unit.

<figure class="pv-figure">
  <a href="{{ '/assets/documents/projects/off-grid-pv-schema.pdf' | relative_url }}"><img src="{{ '/assets/img/photos/off-grid-pv-schema.png' | relative_url }}" alt="Original schematic showing the solar panel, DC protection, batteries, inverter, and AC output" width="800" loading="lazy"></a>
  <figcaption>The original project schematic. <a href="{{ '/assets/documents/projects/off-grid-pv-schema.pdf' | relative_url }}">Open the PDF with component links</a>.</figcaption>
</figure>

The panel faces approximately southwest, at an inclination of about 42 degrees. The whole project cost roughly €1,000 in 2020, of which the inverter and batteries accounted for about €750.

## Components

- **Solar panel:** the [300 W panel](https://gabrieleserra.ml/pv/pannello-PM.pdf) captures sunlight and supplies DC power. The drawing also links the [solar cable](https://gabrieleserra.ml/pv/cavosolare-CEFIS.pdf) used for the panel connection.
- **Inverter and charge controller:** the [Syrio inverter/controller](https://gabrieleserra.ml/pv/invdatasheet-SYRIO.pdf) is a 3 kW, 24 V unit with a 50 A PWM controller. The controller manages battery charging; the inverter supplies AC power. It also accepts an external AC source, such as a generator. We can choose the priority: solar first, then external AC, and finally the battery. Available modes depend on the inverter and its settings.
- **Batteries:** the plan lists two [12 V, 80 Ah batteries](https://gabrieleserra.ml/pv/batteria-SYRIO.pdf) for storing energy.
- **PV-side protection:** I included [fuses](https://gabrieleserra.ml/pv/fusibili-IW.pdf), a [surge protective device](https://gabrieleserra.ml/pv/scaricatore-DH.pdf), and a [DC isolator](https://gabrieleserra.ml/pv/sezionatore-SE.pdf) to address different needs: interrupting excessive current, limiting transient overvoltage, and disconnecting the PV circuit. I had a possible expansion to four panels in mind when choosing the components. The surge device addresses voltage transients; it is not the battery charge controller.
- **Battery-side protection:** the lower part of the drawing shows the battery storage, with a large [fuse](https://gabrieleserra.ml/pv/fusibile-MTA.pdf) and a disconnect switch intended for maintenance or replacement. My father designed the AC side separately.

<div class="pv-photo-grid">
  <figure class="pv-figure">
    <img src="{{ '/assets/img/photos/off-grid-pv-inverter.webp' | relative_url }}" alt="Wall-mounted Syrio inverter next to an electrical enclosure" width="450" loading="lazy">
    <figcaption>The inverter and an electrical enclosure.</figcaption>
  </figure>
  <figure class="pv-figure">
    <img src="{{ '/assets/img/photos/off-grid-pv-greenhouse.webp' | relative_url }}" alt="Solar panel mounted above a greenhouse in a garden" width="450" loading="lazy">
    <figcaption>The panel above the greenhouse.</figcaption>
  </figure>
</div>

## Planning energy use

Before choosing components, I listed the loads: how many low-power and high-power lights we had, which appliances we wanted to use, and roughly how long each would run. Multiplying watts by hours gives watt-hours (Wh), a useful way to compare daily demand with stored energy.

For a battery, nominal watt-hours are approximately **volts × amp-hours**. That is not the same as usable energy: discharge limits, battery age, load, temperature, and inverter losses matter. For batteries in series, voltages add but amp-hours do not; for parallel batteries, amp-hours add but voltage does not.

Try these rough calculators with your own figures. The usable capacity and efficiency values are examples, not recommended settings. The runtime estimate assumes the same average load throughout the day and no solar charging.

<noscript><p>The calculators require JavaScript. The rest of the article works without it.</p></noscript>
<div id="pv-calculators" hidden>
  <section class="pv-tool" aria-labelledby="battery-calculator-title">
    <h3 id="battery-calculator-title">Battery energy</h3>
    <form id="pv-battery-form">
      <div class="pv-tool-fields">
        <label>Bank voltage (V)<input name="voltage" type="number" min="0.1" max="1000" step="any" value="12" required></label>
        <label>Bank capacity (Ah)<input name="capacity" type="number" min="0.1" max="100000" step="any" value="80" required></label>
        <label>Usable capacity (%)<input name="usable" type="number" min="0" max="100" step="any" value="50" required></label>
        <label>Conversion efficiency (%)<input name="efficiency" type="number" min="0" max="100" step="any" value="85" required></label>
      </div>
      <p class="pv-result" id="pv-battery-result" aria-live="polite"></p>
    </form>
  </section>

  <section class="pv-tool" aria-labelledby="loads-calculator-title">
    <h3 id="loads-calculator-title">Daily consumption</h3>
    <form id="pv-loads-form">
      <div id="pv-loads"></div>
      <button type="button" id="pv-add-load">Add appliance</button>
      <p class="pv-result" id="pv-loads-result" aria-live="polite"></p>
    </form>
    <template id="pv-load-template">
      <fieldset class="pv-load">
        <legend>Appliance</legend>
        <div class="pv-tool-fields">
          <label>Name<input name="name" type="text" maxlength="60"></label>
          <label>Quantity<input name="quantity" type="number" min="0" max="10000" step="1" value="0" required></label>
          <label>Power each (W)<input name="power" type="number" min="0" max="1000000" step="any" value="0" required></label>
          <label>Hours per day<input name="hours" type="number" min="0" max="24" step="any" value="0" required></label>
        </div>
        <button type="button" class="pv-remove-load">Remove</button>
      </fieldset>
    </template>
  </section>
</div>

## Finding an orientation

I also spent a lot of time reading about panel orientation and tilt. I wanted a fixed position, without having to adjust it through the year, so I looked at how the sun's path changes across the seasons and at the average production I could expect.

The explorer below compares the **annual direct-sun geometry** of a tilted panel with a horizontal panel at the same latitude. It samples the sun's position over a representative year, treating all daylight hours equally. It does **not** use weather or irradiance data, account for shade, diffuse light, or system losses, or predict kWh. A higher score here does not guarantee more real-world production. Latitude 45° is just an example; enter your own latitude. No location data is sent anywhere.

<div id="pv-sun-explorer" class="pv-tool" hidden>
  <form id="pv-sun-form">
    <div class="pv-tool-fields">
      <label>Latitude (degrees; south is negative)<input name="latitude" type="number" min="-90" max="90" step="any" value="45" required></label>
      <label>Panel direction: <span id="pv-azimuth-value">230°</span>
        <input name="azimuth" type="range" min="0" max="359" step="1" value="230">
      </label>
      <label>Panel tilt: <span id="pv-tilt-value">42°</span>
        <input name="tilt" type="range" min="0" max="90" step="1" value="42">
      </label>
    </div>
    <p>Direction is a compass bearing: 0° north, 90° east, 180° south, 270° west. Tilt is measured from horizontal.</p>
    <p class="pv-result" id="pv-sun-result" aria-live="polite"></p>
  </form>
</div>

<script src="{{ '/assets/js/off-grid-calculators.js' | relative_url }}" defer></script>

Looking back, this was a satisfying project to work on with my father - and a reminder that I enjoy building things beyond software, too.
