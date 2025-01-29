<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Sign In</title>
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" type="text/css"/>
    </head> 
    <body>
        <div class="form-container">
            <h2 class="text-center text-white mb-4">Sign in</h2> 

            <hr class="w-80 mx-auto my-4" style="border-color: white; border-width: 2px;">
                            
            <form id="signupForm" action="main/login" method="post">
                <table>
                    <tr>
                        <td>
                            <div class="mb-3 input-group">
                                
                                <span class="input-group-text material-symbols-outlined">person</span>
                               
                                <input id="email" placeholder="Email" name="email" type="text" size="35" class="form-control"  value="<?= $email ?>">
                            </div>
                        </td>
                    </tr>
                        
                    <tr>
                        <td>
                            <div class="mb-3 input-group">
                                <span class="input-group-text material-symbols-outlined">key</span>
                                <input id="full_name" placeholder="Password" name="password" type="password" size="35" class="form-control"  value="<?= $password ?>">
                            </div>
                        </td>   
                    </tr>
                    
                        
                </table>
                <br>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Login</button> 
                    <button name ="guest" type="submit" class="btn btn-secondary">Continue as guest</a>
                </div>    
            </form>

            <p class="text-center my-4">
                <a href="main/signup">New here ? Click here to subcribe !</a>
            </p>

            <hr class="w-80 mx-auto my-4" style="border-color: white; border-width: 2px;">

            <h4 class="text-center text-warning">For Debug Purpose</h4>
            <?php foreach ($all_emails as $email): ?>
                <?php $user = User::get_user_by_email($email)?>
                <p class="text-white text-center mb-1">Login as <a href="main/login/<?=$user->id?>"><b><?= $email ?></b></a></p>
            <?php endforeach; ?>
                 
            <?php if (count($errors) != 0): ?>
                <div class='errors'>
                    <br><br><p>Please correct the following error(s) :</p>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </body>
</html>