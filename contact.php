<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <!-- --------------------liens css---------------------- -->

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/contact.css">
    <!-- --------------------liens css---------------------- -->

</head>
<body class="centrer-en-colonne-contact">
    <!-- ---------------------------header----------------------- -->
    <header>
        <div class="conteneur-header">
            <div class="logo">
                <img src="assets/images/logo.png" alt="logo">
            </div>

            <!-- Bouton hamburger (affiché seulement sur mobile) -->
            <div class="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>

            <div class="mobile-menu">
                
                <nav>
                    <ul>
                        <li><a href="index.html">Accueil</a></li>
                        <li><a href="apropos.html">A propos</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                    
                </nav>
            </div>
        </div>
    </header>
    <!-- ---------------------------fin header----------------------- -->

    <main class="centrer-en-colonne-contact">
        <section class="hero-contact">

            <div class="texte-hero-contact">
                <h1>CONTACTEZ-NOUS</h1>
            </div>

            <button> <a href="#form-contact">ICI</a></button>
        </section>

        <!-- ---------------------------formulaire----------------------- -->

        <div id="message-succes"></div>

        <form id="form-contact" class="centrer-en-colonne-contact" action="traitement_contact.php" method="post">

            <h5>FORMULAIRE</h5>

            <div class="champs-contact">

                <input type="text" id="nom" name="nom" placeholder="Nom" required>

                <input type="text" id="prenom" name="prenom" placeholder="Prénom(s)" required>

                <input type="tel" id="tel" name="tel" placeholder="Téléphone" required>

                <input type="email" id="email" name="email" placeholder="Email" required>

                <textarea id="message" name="message" placeholder="Message" required></textarea>
   
            </div>

            <button type="submit">Envoyer</button>

        </form>

        <!-- ---------------------------fin formulaire----------------------- -->
         
        <!-- ---------------------------maps-contact----------------------- -->

        <section class="maps-contact">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.449531470151!2d-3.9981681000000004!3d5.3481492!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfc1eb707439ce87%3A0xba5cc9ddebdc6b18!2sGroupe%20EDHEG!5e0!3m2!1sfr!2sci!4v1765896323616!5m2!1sfr!2sci" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </section>
        
        <!-- ---------------------------FIN maps-contact----------------------- -->

    </main>

    <!-- ---------------------------footer----------------------- -->

    <footer>
        <div class="conteneur-footer">
            <div class="info-footer">
                <div class="reseauxSociaux">
                    <h5>Réseaux Sociaux</h5>
                    <div class="boxSocial alignCenter">
                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                        <span>resto_food+</span>
                    </div>
                    <div class="boxSocial alignCenter">
                        <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                        <span>resto_food+</span>
                    </div>
                </div>

                <div class="horaires">
                    <h5>Horaires d'ouverture</h5>

                    <div class="jrOuvrable alignCenter">
                        <i class="fa-regular fa-clock"></i>
                        <span>Lundi - Vendredi: 10h - 22h</span>
                    </div>
                    <div class="weekend alignCenter">
                        <i class="fa-regular fa-clock"></i>
                        <span>Samedi - Dimanche: 10h - 23h</span>
                    </div>

                </div>

                <div class="contactFooter">
                    <h5>Contactez-nous</h5>
                    <div class="tel alignCenter">
                        <a href="#"><i class="fa-solid fa-phone"></i></a>
                        <span>+225 07 07 39 98 30</span>
                    </div>

                    <div class="email alignCenter">
                        <a href="#"><i class="fa-regular fa-envelope"></i></a>
                        <span>restofood+@gmail.com</span>
                    </div>
                        
                    <div class="localisation alignCenter">
                        <a href="#"><i class="fa-solid fa-location-dot"></i></a>
                        <span>Cocody, Attoban</span>
                    </div>

                </div>
                
            </div>
            <nav>
                <ul>
                    <li><a href="index.html">Accueil</a></li>
                    <li><a href="apropos.html">À propos</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </nav>
            <div class="copyright">
                <p>copyright © 2025 Tout droits réservés</p>
            </div>
        </div>
    </footer>

    <!-- ---------------------------fin footer----------------------- -->

    <!-- --------------------------------------lien font awesome---------------------------- -->

    <script src="https://kit.fontawesome.com/bdbd81ab6f.js" crossorigin="anonymous"></script>

    <!-- --------------------------------------fin lien font awesome---------------------------- -->
        <script src="https://kit.fontawesome.com/bdbd81ab6f.js" crossorigin="anonymous"></script>
    <!-- --------------------------------------liens javascript---------------------------- -->

    <script src="js/script.js"></script>
    <script src="js/contact.js"></script>

    <!-- --------------------------------------fin liens javascript---------------------------- -->

    
</body>
</html>