document.addEventListener('DOMContentLoaded', function() {
    // Précharger les images
    const heroSlides = document.querySelectorAll('.hero-slide');
    heroSlides.forEach(slide => {
        const bgImage = slide.style.backgroundImage.match(/url\(['"]?([^'"]+)['"]?\)/)[1];
        const img = new Image();
        img.src = bgImage;
    });

    // Ajouter la classe active au slide courant
    let currentSlide = 0;
    const totalSlides = heroSlides.length;

    function updateActiveSlide() {
        heroSlides.forEach(slide => slide.classList.remove('active'));
        heroSlides[currentSlide].classList.add('active');
        currentSlide = (currentSlide + 1) % totalSlides;
    }

    // Initialiser le premier slide
    updateActiveSlide();

    // Mettre à jour le slide actif toutes les 6 secondes
    setInterval(updateActiveSlide, 6000);

    // Animation des chiffres dans stats-grid
    const stats = document.querySelectorAll(".stat-number");

    const observerStats = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const finalValue = parseInt(target.getAttribute('data-final'));
                const duration = 2000; // Durée de l'animation en ms
                let startTime = null;

                function animateCounter(timestamp) {
                    if (!startTime) startTime = timestamp;
                    const progress = timestamp - startTime;
                    const progressRatio = Math.min(progress / duration, 1);
                    const currentValue = Math.floor(progressRatio * finalValue);

                    target.textContent = currentValue + (target.getAttribute('data-final').toString().includes('%') ? '%' : '+');

                    if (progress < duration) {
                        requestAnimationFrame(animateCounter);
                    } else {
                        target.textContent = finalValue + (target.getAttribute('data-final').toString().includes('%') ? '%' : '+');
                        observer.unobserve(target);
                    }
                }

                requestAnimationFrame(animateCounter);
            }
        });
    }, { threshold: 0.5 });

    stats.forEach(stat => observerStats.observe(stat));

    const menuToggle = document.getElementById('mobile-menu');
    const navbarMenu = document.querySelector('.navbar-menu');

    // Créer et ajouter l'overlay au body
    const overlay = document.createElement('div');
    overlay.className = 'menu-overlay';
    document.body.appendChild(overlay);

    // Fonction pour fermer le menu
    function closeMenu() {
        navbarMenu.classList.remove('active');
        overlay.classList.remove('active');
        menuToggle.classList.remove('active');
    }

    // Gérer le clic sur le bouton menu
    menuToggle.addEventListener('click', function() {
        navbarMenu.classList.toggle('active');
        overlay.classList.toggle('active');
        menuToggle.classList.toggle('active');
    });

    // Fermer le menu quand on clique sur l'overlay
    overlay.addEventListener('click', closeMenu);

    // Fermer le menu quand on clique sur un lien
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', closeMenu);
    });

    // Fermer le menu quand on redimensionne l'écran au-dessus de 768px
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            closeMenu();
        }
    });
});

// Add intersection observer for smooth reveal
const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = "1";
        entry.target.style.transform = "translateY(0)";
      }
    });
  },
  { threshold: 0.1 }
);

document.querySelectorAll(".gallery-item").forEach((item) => {
  observer.observe(item);

  // Add click handler for future lightbox implementation
  item.addEventListener("click", () => {
    item.classList.add("clicked");
    // Future lightbox implementation can go here
  });
});

// Add intersection observer for smooth reveal
const observerOptions = {
  threshold: 0.1,
};

const contactObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add("visible");
    }
  });
}, observerOptions);

document.querySelectorAll(".fade-in-up").forEach((element) => {
  contactObserver.observe(element);
});
