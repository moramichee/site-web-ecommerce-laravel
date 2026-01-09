<nav class="navbar navbar-expand-lg">
<div class="container">
    <!-- Brand/Logo -->
    <a class="navbar-brand" href="{{ route('home') }}">
        <i class="fas fa-bolt"></i>
        ElectroShop
    </a>

    <!-- Mobile Toggle Button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" 
            aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon">
            <i class="fas fa-bars"></i>
        </span>
    </button>

    <!-- Navbar Content -->
    <div class="collapse navbar-collapse" id="navbarContent">
        <!-- Left Navigation Links -->
        <div class="navbar-nav-container">
            <div class="nav-pills-container">
                <a href="{{ route('home') }}" class="nav-pill {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Accueil</span>
                </a>
                
                <a href="{{ route('products.index') }}" class="nav-pill {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Produits</span>
                </a>
                
                <div class="nav-pill dropdown">
                    <a href="#" class="nav-pill-link dropdown-toggle" id="categoriesDropdown" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-th-large"></i>
                        <span>Catégories</span>
                        <i class="fas fa-chevron-down ms-1"></i>
                    </a>
                    <ul class="dropdown-menu modern-dropdown" aria-labelledby="categoriesDropdown">
                        @forelse($categories ?? [] as $cat)
                            <li>
                                <a class="dropdown-item" href="{{ route('categories.show', $cat) }}">
                                    <i class="fas fa-tag me-2"></i>
                                    {{ $cat->name }}
                                </a>
                            </li>
                        @empty
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Aucune catégorie
                                </a>
                            </li>
                        @endforelse
                    </ul>
                </div>
                
                <a href="{{ route('about') }}" class="nav-pill {{ request()->routeIs('about') ? 'active' : '' }}">
                    <i class="fas fa-info-circle"></i>
                    <span>À propos</span>
                </a>
                
                <a href="{{ route('contact') }}" class="nav-pill {{ request()->routeIs('contact') ? 'active' : '' }}">
                    <i class="fas fa-envelope"></i>
                    <span>Contact</span>
                </a>
            </div>
        </div>

        <!-- Right Side Actions -->
        <div class="navbar-actions">
            <!-- Search Bar -->
            <form class="search-form-modern" action="{{ route('products.search') }}" method="GET">
                <div class="search-input-container">
                    <i class="fas fa-search search-icon"></i>
                    <input type="search" name="query" class="search-input" placeholder="Rechercher..." aria-label="Search">
                </div>
            </form>

            <!-- Cart Button -->
            <a href="{{ route('cart.index') }}" class="action-btn cart-btn">
                <i class="fas fa-shopping-cart"></i>
                <span class="btn-text">Panier</span>
                <span class="cart-badge">{{ session('cart') ? count(session('cart')) : 0 }}</span>
            </a>

            <!-- Account Dropdown -->
            <div class="dropdown account-dropdown">
                <button class="action-btn account-btn dropdown-toggle" type="button" id="accountDropdown" 
                        data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user"></i>
                    <span class="btn-text">
                        @auth
                            {{ Str::limit(Auth::user()->name, 8) }}
                        @else
                            Compte
                        @endauth
                    </span>
                    <i class="fas fa-chevron-down ms-1"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end modern-dropdown" aria-labelledby="accountDropdown">
                    @auth
                        <li>
                            <a class="dropdown-item" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user-circle me-2"></i>
                                Mon Profil
                            </a>
                        </li>
                        @if(auth()->user()->role === 'admin')
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-cog me-2"></i>
                                    Administration
                                </a>
                            </li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Déconnexion
                                </button>
                            </form>
                        </li>
                    @else
                        <li>
                            <a class="dropdown-item" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Connexion
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-2"></i>
                                Inscription
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </div>
</div>
</nav>