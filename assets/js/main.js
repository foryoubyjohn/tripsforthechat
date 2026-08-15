(function () {
  var toggle = document.querySelector(".nav-toggle");
  var nav = document.getElementById("site-nav");
  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      var open = nav.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  var form = document.getElementById("contact-form");
  if (!form) {
    return;
  }

  var status = document.getElementById("form-status");

  form.addEventListener("submit", function (event) {
    event.preventDefault();
    var data = new FormData(form);
    var payload = {};
    data.forEach(function (value, key) {
      payload[key] = String(value);
    });

    fetch(form.action, {
      method: "POST",
      headers: { "Content-Type": "application/json", Accept: "application/json" },
      body: JSON.stringify(payload),
    })
      .then(function (response) {
        return response.json().then(function (body) {
          return { ok: response.ok && body.ok, body: body };
        });
      })
      .then(function (result) {
        status.hidden = false;
        status.textContent = result.body.message || (result.ok ? "Sent." : "Could not send.");
        status.className = "form-status " + (result.ok ? "is-ok" : "is-err");
        if (result.ok) {
          form.reset();
        }
      })
      .catch(function () {
        status.hidden = false;
        status.textContent = "Network error. Try again in a minute.";
        status.className = "form-status is-err";
      });
  });
})();
