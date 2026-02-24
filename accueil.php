<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Mon Site</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <header>
        <div class="header-content">
            <a href="accueil.html" class="logo-container">
                <img src="imag/logo.jpeg" alt="Logo de l'Agence" class="logo-img">

                <span class="company-name">Emma_Events</span>
            </a>

            <nav>
                <ul>
                    <li><a href="accueil.html">Accueil</a></li>
                    <li><a href="a_propos.html">À Propos</a></li>

                    <li class="dropdown">
                        <a href="#" class="dropbtn">Galerie</a>
                        <div class="dropdown-content">
                            <a href="galerie_images.html">Photos</a>
                            <a href="galerie_videos.html">Vidéos</a>
                        </div>
                    </li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="reservation.html">Réservation</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container hero">
        <div class="split">
            <div class="text-content">
                <h1>Votre Aventure Commence Ici !</h1>
                <p>
                    <span class="couleur-speciale">Oublier vos soucis</span>. Entrez dans un monde où l'exceptionnel devient la norme. Nous ne faisons pas que proposer des événements, nous créons des
                    <span class="couleur-speciale">moments inoubliables</span>, des <span class="couleur-speciale">
                         expériences sensorielles</span> qui vous laisseront un souvenir impérissable.
                </p>
                <p>
                    Que vous soyez à la recherche d'une soirée vibrante, d'une découverte enrichissante ou simplement d'une échappatoire magique, vous êtes au bon endroit. <span class="couleur-speciale">Ne rater pas
                         l'appel de l'extraordinaire</span>. </p>

                <a href="reservation.html" class="button-reserve">Réserver votre place maintenant</a>
            </div>

            <div class="image-content">
                <img src="imag/rêve.jpg" alt="couché du soleil">
            </div>
        </div>
    </div>

    <div class="container secondary-section" id="propos-accueil">
        <h2>Découvrez Notre Passion</h2>
        <p>Nous sommes une équipe dévouée à l'excellence. Nos événements sont conçus avec soin et précision pour garantir une qualité supérieure. Consultez la page "A propos" pour en savoir plus sur notre histoire, nos valeurs et les visages derrière cette
            aventure.</p>
        <a href="a_propos.html" class="button-more">En savoir plus</a>
    </div>

    <div class="container secondary-section performance-section">
        <h2>Notre Impact en Chiffres</h2>
        <div class="stats">
            <div class="stat-item">
                <span class="number">50+</span>
                <p>Événements Organisables</p>
            </div>
            <div class="stat-item">
                <span class="number">10K+</span>
                <p>Participants Satisfaits</p>
            </div>
            <div class="stat-item">
                <span class="number">99%</span>
                <p>Taux de Recommandation</p>
            </div>
        </div>
        <p class="performance-text">Ces chiffres témoignent de notre engagement à offrir des moments de pur plaisir et des expériences professionnelles sans faille. Rejoignez notre communauté !</p>
    </div>

</body>

</html>