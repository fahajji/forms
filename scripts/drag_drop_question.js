$(function () {
    const form_id = document.querySelector('input[name="id_form"]').value;

    $("#sortable-questions").sortable({
        items: ".form-container",
        update: async function (event, ui) {
            const order = $("#sortable-questions .form-container").map(function () {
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
                    console.log("Ordre mis à jour !");
                } else {
                    alert("Erreur lors du tri.");
                }
            } catch (error) {
                console.error("Erreur AJAX :", error);
                alert("Erreur réseau.");
            }
        }
    });

    $("#sortable-questions").disableSelection();
});