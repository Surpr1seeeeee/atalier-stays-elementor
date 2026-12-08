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
        "Private venue enquiry",
        "",
        "Name: " + data.get("name"),
        "Email: " + data.get("email"),
        "Occasion: " + data.get("occasion"),
        "Date / season: " + (data.get("date") || "To be discussed"),
        "Approx. guests: " + (data.get("guests") || "To be discussed"),
        "Site visit: " + (data.get("visit") || "To be discussed"),
        "",
        "Notes: " + (data.get("message") || "No additional notes")
      ].join("\n");
      var russianBody = [
        "Запрос по площадке для мероприятия",
        "",
        "Имя: " + data.get("name"),
        "Электронная почта: " + data.get("email"),
        "Событие: " + window.siteTranslate(data.get("occasion")),
        "Дата / сезон: " + (data.get("date") || "Нужно обсудить"),
        "Примерное число гостей: " + (data.get("guests") || "Нужно обсудить"),
        "Осмотр площадки: " + (data.get("visit") || "Нужно обсудить"),
        "",
        "Примечания: " + (data.get("message") || "Нет дополнительных примечаний")
      ].join("\n");
      var russian = window.currentSiteLanguage && window.currentSiteLanguage() === "ru";
      var body = russian ? russianBody : englishBody;
      var recipient = form.dataset.recipient || "hello@example.com";
      var subject = (russian ? "Запрос The Rowan House — " : "Rowan House enquiry — ") + (data.get("occasion") || (russian ? "Мероприятие" : "Gathering"));
      var status = form.querySelector("[data-form-status]");
      if (status) status.textContent = window.siteTranslate("Opening your email app with the enquiry details. No date is reserved yet.");
      location.href = "mailto:" + recipient + "?subject=" + encodeURIComponent(subject) + "&body=" + encodeURIComponent(body);
    });
  });
  document.querySelectorAll("[data-year]").forEach(function (year) {
    year.textContent = String(new Date().getFullYear());
  });
})();
