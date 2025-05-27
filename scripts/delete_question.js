$(document).ready(function () {
    let idxToDelete = null;
    let formIdToDelete = null;
    let questionTitleToDelete = null;

    $('.delete-question-form').on('submit', function (e) {
        e.preventDefault();
    });

    $('.delete-question-btn').on('click', function () {
        questionTitleToDelete = $(this).data('question-title');
        idxToDelete = $(this).data('question-idx');
        formIdToDelete = $(this).data('form-id');

        $('#question-title').text(questionTitleToDelete);

        const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
        modal.show();
    });

    $('#confirmDeleteBtn').on('click', function () {
        if (!idxToDelete || !formIdToDelete) return;

        $.ajax({
            url: 'http://localhost/prwb_2425_g03/question/delete_question',
            method: 'POST',
            dataType: 'json',
            data: {
                idx: idxToDelete,
                form: formIdToDelete
            },
            success: function (response) {
                $('#question' + idxToDelete).remove();
            },
            error: function () {
                alert("Erreur lors de la suppression");
            }
        });
    });
});
