(() => {
  const calculators = document.getElementById("pv-calculators");
  const battery = document.getElementById("pv-battery-form");
  const loads = document.getElementById("pv-loads-form");
  const rows = document.getElementById("pv-loads");
  const template = document.getElementById("pv-load-template");
  const batteryResult = document.getElementById("pv-battery-result");
  const loadsResult = document.getElementById("pv-loads-result");
  const sunExplorer = document.getElementById("pv-sun-explorer");
  const sun = document.getElementById("pv-sun-form");
  const sunResult = document.getElementById("pv-sun-result");
  const number = new Intl.NumberFormat("en", { maximumFractionDigits: 2 });
  const value = (form, name) => form.elements.namedItem(name).valueAsNumber;

  function addLoad(name = "") {
    const row = template.content.firstElementChild.cloneNode(true);
    row.querySelector('[name="name"]').value = name;
    rows.append(row);
  }

  function updateEnergy() {
    const validBattery = battery.checkValidity();
    const validLoads = loads.checkValidity();
    let available;

    if (validBattery) {
      const nominal = value(battery, "voltage") * value(battery, "capacity");
      available = nominal * value(battery, "usable") / 100 * value(battery, "efficiency") / 100;
      batteryResult.textContent = `Nominal: ${number.format(nominal)} Wh. Illustrative usable AC energy: ${number.format(available)} Wh.`;
    } else {
      batteryResult.textContent = "Enter valid battery values to calculate energy.";
    }

    if (!validLoads) {
      loadsResult.textContent = "Enter valid appliance values; hours must be between 0 and 24.";
      return;
    }

    const daily = [...rows.querySelectorAll(".pv-load")].reduce((total, row) => {
      return total + ["quantity", "power", "hours"].reduce((product, name) => {
        return product * row.querySelector(`[name="${name}"]`).valueAsNumber;
      }, 1);
    }, 0);

    let message = `Estimated consumption: ${number.format(daily)} Wh/day.`;
    if (daily > 0 && validBattery) {
      message += ` Estimated runtime without charging: ${number.format(available / daily * 24)} hours at the daily average load.`;
    } else if (daily === 0) {
      message += " Enter a nonzero load to estimate runtime.";
    } else {
      message += " Enter valid battery values to estimate runtime.";
    }
    loadsResult.textContent = message;
  }

  function updateSun() {
    const azimuth = value(sun, "azimuth");
    const tilt = value(sun, "tilt");
    document.getElementById("pv-azimuth-value").textContent = `${azimuth}°`;
    document.getElementById("pv-tilt-value").textContent = `${tilt}°`;

    if (!sun.checkValidity()) {
      sunResult.textContent = "Enter a latitude between -90° and 90°.";
      return;
    }

    const radians = Math.PI / 180;
    const latitude = value(sun, "latitude") * radians;
    const direction = azimuth * radians;
    const slope = tilt * radians;
    const east = Math.sin(slope) * Math.sin(direction);
    const north = Math.sin(slope) * Math.cos(direction);
    const up = Math.cos(slope);
    let tilted = 0;
    let horizontal = 0;

    for (let day = 1; day <= 365; day++) {
      const declination = 23.44 * radians * Math.sin(2 * Math.PI * (284 + day) / 365);
      for (let halfHour = 0; halfHour < 48; halfHour++) {
        const hourAngle = ((halfHour + 0.5) / 2 - 12) * 15 * radians;
        const sunEast = -Math.cos(declination) * Math.sin(hourAngle);
        const sunNorth = Math.cos(latitude) * Math.sin(declination) -
          Math.sin(latitude) * Math.cos(declination) * Math.cos(hourAngle);
        const sunUp = Math.sin(latitude) * Math.sin(declination) +
          Math.cos(latitude) * Math.cos(declination) * Math.cos(hourAngle);
        if (sunUp > 0) {
          horizontal += sunUp;
          tilted += Math.max(0, east * sunEast + north * sunNorth + up * sunUp);
        }
      }
    }

    sunResult.textContent = `Relative direct-sun geometry: ${number.format(tilted / horizontal * 100)}% of a horizontal panel. This is not an energy forecast.`;
  }

  [battery, loads, sun].forEach(form => form.addEventListener("submit", event => event.preventDefault()));
  battery.addEventListener("input", updateEnergy);
  loads.addEventListener("input", updateEnergy);
  sun.addEventListener("input", updateSun);
  document.getElementById("pv-add-load").addEventListener("click", () => {
    addLoad();
    updateEnergy();
    rows.lastElementChild.querySelector('[name="name"]').focus();
  });
  rows.addEventListener("click", event => {
    if (event.target.closest(".pv-remove-load")) {
      event.target.closest(".pv-load").remove();
      updateEnergy();
      document.getElementById("pv-add-load").focus();
    }
  });

  ["Low-power lights", "High-power lights", "Appliances"].forEach(addLoad);
  updateEnergy();
  updateSun();
  calculators.hidden = false;
  sunExplorer.hidden = false;
})();
