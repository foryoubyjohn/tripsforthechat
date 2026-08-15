(function () {
  var toggle = document.querySelector(".nav-toggle");
  var nav = document.getElementById("site-nav");
  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      var open = nav.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  document.querySelectorAll("[data-mode-form]").forEach(function (form) {
    var controls = form.querySelectorAll("[data-mode-select]");
    if (!controls.length) {
      return;
    }

    var current = function () {
      var value = "";
      controls.forEach(function (el) {
        if (el.type === "radio") {
          if (el.checked) {
            value = el.value;
          }
        } else {
          value = el.value;
        }
      });
      return value;
    };

    var update = function () {
      var mode = current();
      form.querySelectorAll("[data-mode]").forEach(function (block) {
        var on = block.getAttribute("data-mode") === mode;
        block.hidden = !on;
        block.querySelectorAll("input, textarea, select").forEach(function (el) {
          el.disabled = !on;
          if (el.name === "title") {
            el.required = on;
          }
        });
      });
    };

    controls.forEach(function (el) {
      el.addEventListener("change", update);
    });
    update();
  });

  document.querySelectorAll("[data-suggest-mode]").forEach(function (el) {
    el.addEventListener("change", function () {
      if (!el.checked) {
        return;
      }
      var suggested = el.getAttribute("data-suggest-mode");
      var form = el.form;
      if (!form || !suggested) {
        return;
      }
      var radio = form.querySelector('[name="travel_mode"][value="' + suggested + '"]');
      if (radio) {
        radio.checked = true;
        radio.dispatchEvent(new Event("change"));
      }
    });
  });

  document.querySelectorAll("[data-toggle-target]").forEach(function (el) {
    var target = document.getElementById(el.getAttribute("data-toggle-target"));
    if (!target) {
      return;
    }
    var sync = function () {
      target.hidden = !el.checked;
    };
    el.addEventListener("change", sync);
    sync();
  });
})();
