(function () {
  "use strict";
  var toggle = document.querySelector("[data-language-toggle]");
  var translations = window.siteRussianTranslations || {};
  var textNodes = [];
  var attributes = ["alt", "aria-label", "placeholder"];
  var language = "en";
  try {
    language = localStorage.getItem("fieldwork-language") || "en";
  } catch (error) {
    language = "en";
  }

  function collectText(node) {
    if (node.nodeType === Node.TEXT_NODE) {
      if (node.nodeValue.trim()) textNodes.push({ node: node, original: node.nodeValue });
      return;
    }
    if (node.nodeType !== Node.ELEMENT_NODE || node.matches("script, style, noscript")) return;
    Array.prototype.forEach.call(node.childNodes, collectText);
  }

  collectText(document.body);

  function translateText(original, targetLanguage) {
    var dictionary = translations.strings || {};
    var value = original.trim();
    var translated = targetLanguage === "ru" ? dictionary[value] : null;
    if (targetLanguage !== "ru" || translated === undefined) return original;
    return original.replace(value, translated);
  }

  window.siteTranslate = function (text) {
    return language === "ru" && translations.strings ? translations.strings[text] || text : text;
  };
  window.currentSiteLanguage = function () {
    return language;
  };

  window.setSiteLanguage = function (targetLanguage) {
    language = targetLanguage === "ru" ? "ru" : "en";
    document.documentElement.lang = language;
    textNodes.forEach(function (entry) {
      entry.node.nodeValue = translateText(entry.original, language);
    });
    document.querySelectorAll("*").forEach(function (element) {
      attributes.forEach(function (attribute) {
        var original = element.getAttribute("data-original-" + attribute);
        if (original === null && element.hasAttribute(attribute)) {
          original = element.getAttribute(attribute);
          element.setAttribute("data-original-" + attribute, original);
        }
        if (original === null) return;
        var translated = language === "ru" && translations.attributes
          ? translations.attributes[original]
          : null;
        element.setAttribute(attribute, translated || original);
      });
    });
    if (translations.title) document.title = language === "ru" ? translations.title : translations.englishTitle;
    var description = document.querySelector('meta[name="description"]');
    if (description && translations.description) {
      description.content = language === "ru" ? translations.description : translations.englishDescription;
    }
    if (toggle) {
      toggle.textContent = language === "ru" ? "EN" : "RU";
      toggle.setAttribute("aria-label", language === "ru" ? "Переключить на английский" : "Switch to Russian");
      toggle.setAttribute("aria-pressed", String(language === "ru"));
    }
    try {
      localStorage.setItem("fieldwork-language", language);
    } catch (error) {
      // Language switching still works when browser storage is unavailable.
    }
    document.dispatchEvent(new CustomEvent("site-language-change", { detail: { language: language } }));
  };

  if (toggle) {
    toggle.addEventListener("click", function () {
      window.setSiteLanguage(language === "ru" ? "en" : "ru");
    });
  }
  window.setSiteLanguage(language);
})();
