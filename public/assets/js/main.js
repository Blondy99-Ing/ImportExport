document.addEventListener('DOMContentLoaded', function() {
    // Carousel functionality
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-item');
    
    function moveCarousel(direction) {
      currentSlide = (currentSlide + direction + slides.length) % slides.length;
      document.querySelector('.carousel-inner').style.transform = `translateX(-${currentSlide * 100}%)`;
    }
    
    // Expose la fonction pour les boutons onclick
    window.moveCarousel = moveCarousel;
    
    // Auto-advance carousel
    setInterval(() => moveCarousel(1), 5000);
    
    // Modal functionality
    const modal = document.getElementById('trackingModal');
    
    function openModal() {
      modal.style.display = 'flex';
    }
    
    function closeModal() {
      modal.style.display = 'none';
    }
    
    // Exposer les fonctions modal au niveau global
    window.openModal = openModal;
    window.closeModal = closeModal;
    
    // Close modal when clicking outside
    window.onclick = function(event) {
      if (event.target === modal) {
        closeModal();
      }
    }
    
    // Handle tracking form submission
    window.handleTracking = function(event) {
      event.preventDefault();
      const trackingNumber = event.target.querySelector('input').value;
      console.log('Numéro de tracking:', trackingNumber);
      alert('Fonctionnalité de tracking à implémenter. Numéro reçu : ' + trackingNumber);
      closeModal();
    }
    
    // Mobile menu and language dropdown functionality
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');
    const langBtn = document.querySelector('.language-btn');
    const langDropdown = document.querySelector('.language-dropdown');
    const currentLangSpan = document.querySelector('.current-lang');
    
    // Toggle mobile menu
    mobileMenuBtn.addEventListener('click', function() {
      navLinks.classList.toggle('show');
    });
    
    // Hide mobile menu when clicking a nav link
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', function() {
        navLinks.classList.remove('show');
      });
    });
    
    // Toggle language menu
    langBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      langDropdown.classList.toggle('show');
    });
    
    // Close language menu when clicking outside
    document.addEventListener('click', function(e) {
      if (!langBtn.contains(e.target)) {
        langDropdown.classList.remove('show');
      }
    });
    
    // Language selection
    document.querySelectorAll('.language-option').forEach(option => {
      option.addEventListener('click', function(e) {
        e.preventDefault();
        const lang = this.getAttribute('data-lang');
        currentLangSpan.textContent = lang.toUpperCase();
        langDropdown.classList.remove('show');
        // Ici, ajouter la logique de changement de langue si nécessaire
      });
    });
  });



// section nos partenaires , c'est pour le defilement d'images
  // Ajoutez ceci dans votre addEventListener('DOMContentLoaded') existant
const track = document.querySelector('.partners-track');
const items = track.querySelectorAll('.partner-item');

// Clone les éléments pour un défilement infini si nécessaire
items.forEach(item => {
const clone = item.cloneNode(true);
track.appendChild(clone);
});






// Animation des compteurs dans la section Impact
function animateCounters() {
const counterElements = document.querySelectorAll('.impact-counter');

counterElements.forEach(counter => {
  const target = parseInt(counter.parentNode.getAttribute('data-count'));
  const duration = 2000; // durée de l'animation en ms
  const step = target / duration * 20; // 20ms par étape
  let current = 0;
  
  const updateCounter = () => {
      if (current < target) {
          current += step;
          if (current > target) current = target;
          
          // Formater le nombre selon sa taille
          if (target >= 10000) {
              counter.textContent = Math.floor(current).toLocaleString();
          } else if (target >= 100) {
              counter.textContent = Math.floor(current);
          } else {
              counter.textContent = Math.floor(current);
          }
          
          if (current < target) {
              requestAnimationFrame(updateCounter);
          }
      }
  };
  
  updateCounter();
});
}

// Observer pour déclencher l'animation lorsque la section est visible
const observer = new IntersectionObserver((entries) => {
entries.forEach(entry => {
  if (entry.isIntersecting) {
      animateCounters();
      observer.unobserve(entry.target);
  }
});
}, { threshold: 0.3 });

// Observer la section d'impact
document.addEventListener('DOMContentLoaded', function() {
const impactSection = document.querySelector('.impact');
if (impactSection) {
  observer.observe(impactSection);
}
});