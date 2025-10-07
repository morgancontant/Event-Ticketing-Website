<?php
session_start();
require_once 'config.php'; // Connexion à la base de données

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Vérifier si l'ID de la réservation est passé dans l'URL
if (isset($_GET['id'])) {
    $reservation_id = $_GET['id'];
    $utilisateur_id = $_SESSION['user_id'];

    // Récupérer la réservation (événement + nb_places)
    $sql = "SELECT evenement_id, nb_places FROM sae203_reservations WHERE id = :reservation_id AND utilisateur_id = :utilisateur_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':reservation_id', $reservation_id, PDO::PARAM_INT);
    $stmt->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
    $stmt->execute();
    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($reservation) {
        $evenement_id = $reservation['evenement_id'];
        $nb_places = $reservation['nb_places'];

        // Mettre à jour l'événement : retirer les places réservées
        $update_sql = "UPDATE sae203_evenements SET places_reservees = places_reservees - :nb_places WHERE id = :evenement_id";
        $update_stmt = $pdo->prepare($update_sql);
        $update_stmt->bindParam(':nb_places', $nb_places, PDO::PARAM_INT);
        $update_stmt->bindParam(':evenement_id', $evenement_id, PDO::PARAM_INT);
        $update_stmt->execute();

        // Supprimer la réservation
        $delete_sql = "DELETE FROM sae203_reservations WHERE id = :reservation_id AND utilisateur_id = :utilisateur_id";
        $delete_stmt = $pdo->prepare($delete_sql);
        $delete_stmt->bindParam(':reservation_id', $reservation_id, PDO::PARAM_INT);
        $delete_stmt->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $delete_stmt->execute();

        // Redirection vers la page de profil avec un message de succès
        header("Location: profil.php?message=" . urlencode("Annulation réussie"));
        exit;
    } else {
        echo "❌ Réservation introuvable ou non autorisée.";
    }
} else {
    echo "⚠️ Aucune réservation spécifiée.";
}
