<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <section id="header">
            
            <a href="index.php">Accueil</a>           
            <a href="contact.php">contact</a>
            <a href="login.php">connexion</a>
            <a href="inscription.php">s'inscrir</a>
            <!--pour afficher ou cacher quitter-->
            <?php
            if(isset($_SESSION['id_utilisateur'])){
            echo  '<a href="logout.php">quitter</a>';
            }
            ?>
            
        </section>
    
</body>
</html>


