<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include('config.php');

$message = "";
$succes = false;

if (!isset($_SESSION['user_id'])) {
    $message = "❌ Vous devez être connecté.";
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $evenement_id = $_POST['evenement_id'] ?? null;
    $nb_places = intval($_POST['nb_places'] ?? 0);

    if (!$evenement_id || $nb_places < 1) {
        $message = "❌ Informations de réservation invalides.";
    } else {
        $query = "SELECT places_totales, places_reservees FROM sae203_evenements WHERE id = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$evenement_id]);
        $evenement = $stmt->fetch();

        if ($evenement) {
            $places_restantes = $evenement['places_totales'] - $evenement['places_reservees'];

            if ($places_restantes >= $nb_places) {
                // Insertion dans la table des réservations avec nb_places
                $query_res = "INSERT INTO sae203_reservations (utilisateur_id, evenement_id, nb_places) VALUES (?, ?, ?)";
                $stmt_res = $pdo->prepare($query_res);
                $stmt_res->execute([$user_id, $evenement_id, $nb_places]);

                // Mise à jour du nombre de places réservées dans l'événement
                $query_up = "UPDATE sae203_evenements SET places_reservees = places_reservees + ? WHERE id = ?";
                $stmt_up = $pdo->prepare($query_up);
                $stmt_up->execute([$nb_places, $evenement_id]);

                $message = "✅ Réservation de $nb_places place(s) réussie ! Redirection en cours...";
                $succes = true;
            } else {
                $message = "❌ Il ne reste que $places_restantes place(s) disponible(s).";
            }
        } else {
            $message = "❌ Événement introuvable.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réservation</title>
    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }
        .message-box {
            text-align: center;
            padding: 30px;
            background: white;
            border: 2px solid <?= $succes ? '#28a745' : '#dc3545' ?>;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            color: <?= $succes ? '#28a745' : '#dc3545' ?>;
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <?= htmlspecialchars($message) ?>
    </div>

    <?php if ($succes): ?>
        <script>
            setTimeout(function() {
                window.location.href = "user_dashboard.php";
            }, 3000); // 3 secondes
        </script>
    <?php endif; ?>
</body>
</html>
