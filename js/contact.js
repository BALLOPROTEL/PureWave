document.getElementById("contact-form").addEventListener("submit", function(e) {
  e.preventDefault();

  const form = this;
  const formData = new FormData(form);
  const messageBox = document.getElementById("contact-message");

  fetch("../actions/message.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(result => {
    if (result.trim() === "success") {
      messageBox.textContent = "📬 Message envoyé avec succès.";
      messageBox.style.color = "green";
      form.reset();
    } else {
      messageBox.textContent = "❌ Erreur : " + result;
      messageBox.style.color = "red";
    }

    // Disparaît après 4 secondes
    setTimeout(() => {
      messageBox.textContent = "";
    }, 4000);
  })
  .catch(err => {
    messageBox.textContent = "❌ Une erreur est survenue.";
    messageBox.style.color = "red";
    console.error(err);
  });
});
