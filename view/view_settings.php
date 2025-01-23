<!DOCTYPE html>
<html>
    <head>
        <title>Settings</title>
        <meta charset="UTF-8">
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/form.css" rel="stylesheet" type="text/css"/>
    </head> 
    <header>
        <div class="py-4 position-relative" style="border-bottom: 1px solid grey;">
        
            <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                <a href="form/forms">
                    <button type="submit" class="btn p-0" style="background: transparent; border: none; font-size: 1.5rem;">    
                        <span class="text-primary material-symbols-outlined">arrow_back</span>
                    </button>
                </a>
            </div>
            
            <div class=" text-white position-absolute top-50 end-0 translate-middle">
                <h3>Settings</h3>
            </div>
        </div>
    </header>
    <body class="bg-dark text-white">

        <h4 class="mx-2 p-2">Hey <?= $user->full_name ?>!</h4>
       
        <form action="menu/edit_profile" method="post">
            <div class="container-lg mt-4 bg-dark mx-0">
                <div class="input-group mb-3 mx-3">  
                    <button type="submit" class="text-white" style="background: transparent; border: none;">  
                        <span class="material-symbols-outlined">manage_accounts</span> 
                            Edit profile
                    </button>
            </div>
        </form>
            <form action="menu/change_password" method="post">
            <div class="input-group mb-3 mx-3"> 
                <button type="submit" class="text-white" style="background: transparent; border: none;">
                    <span class="material-symbols-outlined">password</span> 
                        Change password
                </button>
            </div>
        </form>
    </body>
</html>