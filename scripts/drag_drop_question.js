$(function () {
    const questionContainer = document.getElementById("sortable-questions");

    if (questionContainer) {
        questionContainer.addEventListener('click', async (e) => {
            const button = e.target.closest('button[name="up"], button[name="down"]');
            if (button) {
                e.preventDefault();

                const form = button.closest('form');
                const idx = parseInt(form.querySelector('input[name="idx"]').value, 10);
                const formId = form.querySelector('input[name="form"]').value;
                const direction = button.name; // "up" ou "down"

                console.log("Direction:", direction);
                console.log("Index:", idx);
                console.log("Form ID:", formId);

                const params = new URLSearchParams();
                params.append("idx", idx);
                params.append("form_id", formId);
                params.append("direction", direction);

                try {
                    const response = await fetch("/prwb_2425_g03/form/up_down_question", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                            "X-Requested-With": "XMLHttpRequest"
                        },
                        body: params
                    });

                    if (response.ok) {
                        console.log("Changement réussi, rechargement...");
                        location.reload(); // recharge la page pour afficher le nouvel ordre
                    } else {
                        alert("Erreur serveur.");
                    }
                } catch (error) {
                    console.error("Erreur réseau:", error);
                    alert("Erreur réseau.");
                }
            }
        });
    }
});
