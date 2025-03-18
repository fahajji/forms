<!DOCTYPE html>
<html>
    <head>
        <title>Form Ready-Only</title>
        <meta charset="UTF-8">
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/form.css" rel="stylesheet" type="text/css"/>
        

    </head> 
    <header>
        <div class="py-1 position-relative" style="border-bottom: 1px solid grey;">
            <a href="form/forms">
                <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                    <span class="text-rimary material-symbols-outlined">arrow_back</span>
                </div>
            </a>
                <div class="d-flex flex-row-reverse bd-highlight">

                    <form action="form/analyze" method="post">
                        <input type="hidden" name="form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                        <div class="p-2 bd-highlight">
                            <button type="submit" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                <span class="text-primary material-symbols-outlined"> query_stats</span>
                            </button>
                        </div>
                    </form>

                    <a href = "share/share/<?=$form->id?>">   
                        <input type="hidden" name="id_form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                        <div class="p-2 bd-highlight">
                            <button name="share" type="submit" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                <span class="text-primary material-symbols-outlined">share</span>
                            </button>
                        </div>
                    </a> 
                    
                    <!--  Formulaire renvoyant à la page de confirmation de suppresion du formulaire  -->
                    <form action="form/confirm_delete_form" method="post">
                        <input type="hidden" name="form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                        <div class="p-2 bd-highlight">
                            <button type="submit" name="trash" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                <span class="text-primary material-symbols-outlined">delete</span>
                            </button>
                        </div>
                    </form>
                    <!--  Formulaire renvoyant à la page de confirmation de suppresion des instances du formulaire  -->
                    <form action="form/confirm_delete_instances" method="post">
                        <input type="hidden" name="form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                        <div class="p-2 bd-highlight">
                            <button type="submit" name="delete_instances" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                <span class="text-primary material-symbols-outlined">delete_history</span>
                            </button>
                        </div>
                    </form>
                        
                    <form action="form/instances" method="post">
                    <input type="hidden" name="form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                        <div class="p-2 bd-highlight">
                            <button type="submit" name="history" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                <span class="text-primary material-symbols-outlined">history</span>
                            </button>
                        </div>
                    </form>
                </div>
             
        </div>
    </header>
    <body class="bg-dark">
       
        <div class="container-lg mt-4 bg-dark text-white">
            <h2 class="title">Form "Data sheet" by <?= User::get_fullname_by_id($form->owner) ?></h1>
            <p>This form is intended to collect your administrative information.</p>

            <form action="form/confirm_public_form" method="post" id="toggle-form">
                <input type="hidden" name="id_form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                <div class="form-check form-switch" style="display: flex; align-items: center; justify-content: flex-start; margin: 0; padding: 0;">
                    <label class="form-check-label" style="margin-right: 0.5rem;"> Public : </label>
                    <button type="submit" name="is_public" style="background: transparent; border: none; cursor: pointer; 
                    "value="<?= $form->is_public == 1 ? 0 : 1 ?>">

                        <span class="material-symbols-outlined toggle-icon" data-state="<?= $form->is_public == 1 ? 'on' : 'off' ?>"
                            style="font-size: 3rem; color: <?= $form->is_public == 1 ? 'green' : 'red' ?>;">
                            <?= $form->is_public == 1 ? 'toggle_on' : 'toggle_off' ?>
                        </span>
                    </button>
                </div>
            </form>

                 <div class="form-container p-4 text-warning text-center rounded mt-3" style="background-color:#292126; border: 1px solid grey;">
                    <p class="mb-0">This form is read-only because there are already responses.</p>
                 </div>

                <br />

                <h3>Questions</h3>

                <?php if (count($questions) != 0): ?>
                    
                    <!--  Afficher chaques questions du formulaire -->
                    <?php foreach ($questions as $question): ?>

                        <form action="form/form#anchor" method="post">
                            <input type="hidden" name="idx" value="<?= htmlspecialchars($question->idx, ENT_QUOTES) ?>">
                            <input type="hidden" name="form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                          
                        
                            <div class="form-container p-4 text-white rounded mt-3" id="question-<?= $question->idx ?>" style="background-color:#292126; border: 1px solid grey;">
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="mb-0">
                                        <div class="title"><?= $question->title ?></div>
                                    </h3>
                                    <!--  Les boutons d'action sur les questions sont cachés losque le formulaire à au moins une instance -->
                                    <?php if(Instance::get_instances_by_form($form->id == 0)) { ?>
                                        
                                        <div class="d-flex" style="font-size: 2.5rem;">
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
                                        </div>
                                    <?php } ?>
                                </div>


                                    <div class="description"><i><?= $question->description ?></i></div>
                                    

                                    <div class="d-flex justify-content-between align-items-center mt-3">
                
                                        <div class="d-flex flex-column">
                                            <div class="type">Type : <?= $question->type ?></div>
                                            <div class="required">Required : <?= $question->required ? 'true' : 'false' ?></div>
                                        </div>
                                        <!--  Les boutons d'action sur les questions sont cachés losque le formulaire à au moins une instance -->
                                        <?php if(Instance::get_instances_by_form($form->id == 0)) { ?>

                                            <div class="d-flex">
                                                <a href="Form/edit_form">
                                                    <button type="submit" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                                        <span class="text-primary material-symbols-outlined">edit</span>
                                                    </button>
                                                </a>
                                                <!--  Formulaire renvoyant à la page de confirmation de suppresion de la question -->
                                                <form action="question/confirm_delete_question" method="post">
                                                    <input type="hidden" name="idx" value="<?= htmlspecialchars($question->idx, ENT_QUOTES) ?>">
                                                    <input type="hidden" name="form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                                                    <button type="submit" name="trash" style="background: transparent; border: none; font-size: 1.5rem;">
                                                        <span class="text-primary material-symbols-outlined">delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php } ?>
                                    </div>
                            </div>
                            </form>
                    <?php endforeach; ?>
                <?php endif; ?>
                <br />    
        </div>
    </body>
</html>