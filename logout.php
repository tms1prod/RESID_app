<?php
session_start();
session_destroy();




header('Location: index.php');
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RESID</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <div class="container">
        <h1>à très Bientot</h1>
        <p>pour vous reconnecter cliquer sur connexion</p>
        <?php
        include('includes/menu.php');
        ?>
        <?php
        include('index.php');
        ?>
        
    </div>

</body>

</html>