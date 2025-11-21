<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Loïck LAURENT - Accueil</title>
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
                        <li><a href="index.php"
                                class="link active">Home</a></li>
                        <li><a href="gallery.php" class="link">Gallery</a></li>
                        <li><a href="album.php" class="link">Albums</a></li>
                        <li><a href="contact.php" class="link">Contact</a></li>
                    </ul>
                </nav>
            </div>
            <div class="heroImg">
                <div class="heroText">
                    <h1>Welcome to my portfolio</h1>
                    <p>Explore my universe</p>
                    <a href="#latestPhotos" class="btn">Discover</a>
                </div>
            </div>
        </header>

        <main>
            <div class="separator"></div>

            <section class="container-fluid">
                <!-- Images en grille -->
                <div id="carousel" class="carousel slide"
                    data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="src/img/photos/img1.JPG"
                                class="img-fluid d-block w-100" alt="...">
                        </div>
                        <div class="carousel-item">
                            <img src="src/img/photos/img6.JPG"
                                class="img-fluid d-block w-100" alt="...">
                        </div>
                        <div class="carousel-item">
                            <img src="src/img/photos/img12.JPG"
                                class="img-fluid d-block w-100" alt="...">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button"
                        data-bs-target="#carousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"
                            aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button"
                        data-bs-target="#carousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon"
                            aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                <div class="separator">

                </div>
            </section>

            <section class="container containerLatestPhotos" id="latestPhotos">
                <div class="row">
                    <div class="col-12">
                        <h2>Explore Latest Photos</h2>
                        <p>Discover the newest additions to my collection</p>
                        <div class="col-12">
                            <div
                                class="latestPhotos col-12 justify-content-evenly align-content-center">
                                <div class="col-4">
                                    <img src="src/img/photos/img1.JPG"
                                        alt class="w-100 rounded">
                                    <h4>Porsche Jägermeister</h4>
                                    <p>2024</p>
                                </div>
                                <div class="col-4">
                                    <img src="src/img/photos/img3.JPG"
                                        alt class="w-100 rounded">
                                    <h4>Dernier Panache</h4>
                                    <p>2024</p>
                                </div>
                                <div class="col-4">
                                    <img src="src/img/photos/img7.JPG"
                                        alt class="w-100 rounded">
                                    <h4>Mousquetaires de Richelieu</h4>
                                    <p>2024</p>
                                </div>
                            </div>
                        </div>
                        <a href="gallery.php" class="btn">See All Photos</a>
                    </div>

                    <div class="separator"></div>
                </div>

            </section>

            <section class="container containerLatestAlbums">
                <div class="row">
                    <div class="col-12">
                        <h2>Explore Latest Albums</h2>
                        <p>Discover the newest albums</p>
                        <!-- Cartes albums -->
                        <div
                            class="latestAlbums col-12 align-content-center justify-content-evenly">
                            <div>
                                <img src="src/img/photos/img7.JPG"
                                    alt class="w-100 rounded">
                                <h4>Puy du Fou</h4>
                                <p>2024</p>
                            </div>
                            <div>
                                <img src="src/img/photos/img1.JPG"
                                    alt class="w-100 rounded">
                                <h4>Nogaro</h4>
                                <p>2024</p>
                            </div>
                            <div>
                                <img src="src/img/photos/img12.JPG"
                                    alt class="w-100 rounded">
                                <h4>Barcares</h4>
                                <p>2024</p>
                            </div>
                        </div>
                        <a href="album.php" class="btn">See All Albums</a>
                    </div>
                </div>

            </section>
        </main>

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
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
            crossorigin="anonymous"></script>
        <script src="src/js/main.js"></script>
    </body>
</html>