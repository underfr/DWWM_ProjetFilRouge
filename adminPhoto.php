<?php
include_once "./utils/tool.php";
include_once "./model/category.php";
include_once "./model/photo.php";
$message = "";
$messageType = "";
$categories = findAllCategory();
$userId = 1;
// Validation des champs texte ET du fichier
if (
    !empty($_POST["name"])
    && !empty($_POST["description"])
    && !empty($_POST["alt"])
    && !empty($_POST["category"])
    && isset($_FILES["img"]) && $_FILES["img"]["error"] == 0
) {
    $name = sanitize($_POST["name"]);
    $description = sanitize($_POST["description"]);
    $alt = sanitize($_POST["alt"]);
    $category = $_POST["category"];
    $visible = isset($_POST["visible"]) ? true : false; // Checkbox pour la visibilité

    // Gestion de l'upload de fichier
    $tmp = $_FILES["img"]["tmp_name"];
    $defaultName = $_FILES["img"]["name"];
    $format = getFileExtension($defaultName);
    $cleanName = preg_replace('/[^A-Za-z0-9\-_]/', '_', $name);
    $randomString = uniqid();
    $newImgName = $cleanName . "_" . $randomString . "." . $format;

    // Déplacer le fichier vers le dossier des photos
    if (move_uploaded_file($tmp, "./public/img/photos/" . $newImgName)) {
        try {
            // Ajouter la photo en base de données
            addPhoto(
                $name,
                $description,
                "./public/img/photos/" . $newImgName, // Chemin complet pour l'affichage
                $alt,
                $visible,
                $category,
                $userId
            );
            $messageType = "success";
            $message = "La photo a bien été ajoutée à la galerie";
        } catch (Exception $e) {
            // Supprimer le fichier si l'insertion en base échoue
            unlink("./public/img/photos/" . $newImgName);
            $messageType = "error";
            $message = "Erreur lors de l'ajout en base de données: Le nom de la photo existe déjà.";
        }
    } else {
        $messageType = "error";
        $message = "Erreur lors de l'upload de l'image";
    }
} else {
    $messageType = "error";
    $message = "Veuillez remplir tous les champs obligatoires du formulaire et sélectionner une image";
}


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une photo</title>
    <link rel="stylesheet" href="./admin/style.css">
</head>

<body>

    <div class="upload-form">
        <h2>Ajouter une nouvelle photo</h2>
        <?php if (!empty($message)): ?>
            <div class="message <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Nom de la photo *</label>
                <input type="text" id="name" name="name" required
                    value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
            </div>

            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" required
                    placeholder="Décrivez votre photo..."><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' ?></textarea>
            </div>

            <div class="form-group">
                <label for="alt">Texte alternatif *</label>
                <input type="text" id="alt" name="alt" required
                    placeholder="Texte alternatif pour l'accessibilité"
                    value="<?= isset($_POST['alt']) ? htmlspecialchars($_POST['alt']) : '' ?>">
                <div class="file-info">Texte affiché si l'image ne peut pas être chargée</div>
            </div>

            <div class="form-group">
                <label for="category">Catégorie *</label>
                <select id="category" name="category" required>
                    <option value="">Sélectionnez une catégorie</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"
                            <?= (isset($_POST['category']) && $_POST['category'] == $cat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="img">Image *</label>
                <input type="file" id="img" name="img" accept="image/*" required>
                <div class="file-info">Formats acceptés : JPG, PNG, GIF, WEBP (max 5MB)</div>
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="visible" name="visible"
                        <?= (isset($_POST['visible']) || !isset($_POST['submit'])) ? 'checked' : '' ?>>
                    <label for="visible">Photo visible dans la galerie</label>
                </div>
            </div>

            <button type="submit" name="submit" class="submit-btn">
                Ajouter la photo
            </button>
        </form>
    </div>

    <script src="./admin/script.js"></script>
</body>

</html>