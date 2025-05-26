<!DOCTYPE html>
<html>
    <head>
        <title>New instance</title>
        <meta charset="UTF-8">
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/form.css" rel="stylesheet" type="text/css"/>
    </head> 
    <header>
        <div class="position-relative" style="border-bottom: 1px solid grey;">
            <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                <form action="instance/back" method="post">
                    <input type="hidden" name="instance" value="<?=$instance->id?>">
                    <input type="hidden" name="save_search" value="<?=$save_search?>">
                    <button name ="back" type="submit" style="background: transparent; border: none;">
                        <span class="fs-2 text-primary material-symbols-outlined">arrow_back</span>
                    </button>
                </form>
            </div>
            <form action="instance/edit_instance" method="post">
                <input type="hidden" name="instance" value="<?=$instance->id?>">
                <input type="hidden" name="idx" value="<?= $idx?>">
                <input type="hidden" name="question" value="<?=$question->id?>">
                <input type="hidden" name="save_search" value="<?=$save_search?>">
   
                <div class="d-flex flex-row-reverse bd-highlight">

                <?php if($idx == $count): ?>
                    <button name="save" type="submit" style="background: transparent; border: none;">
                        <div class="p-2 bd-highlight">  
                            <span class="fs-2 text-primary material-symbols-outlined">save</span> 
                        </div>
                    </button>
                <?php endif ?>

                    <?php if($idx != $count): ?>
                        <button name="next" type="submit" style="background: transparent; border: none;">
                            <div class="p-2 bd-highlight">  
                                <span class="fs-2 text-primary material-symbols-outlined">skip_next</span> 
                            </div>
                        </button>
                    <?php endif ?>
                    
                    <?php if($idx != 1): ?>
                        <div class="p-2 bd-highlight">
                            <button name="previous" type="submit" style="background: transparent; border: none;"> 
                                <span class="fs-2 text-primary material-symbols-outlined ">skip_previous</span>
                            </button>
                        </div>
                    <?php endif ?>

                    <?php if($user->role != "guest"):?>
                        <div class="p-2 bd-highlight">
                            <button name="cancel" type="submit" style="background: transparent; border: none;"> 
                                <span class="fs-2 text-primary material-symbols-outlined ">cancel</span>
                            </button>
                        </div>
                    <?php endif ?>
                </div>
        </div>
    </header>
    

    <body class="bg-dark">

        <div class="w-100 p-3">
            
            <h3 class="mx-2 text-white my-3 mx-2">Answer the form</h3>
            <table class="table table-borderless table-dark table-sm mx-4">
                <tbody>
                    <tr>
                        <td>Title :</td>
                        <td><b><?= $form->title ?></b></td>
                    </tr>
                    <tr>
                        <td>Description :</td>
                        <td><b><?= $form->description ?> </b></td>
                    </tr>
                    <tr>
                        <td>Started :</td>
                        <td><b><?= $instance->started_in_words() ?></b></td>
                    </tr>

                    <tr>
                        <td><i class="text-secondary">In progress...</i></td>
                    </tr>
                </tbody>
            </table>

            <h3 class="mx-2 text-white my-3 mx-2">Question <?= $idx ?> / <?= $count ?> </h3>

            <h3 class="text-white  mx-4"><?= $question->title ?> <span class="text-danger"> <?= $question->required ? '(*)' : '' ?></span></h3>
            
            <div class="form-group mx-4">
                <?php if($question->type == 'long'): ?>
                    <textarea name="answer" rows="7" class="form-control text-white rounded"
                    style="background-color: #2d2e2e;"><?= $answer == false ? '' : htmlspecialchars($answer->value, ENT_QUOTES) ?></textarea>
                    <?= var_dump($answer->value) ?>   
                <?php elseif($question->type == 'date'): ?>
                    <input type="date" name="answer" class="form-control text-white rounded 
                    <?php if(!empty($error)): ?> 
                        is-invalid 
                    <?php else:?>
                        is-valid
                    <?php endif;?>" 
                    style="background-color: #2d2e2e; border: 1px solid grey; width: 97%; height: 50px; padding-left: 10px;" 
                    value="<?= $answer == false ? '' : $answer->value ?>"> 
                <?php else: ?>
                    <input name="answer" class="form-control text-white rounded 
                    <?php if(!empty($error)): ?> 
                        is-invalid 
                    <?php else:?>
                        is-valid
                    <?php endif;?>" 
                    style="background-color: #2d2e2e; border: 1px solid grey; width: 97%; height: 50px; padding-left: 10px;" 
                    value="<?= $answer == false ? '' : $answer->value ?>">   
                <?php endif ?>

                <?php if (!empty($error)): ?>
                    <div class="my-2">
                        <ul class="text-danger">
                            <li><?= $error?></li>
                        </ul>
                    </div>
                <?php endif; ?> 
                </form>
            </div>
        </div>
    </body>
</html>