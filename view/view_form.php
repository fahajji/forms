<!DOCTYPE html>
<html>
    <head>
        <title>Form</title>
        <meta charset="UTF-8">
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/form.css" rel="stylesheet" type="text/css"/>
        <script src="lib/jquery-3.7.1.min.js" type="text/javascript"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>

        <script>
            $(document).ready(function () {
                let idxToDelete = null;
                let formIdToDelete = null;
                let questionTitleToDelete = null;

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
                        url: 'http://localhost/prwb_2425_g03/form/delete_question',
                        method: 'POST',
                        dataType: 'json',
                        data: {
                            idx: idxToDelete,
                            form: formIdToDelete
                        },
                        success: function (response) {
                            location.reload();
                        },
                        error: function () {
                            alert("Erreur lors de la suppression");
                        }
                    });
                });
            });

            $(function () {
                $("#sortable-questions").sortable({
                    items: ".form-container",
                    update: async function (event, ui) {
                        const order = $("#sortable-questions .form-container").map(function () {
                            return $(this).data("question-id");
                        }).get();

                        const formId = $("#sortable-questions").data("form-id"); // Assure-toi que ton HTML a bien data-form-id

                        const params = new URLSearchParams();
                        order.forEach((id, index) => {
                            params.append(`order[${index}]`, id);
                        });
                        params.append("form_id", formId);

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



            let selectedContainer = null;

            $(function () {
                // Clique pour sélectionner un bloc
                $(".form-container").on("click", function () {
                    $(".form-container").removeClass("selected");
                    $(this).addClass("selected");
                    selectedContainer = this;
                });

                // Flèches haut/bas
                $(document).on("keydown", function (e) {
                    if (!selectedContainer) return;

                    const $selected = $(selectedContainer);
                    if (e.key === "ArrowUp") {
                        const $prev = $selected.prev(".form-container");
                        if ($prev.length) {
                            $selected.insertBefore($prev);
                            triggerUpdate();
                        }
                    } else if (e.key === "ArrowDown") {
                        const $next = $selected.next(".form-container");
                        if ($next.length) {
                            $selected.insertAfter($next);
                            triggerUpdate();
                        }
                    }
                });

                // Fonction qui envoie l'ordre au serveur (comme sortable)
                function triggerUpdate() {
                    const order = $("#sortable-questions .form-container").map(function () {
                        return $(this).data("question-id");
                    }).get();

                    $.ajax({
                        url: "form/reorder_questions",
                        type: "POST",
                        data: { order: order },
                        success: function () {
                            console.log("Ordre mis à jour !");
                        },
                        error: function () {
                            alert("Erreur lors du tri.");
                        }
                    });
                }
            });

        </script>
    </head>
    <header>
        <div class="py-1 position-relative" style="border-bottom: 1px solid grey;">
            <a href="form/forms">
                <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                    <span class="text-primary material-symbols-outlined">arrow_back</span>
                </div>
            </a>
                <div class="d-flex flex-row-reverse bd-highlight">
                    <form action = "share/share/<?=$form->id?>" method="get">
                        <div class="p-2 bd-highlight">
                            <button name="share" type="submit" style="background: transparent; border: none; font-size: 1.5rem;">
                                <span class="text-primary material-symbols-outlined">share</span>
                            </button>
                        </div>
                    </form>
                    
                    <!--  Formulaire renvoyant à la page de confirmation de suppresion du formulaire  -->
                    <form action = "form/confirm_delete_form/<?=$form->id?>" method="get">
                        <div class="p-2 bd-highlight">
                            <button type="submit" name="trash" style="background: transparent; border: none; font-size: 1.5rem;">
                                <span class="text-primary material-symbols-outlined">delete</span>
                            </button>
                        </div>
                    </form>
                    
                    <form action="form/edit_form/<?=$form->id?>" method="get">
                        <div class="p-2 bd-highlight">
                            <button type="submit" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                <span class="text-primary material-symbols-outlined">edit</span>
                            </button>
                        </div>
                    </form>
                
                    <form action="question/add_question/<?=$form->id?>" method="get">
                        <div class="p-2 bd-highlight">
                            <button type="submit" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                <span class="text-primary material-symbols-outlined">splitscreen_add</span>
                            </button>
                        </div>
                    </form>
                </div>
             
        </div>
    </header>
    <body class="bg-dark">
       
        <div class="container-lg mt-4 bg-dark text-white">
            <h2 class="title">Form "<?= $form->title ?>" by <?= User::get_fullname_by_id($form->owner) ?></h1>
            <h5><i><?=$form->description?></i></h5>

            <form action="form/confirm_public_form" method="post" id="toggle-form">
                <input type="hidden" name="id_form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                <div class="form-check form-switch" style="display: flex; align-items: center; gap: 0.5rem;">
                    <label class="form-check-label">Public :</label>
                    <button type="submit" name="is_public" 
                        style="background: transparent; border: none; cursor: pointer; padding: 0;"
                        value="<?= $form->is_public == 1 ? 0 : 1 ?>">
                        <span class="material-symbols-outlined toggle-icon <?= $form->is_public == 1 ? 'on' : 'off' ?>" style="font-size: 3rem;"> 
                            toggle_on 
                        </span>
                    </button>
                </div>
            </form>

                <h3>Questions</h3>

                <?php if (count($questions) != 0): ?>
                    <div id="sortable-questions">

                        <?php foreach ($questions as $question): ?>

                            <div class="form-container p-4 text-white rounded mt-3" id="question <?= $question->idx ?> data-question-id="<?= $question->id ?>" style="background-color:#292126; border: 1px solid grey;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="mb-0">
                                        <div class="title"><?= $question->title ?></div>
                                    </h3>

                                    <div class="d-flex" style="font-size: 2.5rem;">
                                        <form action="form/form#anchor" method="post">
                                            <input type="hidden" name="idx" value="<?= htmlspecialchars($question->idx, ENT_QUOTES) ?>">
                                            <input type="hidden" name="form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                                            <?php if($question->idx != 1) { ?>
                                                <button type="submit" name="up" style="background: transparent; border: none; font-size: 2.5rem;">
                                                    <span class="text-primary material-symbols-outlined">arrow_upward</span>
                                                </button>
                                            <?php } ?>
                                            <?php if($question->idx != count($questions)) { ?>
                                                <button type="submit" name="down" style="background: transparent; border: none; font-size: 2.5rem;">
                                                <span class="text-primary material-symbols-outlined">arrow_downward</span>
                                                </button>
                                            <?php } ?>
                                        </form>
                                    </div>
                                </div>


                                <div class="my-2"><i><?= $question->description ?></i></div>


                                <div class="d-flex justify-content-between align-items-center mt-3">

                                    <div class="d-flex flex-column">
                                        <div class="type">Type : <?= $question->type ?></div>
                                        <div class="required">Required : <?= $question->required ? 'true' : 'false' ?></div>
                                    </div>

                                    <div class="d-flex">
                                        <form action="question/edit_question" method="post">
                                            <input type="hidden" name="id_question" value="<?= htmlspecialchars($question->id, ENT_QUOTES) ?>">
                                            <input type="hidden" name="form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                                            <button type="submit" style="background: transparent; border: none; font-size: 1.5rem;">
                                                <span class="text-primary material-symbols-outlined">edit</span>
                                            </button>
                                        </form>
                                        <form action="form/form" method="post">
                                            <input type="hidden" name="idx" value="<?= htmlspecialchars($question->idx, ENT_QUOTES) ?>">
                                            <input type="hidden" name="form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">

                                            <!--<button type="submit" name="trash" style="background: transparent; border: none; font-size: 1.5rem;">
                                                <span class="text-primary material-symbols-outlined">delete</span>
                                            </button>-->

                                            <button type="button"
                                                    class="delete-question-btn"
                                                    data-question-title="<?= htmlspecialchars($question->title, ENT_QUOTES) ?>"
                                                    data-question-idx="<?= $question->idx ?>"
                                                    data-form-id="<?= $form->id ?>"
                                                    style="background: transparent; border: none; font-size: 1.5rem;">
                                                <span class="text-primary material-symbols-outlined">delete</span>
                                            </button>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <br />
                    </div>
        </div>

        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-white border border-secondary">
                    <div class="modal-header border-bottom border-secondary">
                        <h5 class="modal-title" id="deleteModalLabel">Confirm deletion</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <p id="delete-question-text">Are you sure you want to delete the question "<span id="question-title"></span>"?</p>

                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Modal title</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Modal body text goes here.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>

    </body>
</html>