<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('config.php'); //connexion à la base de données

// Vérifier si l'utilisateur est connecté, sinon le rediriger vers la page de connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit;
}

// Récupérer les informations de l'utilisateur
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM sae203_utilisateurs WHERE id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo "Utilisateur introuvable.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord utilisateur</title>
    <link rel="stylesheet" href="styles.css">
    <style>
    .titre-billetterie {
        font-size: 3.5rem;
        font-weight: 700;
        text-align: center;
        margin-top: 40px;
        margin-bottom: 30px;
        font-family: 'Helvetica Neue', sans-serif;
        color: #225095;
        letter-spacing: 2px;
        text-transform: uppercase;
        border-bottom: 2px solid #225095;
        display: inline-block;
        padding-bottom: 10px;
    }
</style>
</head>
<body>

<div class="titre-billetterie">Billetterie sur l'Art </div>

    <h1>Bienvenue, <?php echo htmlspecialchars($user['email']); ?> !</h1>
    
    <p>Voici votre tableau de bord. Vous pouvez gérer vos informations et réserver des événements.</p>
    
    <nav>
        <ul>
            <li><a href="profil.php">Mon Profil </a></li>
            <li><a href="evenements.php">Événements</a></li>
            <li><a href="deconnexion.php">Se déconnecter</a></li>
        </ul>
    </nav>
</body>
</html>
