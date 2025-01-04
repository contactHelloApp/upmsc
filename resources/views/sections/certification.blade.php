<section class="section" id="certification">
  <style>
    .certification-section {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      padding: 6rem 2rem;
      position: relative;
      overflow: hidden;
    }

    .certification-section::before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 40%;
      height: 100%;
      background: url('https://www.fede.education/wp-content/uploads/2022/02/campus-fede.jpg');
      background-size: cover;
      background-position: center;
      opacity: 0.1;
      z-index: 0;
    }

    .certification-container {
      max-width: 1400px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    .certification-header {
      text-align: center;
      margin-bottom: 5rem;
    }

    .certification-header h2 {
      font-size: 3rem;
      color: var(--primary);
      margin-bottom: 1.5rem;
      font-weight: 700;
    }

    .certification-header p {
      font-size: 1.2rem;
      color: #666;
      max-width: 800px;
      margin: 0 auto;
      line-height: 1.8;
    }

    .certification-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4rem;
      align-items: start;
    }

    .certification-content {
      padding-right: 2rem;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .certification-features {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 2rem;
      margin-top: 0;
      height: 100%;
    }

    .feature-card {
      background: white;
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      border: 1px solid rgba(231, 76, 60, 0.1);
    }

    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(231, 76, 60, 0.15);
    }

    .feature-icon {
      width: 50px;
      height: 50px;
      margin-bottom: 1rem;
      color: var(--accent);
    }

    .feature-card h4 {
      font-size: 1.2rem;
      color: var(--primary);
      margin-bottom: 1rem;
    }

    .feature-card p {
      font-size: 0.95rem;
      color: #666;
      line-height: 1.6;
    }

    .certification-logos {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 2rem;
      padding: 2rem;
      background: white;
      border-radius: 30px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .logo-container {
      padding: 2rem;
      text-align: center;
      transition: all 0.3s ease;
    }

    .logo-container:hover {
      transform: scale(1.05);
    }

    .logo-container img {
      max-width: 100%;
      height: auto;
      filter: grayscale(0);
      transition: all 0.3s ease;
    }

    .stats-container {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2rem;
      margin-top: 4rem;
      text-align: center;
    }

    .stat-item {
      background: white;
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--accent);
      margin-bottom: 0.5rem;
    }

    .stat-label {
      font-size: 1rem;
      color: #666;
    }

    .certification-right {
      position: relative;
      display: flex;
      flex-direction: column;
      gap: 2rem;
      padding-top: 0.5rem;
      height: 100%;
    }

    .fede-logo-main {
      background: white;
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
      text-align: center;
      position: relative;
      overflow: hidden;
      transition: all 0.3s ease;
      flex: 0.8;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 200px;
      max-height: 250px;
    }

    .fede-logo-main::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--accent), #f39c12);
    }

    .fede-logo-main:hover {
      transform: translateY(-10px);
      box-shadow: 0 30px 60px rgba(0,0,0,0.15);
    }

    .fede-logo-main img {
      max-width: 70%;
      height: auto;
      margin: 0 auto;
      object-fit: contain;
    }

    .teacher-image-container {
      flex: 1.2;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
      position: relative;
    }

    .teacher-image-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transform: scale(1.05);
      transition: transform 0.5s ease;
    }

    .teacher-image-container:hover img {
      transform: scale(1.1);
    }

    .teacher-image-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      padding: 2rem;
      background: linear-gradient(transparent, rgba(0,0,0,0.8));
      color: white;
      text-align: center;
    }

    .teacher-image-overlay h4 {
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
    }

    .teacher-image-overlay p {
      font-size: 1rem;
      opacity: 0.9;
    }

    @media (max-width: 992px) {
      .certification-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
      }

      .certification-content {
        padding-right: 0;
      }

      .certification-features {
        grid-template-columns: 1fr;
      }

      .certification-right {
        padding-top: 0;
        height: auto;
      }

      .fede-logo-main {
        height: 200px;
        min-height: auto;
        max-height: none;
      }

      .teacher-image-container {
        height: 300px;
      }
    }

    @media (max-width: 768px) {
      .certification-section {
        padding: 4rem 1rem;
      }

      .certification-header h2 {
        font-size: 2rem;
      }

      .certification-header p {
        font-size: 1rem;
      }

      .stats-container {
        grid-template-columns: 1fr;
        gap: 1rem;
      }

      .feature-card {
        padding: 1.5rem;
      }

      .feature-card h4 {
        font-size: 1.1rem;
      }

      .feature-card p {
        font-size: 0.9rem;
      }

      .teacher-image-overlay h4 {
        font-size: 1.2rem;
      }

      .teacher-image-overlay p {
        font-size: 0.9rem;
      }
    }

    @media (max-width: 480px) {
      .certification-header h2 {
        font-size: 1.8rem;
      }

      .stat-number {
        font-size: 2rem;
      }

      .stat-label {
        font-size: 0.9rem;
      }
    }
  </style>

  <div class="certification-section">
    <div class="certification-container">
      <div class="certification-header">
        <h2>Excellence Académique Certifiée FEDE</h2>
        <p>Rejoignez un réseau international d'excellence avec notre certification FEDE,
           garantissant des formations de haute qualité reconnues dans le monde entier.</p>
      </div>

      <div class="certification-grid">
        <div class="certification-content">
          <div class="certification-features">
            <div class="feature-card">
              <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <path d="M22 4L12 14.01l-3-3"></path>
              </svg>
              <h4>Reconnaissance Internationale</h4>
              <p>Diplômes reconnus dans plus de 40 pays, ouvrant les portes à une carrière internationale.</p>
            </div>

            <div class="feature-card">
              <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                <polyline points="7.5 4.21 12 6.81 16.5 4.21"></polyline>
                <polyline points="7.5 19.79 7.5 14.6 3 12"></polyline>
                <polyline points="21 12 16.5 14.6 16.5 19.79"></polyline>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                <line x1="12" y1="22.08" x2="12" y2="12"></line>
              </svg>
              <h4>Mobilité Étudiante</h4>
              <p>Opportunités d'échanges et de stages dans notre réseau d'établissements partenaires.</p>
            </div>

            <div class="feature-card">
              <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              </svg>
              <h4>Réseau Professionnel</h4>
              <p>Accès à un vaste réseau d'alumni et de professionnels à travers le monde.</p>
            </div>

            <div class="feature-card">
              <svg class="feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
              </svg>
              <h4>Standards Européens</h4>
              <p>Formation alignée sur les standards européens d'excellence académique.</p>
            </div>
          </div>
        </div>

        <div class="certification-right">
          <div class="fede-logo-main">
            <img src="{{ asset('images/logo/FEDE.png') }}" alt="Logo FEDE"
                 class="main-logo">
          </div>

          <div class="teacher-image-container">
            <img src="{{ asset('images/others/teacher2.png') }}" alt="Excellence académique">
            <div class="teacher-image-overlay">
              <h4>Excellence Académique</h4>
              <p>Des formateurs qualifiés et un enseignement de qualité internationale</p>
            </div>
          </div>
        </div>
      </div>

      <div class="stats-container">
        <div class="stat-item">
          <div class="stat-number">500+</div>
          <div class="stat-label">Établissements Membres</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">40</div>
          <div class="stat-label">Pays Représentés</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">100K+</div>
          <div class="stat-label">Diplômés FEDE</div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Animation pour les statistiques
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
              target.textContent = Math.round(currentValue) + (target.textContent.includes('+') ? '+' : '');
              requestAnimationFrame(updateCounter);
            } else {
              target.textContent = finalValue + (target.textContent.includes('+') ? '+' : '');
            }
          };

          requestAnimationFrame(updateCounter);
          observerStats.unobserve(target);
        }
      });
    });

    stats.forEach(stat => observerStats.observe(stat));
  </script>
</section>
