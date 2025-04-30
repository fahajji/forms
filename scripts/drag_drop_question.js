$(function () {
    const form_id = document.querySelector('input[name="id_form"]').value;

    $("#sortable-questions").sortable({
        items: ".form-container",
        update: async function () {
            const containers = $("#sortable-questions .form-container");
            const order = containers.map(function () {
                return $(this).data("question-id");
            }).get();

            const params = new URLSearchParams();
            order.forEach((id, index) => {
                params.append(`order[${index}]`, id);
            });
            params.append("form_id", form_id);

            try {
                const response = await fetch("form/drag_drop", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: params
                });

                if (response.ok) {
                    const result = await response.json();
                    if (result.success) {
                        console.log("Ordre mis à jour !");

                        updateButtonStates();
                        updateInputIndices();
                    } else {
                        alert("Erreur lors du tri.");
                    }
                } else {
                    alert("Erreur serveur.");
                }
            } catch (error) {
                console.error("Erreur AJAX :", error);
                alert("Erreur réseau.");
            }
        }
    });

    $("#sortable-questions").disableSelection();

    updateButtonStates();
    updateInputIndices();

    function updateButtonStates() {
        const items = document.querySelectorAll("#sortable-questions .form-container");
        items.forEach((item, index) => {
            const upButton = item.querySelector('button[name="up"]');
            const downButton = item.querySelector('button[name="down"]');

            if (upButton) {
                upButton.style.display = (index === 0) ? 'none' : '';
            }
            if (downButton) {
                downButton.style.display = (index === items.length - 1) ? 'none' : '';
            }
        });
    }

    function updateInputIndices() {
        const items = document.querySelectorAll("#sortable-questions .form-container");
        items.forEach((item, index) => {
            const idxInput = item.querySelector('input[name="idx"]');
            if (idxInput) {
                idxInput.value = index + 1; // Commence à 1 pour cohérence PHP
            }
        });
    }
});
