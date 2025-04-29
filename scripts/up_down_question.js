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

                console.log("Direction:", direction);
                console.log("Index:", idx);
                console.log("Form ID:", formId);


                const questionElement = document.getElementById("question" + idx);
                if (!questionElement) {
                    console.error('L\'élément de la question est introuvable.');
                    return;
                }


                if (direction === 'up') {
                    moveUp(questionElement);
                } else if (direction === 'down') {
                    moveDown(questionElement);
                }


                const params = new URLSearchParams();
                params.append('idx', idx);
                params.append('form_id', formId);
                params.append('direction', direction);


                try {
                    const response = await fetch('form/up_down_question', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: params
                    });

                    if (!response.ok) {
                        throw new Error('Erreur serveur');
                    }

                    const data = await response.json();

                    if (!data.success) {
                        console.error('Erreur serveur:', data.error);
                    }
                } catch (error) {
                    console.error('Erreur réseau ou réponse invalide:', error);
                }
            }
        });
    }

    function moveUp(item) {
        const prev = item.previousElementSibling;
        if (prev) {
            item.parentNode.insertBefore(item, prev);
        } else {
            console.log("L'élément est déjà en haut.");
        }
    }

    function moveDown(item) {
        const next = item.nextElementSibling;
        if (next) {
            item.parentNode.insertBefore(next, item.nextSibling);
        } else {
            console.log("L'élément est déjà en bas.");
        }
    }
});
