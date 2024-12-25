<!DOCTYPE html>
<html>
    <head>
        <title>Form</title>
        <meta charset="UTF-8">
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
        <link href="css/form.css" rel="stylesheet" type="text/css"/>
    </head> 
    <header>
        <div class="py-1 position-relative">
            <a href="Form/view_forms">
                <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem;">
                    <i class="text-primary bi bi-arrow-left-short"></i>
                </div>
            </a>
            <form id="form d-flex flex-row-reverse bd-highlight" action="form/form" method="post">

                <div class="d-flex flex-row-reverse bd-highlight">

                    <a href="">
                        <div class="p-2 bd-highlight">
                            <button type="submit" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                <i class="text-primary bi bi-share"></i>
                            </button>
                        </div>
                    </a>

                        <div class="p-2 bd-highlight">
                            <button type="submit" name="trash" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                <i class="text-primary bi bi-trash"></i>
                            </button>
                        </div>
                    
                    <a href="Form/edit_form">
                        <div class="p-2 bd-highlight">
                            <button type="submit" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                <i class="text-primary bi bi-pencil"></i>
                            </button>
                        </div>
                    </a>
                        
                    <a href="Form/add_question">
                        <div class="p-2 bd-highlight">
                            <button type="submit" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                <i class="text-primary bi bi-database-add"></i>
                            </button>
                        </div>
                    </a>
                </div>
             
        </div>
    </header>
    <body class="bg-dark">
       
        <div class="container-lg mt-4 bg-dark text-white">
            <h2 class="title">Form "Data sheet" by <?= User::get_fullname_by_id($form->owner) ?></h1>
            <p>This form is intended to collect your administrative information.</p>

            

                <div class="form-check form-switch" style="display:contents;">
                    <label class="form-check-label" for="flexSwitchCheckDefault">Public :</label>
                    <input class="form-check-input mt-auto" type="checkbox" id="flexSwitchCheckDefault" style="float:none;margin-left:0.5rem; font-size: 1.5rem;">
                </div>

                <br />
                <br />

                <p>Questions</p>

                <?php if (count($questions) != 0): ?>
                    
                    <?php foreach ($questions as $question): ?>

                        <form action="form/form#anchor" method="post">
                            <input type="hidden" name="idx" value="<?= htmlspecialchars($question->idx, ENT_QUOTES) ?>">
                            <input type="hidden" name="form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                          
                        
                            <div class="form-container p-4 text-white border border-light rounded mt-3" id="question-<?= $question->idx ?>" style="background-color:#292126">
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="mb-0">
                                        <div class="title"><?= $question->title ?></div>
                                    </h3>
                                    
                                    <div class="d-flex" style="font-size: 2.5rem;">
                                        <?php if($question->idx != 1) { ?>
                                            <button type="submit" name="up" style="background: transparent; border: none; font-size: 2.5rem;">
                                                <i class="text-primary bi bi-arrow-up-short"></i>
                                            </button>
                                        <?php } ?>
                                        <?php if($question->idx != count($questions)) { ?>
                                            <button type="submit" name="down" style="background: transparent; border: none; font-size: 2.5rem;">
                                                <i class="text-primary bi bi-arrow-down-short"></i> 
                                            </button>
                                        <?php } ?>
                                    </div>
                                </div>


                                <div class="description"><?= $question->description ?></div><br />
                                

                                <div class="d-flex justify-content-between align-items-center mt-3">
            
                                    <div class="d-flex flex-column">
                                        <div class="type">Type : <?= $question->type ?></div>
                                        <div class="required">Required : <?= $question->required ? 'true' : 'false' ?></div>
                                    </div>

                                    <div class="d-flex">
                                        <a href="Form/edit_form">
                                            <button type="submit" style="background: transparent; border: none; font-size: 1.5rem;"> 
                                                <i class="text-primary bi bi-pencil me-2"></i>
                                            </button>
                                        </a>
                                        <form action="form/confirm_delete_question" method="post">
                                            <input type="hidden" name="idx" value="<?= htmlspecialchars($question->idx, ENT_QUOTES) ?>">
                                            <input type="hidden" name="form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
                                            <button type="submit" name="trash" style="background: transparent; border: none; font-size: 1.5rem;">
                                                <i class="text-primary bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            </form>
                    <?php endforeach; ?>
                <?php endif; ?>
                <br />    
            </form>
        </div>
    </body>
</html>