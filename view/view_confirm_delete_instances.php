<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Confirmation Delete Instances</title>
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" type="text/css"/>
    </head> 
    <body class="bg-dark">
         <div class="form-container p-4 text-white" style="background-color:#292126"; style="border-bottom: 1px solid grey;">
           <div class="text-center">

            <span class="text-warning material-symbols-outlined" style="font-size:6rem ">question_mark</span>
            <hr class="w-80 mx-auto my-4" style="border-color: white; border-width: 2px;">

           </div> 
        
           <div class="text-center text-nowrap">
                Are you sure you want to clear this form? <br /><br />
                This will delete all existing instances.
                <br /><br />
            </div>

            <div class="d-flex justify-content-center gap-2">
                <form action="instance/delete_instances" method="post">
                    <input type="hidden" name="id_form" value="<?=$id_form?>">
                    <input type="hidden" name="save_search" value="<?=$save_search?>">
                    <button type="submit" name="confirm" class="btn btn-danger btn-sm">Yes</button>
                </form>
                <form action="form/manage/<?=$id_form?>/<?=$save_search?>" method="get">
                    <button type="submit" name="confirm" value="no" class="btn btn-secondary btn-sm">No</button>
                </form>
            </div>
        </div>
    </body>
</html>