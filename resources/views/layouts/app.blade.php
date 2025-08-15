<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Three Sisters Shipping</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- ======= Styles ====== -->
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Import Export</div>
            <!-- Ajoutez ce bouton hamburger dans la nav, juste après le logo -->
<button class="mobile-menu-btn">
    <i class="fas fa-bars"></i>
</button>
            <!-- Ajoutez ceci dans la section nav, après le logo et avant nav-links -->
<div class="language-selector">
    <button class="language-btn">
        <i class="fas fa-globe"></i>
        <span class="current-lang">EN</span>
        <i class="fas fa-chevron-down"></i>
    </button>
    <div class="language-dropdown">
        <a href="#" class="language-option" data-lang="en">
            English
        </a>
        <a href="#" class="language-option" data-lang="fr">
             Français
        </a>
        <a href="#" class="language-option" data-lang="es">
            </i> Español
        </a>
    </div>
</div>

            <div class="nav-links">
                <a href="#accueil">Accueil</a>
                <a href="#services">Services</a>
                <a href="#about">À propos</a>
                <a href="#contact">Contact</a>
            </div>
        </nav>
    </header>


  <!-- Le contenu spécifique de chaque page sera injecté ici -->
  @yield('content')


    
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h4>Three Sisters Shipping</h4>
                <p>Votre partenaire de confiance pour le transport maritime international et la logistique.</p>
            </div>
            <div class="footer-section">
                <h4>Liens Rapides</h4>
                <ul>
                    <li><a href="#accueil">Accueil</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#about">À propos</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Services</h4>
                <ul>
                    <li><a href="#services">Transport Maritime</a></li>
                    <li><a href="#services">Logistique Intégrée</a></li>
                    <li><a href="#services">Douanes & Conformité</a></li>
                </ul>
            </div>
        </div>
    </footer>
     <!-- =========== Scripts =========  -->
     <script src="assets/js/main.js"></script>
</body>
</html>