<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Edit Profile</title>
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/settings.css" rel="stylesheet" type="text/css"/>
    </head> 
    <nav>
        <div>
            <a href="menu/settings">  
                <button type="submit" class="btn p-0" style="background: transparent; border: none; font-size: 1.5rem;">    
                    <span class="text-primary material-symbols-outlined">arrow_back</span>
                </button>
            </a>  
        </div>
    </nav>
    <body class="d-flex bg-dark">
        <div class="form-container align-items-center">
            <h2 class="text-center text-white mb-4">Edit Profile</h2> 

            <hr class="w-80 mx-auto my-4" style="border-color: white; border-width: 2px;">
                            
            <form action="menu/edit_profile" method="post">
                <table>   
                    <tr>
                        <td>
                            <div class="mb-3 input-group">
                                <span class="input-group-text text-white" style="background-color:#474645;">Email</span>
                                <input id="email" name="email" size="35" style="background-color: #333;" class="text-white form-control 
                                <?php if (count($errors_email) != 0): ?>is-invalid
                                <?php endif; ?>"
                                value="<?= $email ?>">

                                <?php if (count($errors_email) != 0): ?>
                                    <div class='errors'>
                                    <br><p>Please correct the following error(s) :</p>
                                        <ul>
                                            <?php foreach ($errors_email as $error): ?>
                                                <li><?= $error ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>   
                    </tr>

                    <tr>
                        <td>
                            <div class="mb-3 input-group">
                                <span class="input-group-text text-white" style="background-color:#474645;" >Full Name</span>
                                    <input id="full_name" name="full_name" size="35" style="background-color: #333;" class="text-white form-control 
                                    <?php if (count($errors_full_name) != 0): ?>is-invalid
                                    <?php endif; ?>"
                                    value="<?= $full_name ?>">
                                    
                                    <?php if (count($errors_full_name) != 0): ?>
                                        <div class='errors'>
                                        <br><p>Please correct the following error(s) :</p>
                                            <ul>
                                                <?php foreach ($errors_full_name as $error): ?>
                                                    <li><?= $error ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                            </div>
                        </td>   
                    </tr>
                    
                        
                </table>
                <br>
                <div class="d-grid gap-2">
                    <button type="submit" name="confirm" class="btn btn-primary">Confirm</button> 
                </div>    
            </form>
        </div>
    </body>
</html>