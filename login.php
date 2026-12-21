<?php
if (isset($_SESSION['id_utilisateur'])) {
    header('Location: index.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resid</title>
</head>
<body>
    <div class="container">
        <?php
        include('includes/menu.php');
        ?>
        <!--<?php
        include('includes/header.php.php');
        ?>-->


        <form action="connexion.php" method="post">
            <label for="mail">email
                <input required type="email" name="email" value="skeur1prod@gmail.com">
            </label>
            <label for="password">password
                <input required type="password" name="password">
            </label>
            <button type="submit">connexion</button>
        </form>
    </div>

</body>
</html>