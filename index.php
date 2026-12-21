<?php
session_start();

if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: connexion.php'); // ta page avec le formulaire
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RESID</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    
        
    <div class="container">

        <?php
        include('includes/menu.php');
        ?>

        <h1>Bienvenue dans votre voisinage</h1>

    </div>
</body>

</html>