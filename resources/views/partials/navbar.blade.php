<nav class="navbar">
    <div class="navbar-container">
        <a href="{{ route('home') }}" class="navbar-brand">
            <img src="{{ asset('images/logo/logo.png') }}" alt="UPMSC Bamako Logo" class="navbar-logo">
        </a>
        <button class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
        <ul class="navbar-menu">
            <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a></li>
            <li><a href="{{ route('programmes') }}" class="nav-link {{ request()->routeIs('programmes') ? 'active' : '' }}">Programmes</a></li>
            <li><a href="{{ route('inscription') }}" class="nav-link {{ request()->routeIs('inscription') ? 'active' : '' }}">S'inscrire</a></li>
            <li><a href="http://51.83.76.195/msc_etudiant/educo/app/connexion.resh" class="nav-link portail-etudiant" target="_blank" rel="noopener">Portail Étudiant <i class="fas fa-external-link-alt"></i></a></li>
            <li><a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
        </ul>
    </div>
</nav>
