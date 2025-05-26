<!DOCTYPE html>
<html>
    <head>
        <title>View Instances</title>
        <meta charset="UTF-8">
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/form.css" rel="stylesheet" type="text/css"/>
    </head> 
    <header>
        <div class="py-3 position-relative" style="border-bottom: 1px solid grey;">
                <a href="form/manage/<?=$form->id?>/<?=$save_search?>">
                    <button type="submit" style="background: transparent; border: none;">
                        <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                            <span class="text-primary material-symbols-outlined">arrow_back</span>
                        </div>
                    </button>
                </a>
        </div>
    </header>
    

    <body class="bg-dark">
        <form action="instance/instances" method="post">
            <h3 class="mx-2 text-white my-3">Submitted instance(s) of form "<?= $form->title ?>"</h3> 
            <input type="hidden" name="form" value="<?=$form->id?>">
            <input type="hidden" name="save_search" value="<?=$save_search?>">

            <?php if(count($instances) == 0):?>
                <h5 class="mx-2 text-white my-3"><i>There are no instances submitted.</h5></p>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <p class="text-danger text-end me-4"> <?= $error ?> </p>  
            <?php endif ?>
            <?php foreach ($instances as $instance): ?>
                <table class="table table-bordered rounded-3 mx-auto" style="width:94%; border: 1px solid grey;"> 
                    <tbody>
                        <tr>
                            <th class="fw-normal text-white d-flex justify-content-between" style="background-color:#2c2b2a;" scope="row">
                                <?= $instance->completed ?>
                                <input type="checkbox" name="options[]" value="<?= $instance->id ?>" class="form-check-input bg-dark">
                            </th>
                        </tr>
                        <tr>
                            <th class="fw-normal text-white" style="background-color:#292126;" scope="row">
                                Answered by <?= User::get_fullname_by_id($instance->user) ?> <br />
                                <a href='instance/instance/<?= $instance->id ?>/<?=$save_search?>'>Review</a>
                            </th>
                        </tr>
                    </tbody>
                </table>            
            <?php endforeach ?>

            <?php if(count($instances) != 0):?>
                <div class="d-flex justify-content-end mx-auto mb-4" style="width:94%;">
                        <button type="submit" name="confirm_delete" class="btn btn-danger btn-sm">Delete selected</button>   
                </div>
            <?php endif; ?>
        </form>
    </body>
</html>