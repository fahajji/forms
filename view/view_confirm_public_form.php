<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Sign Up</title>
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
        <link href="css/styles.css" rel="stylesheet" type="text/css"/>
    </head> 
    <body>
         <div class="form-container p-4 bg-dark text-white border border-light">
           <div class="text-center">

                <i class="text-warning bi bi-question-lg" style="font-size:6rem "></i>
                <hr class="w-80 mx-auto my-4" style="border-color: white; border-width: 2px;">

           </div> 
        
           

           <div class="text-center text-nowrap">
                Are you sure you want to make this form public? <br /><br />
                This will delete all existing "user" shares.
                <br /><br />
            </div>

            <div class="d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-danger btn-sm">Yes</button> 
                <button type="button" class="btn btn-secondary btn-sm">No</button>
            </div>  

                            
            
        </div>
    </body>
</html>