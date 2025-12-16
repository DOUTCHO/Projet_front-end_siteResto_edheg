document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("form-contact");
    const btn = document.getElementById("btn-submit");

    form.addEventListener("submit", function (e) {

        btn.disabled = true;
        btn.textContent = "Envoi en cours...";

        const nom = document.getElementById("nom").value.trim();
        const prenom = document.getElementById("prenom").value.trim();
        const tel = document.getElementById("tel").value.trim();
        const email = document.getElementById("email").value.trim();
        const message = document.getElementById("message").value.trim();

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const telRegex = /^[0-9+\s]{8,20}$/;

        let erreurs = [];

        if (nom.length < 2) erreurs.push("Nom invalide.");
        if (prenom.length < 2) erreurs.push("Prénom invalide.");
        if (!telRegex.test(tel)) erreurs.push("Téléphone invalide.");
        if (!emailRegex.test(email)) erreurs.push("Email invalide.");
        if (message.length < 10) erreurs.push("Message trop court.");

        if (erreurs.length > 0) {
            e.preventDefault();

            afficherErreurs(erreurs);

            btn.disabled = false;
            btn.textContent = "Envoyer";
        }
    });

    function afficherErreurs(erreurs) {
        let box = document.querySelector(".erreurs-form");

        if (!box) {
            box = document.createElement("div");
            box.className = "erreurs-form";
            form.prepend(box);
        }

        box.innerHTML = erreurs.map(err => `<p>${err}</p>`).join("");
    }

    // Message succès
    const params = new URLSearchParams(window.location.search);
    if (params.has("success")) {
        const box = document.getElementById("message-succes");
        box.textContent = "Message envoyé avec succès. Nous vous répondrons bientôt.";
        box.classList.add("show");

        setTimeout(() => box.classList.remove("show"), 4000);
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});
