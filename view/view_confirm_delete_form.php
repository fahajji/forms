<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Confirmation delete question</title>
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@40,400,0,0&icon_names=delete_forever" />
        <link href="css/styles.css" rel="stylesheet" type="text/css"/>
    </head> 
    <body class="bg-dark">
         <div class="form-container p-3  text-white" style="background-color:#292126; border: 1px solid grey;">

           <div class="text-center">
                <span class="material-symbols-outlined text-danger" style="font-size: 6rem;">
                    delete_forever
                </span>

                <h2 class="text-danger">Are you sure?</h2>

                <hr class="w-80 mx-auto my-4" style="border-color: white; border-width: 2px;">
           </div> 
        
           <div class="text-center">
                Do you really want to delete form "<?= $form_trash->title?>" by <?= User::get_fullname_by_id($form_trash->owner)?> and all of its dependecies ? <br /><br />
                This process cannot be undone.
                <br /><br />
            </div>

            <div class="d-flex justify-content-center gap-2">
                <form action="form/manage/<?=$form_trash->id?>/<?=$save_search?>" method="get">
                    <button type="submit" class="btn btn-secondary btn-sm">Cancel</button>
                </form>
                <form action="form/delete_form" method="post">
                    <input type="hidden" name="form_trash" value="<?=$form_trash->id?>">
                    <input type="hidden" name="save_search" value="<?=$save_search?>">
                    <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>  

                            
            
        </div>
    </body>
</html>