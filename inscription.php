
<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <div class="container">
        <i class="fa-solid fa-bell"></i>
        <?php
        include('includes/menu.php');
        ?>
        <div class="box-form">
            <form action="inscrire.php">
                <label for="email">Email</label>
                    <input required type="text" name="email_inscription"><br><br>
                <!-- Mot de passe -->
                
                <div>
                    <label for="pwd">Mot de passe</label>
                    <input type="password" name="pass" autocomplete="new_password" id="pwd"
                    minlength="8" required>
                    <button type="button" class="toggle-pwd" data-target="pwd">Voir</button>
                </div><br>

                <div>
                    <input
                        type="password" id="pwd-confirm" minlength="8" name="password_confirm" required autocomplete="new-password"                  
                    ><br><br>
                    <button type="button" class="toggle-pwd" data-target="pwd-confirm">Voir</button> 
                </div><br>
                    
                <button type="submit">s'inscrire</button>
            </form>
        </div>
    </div>
</body>
</html>

