<!DOCTYPE html>
<html>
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
        <div class="py-3 position-relative" style="border-bottom: 1px solid grey;">
                <form action="form/instances" method="post">
                    <button type="submit" style="background: transparent; border: none;">
                        <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                            <span class="text-primary material-symbols-outlined">arrow_back</span>
                        </div>
                    </button>
                </form>
        </div>
    </header>
    

    <body class="bg-dark">
        
        <h3 class="mx-2 text-white my-3">Answer the form "<?= $form->title ?>"</h3>
        <div text-white>
            <p> Title : <?= $form->title ?>
            Started : <?= $days_started->days ?> days ago
            completed : <?= $days_completed->days ?> days ago
            Answered by : <?= User::get_fullname_by_id($instance->user) ?>

            </p>
        </div>
        

        
    </body>
</html>