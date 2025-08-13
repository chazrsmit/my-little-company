{{-- Navbar in backend mode --}}

{{-- <a href={{route('home')}}>Back to homepage</a>
<a href={{route('backend')}}>Listing employees</a>
<a href={{route('backproduits')}}>Listing produits</a>
<a href={{route('messages')}}>Messages</a> --}}

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/backend') }}">Admin - My Little Company</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navBack">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navBack">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Retour au site</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/backend/employes') }}">Listing employés</a></li>
                <li class="nav-item"><a class="nav-link" href={{route('backproduits')}}>Listing produits</a></li>
                <li class="nav-item"><a class="nav-link" href={{route('messages')}}>Messages</a></li>
            </ul>
        </div>
    </div>
</nav>
