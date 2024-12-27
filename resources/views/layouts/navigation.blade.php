<nav>
    <!-- ... code existant ... -->
    <ul>
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a></li>
        <li><a href="{{ route('programmes') }}" class="{{ request()->routeIs('programmes') ? 'active' : '' }}">Programmes</a></li>
        <li><a href="{{ route('inscription') }}" class="{{ request()->routeIs('inscription') ? 'active' : '' }}">Inscription</a></li>
        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
    </ul>
    <!-- ... code existant ... -->
</nav>
