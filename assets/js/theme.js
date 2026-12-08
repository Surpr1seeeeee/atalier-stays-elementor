(function () {
  "use strict";

  var toggle = document.querySelector(".as-menu-toggle");
  var navigation = document.getElementById("primary-navigation");

  if (toggle && navigation) {
    toggle.addEventListener("click", function () {
      var isOpen = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", String(!isOpen));
      navigation.classList.toggle("is-open", !isOpen);
      document.body.classList.toggle("as-menu-open", !isOpen);
    });

    navigation.addEventListener("click", function (event) {
      if (event.target.closest("a")) {
        toggle.setAttribute("aria-expanded", "false");
        navigation.classList.remove("is-open");
        document.body.classList.remove("as-menu-open");
      }
    });
  }

  document.querySelectorAll("form").forEach(function (form) {
    var arrival = form.elements.namedItem("arrival");
    var departure = form.elements.namedItem("departure");
    if (!arrival || !departure) return;
    var today = new Date();
    var minimum = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
      .toISOString()
      .slice(0, 10);
    arrival.min = minimum;
    departure.min = minimum;
    arrival.addEventListener("change", function () {
      departure.min = arrival.value || minimum;
      if (departure.value && departure.value <= arrival.value) {
        departure.value = "";
      }
    });
  });

  var availabilitySearch = document.getElementById("as-availability-search");
  var contactForm = document.getElementById("as-contact-booking");
  if (availabilitySearch && contactForm) {
    availabilitySearch.addEventListener("submit", function (event) {
      event.preventDefault();
      ["arrival", "departure", "guests"].forEach(function (name) {
        var source = availabilitySearch.elements.namedItem(name);
        var target = contactForm.elements.namedItem(name);
        if (source && target) target.value = source.value;
      });
      var contact = document.getElementById("contact");
      if (contact) contact.scrollIntoView({ behavior: "smooth", block: "start" });
      var focusTarget = contactForm.elements.namedItem("guest_name");
      if (focusTarget) focusTarget.focus({ preventScroll: true });
    });

    ["arrival", "departure", "guests"].forEach(function (name) {
      var source = availabilitySearch.elements.namedItem(name);
      var target = contactForm.elements.namedItem(name);
      if (source && target) {
        var queryValue = new URLSearchParams(window.location.search).get(name);
        if (queryValue) {
          source.value = queryValue;
          target.value = queryValue;
        }
      }
    });
  }
})();
