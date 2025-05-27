<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>successfully submitted</title>
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" type="text/css"/>
    </head> 
    <body class="bg-dark">
        <div class="p-4 text-white" style="background-color:#292126; border: 1px solid grey; width: 40%; margin: 0 auto;">
            <div class="text-center">

                <span class="text-success material-symbols-outlined" style="font-size:6rem ">done_all</span>
                <hr class="w-80 mx-auto my-4" style="border-color: white; border-width: 2px;">

            </div> 
        
            <div class="text-success text-center">
                The form has been successfully submitted
            </div>

            <br />

            <div class="d-flex justify-content-end gap-2">
                <form action="instance/successfully" method="post">
                    <input type="hidden" name="instance" value="<?=$id_instance?>">
                    <input type="hidden" name="save_search" value="<?=$save_search?>">
                    <button type="submit" name="ok_successfully" class="btn btn-primary">Ok</button>
                </form>
            </div>  
        </div>
    </body>
</html>