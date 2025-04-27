$(document).ready(function() {
    const list = $('#sortable-questions')[0];

    if (list) {
        list.addEventListener('click', (e) => {
            if (e.target.classList.contains('up') || e.target.classList.contains('down')) {
                e.preventDefault();

                const li = e.target.closest('li');
                const questionId = li.getAttribute('data-id');
                const direction = e.target.classList.contains('up') ? 'up' : 'down';

                moveQuestion(questionId, direction, li);
            }
        });
    }

    function moveQuestion(id, direction, item) {
        fetch(`/up_down_question?id=${id}&direction=${direction}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (direction === 'up') {
                        moveUp(item);
                    } else if (direction === 'down') {
                        moveDown(item);
                    }
                } else {
                    console.error('Erreur serveur', data.error);
                }
            })
            .catch(error => {
                console.error('Erreur fetch', error);
            });
    }

    function moveUp(item) {
        const prev = item.previousElementSibling;
        if (prev) {
            item.parentNode.insertBefore(item, prev);
        }
    }

    function moveDown(item) {
        const next = item.nextElementSibling;
        if (next) {
            item.parentNode.insertBefore(next, item);
        }
    }
});
