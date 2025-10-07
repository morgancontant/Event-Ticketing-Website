<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'config.php';

// Vérifie que l'utilisateur est bien admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'administrateur') {
    header("Location: connexion.php");
    exit;
}

// Ajouter un événement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    // Nettoyage et validation des données
    $nom = isset($_POST['nom']) ? strip_tags(trim($_POST['nom'])) : '';
    $description = isset($_POST['description']) ? strip_tags(trim($_POST['description'])) : '';
    $date = isset($_POST['date']) ? trim($_POST['date']) : '';
    $places = isset($_POST['places']) ? intval($_POST['places']) : 0;

    if ($nom && $description && $date && $places) {
        $imageName = null; // ici on stockera juste le nom du fichier, pas le chemin complet

        // Gestion de l'upload de l'image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = $_FILES['image']['name'];
            $fileSize = $_FILES['image']['size'];
            $fileType = $_FILES['image']['type'];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));

            // Extensions autorisées
            $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (in_array($fileExtension, $allowedfileExtensions)) {
                // Créer un nom unique pour éviter les collisions
                $imageName = md5(time() . $fileName) . '.' . $fileExtension;

                // Dossier de destination (ici images/)
                $uploadFileDir = '';
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }
                $dest_path = $uploadFileDir . $imageName;

                if (!move_uploaded_file($fileTmpPath, $dest_path)) {
                    echo "Erreur lors du déplacement du fichier.";
                    $imageName = null; // pas d'image enregistrée
                }
            } else {
                echo "Type de fichier non autorisé. Seuls jpg, jpeg, png, gif, webp sont acceptés.";
            }
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO sae203_evenements (nom, description, date_evenement, places_totales, places_reservees, image_url) VALUES (:nom, :description, :date, :places, 0, :image_url)");
            $stmt->execute([
                ':nom' => $nom,
                ':description' => $description,
                ':date' => $date,
                ':places' => $places,
                ':image_url' => $imageName // on enregistre juste le nom du fichier, pas le chemin
            ]);

            header("Location: admin_dashboard.php");
            exit;
        } catch (Exception $e) {
            echo "Erreur lors de l'ajout de l'événement : " . $e->getMessage();
        }
    } else {
        echo "⚠️ Merci de remplir tous les champs.";
    }
}

// Supprimer un événement
if (isset($_POST['delete'])) {
    $id = $_POST['delete'];

    try {
        $stmt = $pdo->prepare("DELETE FROM sae203_evenements WHERE id = :id");
        $stmt->execute([':id' => $id]);
        header("Location: admin_dashboard.php");
        exit;
    } catch (Exception $e) {
        echo "Erreur lors de la suppression : " . $e->getMessage();
    }
}

// Récupérer tous les événements
$evenements = $pdo->query("SELECT * FROM sae203_evenements ORDER BY date_evenement DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Ajouter un événement</h2>
    <form method="POST" enctype="multipart/form-data">
        <label for="nom">Nom : <input type="text" name="nom" id="nom" required></label><br>
        <label for="description">Description : <textarea name="description" id="description" required></textarea></label><br>
        <label for="date">Date : <input type="datetime-local" name="date" id="date" required></label><br>
        <label for="places">Places : <input type="number" name="places" id="places" required></label><br>
        <label for="image">Image : <input type="file" name="image" id="image"></label><br>
        <button type="submit" name="ajouter">Ajouter</button>
    </form>

    <h2>Liste des événements</h2>
    <table border="1">
        <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Date</th>
            <th>Places totales</th>
            <th>Places réservées</th>
            <th>Action</th>
        </tr>
        <?php foreach ($evenements as $e): ?>
            <tr>
                <td>
                    <?php
                    if (!empty($e['image_url']) && file_exists('' . $e['image_url'])) {
                        echo '<img src="' . htmlspecialchars($e['image_url']) . '" alt="Image événement" style="max-width:100px; max-height:100px;">';
                    } else {
                        echo "Pas d'image";
                    }
                    ?>
                </td>
                <td><?= htmlspecialchars($e['nom']) ?></td>
                <td><?= htmlspecialchars($e['description']) ?></td>
                <td><?= htmlspecialchars($e['date_evenement']) ?></td>
                <td><?= (int)$e['places_totales'] ?></td>
                <td><?= (int)$e['places_reservees'] ?></td>
                <td>
                    <a href="modifier_evenement.php?id=<?= $e['id'] ?>">✏️ Modifier</a> |
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cet événement ?');">
                        <input type="hidden" name="delete" value="<?= $e['id'] ?>">
                        <button type="submit">🗑️ Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="deconnexion.php">Se déconnecter</a></p>
</body>
</html>
