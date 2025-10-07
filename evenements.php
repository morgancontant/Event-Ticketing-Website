<?php
// evenements.php : Affichage des événements dans un tableau avec bouton de réservation

include('config.php');  // Inclure la connexion à la base de données

$date = str_replace('T', ' ', $date); // Transforme "2025-05-18T15:00" en "2025-05-18 15:00"

// Récupérer les événements à venir
$query = "SELECT e.id, e.nom, e.description, e.date_evenement, e.image_url, e.places_totales - e.places_reservees AS places_disponibles
          FROM sae203_evenements e
          -- WHERE DATE(e.date_evenement) >= CURDATE()
          ";


$stmt = $pdo->prepare($query);
$stmt->execute();
$evenements = $stmt->fetchAll();
?>
        <h1>Les réservations ARTS</h1>

<?php
echo "<table>";
echo "<tr>
        <th>Image</th>
        <th>Nom de l'événement</th>
        <th>Description</th>
        <th>Date</th>
        <th>Places disponibles</th>
        <th>Réserver</th>
      </tr>";

foreach ($evenements as $evenement) {
    echo "<tr>";

    // Colonne image avec gestion sécurisée et taille max
    if (!empty($evenement['image_url'])) {
        // htmlspecialchars pour éviter injection dans l'attribut src
        $img_src = htmlspecialchars($evenement['image_url']);
        echo "<td><img src='{$img_src}' alt='Image de " . htmlspecialchars($evenement['nom']) . "' style='max-width:100px; max-height:60px; object-fit:cover;'></td>";
    } else {
        echo "<td>Aucune image</td>";
    }

    echo "<td>" . htmlspecialchars($evenement['nom']) . "</td>";
    echo "<td>" . htmlspecialchars($evenement['description']) . "</td>";
    echo "<td>" . $evenement['date_evenement'] . "</td>";
    echo "<td>" . $evenement['places_disponibles'] . "</td>";
    
    // Formulaire de réservation
    if ($evenement['places_disponibles'] > 0) {
        echo "<td>
                <form action='reserver.php' method='POST'>
                    <label for='nombre_places'>Nombre de places :</label>
                    <input type='number' name='nb_places' id='nombre_places' min='1' max='" . $evenement['places_disponibles'] . "' required>
                    <input type='hidden' name='evenement_id' value='" . $evenement['id'] . "'>
                    <button type='submit'>Réserver</button>
                </form>
              </td>";
    } else {
        echo "<td>Désolé, complet</td>";
    }

    echo "</tr>";
}

echo "</table>";
?>
<link rel="stylesheet" href="styles.css">

<p><a href="user_dashboard.php">Retour au tableau de bord</a></p>

