<!-- resources/views/dashboard.blade.php -->
@extends('layouts.app')
<!-- Extension de app.blade.php -->

@section('content')


<div class="carousel" id="accueil">
        <div class="carousel-inner">
            
            <div class="carousel-item" style="background-image: url('assets/images/image2.jpg');">
                <div class="carousel-content">
                    <h1>Expertise Logistique Mondiale</h1>
                    <p>Des solutions sur mesure pour votre chaîne d'approvisionnement</p>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('assets/images/image7.jpg');">
                <div class="carousel-content">
                    <h1>Solutions de Transport Maritime International</h1>
                    <p>Votre partenaire de confiance pour tous vos besoins en transport maritime</p>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('assets/images/image3.jpg');">
                <div class="carousel-content">
                    <h1>Service Client Premium</h1>
                    <p>Une équipe dédiée à votre réussite</p>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('assets/images/image4.jpg');">
                <div class="carousel-content">
                    <h1>Logistique Optimale</h1>
                    <p>Optimisation des chaînes d'approvisionnement pour des livraisons rapides</p>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('assets/images/image5.jpg');">
                <div class="carousel-content">
                    <h1>Innovation et Technologie</h1>
                    <p>Utilisation des dernières technologies pour un suivi optimal</p>
                </div>
            </div>
        </div>
        <div class="carousel-arrows">
            <button class="carousel-arrow" onclick="moveCarousel(-1)">&#10094;</button>
            <button class="carousel-arrow" onclick="moveCarousel(1)">&#10095;</button>
        </div>
    </div>
    

    <section class="services" id="services">
        <div class="container">
            <h2 class="section-title">Nos Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <i class="fas fa-ship"></i>
                    <h3>Transport Maritime</h3>
                    <p>Services de transport maritime conteneurisé, conventionnel et vrac. Solutions adaptées à vos besoins spécifiques.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-truck"></i>
                    <h3>Logistique Intégrée</h3>
                    <p>Gestion complète de votre chaîne logistique, du transport à l'entreposage en passant par la distribution.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-clipboard-check"></i>
                    <h3>Douanes & Conformité</h3>
                    <p>Expertise en formalités douanières et conformité réglementaire pour faciliter vos échanges internationaux.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-clipboard-check"></i>
                    <h3>Douanes & Conformité</h3>
                    <p>Expertise en formalités douanières et conformité réglementaire pour faciliter vos échanges internationaux.</p>
                </div>
            </div>
        </div>
         <!-- Tracking Button -->
    <div class="track-button" onclick="openModal()">
        <i class="fas fa-search"></i>
        Tracker votre colis
    </div>

    </section>
    
    <section class="about" id="about">
        <div class="container">
            <h2 class="section-title">À Propos de Nous</h2>
            <div class="about-content">
                <div class="about-image" style="background-image: url('assets/images/image6.jpg')"></div>
                <div class="about-text">
                    <p>Depuis plus de 20 ans, Three Sisters Shipping s'est imposé comme un leader dans le secteur du transport maritime international. Notre engagement envers l'excellence et l'innovation nous permet de fournir des solutions logistiques optimales à nos clients.</p>
                    <br>
                    <p>Notre équipe d'experts dévoués travaille sans relâche pour assurer la livraison sûre et efficace de vos marchandises à travers le monde. Nous comprenons l'importance de la fiabilité et de la précision dans la chaîne d'approvisionnement moderne.</p>
                    <br>
                    <p>Nos valeurs fondamentales :</p>
                    <ul>
                        <li>Excellence opérationnelle</li>
                        <li>Innovation continue</li>
                        <li>Développement durable</li>
                        <li>Service client premium</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Ajoutez ce code HTML juste après la fermeture de la section "services" et avant la section "about" -->
<section class="partners">
    <div class="container">
        <h2 class="section-title">Nos Partenaires</h2>
        <p class="partners-subtitle">Nous travaillons main dans la main avec les marques les plus fiables du marché.</p>
        <div class="partners-carousel">
            <div class="partners-track">
                <div class="partner-item">
                    <img src="assets/images/logo/maersk.png" alt="MAERSK" />
                </div>
                <div class="partner-item">
                    <img src="assets/images/logo/fedex.png" alt="FedEx" />
                </div>
                <div class="partner-item">
                    <img src="assets/images/logo/usps.png" alt="USPS" />
                </div>
                <div class="partner-item">
                    <img src="assets/images/logo/ups.png" alt="UPS" />
                </div>
                <!-- Répétition des éléments pour un défilement infini -->
                <div class="partner-item">
                    <img src="assets/images/logo/dhl.png" alt="DHL" />
                </div>
                <div class="partner-item">
                    <img src="assets/images/logo/imperial.png" alt="FedEx" />
                </div>
                <div class="partner-item">
                    <img src="assets/images/logo/pil.png" alt="PIL" />
                </div>
                <div class="partner-item">
                    <img src="assets/images/logo/tnt.png" alt="TNT" />
                </div>
            </div>
        </div>
    </div>
</section>




<!-- Section Notre Impact -->
<section class="impact" id="impact">
    <div class="container">
        <h2 class="section-title">Notre Impact</h2>
        <p class="impact-subtitle">Chez Three Sisters Shipping, nous créons un impact positif dans l'industrie du transport maritime.</p>
        
        <div class="impact-grid">
            <div class="impact-card" data-count="85">
                <div class="impact-icon">
                    <i class="fas fa-globe-americas"></i>
                </div>
                <div class="impact-counter">0</div>
                <h3>Pays Desservis</h3>
                <p>Nous avons établi une présence mondiale avec un réseau logistique étendu.</p>
            </div>
            
            <div class="impact-card" data-count="250000">
                <div class="impact-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="impact-counter">0</div>
                <h3>Colis Livrés</h3>
                <p>Chaque année, nous assurons la livraison sécurisée de vos marchandises.</p>
            </div>
            
            <div class="impact-card" data-count="98">
                <div class="impact-icon">
                    <i class="fas fa-thumbs-up"></i>
                </div>
                <div class="impact-counter">0</div>
                <h3>% Satisfaction Client</h3>
                <p>La satisfaction de nos clients est notre priorité absolue.</p>
            </div>
            
            <div class="impact-card" data-count="38">
                <div class="impact-icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="impact-counter">0</div>
                <h3>% Réduction CO2</h3>
                <p>Notre engagement pour des opérations logistiques plus durables.</p>
            </div>
        </div>
        
        <div class="impact-achievements">
            <div class="achievement">
                <div class="achievement-icon">
                    <i class="fas fa-award"></i>
                </div>
                <div class="achievement-content">
                    <h3>Certifications Internationales</h3>
                    <p>Nos opérations sont certifiées ISO 9001, ISO 14001 et ISO 45001, garantissant notre engagement envers la qualité, l'environnement et la sécurité.</p>
                </div>
            </div>
            
            <div class="achievement">
                <div class="achievement-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <div class="achievement-content">
                    <h3>Initiative Écologique</h3>
                    <p>Notre programme "Green Logistics" vise à réduire notre empreinte carbone de 50% d'ici 2030.</p>
                </div>
            </div>
        </div>
    </div>
</section>



    <section class="contact" id="contact">
        <div class="container">
            <h2 class="section-title">Contactez-Nous</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>123 Rue Maritime, 75001 Paris, France</p>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <p>+33 1 23 45 67 89</p>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <p>contact@threesisters.com</p>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <p>Lun-Ven: 9h-18h</p>
                    </div>
                </div>
                <form class="contact-form">
                    <div class="form-group">
                        <label for="name">Nom</label>
                        <input type="text" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Sujet</label>
                        <input type="text" id="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" required></textarea>
                    </div>
                    <button type="submit">Envoyer</button>
                </form>
            </div>
        </div>
    </section>
     <!-- Tracking Modal -->
     <div class="modal" id="trackingModal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <form class="tracking-form" onsubmit="handleTracking(event)">
                <h2>Suivi de Colis</h2>
                <p>Entrez votre numéro de tracking pour suivre votre expédition</p>
                <input type="text" 
                       class="tracking-input" 
                       placeholder="Numéro de tracking"
                       required
                       pattern="[A-Za-z0-9]+"
                       title="Veuillez entrer un numéro de tracking valide">
                <button type="submit" class="tracking-submit">
                    <i class="fas fa-search"></i>
                    Suivre
                </button>
            </form>
        </div>
    </div>


@endsection