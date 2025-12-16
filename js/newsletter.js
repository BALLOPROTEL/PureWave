document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("newsletter-form");
  const messageBox = document.getElementById("newsletter-message");

  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      const formData = new FormData(form);

      fetch("../actions/newsletter.php", {
        method: "POST",
        body: formData
      })
        .then((res) => res.text())
        .then((result) => {
          if (result.trim() === "success") {
            messageBox.textContent = "✅ Inscription réussie à la newsletter.";
            messageBox.style.color = "green";
            form.reset();
          } else {
            messageBox.textContent = "❌ " + result;
            messageBox.style.color = "red";
          }

          setTimeout(() => {
            messageBox.textContent = "";
          }, 4000);
        })
        .catch((error) => {
          messageBox.textContent = "❌ Une erreur s'est produite.";
          messageBox.style.color = "red";
          console.error(error);
        });
    });
  }
});
