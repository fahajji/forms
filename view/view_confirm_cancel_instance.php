<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Confirmation Cancel Instance</title>
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" type="text/css"/>
    </head> 
    <body class="bg-dark">
         <div class="form-container p-4 text-white" style="background-color:#292126; border: 1px solid grey;">
           <div class="text-center">

                <span class="material-symbols-outlined text-danger" style="font-size: 6rem;">
                    cancel
                </span>

                <h2 class="text-danger">Are you sure?</h2>

                <hr class="w-80 mx-auto my-4" style="border-color: white; border-width: 2px;">

           </div> 
        
           <div class="text-center text-wrap">
                Do you really want to cancel your submission ? <br /><br />
                This process cannot be undone.
                <br /><br />
            </div>

            <div class="d-flex justify-content-center gap-2">
                <form action="instance/new_instance/<?=$id_instance?>/1/<?=$save_search?>" method="get">
                    <button type="submit" name="confirm_cancel" class="btn btn-secondary btn-sm">Cancel</button>
                </form>
                <form action="instance/confirm_cancel_instance" method="post">
                    <input type="hidden" name="instance" value="<?=$id_instance?>">
                    <input type="hidden" name="save_search" value="<?=$save_search?>">
                    <button type="submit" name="confirm_cancel" class="btn btn-danger btn-sm">Confirm</button>
                </form>
            </div>  

                            
            
        </div>
    </body>
</html>