<html><head><base href="https://upmsc.edu.ml/">
<title>Université Privée Mary Saint Claire - UPMSC Bamako</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
:root {
  --primary: #2c3e50;
  --secondary: #ecf0f1;
  --accent: #e74c3c;
  --text: #2c3e50;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  line-height: 1.8;
  color: var(--text);
  overflow-x: hidden;
}

.navbar {
  background: rgba(44, 62, 80, 0.95);
  padding: 1.2rem;
  position: fixed;
  width: 100%;
  top: 0;
  z-index: 100;
  box-shadow: 0 2px 15px rgba(0,0,0,0.1);
  backdrop-filter: blur(10px);
}

.navbar ul {
  display: flex;
  justify-content: center;
  list-style: none;
  gap: 2rem;
}

.navbar a {
  color: white;
  text-decoration: none;
  font-weight: 500;
  font-size: 1.1rem;
  transition: all 0.3s ease;
  padding: 0.5rem 1rem;
  border-radius: 25px;
}

.navbar a:hover {
  background: var(--accent);
  transform: translateY(-2px);
}

.hero {
  height: 100vh;
  background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
              url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f');
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: white;
  padding-top: 80px;
}

.hero h1 {
  font-size: 5rem;
  margin-bottom: 2rem;
  animation: slideUp 1.5s ease;
  text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.hero p {
  font-size: 1.5rem;
  margin-bottom: 2rem;
  animation: slideUp 1.5s ease 0.5s backwards;
}

.section {
  padding: 8rem 4rem;
  position: relative;
  background: white;
}

.section h2 {
  font-size: 2.5rem;
  margin-bottom: 3rem;
  text-align: center;
  position: relative;
}

.section h2::after {
  content: '';
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  width: 100px;
  height: 4px;
  background: var(--accent);
  border-radius: 2px;
}

.programs {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 3rem;
  padding: 2rem;
}

.program-card {
  background: white;
  padding: 3rem 2rem;
  border-radius: 15px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}

.program-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 5px;
  background: var(--accent);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.4s ease;
}

.program-card:hover {
  transform: translateY(-10px);
}

.program-card:hover::before {
  transform: scaleX(1);
}

.program-card h3 {
  font-size: 1.8rem;
  margin-bottom: 1.5rem;
  color: var(--primary);
}

.btn {
  display: inline-block;
  padding: 1rem 2.5rem;
  background: var(--accent);
  color: white;
  text-decoration: none;
  border-radius: 50px;
  transition: all 0.3s ease;
  font-weight: 600;
  border: none;
  cursor: pointer;
  box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
}

.btn:hover {
  background: #c0392b;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
}

.contact-form {
  max-width: 800px;
  margin: 0 auto;
  padding: 3rem;
  background: white;
  border-radius: 20px;
  box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

.contact-form input,
.contact-form textarea {
  width: 100%;
  padding: 1rem;
  margin-bottom: 1.5rem;
  border: 2px solid #eee;
  border-radius: 8px;
  transition: all 0.3s ease;
  font-size: 1rem;
}

.contact-form input:focus,
.contact-form textarea:focus {
  border-color: var(--accent);
  outline: none;
  box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
}

footer {
  background: var(--primary);
  color: white;
  padding: 4rem 2rem;
  text-align: center;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(50px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
  padding: 1rem;
}

.gallery-item {
  height: 300px;
  border-radius: 15px;
  background-size: cover;
  background-position: center;
  position: relative;
  overflow: hidden;
  cursor: pointer;
  transition: transform 0.3s ease;
}

.gallery-item:hover {
  transform: scale(1.05);
}

.gallery-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 1rem;
  background: linear-gradient(transparent, rgba(0,0,0,0.8));
  color: white;
  font-weight: 500;
  opacity: 0;
  transform: translateY(20px);
  transition: all 0.3s ease;
}

.gallery-item:hover .gallery-overlay {
  opacity: 1;
  transform: translateY(0);
}

.inscription-steps {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 2rem;
  margin-bottom: 4rem;
}

.step-card {
  background: white;
  padding: 2rem;
  border-radius: 15px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  text-align: center;
  position: relative;
}

.step-number {
  width: 40px;
  height: 40px;
  background: var(--accent);
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  margin: 0 auto 1rem;
}

.documents-requis {
  max-width: 800px;
  margin: 0 auto;
  padding: 2rem;
  background: white;
  border-radius: 15px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.documents-requis ul {
  list-style: none;
  padding: 1rem;
}

.documents-requis li {
  padding: 0.5rem 0;
  padding-left: 1.5rem;
  position: relative;
}

.documents-requis li::before {
  content: "•";
  color: var(--accent);
  position: absolute;
  left: 0;
}

@media (max-width: 768px) {
  .navbar ul {
    flex-direction: column;
    align-items: center;
    gap: 1rem;
  }
  
  .hero h1 {
    font-size: 3rem;
  }
  
  .section {
    padding: 4rem 2rem;
  }
}

/* Video section styles */
.video-section {
  padding: 8rem 2rem;
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  position: relative;
  overflow: hidden;
}

.video-container {
  max-width: 1200px;
  margin: 0 auto;
  position: relative;
  border-radius: 20px;
  box-shadow: 0 20px 50px rgba(0,0,0,0.15);
  overflow: hidden;
  background: #000;
}

.video-container::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 5px;
  background: linear-gradient(90deg, var(--accent), #f39c12);
  z-index: 1;
}

.video-container iframe {
  width: 100%;
  aspect-ratio: 16/9;
  border: none;
}

.video-section h2 {
  text-align: center;
  margin-bottom: 3rem;
  font-size: 2.5rem;
  color: var(--primary);
  position: relative;
}

.video-section h2::after {
  content: '';
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  width: 100px;
  height: 4px;
  background: var(--accent);
  border-radius: 2px;
}

.video-description {
  max-width: 800px;
  margin: 3rem auto 0;
  text-align: center;
  color: #666;
  line-height: 1.8;
  font-size: 1.1rem;
}

.certification-fede {
  margin-top: 6rem;
  padding: 4rem;
  background: white;
  border-radius: 25px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

.certification-fede h3 {
  font-size: 2.2rem;
  color: var(--primary);
  text-align: center;
  margin-bottom: 2rem;
}

.certification-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 4rem;
  align-items: center;
}

.certification-text {
  font-size: 1.1rem;
  line-height: 1.8;
  color: #555;
}

.certification-text p {
  margin-bottom: 1.5rem;
}

.certification-images {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 2rem;
}

.certification-image {
  width: 100%;
  aspect-ratio: 1;
  object-fit: contain;
  border-radius: 15px;
  transition: transform 0.3s ease;
}

.certification-image:hover {
  transform: scale(1.05);
}

@media (max-width: 768px) {
  .certification-content {
    grid-template-columns: 1fr;
    gap: 2rem;
  }
  
  .certification-images {
    order: -1;
  }
}
</style>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
</head>
<body>

<nav class="navbar">
  <ul>
    <li><a href="#accueil">Accueil</a></li>
    <li><a href="#presentation">Présentation</a></li>
    <li><a href="#programmes">Programmes</a></li>
    <li><a href="#acces-etudiant">Accès Étudiant</a></li>
    <li><a href="#contact">Contact</a></li>
    <li><a href="#gallery">Galerie</a></li>
    <li><a href="#inscription">S'inscrire</a></li>
  </ul>
</nav>

<section class="hero" id="accueil">
  <div>
    <h1>UPMSC Bamako</h1>
    <p>L'excellence académique au cœur du Mali</p>
    <a href="#programmes" class="btn">Découvrir nos programmes</a>
  </div>
</section>

<section class="section" id="presentation">
  <style>
    .mission-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 3rem;
      margin-top: 4rem;
    }
    
    .mission-card {
      background: white;
      border-radius: 20px;
      padding: 3rem;
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
    }
    
    .mission-card:hover {
      transform: translateY(-10px);
    }
    
    .mission-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: var(--accent);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.4s ease;
    }
    
    .mission-card:hover::before {
      transform: scaleX(1);
    }
    
    .mission-icon {
      width: 80px;
      margin-bottom: 2rem;
    }
    
    .mission-card h3 {
      font-size: 1.8rem;
      margin-bottom: 1.5rem;
      color: var(--primary);
    }
    
    .mission-img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 15px;
      margin: 3rem 0;
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 2rem;
      margin-top: 4rem;
      text-align: center;
    }
    
    .stat-item {
      padding: 2rem;
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    
    .stat-number {
      font-size: 3rem;
      font-weight: bold;
      color: var(--accent);
      margin-bottom: 1rem;
    }
  </style>

  <h2>Notre Mission</h2>
  
  <p>L'UPMSC s'engage à former les leaders de demain en offrant une éducation de qualité internationale au Mali. Certifiée par la FEDE, notre institution propose des formations reconnues dans les domaines de la gestion, du droit et de l'ingénierie.</p>

  <div class="mission-grid">
  <style>
    .mission-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 3.5rem;
      margin: 4rem auto;
      padding: 1rem;
      max-width: 1400px;
    }
    
    .mission-card {
      background: white;
      padding: 2.5rem 2rem; /* Reduced padding */
      border-radius: 25px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.08);
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      border: 1px solid rgba(231, 76, 60, 0.1);
      min-height: 320px; /* Added min-height for consistency */
    }
    
    .mission-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--accent), #f39c12);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .mission-card:hover {
      transform: translateY(-15px);
      box-shadow: 0 30px 60px rgba(231, 76, 60, 0.15);
      border-color: transparent;
    }
    
    .mission-card:hover::before {
      transform: scaleX(1);
    }
    
    .mission-icon {
      width: 60px; /* Reduced icon size */
      height: 60px;
      margin-bottom: 1.5rem; /* Reduced margin */
      filter: drop-shadow(0 4px 6px rgba(231, 76, 60, 0.2));
      transition: all 0.4s ease;
    }
    
    .mission-card:hover .mission-icon {
      transform: scale(1.1) rotate(5deg);
      filter: drop-shadow(0 6px 8px rgba(231, 76, 60, 0.3));
    }
    
    .mission-card h3 {
      font-size: 1.8rem; /* Slightly reduced font size */
      margin-bottom: 1.2rem; /* Reduced margin */
      color: var(--primary);
      position: relative;
      padding-bottom: 0.8rem;
    }
    
    .mission-card p {
      font-size: 1rem; /* Slightly reduced font size */
      line-height: 1.6;
      color: #666;
      margin-bottom: 1.5rem;
    }
  </style>
  <div class="mission-card">
    <svg class="mission-icon" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2">
      <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
      <path d="M22 4L12 14.01l-3-3"></path>
    </svg>
    <h3>Excellence Académique</h3>
    <p>Nos programmes sont conçus selon les plus hauts standards internationaux, garantissant une formation complète et actualisée. Nos partenariats avec des universités internationales enrichissent l'expérience d'apprentissage.</p>
  </div>
  
  <div class="mission-card">
    <svg class="mission-icon" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2">
      <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
    </svg>
    <h3>Innovation</h3>
    <p>Nous intégrons les dernières technologies et méthodologies pédagogiques pour préparer nos étudiants aux défis du monde moderne. Nos laboratoires et équipements sont à la pointe de la technologie.</p>
  </div>
  
  <div class="mission-card">
    <svg class="mission-icon" viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2">
      <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
      <circle cx="9" cy="7" r="4"></circle>
      <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
      <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
    </svg>
    <h3>Accompagnement Personnel</h3>
    <p>Chaque étudiant bénéficie d'un suivi personnalisé et d'un mentorat adapté à ses objectifs. Notre équipe pédagogique est disponible et engagée dans la réussite de chacun.</p>
  </div>
</div>

  <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655" alt="Campus UPMSC" class="mission-img">

  <div class="stats-grid">
    <div class="stat-item">
      <div class="stat-number">1500+</div>
      <p>Étudiants</p>
    </div>
    
    <div class="stat-item">
      <div class="stat-number">95%</div>
      <p>Taux d'insertion</p>
    </div>
    
    <div class="stat-item">
      <div class="stat-number">50+</div>
      <p>Partenaires internationaux</p>
    </div>
    
    <div class="stat-item">
      <div class="stat-number">25</div>
      <p>Programmes de formation</p>
    </div>
  </div>

  <script>
    // Animation for stats
    const stats = document.querySelectorAll('.stat-number');
    
    const observerStats = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const target = entry.target;
          const finalValue = parseInt(target.textContent);
          let currentValue = 0;
          const duration = 2000;
          const increment = finalValue / (duration / 16);
          
          const updateCounter = () => {
            currentValue += increment;
            if (currentValue < finalValue) {
              target.textContent = Math.round(currentValue) + (target.textContent.includes('%') ? '%' : '+');
              requestAnimationFrame(updateCounter);
            } else {
              target.textContent = finalValue + (target.textContent.includes('%') ? '%' : '+');
            }
          };
          
          requestAnimationFrame(updateCounter);
          observerStats.unobserve(target);
        }
      });
    });
    
    stats.forEach(stat => observerStats.observe(stat));
  </script>
  
  <div class="certification-fede" style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); margin-top: 6rem; padding: 5rem; border-radius: 30px; box-shadow: 0 30px 60px rgba(0,0,0,0.1); position: relative; overflow: hidden;">
  <style>
    .certification-fede {
      position: relative;
    }
    
    .certification-fede::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 6px;
      background: linear-gradient(90deg, var(--accent), #f39c12);
    }

    .certification-fede h3 {
      font-size: 2.5rem;
      color: var(--primary);
      text-align: center;
      margin-bottom: 3rem;
      position: relative;
    }

    .certification-fede h3::after {
      content: '';
      position: absolute;
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: var(--accent);
      border-radius: 2px;
    }

    .certification-content {
      display: grid;
      grid-template-columns: 1.2fr 1fr;
      gap: 5rem;
      align-items: center;
      background: white;
      padding: 3rem;
      border-radius: 20px;
      box-shadow: 0 15px 30px rgba(0,0,0,0.05);
    }

    .certification-text p {
      font-size: 1.15rem;
      line-height: 1.8;
      color: #555;
      margin-bottom: 2rem;
    }

    .certification-text ul {
      background: #f8f9fa;
      padding: 2rem;
      border-radius: 15px;
      border-left: 4px solid var(--accent);
    }

    .certification-text li {
      margin: 1rem 0;
      padding-left: 2rem;
      position: relative;
      font-size: 1.1rem;
      color: #444;
    }

    .certification-text li:before {
      content: '✓';
      position: absolute;
      left: 0;
      color: var(--accent);
      font-weight: bold;
    }

    .certification-images {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 2.5rem;
      padding: 1rem;
    }

    .certification-image {
      width: 100%;
      aspect-ratio: 1;
      object-fit: contain;
      border-radius: 15px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      padding: 1rem;
      background: white;
      box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }

    .certification-image:hover {
      transform: translateY(-10px) rotate(2deg);
      box-shadow: 0 20px 30px rgba(0,0,0,0.1);
    }

    @media (max-width: 768px) {
      .certification-content {
        grid-template-columns: 1fr;
        gap: 3rem;
        padding: 1.5rem;
      }
      
      .certification-fede {
        padding: 3rem 1.5rem;
      }
      
      .certification-text p {
        font-size: 1.1rem;
      }
      
      .certification-images {
        order: -1;
      }
    }
  </style>

  <h3>Certification FEDE</h3>
  <div class="certification-content">
    <div class="certification-text">
      <p>L'Université Privée Mary Saint-Claire est fière d'être certifiée par la FEDE (Fédération Européenne Des Écoles). Cette certification prestigieuse garantit l'excellence de nos programmes et leur reconnaissance internationale.</p>
      <p>La FEDE, avec plus de 500 établissements membres dans 40 pays, assure que nos formations répondent aux plus hauts standards européens d'enseignement supérieur. Cette certification permet à nos étudiants de bénéficier :</p>
      <ul>
        <li>D'une reconnaissance internationale de leur diplôme</li>
        <li>D'opportunités de mobilité internationale</li>
        <li>D'un réseau professionnel étendu</li>
        <li>De standards d'enseignement européens</li>
      </ul>
    </div>
    <div class="certification-images">
      <img src="https://www.fede.education/wp-content/uploads/2021/02/Logo-FEDE.png" alt="Logo FEDE" class="certification-image">
      <img src="https://www.fede.education/wp-content/uploads/2021/02/FEDE-Certification.png" alt="Certification FEDE" class="certification-image">
      <img src="https://www.fede.education/wp-content/uploads/2021/02/FEDE-Network.png" alt="Réseau FEDE" class="certification-image">
      <img src="https://www.fede.education/wp-content/uploads/2021/02/FEDE-Quality.png" alt="Qualité FEDE" class="certification-image">
    </div>
  </div>
</div>
</section>

<section class="video-section">
  <h2>Découvrez l'UPMSC</h2>
  <div class="video-container">
    <iframe src="https://www.youtube.com/embed/YOUR_VIDEO_ID" title="Présentation UPMSC" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen=""></iframe>
  </div>
  <div class="video-description">
    <p>Plongez dans l'univers de l'UPMSC à travers cette vidéo de présentation. Découvrez nos installations modernes, rencontrez nos enseignants passionnés et explorez la vie étudiante dynamique qui vous attend sur notre campus.</p>
  </div>
</section>

<section class="section" id="programmes">
  <h2>Nos Programmes</h2>
  <style>
    .program-card {
      min-height: 400px;
      padding: 2rem;
      color: white;
      background-size: cover;
      background-position: center;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      text-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }
    
    .program-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0.2));
      border-radius: 15px;
      z-index: 1;
    }
    
    .program-card > * {
      position: relative;
      z-index: 2;
    }
    
    .program-card h3 {
      color: white;
      margin-bottom: 1rem;
    }
    
    .program-card p {
      margin-bottom: 1.5rem;
    }
    
    .program-card .description {
      font-size: 0.95rem;
      line-height: 1.6;
      margin-bottom: 2rem;
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.4s ease;
    }
    
    .program-card:hover .description {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
  <div class="programs">
    <!-- Licences -->
    <div class="program-card" style="background-image: url('https://images.unsplash.com/photo-1454165804606-c8848c66ca85')">
      <h3>Licence en Gestion</h3>
      <p>Management, RH, Marketing, Banque, Hôtellerie</p>
      <p class="description">Formez-vous aux fondamentaux de la gestion d'entreprise avec notre programme complet. Développez vos compétences en management, marketing, finance et ressources humaines. Nos cours allient théorie et pratique pour vous préparer aux défis du monde professionnel.</p>
      <a href="programmes/gestion" class="btn">En savoir plus</a>
    </div>
    
    <div class="program-card" style="background-image: url('https://images.unsplash.com/photo-1589829085413-56de8ae18c73')">
      <h3>Licence en Droit</h3>
      <p>Droit privé, Droit public, Droit des affaires</p>
      <p class="description">Maîtrisez les bases juridiques essentielles et développez votre esprit d'analyse. Notre programme couvre tous les aspects du droit moderne, avec des études de cas pratiques et des interventions de professionnels reconnus du secteur juridique.</p>
      <a href="programmes/droit" class="btn">En savoir plus</a>
    </div>
    
    <div class="program-card" style="background-image: url('https://images.unsplash.com/photo-1581092921461-eab62e97a780')">
      <h3>Licence en Ingénierie</h3>
      <p>Génie civil, Informatique, Télécommunications</p>
      <p class="description">Plongez dans le monde passionnant de l'ingénierie avec notre formation polyvalente. Des laboratoires modernes et des projets pratiques vous permettront d'acquérir une expertise technique solide dans votre domaine de spécialisation.</p>
      <a href="programmes/ingenierie" class="btn">En savoir plus</a>
    </div>

    <div style="grid-column: 1/-1; margin: 2rem 0;">
      <h2 style="color: var(--accent);">Masters</h2>
    </div>
    
    <div class="program-card" style="background-image: url('https://images.unsplash.com/photo-1554224155-8d04cb21cd6c')">
      <h3>Master Audit et Contrôle</h3>
      <p>Audit financier, Contrôle de gestion, Risk management</p>
      <p class="description">Perfectionnez vos compétences en audit et contrôle de gestion. Cette formation avancée vous prépare aux postes à responsabilité dans les cabinets d'audit, les institutions financières et les grandes entreprises.</p>
      <a href="programmes/master-audit" class="btn">En savoir plus</a>
    </div>

    <div class="program-card" style="background-image: url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85')">
      <h3>Master Droit des Affaires</h3>
      <p>Droit des affaires, Fiscalité internationale, Contentieux</p>
      <p class="description">Spécialisez-vous dans le droit des affaires international. Ce programme vous forme aux aspects juridiques complexes des transactions commerciales, de la fiscalité internationale et du contentieux des affaires.</p>
      <a href="programmes/master-droit-affaires" class="btn">En savoir plus</a>
    </div>
  </div>
</section>

<section class="section" id="gallery">
  <style>
    #gallery {
      background: #f8f9fa;
      overflow: hidden;
    }
    
    .gallery-grid {
      opacity: 0;
      animation: fadeInUp 1s ease forwards;
    }
    
    .gallery-item {
      position: relative;
      height: 350px;
      border-radius: 20px;
      overflow: hidden;
      transform: scale(0.98);
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .gallery-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(to bottom, 
        rgba(0,0,0,0.1),
        rgba(0,0,0,0.7));
      opacity: 0;
      transition: opacity 0.5s ease;
    }
    
    .gallery-item:hover {
      transform: scale(1.02);
      box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    }
    
    .gallery-item:hover::before {
      opacity: 1;
    }
    
    .gallery-overlay {
      position: absolute;
      bottom: -50px;
      left: 0;
      right: 0;
      padding: 2rem;
      color: white;
      font-size: 1.2rem;
      font-weight: 600;
      opacity: 0;
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      text-align: center;
      background: linear-gradient(transparent, rgba(0,0,0,0.8));
    }
    
    .gallery-item:hover .gallery-overlay {
      bottom: 0;
      opacity: 1;
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .gallery-item::after {
      content: '';
      position: absolute;
      top: 20px;
      right: 20px;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(255,255,255,0.9);
      opacity: 0;
      transform: scale(0);
      transition: all 0.4s ease;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232c3e50'%3E%3Cpath d='M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z'/%3E%3C/svg%3E");
      background-size: 50%;
      background-position: center;
      background-repeat: no-repeat;
    }
    
    .gallery-item:hover::after {
      opacity: 1;
      transform: scale(1);
    }
  </style>
  <h2>Galerie Photos</h2>
  <div class="gallery-grid">
    <div class="gallery-item" style="background-image: url('https://images.unsplash.com/photo-1562774053-701939374585')">
      <div class="gallery-overlay">Campus UPMSC</div>
    </div>
    <div class="gallery-item" style="background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1')">
      <div class="gallery-overlay">Bibliothèque</div>
    </div>
    <div class="gallery-item" style="background-image: url('https://images.unsplash.com/photo-1606761568499-6d2451b23c66')">
      <div class="gallery-overlay">Laboratoire</div>
    </div>
    <div class="gallery-item" style="background-image: url('https://images.unsplash.com/photo-1517486808906-e08756dedf3f')">
      <div class="gallery-overlay">Salle de cours</div>
    </div>
    <div class="gallery-item" style="background-image: url('https://images.unsplash.com/photo-1519389950473-47ba0277781c')">
      <div class="gallery-overlay">Centre informatique</div>
    </div>
    <div class="gallery-item" style="background-image: url('https://images.unsplash.com/photo-1557425955-df376b5903c8')">
      <div class="gallery-overlay">Centre informatique</div>
    </div>
  </div>
</div></section>

<script>
  // Add animation for certification images
  document.querySelectorAll('.certification-image').forEach(img => {
    img.addEventListener('load', () => {
      img.style.opacity = '1';
    });
    img.style.opacity = '0';
    img.style.transition = 'opacity 0.5s ease';
  });
</script>

<section class="section" id="inscription">
  <h2>Inscription</h2>
  
  <div class="inscription-steps">
    <div class="step-card">
      <div class="step-number">1</div>
      <h3>Pré-inscription en ligne</h3>
      <p>Remplissez le formulaire de pré-inscription disponible sur notre plateforme.</p>
    </div>

    <div class="step-card">  
      <div class="step-number">2</div>
      <h3>Soumission du dossier</h3>
      <p>Envoyez-nous les documents requis pour l'inscription.</p>
    </div>

    <div class="step-card">
      <div class="step-number">3</div>
      <h3>Entretien</h3>
      <p>Participez à un entretien avec nos responsables pédagogiques.</p>
    </div>

    <div class="step-card">
      <div class="step-number">4</div>
      <h3>Confirmation</h3>
      <p>Recevez votre lettre d'admission et finalisez votre inscription.</p>
    </div>
  </div>

  <div class="documents-requis">
    <h3>Documents Requis</h3>
    <ul>
      <li>Copie légalisée du diplôme</li>
      <li>Relevés de notes des trois dernières années</li>
      <li>Copie de la carte d'identité</li>
      <li>4 photos d'identité</li>
      <li>Certificat de nationalité</li>
      <li>Extrait d'acte de naissance</li>
      <li>Curriculum vitae</li>
    </ul>
  </div>
</section>

<section class="section" id="contact">
  <h2>Contact</h2>
  <div class="contact-form">
    <form>
      <input type="text" placeholder="Nom complet" required>
      <input type="email" placeholder="Email" required>
      <input type="tel" placeholder="Téléphone" required>
      <textarea placeholder="Message" rows="5" required></textarea>
      <button type="submit" class="btn">Envoyer</button>
    </form>
  </div>
</section>

<script>
  // Form submission handler
  document.querySelector('.contact-form form').addEventListener('submit', (e) => {
    e.preventDefault();
    // Add form submission logic here
    alert('Votre message a été envoyé avec succès!');
  });
</script>

<footer>
  <p> 2024 Université Privée Mary Saint-Claire - UPMSC Bamako. Tous droits réservés.</p>
</footer>
</body></html>