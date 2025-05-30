<!DOCTYPE html>
<html>
    <head>
        <title>View Forms</title>
        <meta charset="UTF-8">
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/form.css" rel="stylesheet" type="text/css"/>
        <script src="lib/jquery-3.7.1.min.js" type="text/javascript"></script>
        <script src="scripts/fulltext_search.js" type="text/javascript"></script>
    </head>
      
    <body class="bg-dark">

        <nav class="py-2 position-relative navbar navbar-dark bg-dark" style=" background-color: #2d2e2e; border-bottom: 1px solid grey;">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="text-warning position-absolute top-50 end-0 translate-middle d-flex align-items-center">
                
                <span class="text-white material-symbols-outlined me-2">account_circle</span>
                <?= $user->full_name?>(<?=$user->email?>)
            </div>
        </nav> 

        <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
            <div class="offcanvas-header">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="nav flex-column">
                    <?php if($user->role == "guest"):?>

                        <li class="nav-item d-flex align-items-center gap-2 mb-3">
                            <span class="material-symbols-outlined text-white">celebration</span>
                            <a class="nav-link text-white p-0" href="main/logout">Join us</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item d-flex align-items-center gap-2 mb-3">
                            <span class="material-symbols-outlined text-white">home</span>
                            <a class="nav-link text-white p-0" href="form/forms">Home</a>
                        </li>
                        <li class="nav-item d-flex align-items-center gap-2 mb-3">
                            <span class="material-symbols-outlined text-white">forms_add_on</span>
                            <a class="nav-link text-white p-0" href="form/add_form">Add a new form</a>
                        </li>
                        <li class="nav-item d-flex align-items-center gap-2 mb-3">
                            <span class="material-symbols-outlined text-white">settings</span>
                            <a class="nav-link text-white p-0" href="menu/settings">Settings</a>
                        </li>
                        <li class="nav-item d-flex align-items-center gap-2 mb-3">
                            <span class="material-symbols-outlined text-white">logout</span>
                            <a class="nav-link text-white p-0" href="main/logout">Logout</a>
                        </li>
                    <?php endif;?>
                </ul>
            </div>
        </div>
        <div class="container-lg mt-4 bg-dark text-white">
            <div class="mb-3 input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text text-white material-symbols-outlined" style=" background-color: #333231; border-top-right-radius: 0; border-bottom-right-radius: 0;">search</span>
                </div>
                <input type="text" id="searchBar" class="bg-dark text-white form-control mb-3" placeholder="Search forms...">
            </div>


            <h3>Filters:</h3>

            <form action="form/forms_colors" method="post">
                <input type="hidden" name="forms[]" value="<?=$forms?>">
                <div class="d-flex flex-nowrap align-items-center gap-4 overflow-auto pb-2">
                    <div class="form-check">
                        <input name="blue" type="checkbox" class="form-check-input blue-check" id="filterBlue" style="background-color: darkblue; border-color: blue" <?= $blue ? 'checked' : '' ?>>
                        <label class="form-check-label text-white" for="filterBlue">Blue</label>
                    </div>
                    <div class="form-check">
                        <input name="green" type="checkbox" class="form-check-input green-check" id="filterGreen" style="background-color: darkgreen; border-color: green" <?=$green ? 'checked' : '' ?>>
                        <label class="form-check-label text-white" for="filterGreen">Green</label>
                    </div>
                    <div class="form-check">
                        <input name="red" type="checkbox" class="form-check-input red-check" id="filterRed" style="background-color: darkred; border-color: red" <?=$red ? 'checked' : '' ?>>
                        <label class="form-check-label text-white" for="filterRed">Red</label>
                    </div>
                    <div class="form-check">
                        <input name="yellow" type="checkbox" class="form-check-input yellow-check" id="filterYellow" style="background-color: darkgoldenrod; border-color: yellow" <?=$yellow ? 'checked' : '' ?>>
                        <label class="form-check-label text-white" for="filterYellow">Yellow</label>
                    </div>
                    <button type="submit" name="search" class="btn btn-primary js-hide-when-js-enabled">Search</button>
                </div>
            </form>
        </div>

        <div id="results-container" class="container-lg mt-4 bg-dark text-white">
            <?php if (count($forms) != 0): ?>
                <?php foreach ($forms as $form): 
                    $instance = Instance::get_last_instance_by_form($form->id); 
                    $questions = Question::get_questions_by_id_form($form->id); ?>


                    <div class="form-container p-4 text-white rounded mt-3" style="background-color:#292126; border: 1px solid grey;">

                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">
                                <div class="mb-3"><?= $form->title ?></div>
                            </h3>

                            <div class="d-flex" style="font-size: 2.5rem;">

                                <?php foreach ($forms_colors as $form_color):?>
                                    <?php if($form_color->form == $form->id): ?>
                                        <?php if($form_color->color === 'blue'): ?>
                                        <span class="text-primary material-symbols-outlined">poker_chip</span>
                                        <?php endif; ?>
                                        <?php if($form_color->color === 'green'): ?>
                                            <span class="text-success material-symbols-outlined">poker_chip</span>
                                        <?php endif; ?>
                                        <?php if($form_color->color === 'red'): ?>
                                            <span class="text-danger material-symbols-outlined">poker_chip</span>
                                        <?php endif; ?>
                                        <?php if($form_color->color === 'yellow'): ?>
                                            <span class="text-warning material-symbols-outlined">poker_chip</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php endforeach; ?>

                                <?php if($form->is_public == 1): ?>
                                    <span class="material-symbols-outlined">public</span>
                                <?php else: ?>
                                    <span class="material-symbols-outlined">public_off</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div >
                            <i><?= $form->description ?></i> <br />
                            <h5 class="mb-4"><i>by <?= User::get_fullname_by_id($form->owner) ?></i></h5>
                        </div>


                        <div class="d-flex justify-content-start">

                            <div class="d-flex flex-column">
                                <?php if($instance != null && $user->role != 'guest'): ?>
                                    <div>Started <?= $instance->started_in_words() ?></div>
                                    <?php if($instance->completed != NULL): ?>
                                        <div>Completed <?= $instance->completed_in_words()?></div>
                                    <?php else: ?>
                                        <div><i>in progress...</i></div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>

                        </div>
                        <div class="mt-4">
                            <div class="d-flex gap-2">
                                <?php if (!empty($questions)): ?>
                                    <form action="instance/open/<?= $form->id ?>/<?=$save_search?>" method="get">
                                        <button type="submit" name="open" class="btn btn-primary">Open</button>
                                    </form>
                                <?php endif; ?>

                                <?php if (
                                    $form->owner == $user->id ||
                                    User_form_accesses::get_access_type_by_user_and_form($user->id, $form->id) === "editor"
                                ): ?>
                                    <form action="instance/manage/<?= $form->id ?>/<?=$save_search?>" method="get">
                                        <button type="submit" name="manage" class="btn btn-outline-primary">Manage</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <br />    
        </div>
    </body>
</html>