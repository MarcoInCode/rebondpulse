/* assets/js/cinema-cursor.js - Hello Elementor Child (Hardened & Zero-CORS Fallback) */
(function () {
  "use strict";

  function initRebondPulseCinema() {
    if (!window.gsap) return;
    if (window.ScrollTrigger) {
      window.gsap.registerPlugin(window.ScrollTrigger);
    }

    // 1. Cursor personalizado con gsap.quickTo()
    var cursor = document.getElementById("wp-gsap-cursor");
    if (cursor && window.matchMedia("(pointer: fine)").matches) {
      var xTo = window.gsap.quickTo(cursor, "x", { duration: 0.35, ease: "power3.out" });
      var yTo = window.gsap.quickTo(cursor, "y", { duration: 0.35, ease: "power3.out" });

      window.addEventListener("mousemove", function (e) {
        xTo(e.clientX);
        yTo(e.clientY);
      }, { passive: true });

      document.querySelectorAll(".cinema-video").forEach(function (box) {
        if (box.dataset.rpCursorBound === "1") return;
        box.dataset.rpCursorBound = "1";

        box.addEventListener("mouseenter", function () {
          var label = box.getAttribute("data-cursor") || "Scroll";
          cursor.textContent = label.slice(0, 24);
          cursor.classList.add("is-cinema");
        });
        box.addEventListener("mouseleave", function () {
          cursor.textContent = "";
          cursor.classList.remove("is-cinema");
        });
      });
    } else if (cursor) {
      cursor.remove();
    }

    // 2. Reproducción vinculada al scroll down + Capítulos sincronizados
    document.querySelectorAll(".cinema-video").forEach(function (box) {
      if (box.dataset.rpScrubBound === "1") return;
      box.dataset.rpScrubBound = "1";

      var video = box.querySelector("video");
      if (!video || box.getAttribute("data-scrub") !== "true" || !window.ScrollTrigger) return;

      // Fallback resiliente si un CDN externo rechaza cabecera CORS
      video.addEventListener("error", function () {
        if (video.hasAttribute("crossorigin")) {
          video.removeAttribute("crossorigin");
          video.load();
        }
      }, { once: true });

      var chapters = box.querySelectorAll(".cinema-chapter");

      var updateChapters = function (progress) {
        chapters.forEach(function (ch) {
          var start = parseFloat(ch.getAttribute("data-start") || "0");
          var end   = parseFloat(ch.getAttribute("data-end") || "1");
          if (progress >= start && progress <= end) {
            ch.classList.add("is-active");
          } else {
            ch.classList.remove("is-active");
          }
        });
      };

      var initScrub = function () {
        video.pause();
        var duration = Number.isFinite(video.duration) && video.duration > 0 ? video.duration : 14;
        var shouldPin = box.getAttribute("data-pin") === "true";
        video.currentTime = 0.001;

        window.gsap.to(video, {
          currentTime: duration,
          ease: "none",
          scrollTrigger: {
            trigger: box,
            start: "top top",
            end: "+=300%",
            scrub: 0.5,
            pin: shouldPin,
            anticipatePin: 1,
            invalidateOnRefresh: true,
            onUpdate: function (self) {
              updateChapters(self.progress);
            }
          }
        });
      };

      if (video.readyState >= 1) {
        initScrub();
      } else {
        video.addEventListener("loadedmetadata", initScrub, { once: true });
      }
    });
  }

  document.addEventListener("DOMContentLoaded", initRebondPulseCinema);

  // Compatibilidad con vista previa en vivo del editor de Elementor
  window.addEventListener("elementor/frontend/init", function () {
    if (window.elementorFrontend && window.elementorFrontend.hooks) {
      window.elementorFrontend.hooks.addAction("frontend/element_ready/shortcode.default", initRebondPulseCinema);
    }
  });
})();
