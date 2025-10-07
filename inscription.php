<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include('config.php');

$message_erreur = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['email'], $_POST['mot_de_passe'], $_POST['confirmer_mot_de_passe'])) {
       $email = trim(strip_tags($_POST['email']));
        $mot_de_passe = trim($_POST['mot_de_passe']); // pas de strip_tags ici pour conserver tous les caractères possibles
        $confirmer_mot_de_passe = trim($_POST['confirmer_mot_de_passe']);

            // Validation de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message_erreur = "Adresse email invalide.";
    }

        if ($mot_de_passe !== $confirmer_mot_de_passe) {
            $message_erreur = "Les mots de passe ne correspondent pas.";
        } elseif (
            !preg_match('/[A-Z]/', $mot_de_passe) ||
            !preg_match('/[a-z]/', $mot_de_passe) ||
            !preg_match('/[0-9]/', $mot_de_passe) ||
            strlen($mot_de_passe) < 8
        ) {
            $message_erreur = "Mot de passe non sécurisé. Il doit contenir au moins une majuscule, une minuscule, un chiffre et faire 8 caractères minimum.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM sae203_utilisateurs WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                $message_erreur = "Cet email est déjà utilisé.";
            } else {
                $mot_de_passe_hache = password_hash($mot_de_passe, PASSWORD_BCRYPT);
                $code = random_int(100000, 999999); // Code à 6 chiffres

                $stmt = $pdo->prepare("INSERT INTO sae203_utilisateurs (email, mot_de_passe, code_verif, verifie) VALUES (?, ?, ?, 0)");
                if ($stmt->execute([$email, $mot_de_passe_hache, $code])) {
                    // Préparation mail
                    $entete = [];
                    $entete[] = 'From: morgan.contant@univ-rouen.fr';
                    $entete[] = 'Content-type: text/html; charset=UTF-8';

                    $sujet = "Validation de votre inscription";
                    $message = "
                        <html>
                            <body>
                                <h2>Bienvenue $email !</h2>
                                <p>Voici votre code de validation : <strong>$code</strong></p>
                                <p>Merci et à bientôt !</p>
                            </body>
                        </html>
                    ";

                    if (mail($email, $sujet, $message, implode("\r\n", $entete))) {
                        $_SESSION['email_a_verifier'] = $email;
                        header("Location: verification.php");
                        exit;
                    } else {
                        $message_erreur = "Erreur lors de l'envoi du mail.";
                    }
                } else {
                    $message_erreur = "Erreur lors de l'inscription.";
                }
            }
        }
    } else {
        $message_erreur = "Tous les champs sont requis.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .message-erreur {
            color: #D8000C;
            background-color: #FFD2D2;
            border: 1px solid #D8000C;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            margin: 20px auto;
            width: fit-content;
            text-align: center;
            font-family: sans-serif;
        }

        .message-success {
            color: #4F8A10;
            background-color: #DFF2BF;
            border: 1px solid #4F8A10;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            margin: 20px auto;
            width: fit-content;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Inscription</h1>

    <?php if (!empty($message_erreur)) : ?>
        <div class="message-erreur"><?= htmlspecialchars($message_erreur) ?></div>
    <?php endif; ?>

    <form action="inscription.php" method="POST">
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required><br>

        <label for="mot_de_passe">Mot de passe :</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required><br>

        <label for="confirmer_mot_de_passe">Confirmer le mot de passe :</label>
        <input type="password" id="confirmer_mot_de_passe" name="confirmer_mot_de_passe" required><br>

        <button type="submit">S'inscrire</button>
    </form>

    <form action="connexion.php" method="POST">
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
