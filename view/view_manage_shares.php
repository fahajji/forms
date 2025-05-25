<!DOCTYPE html>
<html>
    <head>
        <title>Settings</title>
        <meta charset="UTF-8">
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/form.css" rel="stylesheet" type="text/css"/>
    </head> 
    <header>
        <div class="py-4 position-relative" style="border-bottom: 1px solid grey;">
        
            <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                <a href="form/manage/<?=$form->id?>/<?=$save_search?>">
                    <button type="submit" class="btn p-0" style="background: transparent; border: none; font-size: 1.5rem;">    
                        <span class="text-primary material-symbols-outlined">arrow_back</span>
                    </button>
                </a>
            </div>
        </div>
    </header>
    <body class="bg-dark text-white">

        <?php $disable_required = isset($_POST['switch']) || isset($_POST['remove']);?>

        <form action="share/manage_shares" method="post">
            <input type="hidden" name="id_form" value="<?=$form->id?>">
            <input type="hidden" name="save_search" value="<?=$save_search?>">
            <h4 class="mx-2 p-2">Shares : </h4>
            <?php if(empty($all_accesses)):?>
                <p class="mx-2 p-1"><i>This form is not shared yet</i></p>
            <?php else: ?>
                <?php foreach($all_accesses as $user_accesses): ?>
                    <div class="input-group mb-2" style="width:98%; margin: auto;">  
                        <label class="bg-dark text-white form-control" style="border: 1px solid grey;">
                            <?= User::get_fullname_by_id($user_accesses->user)?> (<?=$user_accesses->access_type?>)
                        </label>
                        <?php if($form->is_public):?>
                            <button type="submit" name="switch" class="btn btn-outline-secondary bg-primary text-white" type="button"value="<?=$user_accesses->user?>">
                                <span class="material-symbols-outlined align-middle">change_circle</span>
                            </button>
                        <?php endif;?>
                        <button type="submit" name="remove" class="btn btn-outline-secondary bg-danger text-white" value="<?=$user_accesses->user?>">
                            <span class="material-symbols-outlined align-middle">remove</span>
                        </button>
                    </div>
                <?php endforeach;?>    
            <?php endif; ?>
        </form>

        <form action="share/add_share" method="post">
            <input type="hidden" name="id_form" value="<?=$form->id?>">
            <input type="hidden" name="save_search" value="<?=$save_search?>">
            <div class="input-group py-2" style="width:98%; margin: auto;">
                <select name="user" class="bg-dark text-white form-control " style="border: 1px solid grey;" required> <option value=""> -User- </option> 
                    <?php foreach($users as $user):?>
                        <?php if($user->id != $form->owner):?>
                            <option value="<?=$user->id?>"> <?=$user->full_name?></option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
                <select name="permission" class="bg-dark text-white form-control" style="border: 1px solid grey;" required><option value=""> -Permission- </option> 
                    <option value="user">User</option>
                    <option value="editor">Editor</option>
                </select>
                <button name="add" type="submit"class="btn btn-outline-secondary bg-primary text-white" type="button">
                    <span class="material-symbols-outlined align-middle">add</span>
                </button>
            </div>
        </form>
    </body>
</html>