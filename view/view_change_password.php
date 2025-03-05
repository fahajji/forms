<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Change Password</title>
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
    <body class="d-flex  bg-dark">
        <div class="form-container align-items-center">
            <h2 class="text-center text-white mb-4">Change Password</h2> 

            <hr class="w-80 mx-auto my-4" style="border-color: white; border-width: 2px;">
                            
            <form action="menu/change_password" method="post">
                <table>   
                    <tr>
                        <td>
                            <div class="mb-3 input-group">
                                <span class="input-group-text text-white" style="background-color:#474645;" id="inputGroup-sizing-default">Current Password</span>
                                <input id="password"  name="current_password" type="password"  size="35" class="form-control 
                                <?php if (!empty($error_current_password)): ?>is-invalid
                                <?php endif; ?>"
                                value="<?= $current_password ?>">

                                <?php if (!empty($error_current_password)): ?>
                                    <div class='errors'>
                                        <ul>
                                            <br><li><?= $error_current_password ?></li>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>   
                    </tr>

                    <tr>
                        <td>
                            <div class="mb-3 input-group">
                                <span class="input-group-text text-white" style="background-color:#474645;" id="inputGroup-sizing-default">New Password</span>
                                    <input id="password" name="new_password" type="password" size="35" class="form-control
                                    <?php if (!empty($errors)): ?>is-invalid
                                    <?php endif; ?>"
                                    value="<?= $new_password ?>">
                                </div>
                        </td>   
                    </tr>

                    <tr>
                        <td>
                            <div class="mb-3 input-group">
                                <span class="input-group-text text-white" style="background-color:#474645;" id="inputGroup-sizing-default">Confirm New Password</span>
                                    <input id="password" name="confirm_password" type="password" size="35" class="form-control 
                                    <?php if (!empty($errors)): ?>is-invalid
                                    <?php endif; ?>"
                                value="<?= $confirm_password ?>">
                                    
                                    <?php if (count($errors) != 0): ?>
                                        <div class='errors'>
                                            <br><p>Please correct the following error(s) :</p>
                                            <ul>
                                                <?php foreach ($errors as $error): ?>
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