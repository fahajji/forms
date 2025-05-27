<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/html">
    <head>
        <title>Review instance</title>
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
            <form action="<?= $previous_page === 'forms' ? "form/forms/$save_search" : "instance/list/$form->id/$save_search" ?>" method="get">
                <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -3px;">
                    <button name="back" type="submit" style="background: transparent; border: none;">
                        <span class="fs-3 text-primary material-symbols-outlined">arrow_back</span>
                    </button>
                </div> 
            </form>

            <div class="d-flex flex-row-reverse bd-highlight">
                <?php if($order != $count): ?>
                    <form action="instance/instance" method="post">
                        <input type="hidden" name="instance" value="<?=$instance->id?>">
                        <input type="hidden" name="previous_page" value="<?=$previous_page?>">
                        <input type="hidden" name="save_search" value="<?=$save_search?>">
                        <input type="hidden" name="order" value="<?=$order + 1?>">
                        <button name="next" type="submit" style="background: transparent; border: none;">
                        <div class="p-2 bd-highlight">  
                            <span class="fs-2 text-primary material-symbols-outlined">skip_next</span> 
                        </div> 
                    </form>
                <?php endif ?>
                
                <?php if($order != 1): ?>
                    <a href="instance/instance" methods="post">
                        <input type="hidden" name="instance" value="<?=$instance->id?>">
                        <input type="hidden" name="previous_page" value="<?=$previous_page?>">
                        <input type="hidden" name="save_search" value="<?=$save_search?>">
                        <input type="hidden" name="order" value="<?=$order - 1?>">
                        <?=var_dump($order)?>
                        <button name="previous" type="submit" name="delete_instances" style="background: transparent; border: none;">
                        <div class="p-2 bd-highlight">  
                            <span class="fs-2 text-primary material-symbols-outlined ">skip_previous</span>
                        </div> 
                    </a>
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
                    <?php if($form->description != null): ?>
                        <tr>
                            <td>Description :</td>
                            <td><b><?= $form->description ?></b></td>
                        </tr>
                    <?php endif;?>

                    <tr>
                        <td>Started :</td>
                        <td><b><?= $instance->started_in_words() ?></b></td>
                    </tr>
                    <tr>
                        <td>Completed :</td>
                        <td><b><?= $instance->completed_in_words() ?></b></td>
                    </tr>

                    <?php if($user_logged->id != $instance->user): ?>
                        
                    <tr>
                        <td>Answered by :</td>
                        <td><b><?= User::get_fullname_by_id($instance->user) ?></b></td>
                    </tr>
                    <?php endif;?>
                </tbody>
            </table>

            <h3 class="mx-2 text-white my-3 mx-2">Question <?= $order?> / <?= $count?> </h3>

            <h3 class="text-white  mx-4"><?= $title_question ?> <span class="text-danger"> <?= $question->required ? '(*)' : '' ?></span></h3>
            
            <input class="text-white rounded" style=" background-color: #2d2e2e; border: 1px solid grey; width: 97%; height: 50px; padding-left: 10px;" type="text" value="<?= $answer->value ?>" readonly>
        </div>
    </body>
</html>