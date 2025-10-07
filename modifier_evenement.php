<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'config.php';

// Vérifier si l'utilisateur est un admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'administrateur') {
    echo "Erreur : Vous n'avez pas l'autorisation d'accéder à cette page.";
    header("Location: connexion.php");
    exit;
}

// Vérifier si l'ID de l'événement est passé en paramètre
if (!isset($_GET['id'])) {
    echo "Erreur : ID de l'événement manquant.";
    exit;
}

$id = $_GET['id'];

// Lire les informations de l'événement à partir de la base de données
$stmt = $pdo->prepare("SELECT * FROM sae203_evenements WHERE id = :id");
$stmt->execute([':id' => $id]);
$evenement = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$evenement) {
    echo "Erreur : Événement non trouvé.";
    exit;
}

// Traitement du formulaire pour la modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage des données reçues
    $nom = trim(strip_tags($_POST['nom']));
    $description = trim(strip_tags($_POST['description']));
    $date = trim(strip_tags($_POST['date']));
    $places_totales = trim(strip_tags($_POST['places_totales']));

    // Vérification et traitement de l'image
$imagePath = $evenement['image_url']; // Par défaut, on conserve l'image actuelle
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadFileDir = '';
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }
        $tmpName = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . time() . '_' . $fileName;
        $fileType = mime_content_type($tmpName);

if (in_array($fileType, ['image/jpeg', 'image/png', 'image/webp'])) {
    if (move_uploaded_file($tmpName, $targetFile)) {
        $imagePath = basename($targetFile);  // stocker uniquement le nom du fichier
    }
}

}


    try {
        // Mettre à jour l'événement dans la base de données
$sql = "UPDATE sae203_evenements SET nom = :nom, description = :description, date_evenement = :date, places_totales = :places_totales, image_url = :image WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':description' => $description,
            ':date' => $date,
            ':places_totales' => $places_totales,
            ':image' => $imagePath,
            ':id' => $id
        ]);

        header("Location: admin_dashboard.php");
        exit;

    } catch (Exception $e) {
        echo "Erreur lors de la mise à jour de l'événement : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'événement</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Modifier l'événement</h1>

    <form method="POST" enctype="multipart/form-data">
        <label for="nom">Nom : 
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($evenement['nom']) ?>" required>
        </label><br>

        <label for="description">Description : 
            <textarea id="description" name="description" required><?= htmlspecialchars($evenement['description']) ?></textarea>
        </label><br>

        <label for="date">Date : 
            <input type="datetime-local" id="date" name="date" value="<?= $evenement['date_evenement'] ?>" required>
        </label><br>

        <label for="places_totales">Places totales : 
            <input type="number" id="places_totales" name="places_totales" value="<?= $evenement['places_totales'] ?>" required>
        </label><br>

        <label for="image">Image actuelle :</label><br>
        <?php if (!empty($evenement['image_url'])): ?>
    <img src="<?= htmlspecialchars($evenement['image_url']) ?>" alt="Image de l'événement" style="max-width:200px;"><br>
<?php else: ?>
    <em>Aucune image</em><br>
<?php endif; ?>

        
        <label for="image">Changer l'image (JPEG, PNG, WebP) :
            <input type="file" id="image" name="image" accept="image/*">
        </label><br><br>

        <button type="submit" name="modifier">Modifier</button>
    </form>

    <p><a href="admin_dashboard.php">Retour au tableau de bord</a></p>
</body>
</html>
