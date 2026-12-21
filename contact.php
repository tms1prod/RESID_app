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
    <?php
    include('index.php')
    ?>    
   <footer class="footer">
    <div class="contact-card">
        <h2>Contactez-nous</h2>
        <p>Une question ? Envoyez-nous un message.</p>

        <form action="index.php" method="POST">
            <div class="form-group">
                <label for="email-contact">Votre adresse e-mail</label>
                <input
                    type="email"
                    name="email"
                    id="email-contact"
                    placeholder="exemple@email.com"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="commentaire"></label>
                <textarea
                    name="commentaire"
                    id="commentaire"
                    placeholder="Écrivez votre message ici..."
                    rows="5"
                    required
                ></textarea>
            </div>

            <button type="submit" class="btn-contact">
                Envoyer le message
                <span aria-hidden="true">→</span>
            </button>
        </form>
    </div>
</footer>
</body>



</html>
