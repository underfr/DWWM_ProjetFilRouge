<?php
include "./model/photo.php";
include "./model/category.php";
include "./utils/tool.php";

$message = "";
$photos = findAllPhotos();

// Préparer les données pour JavaScript
$photosJS = array_map(function($photo) {
    return [
        'id' => $photo['id'],
        'src' => $photo['lien'],
        'alt' => $photo['alt'],
        'titre' => $photo['nom'],
        'description' => $photo['description'],
        'visible' => $photo['visible'],
        'date_upload' => $photo['date_upload'],
        'categorie' => $photo['category_name']
    ];
}, $photos);
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Loïck LAURENT - Gallery</title>
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr"
            crossorigin="anonymous">
        <link rel="stylesheet" href="./src/css/main.css">
        <link rel="shortcut icon" href="src/img/icon.ico" type="image/x-icon">

    </head>
    <body>

        <header>
            <div class="head">
                <img src="src/img/logo.png" alt class="logo">
                <nav class="mainNav">
                    <ul class="mainUl">
                        <li><a href="index.php" class="link">Home</a></li>
                        <li><a href="gallery.php"
                                class="link active">Gallery</a></li>
                        <li><a href="album.php" class="link">Albums</a></li>
                        <li><a href="contact.php#contact" class="link">Contact</a></li>
                    </ul>
                </nav>
            </div>
            <div class="heroImg">
                <div class="heroText">
                    <h1>Welcome to my portfolio</h1>
                    <p>Explore my universe</p>
                    <a href="#" class="btn">Discover</a>
                </div>
            </div>
        </header>

        <main class="mainGallery">
            <div class="separator"></div>
            <h2>Gallery</h2>
            <div id="gallery" class="gallery"></div>

            <!-- Lightbox -->
            <div id="lightbox" class="lightbox hidden">
                <div class="lightbox-content">
                    <span class="close-btn">&times;</span>
                    <button class="nav-btn left">&larr;</button>
                    <button class="nav-btn right">&rarr;</button>
                    <img id="lightbox-img" src alt>
                    <h2 id="lightbox-title"></h2>
                    <p id="lightbox-description"></p>
                </div>
            </div>
        </main>
    <script>
        // Récupération des données PHP dans JavaScript
        const photos = <?= json_encode($photosJS); ?>;
    </script>
        <footer>
            <div class="footer">
                <div>
                    <p class="signature">Loïck LAURENT -  &copy; 2025</p>
                </div>
                <div>
                    <ul class="footerlink">
                        <li><a href="#">Instagram</a></li>
                        <li><a href="terms.html">Terms of Use</a></li>
                        <li><a href="privacy.html">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>

        </footer>
        <script src="src/js/main.js"></script>
    </body>
</html>