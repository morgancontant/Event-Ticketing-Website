<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'config.php';

// Vérification : l'utilisateur est-il connecté ?
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Récupérer les réservations de l'utilisateur connecté
$sql = "
SELECT r.id AS reservation_id, e.nom, e.date_evenement, r.date_reservation, r.nb_places,
       (e.places_totales - e.places_reservees) AS places_disponibles
    FROM sae203_reservations r
    JOIN sae203_evenements e ON r.evenement_id = e.id
    WHERE r.utilisateur_id = :user_id
    ORDER BY r.date_reservation DESC
";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
    <link rel="stylesheet" href="styles.css">

</head>
<body>
    <h1>Mon Profil</h1>

    <?php if (isset($_GET['message'])): ?>
    <p style="color: green;"><?= htmlspecialchars($_GET['message']) ?></p>
<?php endif; ?>

    <?php if ($reservations): ?>
        <h2>Vos réservations</h2>
        <table border="1">
    <tr>
        <th>Événement</th>
        <th>Date</th>
        <th>Date de réservation</th>
        <th>Places réservées</th>
        <th>Places dispo</th>
        <th>Action</th>
    </tr>
    <?php foreach ($reservations as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['nom']) ?></td>
            <td><?= htmlspecialchars($r['date_evenement']) ?></td>
            <td><?= htmlspecialchars($r['date_reservation']) ?></td>
            <td><?= htmlspecialchars($r['nb_places']) ?></td>
            <td><?= htmlspecialchars($r['places_disponibles']) ?></td>
            <td><a href="annuler_reservation.php?id=<?= $r['reservation_id'] ?>">Annuler</a></td>
        </tr>
    <?php endforeach; ?>
</table>

    <?php else: ?>
        <p>Vous n'avez pas de réservations en cours.</p>
    <?php endif; ?>

    <p><a href="user_dashboard.php">Retour au tableau de bord</a></p>
</body>
</html>
