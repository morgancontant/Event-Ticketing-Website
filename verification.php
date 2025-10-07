<?php
session_start();
include('config.php');

if (!isset($_SESSION['email_a_verifier'])) {
    echo "Aucun utilisateur en attente de vérification.";
    exit;
}

$email = $_SESSION['email_a_verifier'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['code'])) {
        $code_saisi = intval($_POST['code']);

        $stmt = $pdo->prepare("SELECT code_verif FROM sae203_utilisateurs WHERE email = ? AND verifie = 0");
        $stmt->execute([$email]);
        $utilisateur = $stmt->fetch();

        if ($utilisateur && $utilisateur['code_verif'] == $code_saisi) {
            // Code correct : on valide le compte
            $update = $pdo->prepare("UPDATE sae203_utilisateurs SET verifie = 1 WHERE email = ?");
            $update->execute([$email]);

            echo "<p>✅ Votre compte a bien été vérifié. Vous pouvez maintenant vous connecter.</p>";
            session_unset();
            session_destroy();
        } else {
            echo "<p>❌ Code incorrect. Veuillez réessayer.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vérification de compte</title>
    <link rel="stylesheet" href="styles.css">

</head>
<body>
    <h2>Vérification de votre compte</h2>
    <p>Un code a été envoyé à votre adresse mail <strong><?= htmlspecialchars($email) ?></strong>.</p>
    <form method="post" action="">
        <label for="code">Entrez le code :</label><br>
        <input type="text" name="code" id="code" required pattern="\d{6}" placeholder="Code à 6 chiffres"><br><br>
        <input type="submit" value="Valider">
    </form>

    <form action="connexion.php" method="POST">
    <button type="submit">Se connecter</button>
</body>
</html>
