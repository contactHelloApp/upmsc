document.addEventListener('DOMContentLoaded', function() {
    // Déplacer le code du menu mobile au début pour s'assurer qu'il est initialisé en premier
    const menuToggle = document.getElementById('mobile-menu');
    const navbarMenu = document.querySelector('.navbar-menu');

    if (menuToggle && navbarMenu) {  // Vérifier si les éléments existent
        // Créer et ajouter l'overlay au body s'il n'existe pas déjà
        let overlay = document.querySelector('.menu-overlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'menu-overlay';
            document.body.appendChild(overlay);
        }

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
    }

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

    // Gestion de la lightbox
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.querySelector('.lightbox-caption');

    document.querySelectorAll('.gallery-item').forEach(item => {
        item.addEventListener('click', () => {
            const img = item.querySelector('img');
            const title = item.querySelector('.gallery-overlay h3')?.textContent || '';

            // Ajouter la classe loading
            lightboxImg.classList.add('loading');

            // Précharger l'image
            const fullImage = new Image();
            fullImage.src = img.src;

            fullImage.onload = () => {
                lightboxImg.src = fullImage.src;
                lightboxImg.classList.remove('loading');
                lightbox.classList.add('active');
                lightboxCaption.textContent = title;
                document.body.style.overflow = 'hidden';
            };
        });
    });

    // Fermer la lightbox en cliquant sur le bouton de fermeture
    document.querySelector('.lightbox-close').addEventListener('click', () => {
        lightbox.classList.remove('active');
        document.body.style.overflow = ''; // Réactive le défilement
    });

    // Fermer la lightbox en cliquant en dehors de l'image
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }
    });

    // Fermer la lightbox avec la touche Echap
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox.classList.contains('active')) {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }
    });

    // Remplacer le code existant de gestion de pagination par celui-ci
    function initGalleryPagination() {
        document.querySelectorAll('.gallery-pagination a').forEach(link => {
            link.addEventListener('click', async function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');

                try {
                    // Ajouter une classe pour l'animation de chargement
                    document.getElementById('gallery-content').classList.add('loading');

                    // Faire la requête AJAX
                    const response = await fetch(href);
                    const html = await response.text();

                    // Créer un DOM temporaire pour extraire le contenu
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    // Mettre à jour le contenu de la galerie
                    const newGalleryContent = doc.getElementById('gallery-content').innerHTML;
                    document.getElementById('gallery-content').innerHTML = newGalleryContent;

                    // Mettre à jour la pagination
                    const newPagination = doc.getElementById('gallery-pagination').innerHTML;
                    document.getElementById('gallery-pagination').innerHTML = newPagination;

                    // Mettre à jour l'URL sans recharger la page
                    window.history.pushState({}, '', href);

                    // Réinitialiser les événements de la lightbox
                    initLightbox();
                    // Réinitialiser les événements de pagination
                    initGalleryPagination();

                } catch (error) {
                    console.error('Erreur lors du chargement de la page:', error);
                } finally {
                    // Retirer la classe de chargement
                    document.getElementById('gallery-content').classList.remove('loading');
                }
            });
        });
    }

    // Fonction pour initialiser la lightbox
    function initLightbox() {
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        const lightboxCaption = document.querySelector('.lightbox-caption');

        document.querySelectorAll('.gallery-item').forEach(item => {
            item.addEventListener('click', () => {
                const img = item.querySelector('img');
                const title = item.querySelector('.gallery-overlay h3')?.textContent || '';

                lightboxImg.classList.add('loading');

                const fullImage = new Image();
                fullImage.src = img.src;

                fullImage.onload = () => {
                    lightboxImg.src = fullImage.src;
                    lightboxImg.classList.remove('loading');
                    lightbox.classList.add('active');
                    lightboxCaption.textContent = title;
                    document.body.style.overflow = 'hidden';
                };
            });
        });
    }

    initLightbox();
    initGalleryPagination();

    // Gestion de la modal galerie complète
    const galleryModal = document.getElementById('gallery-modal');
    const viewAllBtn = document.getElementById('view-all-gallery');
    const galleryModalClose = document.querySelector('.gallery-modal-close');

    if (viewAllBtn && galleryModal) {
        viewAllBtn.addEventListener('click', () => {
            galleryModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        galleryModalClose.addEventListener('click', () => {
            galleryModal.classList.remove('active');
            document.body.style.overflow = '';
        });

        // Fermer la modal en cliquant en dehors du contenu
        galleryModal.addEventListener('click', (e) => {
            if (e.target === galleryModal) {
                galleryModal.classList.remove('active');
                document.body.style.overflow = '';
            }
        });

        // Permettre l'ouverture de la lightbox depuis la modal
        document.querySelectorAll('.gallery-modal-item').forEach(item => {
            item.addEventListener('click', () => {
                const img = item.querySelector('img');
                const title = item.querySelector('.gallery-modal-overlay h3')?.textContent || '';

                lightboxImg.classList.add('loading');

                const fullImage = new Image();
                fullImage.src = img.src;

                fullImage.onload = () => {
                    lightboxImg.src = fullImage.src;
                    lightboxImg.classList.remove('loading');
                    lightbox.classList.add('active');
                    lightboxCaption.textContent = title;
                };
            });
        });
    }
});
