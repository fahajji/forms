<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Confirmation delete question</title>
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@40,400,0,0&icon_names=delete_forever" />
        <link href="css/styles.css" rel="stylesheet" type="text/css"/>
    </head> 
    <body class="bg-dark">
         <div class="form-container p-4 text-white border border-light" style="background-color:#292126">
           <div class="text-center">

                <span class="material-symbols-outlined text-danger" style="font-size: 6rem;">
                    delete_forever
                </span>

                <h2 class="text-danger">Are you sure?</h2>

                <hr class="w-80 mx-auto my-4" style="border-color: white; border-width: 2px;">

           </div> 
        
           <div class="text-center text-wrap">
                Do you really want to delete question "<?= $question_trash->title?>" and all of its dependencies ? <br /><br />
                This process cannot be undone.
                <br /><br />
            </div>

            <div class="d-flex justify-content-center gap-2">
                <form action="form/confirm_delete_question" method="post">
                    <input type="hidden" name="question_trash" value="<?= htmlspecialchars($question_trash->id, ENT_QUOTES) ?>">
                    <input type="hidden" name="form" value="<?= htmlspecialchars($question_trash->form, ENT_QUOTES) ?>">
                    
                    <button type="submit" name="confirm" value="cancel" class="btn btn-secondary btn-sm">Cancel</button>    
                    <button type="submit" name="confirm" value="delete" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>  

                            
            
        </div>
    </body>
</html>