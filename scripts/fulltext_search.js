$(document).ready(function () {
    $('html').removeClass('no-js');
    $('.js-hide-when-js-enabled').hide();

    function getSelectedColors() {
        const colors = [];
        if ($('#filterBlue').is(':checked')) colors.push('blue');
        if ($('#filterGreen').is(':checked')) colors.push('green');
        if ($('#filterRed').is(':checked')) colors.push('red');
        if ($('#filterYellow').is(':checked')) colors.push('yellow');
        return colors;
    }

    function performSearch() {
        const query = $('#searchBar').val().trim();
        const selectedColors = getSelectedColors();

        $.ajax({
            url: 'http://localhost/prwb_2425_g03/form/search_filter_colors',
            method: 'POST',
            dataType: 'json',
            data: {
                search: query,
                'colors[]': selectedColors
            },
            success: function (response) {
                const forms = response.forms ?? [];
                const encoded = response.encoded;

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
                        buttonsHtml += `<a href="instance/open/${form.id}/${encoded}" class="btn btn-primary me-2">Open</a>`;
                    }
                    if (form.can_manage) {
                        buttonsHtml += `<a href="instance/manage/${form.id}/${encoded}" class="btn btn-outline-primary">Manage</a>`;
                    }

                    const formHtml = `
                        <div class="form-container p-4 text-white rounded mt-3" style="background-color:#292126; border: 1px solid grey;">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="mb-0"><div class="mb-3">${form.title}</div></h3>
                                <div class="d-flex" style="font-size: 2.5rem;">
                                    ${Array.isArray(form.colors) ? form.colors.map(color => {
                                        switch (color) {
                                            case 'blue': return '<span class="text-primary material-symbols-outlined">poker_chip</span>';
                                            case 'green': return '<span class="text-success material-symbols-outlined">poker_chip</span>';
                                            case 'red': return '<span class="text-danger material-symbols-outlined">poker_chip</span>';
                                            case 'yellow': return '<span class="text-warning material-symbols-outlined">poker_chip</span>';
                                            default: return '';
                                        }
                                    }).join('') : ''}
                                    ${form.is_public ? '<span class="material-symbols-outlined">public</span>' : '<span class="material-symbols-outlined">public_off</span>'}
                                </div>
                            </div>
                            <div>
                                ${form.description ? `<i>${form.description}</i><br />` : ''}
                                <h5 class="mb-4"><i>by ${form.fullname}</i></h5>
                            </div>
                            <div class="d-flex justify-content-start">
                                <div class="d-flex flex-column">${timeHtml}</div>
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
            },
            error: function (xhr, status, error) {
                console.error('Erreur AJAX:', status, error);
                alert('Erreur lors de la récupération des formulaires.');
            }
        });
    }

    $('#searchBar').on('keyup', performSearch);

    $('#filterBlue, #filterGreen, #filterRed, #filterYellow').on('change', performSearch);

    $(document).on('click', '.form-action button', function (e) {
        const button = $(this);
        const form = button.closest('form');
        const action = button.data('action');

        if (action) {
            form.attr('action', action);
        }
    });
});
