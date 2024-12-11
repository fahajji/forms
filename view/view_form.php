<!DOCTYPE html>
<html>
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <title>Form</title>
        <meta charset="UTF-8">
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="css/form.css" rel="stylesheet" type="text/css"/>
    </head> 
    <header>
        <div class="py-4"></div>

    </header>
    <body class="bg-dark">
        <div class="container-lg mt-5 bg-dark text-white">
            <form id="form" action="form/form" method="post">

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input id="title" class="bg-dark form-control" value="<?= $title ?>">
                </div>
            
            
                <div class="mb-3">
                        <label for="description" class="form-label">Description</label>  
                        <textarea id="description" class="bg-dark form-control" rows="7" value="<?= $description ?>"> </textarea>
                </div>
            

            
                <div class="mb-3">
                        
                        <input id="public_form" name="public_form" type="checkbox" value="<?= $public_form ?>">
                        <label for="public_form" class="bg-dark form-label">Public form</label>
                    
                </div>       
            </form>   
        </div>
    </body>
</html>