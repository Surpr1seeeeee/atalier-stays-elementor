(function () {
  "use strict";
  var menu = document.querySelector(".menu-toggle");
  var nav = document.getElementById("site-nav");
  function closeMenu() {
    if (!menu || !nav) return;
    menu.setAttribute("aria-expanded", "false");
    nav.classList.remove("is-open");
  }
  if (menu && nav) {
    menu.addEventListener("click", function () {
      var open = menu.getAttribute("aria-expanded") === "true";
      menu.setAttribute("aria-expanded", String(!open));
      nav.classList.toggle("is-open", !open);
    });
    nav.addEventListener("click", function (event) {
      if (event.target.closest("a")) closeMenu();
    });
    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") closeMenu();
    });
  }
  document.querySelectorAll("[data-email-form]").forEach(function (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();
      var data = new FormData(form);
      var englishBody = [
        "Appointment request",
        "",
        "Name: " + data.get("name"),
        "Email: " + data.get("email"),
        "Phone: " + (data.get("phone") || "Not provided"),
        "Visit: " + data.get("visit"),
        "",
        "Message: " + (data.get("message") || "No additional message")
      ].join("\n");
      var russianBody = [
        "Запрос на запись",
        "",
        "Имя: " + data.get("name"),
        "Электронная почта: " + data.get("email"),
        "Телефон: " + (data.get("phone") || "Не указан"),
        "Тип визита: " + window.siteTranslate(data.get("visit")),
        "",
        "Сообщение: " + (data.get("message") || "Без дополнительного сообщения")
      ].join("\n");
      var russian = window.currentSiteLanguage && window.currentSiteLanguage() === "ru";
      var body = russian ? russianBody : englishBody;
      var recipient = form.dataset.recipient || "hello@example.com";
      var subject = (russian ? "Запрос на запись — " : "Appointment request — ") + (data.get("name") || (russian ? "Новый пациент" : "New patient"));
      var status = form.querySelector("[data-form-status]");
      if (status) status.textContent = window.siteTranslate("Opening your email app. Please do not include sensitive health information in this demo form.");
      location.href = "mailto:" + recipient + "?subject=" + encodeURIComponent(subject) + "&body=" + encodeURIComponent(body);
    });
  });
  document.querySelectorAll("[data-year]").forEach(function (year) {
    year.textContent = String(new Date().getFullYear());
  });
})();
