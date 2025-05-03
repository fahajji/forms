$(document).ready(function () {
    const questionContainer = document.getElementById("sortable-questions");

    if (questionContainer) {
        questionContainer.addEventListener('click', async (e) => {
            const button = e.target.closest('button[name="up"], button[name="down"]');
            if (button) {
                e.preventDefault();


                const form = button.closest('form');
                if (!form) {
                    console.error('Formulaire introuvable.');
                    return;
                }

                const idxInput = form.querySelector('input[name="idx"]');
                const formIdInput = form.querySelector('input[name="form"]');

                if (!idxInput || !formIdInput) {
                    console.error('Champs idx ou form_id manquants.');
                    return;
                }

                const idx = parseInt(idxInput.value, 10);
                const formId = formIdInput.value;
                const direction = button.name;

                const questionElement = document.getElementById("question" + idx);
                if (!questionElement) {
                    console.error('L\'élément de la question est introuvable.');
                    return;
                }

                // Déplacement visuel
                if (direction === 'up') {
                    moveUp(questionElement);
                } else if (direction === 'down') {
                    moveDown(questionElement);
                }

                const body = "idx=" + encodeURIComponent(idx) +
                    "&form_id=" + encodeURIComponent(formId) +
                    "&direction=" + encodeURIComponent(direction);

                try {
                    const response = await fetch('/prwb_2425_g03/form/up_down_question', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: body
                    });

                    const text = await response.text();
                    console.log('Réponse brute du serveur :', text);

                    if (text.trim() !== 'ok') {
                        console.error('Erreur serveur :', text);
                    }

                } catch (error) {
                    console.error('Erreur réseau :', error);
                }
            }
        });
    }

    function moveUp(item) {
        const prev = item.previousElementSibling;
        if (prev) {
            item.parentNode.insertBefore(item, prev);
            updateButtonStates();
        }
    }

    function moveDown(item) {
        const next = item.nextElementSibling;
        if (next) {
            item.parentNode.insertBefore(item, next.nextSibling);
            updateButtonStates();
        }
    }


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

    updateButtonStates();
});
