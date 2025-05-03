$(document).ready(function () {
    $('#searchBar').on('keyup', function () {
        const query = $(this).val().trim();

        const renderForms = (forms) => {
            $('#results-container').empty();

            if (forms.length === 0) {
                $('#results-container').append('<p>No results found.</p>');
                return;
            }

            forms.forEach(form => {
                let timeHtml = '';
                if (form.started_in_words) {
                    timeHtml += `<div>Started ${form.started_in_words}</div>`;
                    if (form.completed_in_words) {
                        timeHtml += `<div>Completed ${form.completed_in_words}</div>`;
                    } else {
                        timeHtml += `<div><i>in progress...</i></div>`;
                    }
                }

                let buttonsHtml = '';
                if (form.can_open) {
                    buttonsHtml += `<button type="submit" name="open" class="btn btn-primary me-2" data-action="form/edit_instance">Open</button>`;
                }
                if (form.can_manage) {
                    buttonsHtml += `<button type="submit" name="manage" class="btn btn-outline-primary" data-action="form/edit_instance">Manage</button>`;
                }

                const formHtml = `
                    <div class="form-container p-4 text-white rounded mt-3" style="background-color:#292126; border: 1px solid grey;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">
                                <div class="mb-3">${form.title}</div>
                            </h3>
                            <div class="d-flex" style="font-size: 2.5rem;">
                                ${form.is_public ? '<span class="material-symbols-outlined">public</span>' : '<span class="material-symbols-outlined">public_off</span>'}
                            </div>
                        </div>
                        <div>
                            ${form.description ? `<i>${form.description}</i><br />` : ''}
                            <h5 class="mb-4"><i>by ${form.owner_fullname}</i></h5>
                        </div>
                        <div class="d-flex justify-content-start">
                            <div class="d-flex flex-column">
                                ${timeHtml}
                            </div>
                        </div>
                        <div class="mt-4">
                            <form method="post" class="form-action">
                                <input type="hidden" name="id_form" value="${form.id}">
                                ${buttonsHtml}
                            </form>
                        </div>
                    </div>
                `;

                $('#results-container').append(formHtml);
            });
        };

        if (query === '') {
            $.ajax({
                url: 'http://localhost/prwb_2425_g03/form/forms',
                method: 'POST',
                data: { search: query },
                dataType: 'json',
                success: renderForms,
                error: function (xhr, status, error) {
                    console.error('Erreur AJAX (POST):', status, error);
                    alert('Erreur lors du rechargement des formulaires.');
                }
            });
    } else {
            $.ajax({
                url: 'http://localhost/prwb_2425_g03/form/forms',
                method: 'POST',
                data: { search: query },
                dataType: 'json',
                success: renderForms,
                error: function (xhr, status, error) {
                    console.error('Erreur AJAX (POST):', status, error);
                    alert('Erreur lors de la recherche.');
                }
            });
        }
    });

    $(document).on('click', '.form-action button', function (e) {
        const button = $(this);
        const form = button.closest('form');
        const action = button.data('action');

        form.attr('action', action);
    });
});
