<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Confirmation Open Instance</title>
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
                You have already answered this form. <br /><br />
                You can view your submission or submit again. <br /><br />
                What would you like to do ?
                <br /><br />
            </div>

             <div class="d-flex justify-content-center gap-2">
                 <form action="instance/view_submission/<?=$id_form?>/<?=$save_search?>" method="get">
                     <button type="submit" name="confirm" value="view" class="btn btn-success btn-sm">View submission</button>
                 </form>
                 <form action="instance/submit_again/<?=$id_form?>/<?=$save_search?>" method="get">
                     <button type="submit" name="confirm" value="submit" class="btn btn-danger btn-sm">Submit again</button>
                 </form>
                 <form action="form/forms/<?=$save_search?>" method="get">
                     <button type="submit" name="confirm" value="no" class="btn btn-secondary btn-sm">Cancel</button>
                 </form>
             </div>



         </div>
    </body>
</html>