(function () {
  "use strict";

  // Replace this with the property's real email address before publishing.
  var bookingEmail = "hello@atelierstays.example";
  var toggle = document.querySelector(".as-menu-toggle");
  var navigation = document.getElementById("primary-navigation");

  function closeMenu() {
    if (!toggle || !navigation) return;
    toggle.setAttribute("aria-expanded", "false");
    navigation.classList.remove("is-open");
    document.body.classList.remove("as-menu-open");
  }

  if (toggle && navigation) {
    toggle.addEventListener("click", function () {
      var isOpen = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", String(!isOpen));
      navigation.classList.toggle("is-open", !isOpen);
      document.body.classList.toggle("as-menu-open", !isOpen);
    });

    navigation.addEventListener("click", function (event) {
      if (event.target.closest("a")) closeMenu();
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") closeMenu();
    });
  }

  var today = new Date();
  var todayString = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
    .toISOString()
    .slice(0, 10);

  document.querySelectorAll('input[name="arrival"]').forEach(function (arrival) {
    var form = arrival.form;
    var departure = form && form.elements.namedItem("departure");
    if (!departure) return;

    arrival.min = todayString;
    departure.min = todayString;

    arrival.addEventListener("change", function () {
      departure.min = arrival.value || todayString;
      if (departure.value && departure.value <= arrival.value) {
        departure.value = "";
      }
    });
  });

  var params = new URLSearchParams(window.location.search);
  ["arrival", "departure", "guests", "room"].forEach(function (name) {
    var value = params.get(name);
    if (!value) return;
    document.querySelectorAll('[name="' + name + '"]').forEach(function (field) {
      field.value = value;
    });
  });

  document.querySelectorAll("[data-availability-form]").forEach(function (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();
      var query = new URLSearchParams(new FormData(form));
      window.location.href = "contact.html?" + query.toString() + "#enquiry";
    });
  });

  document.querySelectorAll("[data-enquiry-form]").forEach(function (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();
      var data = new FormData(form);
      var arrival = String(data.get("arrival") || "");
      var departure = String(data.get("departure") || "");
      var status = form.querySelector("[data-form-status]");

      if (arrival < todayString || departure <= arrival) {
        if (status) status.textContent = "Please choose a valid future check-in date and a later check-out date.";
        return;
      }

      var lines = [
        "Stay availability enquiry",
        "",
        "Name: " + (data.get("name") || ""),
        "Email: " + (data.get("email") || ""),
        "Arrival: " + arrival,
        "Departure: " + departure,
        "Guests: " + (data.get("guests") || ""),
        "Room: " + (data.get("room") || "No preference"),
        "",
        "Message:",
        data.get("message") || "No additional message"
      ];
      var subject = "Stay enquiry — " + (data.get("name") || "Guest");
      var mailto = "mailto:" + bookingEmail + "?subject=" +
        encodeURIComponent(subject) + "&body=" + encodeURIComponent(lines.join("\n"));

      if (status) {
        status.textContent = "Opening your email app with the enquiry details. Please send the email there to contact the property.";
      }
      window.location.href = mailto;
    });
  });

  document.querySelectorAll("[data-current-year]").forEach(function (element) {
    element.textContent = String(new Date().getFullYear());
  });
})();
