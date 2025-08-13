{{-- Navbar --}}

{{-- <a href={{route('home')}}>Accueil</a>
<a href={{route('equipe')}}>Notre équipe</a>
<a href={{route('produits')}}>Nos Produits</a>
<a href={{route('contact')}}>Contactez-nous</a>
<a href={{route('backend')}}>Backend</a> --}}

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">My Little Company</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/equipe') }}">Notre équipe</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/produits') }}">Nos Produits</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contactez-nous</a></li>
                <li class="nav-item"><a class="nav-link text-secondary small" href="{{ url('/backend') }}">Backend</a></li>
            </ul>
        </div>
    </div>
</nav>
