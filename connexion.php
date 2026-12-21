<?php
session_start();

// Déjà connecté : pas besoin de se reconnecter
if (isset($_SESSION['id_utilisateur'])) {
    header('Location: index.php');
    exit;
}

// Connexion à la base
$hote    = 'localhost';
$base    = 'reside_app';
$userBdd = 'root';
$mdpBdd  = ''; // Remplace si MySQL a un mot de passe.

try {
    $pdo = new PDO(
        "mysql:host=$hote;dbname=$base;charset=utf8mb4",
        $userBdd,
        $mdpBdd,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Connexion à la base impossible. Vérifie MySQL.');
}

// On ne traite que l'envoi du formulaire
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Accès direct interdit.');
}

$email      = trim($_POST['email'] ?? '');
$motDePasse = $_POST['password'] ?? '';

if ($email === '' || $motDePasse === '') {
    exit('Merci de remplir tous les champs.');
}

// Requête préparée
$stmt = $pdo->prepare('SELECT * FROM UTILISATEUR WHERE email = :email');
$stmt->execute(['email' => $email]);
$utilisateur = $stmt->fetch();

// Vérification du mot de passe
if ($utilisateur && password_verify($motDePasse, $utilisateur['password'])) {
    session_regenerate_id(true);
    $_SESSION['id_utilisateur'] = $utilisateur['id_utilisateur'];
    $_SESSION['role']           = $utilisateur['role'];
    $_SESSION['prenom']         = $utilisateur['prenom'];

    header('Location: index.php');
    exit;
} else {
    echo 'Email ou mot de passe incorrect.';
}