@extends('layouts.app')

@section('title', $category->name)

@section('content')
<!-- Breadcrumb moderne -->
<section class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb modern-breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">
                        <i class="fas fa-home"></i> Accueil
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('categories.index') }}">Catégories</a>
                </li>
                <li class="breadcrumb-item active">{{ $category->name }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Hero Section de la catégorie -->
<section class="category-hero">
    <div class="hero-background">
        <div class="hero-gradient-orb hero-orb-1"></div>
        <div class="hero-gradient-orb hero-orb-2"></div>
    </div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="hero-content" data-aos="fade-up">
                    <div class="hero-badge">
                        <i class="fas fa-tag me-2"></i>
                        Catégorie
                    </div>
                    <h1 class="hero-title">{{ $category->name }}</h1>
                    <p class="hero-subtitle">
                        {{ $category->description ?? 'Découvrez notre sélection de produits dans cette catégorie.' }}
                    </p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-left">
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">{{ $products->total() }}</div>
                        <div class="stat-label">Produits</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">4.5</div>
                        <div class="stat-label">Note moyenne</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar avec filtres -->
        <div class="col-lg-3 mb-4">
            <!-- Informations de la catégorie -->
            <div class="category-info-card" data-aos="fade-up">
                <div class="category-info-header">
                    <h5 class="category-info-title">
                        <i class="fas fa-info-circle me-2"></i>
                        À propos
                    </h5>
                </div>
                <div class="category-info-body">
                    <p class="category-description">
                        {{ $category->description ?? 'Cette catégorie regroupe une sélection de produits de qualité.' }}
                    </p>
                    <div class="category-stats-list">
                        <div class="stat-row">
                            <span class="stat-label">Produits disponibles</span>
                            <span class="stat-value">{{ $products->total() }}</span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">Prix moyen</span>
                            <span class="stat-value">
                                @if($products->count() > 0)
                                    {{ number_format($products->avg('price'), 0, ',', ' ') }} X0F
                                @else
                                    N/A
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filtres de prix -->
            <div class="filter-card" data-aos="fade-up" data-aos-delay="100">
                <div class="filter-header">
                    <h5 class="filter-title">
                        <i class="fas fa-filter me-2"></i>
                        Filtres
                    </h5>
                </div>
                <div class="filter-body">
                    <form action="{{ route('categories.show', $category) }}" method="GET" class="filter-form">
                        <div class="filter-group">
                            <label class="filter-label">Fourchette de prix</label>
                            <div class="price-inputs">
                                <div class="price-input-group">
                                    <span class="price-currency">€</span>
                                    <input type="number" class="form-control price-input" name="price_min" 
                                           placeholder="Min" min="0" step="0.01" value="{{ request('price_min') }}">
                                </div>
                                <span class="price-separator">-</span>
                                <div class="price-input-group">
                                    <span class="price-currency">€</span>
                                    <input type="number" class="form-control price-input" name="price_max" 
                                           placeholder="Max" min="0" step="0.01" value="{{ request('price_max') }}">
                                </div>
                            </div>
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label">Disponibilité</label>
                            <div class="custom-checkbox">
                                <input type="checkbox" id="in_stock" name="in_stock" value="1" 
                                       {{ request('in_stock') ? 'checked' : '' }}>
                                <label for="in_stock" class="checkbox-label">
                                    <span class="checkbox-custom"></span>
                                    En stock uniquement
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-modern btn-primary filter-apply-btn">
                            <i class="fas fa-search me-2"></i>
                            <span>Appliquer</span>
                        </button>
                        
                        @if(request()->hasAny(['price_min', 'price_max', 'in_stock']))
                        <a href="{{ route('categories.show', $category) }}" class="btn-modern btn-outline filter-clear-btn">
                            <i class="fas fa-times me-2"></i>
                            <span>Effacer</span>
                        </a>
                        @endif
                    </form>
                </div>
            </div>
            
            <!-- Filtres rapides -->
            <div class="filter-card" data-aos="fade-up" data-aos-delay="200">
                <div class="filter-header">
                    <h5 class="filter-title">
                        <i class="fas fa-bolt me-2"></i>
                        Filtres rapides
                    </h5>
                </div>
                <div class="filter-body">
                    <div class="quick-filters">
                        <a href="{{ route('categories.show', [$category, 'sort' => 'newest']) }}" class="quick-filter-btn">
                            <i class="fas fa-star"></i>
                            <span>Nouveautés</span>
                        </a>
                        <a href="{{ route('categories.show', [$category, 'sort' => 'price_asc']) }}" class="quick-filter-btn">
                            <i class="fas fa-tag"></i>
                            <span>Prix bas</span>
                        </a>
                        <a href="{{ route('categories.show', [$category, 'in_stock' => '1']) }}" class="quick-filter-btn">
                            <i class="fas fa-check-circle"></i>
                            <span>En stock</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Liste des produits -->
        <div class="col-lg-9">
            <!-- Header avec tri -->
            <div class="products-header" data-aos="fade-up">
                <div class="products-info">
                    <h2 class="products-title">
                        Produits dans {{ $category->name }}
                    </h2>
                    <p class="products-count">{{ $products->total() }} produit(s) trouvé(s)</p>
                </div>
                
                <div class="products-controls">
                    <div class="view-toggle">
                        <button class="view-btn active" data-view="grid" title="Vue grille">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="view-btn" data-view="list" title="Vue liste">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                    
                    <div class="sort-dropdown">
                        <button class="sort-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-sort me-2"></i>
                            Trier par
                        </button>
                        <ul class="dropdown-menu sort-menu">
                            <li><a class="dropdown-item" href="{{ route('categories.show', array_merge([$category], request()->query(), ['sort' => 'name_asc'])) }}">
                                <i class="fas fa-sort-alpha-down me-2"></i>Nom (A-Z)
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('categories.show', array_merge([$category], request()->query(), ['sort' => 'price_asc'])) }}">
                                <i class="fas fa-sort-numeric-down me-2"></i>Prix (croissant)
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('categories.show', array_merge([$category], request()->query(), ['sort' => 'newest'])) }}">
                                <i class="fas fa-clock me-2"></i>Plus récents
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Grille de produits -->
            <div class="products-grid" id="products-container">
                @forelse($products as $product)
                <div class="product-card-wrapper" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                    <div class="product-card">
                        <div class="product-badges">
                            @if($product->created_at->diffInDays() < 30)
                                <span class="badge badge-new">Nouveau</span>
                            @endif
                            @if($product->stock < 5 && $product->stock > 0)
                                <span class="badge badge-limited">Stock limité</span>
                            @endif
                        </div>
                        
                        <div class="product-image">
                            <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/300x200/667eea/ffffff?text=Produit' }}" 
                                 alt="{{ $product->name }}" loading="lazy">
                            <div class="product-overlay">
                                <div class="product-actions">
                                    <a href="{{ route('products.show', $product) }}" class="action-btn primary" title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button class="action-btn secondary" title="Aperçu rapide">
                                        <i class="fas fa-search-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="product-info">
                            <h3 class="product-title">
                                <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                            </h3>
                            
                            <div class="product-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= 4 ? 'active' : '' }}"></i>
                                @endfor
                                <span class="rating-count">(4.8)</span>
                            </div>
                            
                            <div class="product-price">
                                <span class="current-price">{{ number_format($product->price, 2, ',', ' ') }} X0F</span>
                            </div>
                            
                            <div class="product-stock">
                                @if($product->stock > 10)
                                    <span class="stock-status in-stock">
                                        <i class="fas fa-check-circle"></i> En stock
                                    </span>
                                @elseif($product->stock > 0)
                                    <span class="stock-status limited-stock">
                                        <i class="fas fa-exclamation-circle"></i> Stock limité
                                    </span>
                                @else
                                    <span class="stock-status out-of-stock">
                                        <i class="fas fa-times-circle"></i> Rupture de stock
                                    </span>
                                @endif
                            </div>
                            
                            <div class="product-footer">
                                <a href="{{ route('products.show', $product) }}" class="btn-modern btn-primary product-btn">
                                    <i class="fas fa-shopping-cart me-2"></i>
                                    <span>Voir le produit</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="no-products">
                        <div class="no-products-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>Aucun produit trouvé</h3>
                        <p>Aucun produit ne correspond à vos critères dans cette catégorie.</p>
                        <a href="{{ route('categories.show', $category) }}" class="btn-modern btn-primary">
                            <span>Voir tous les produits</span>
                        </a>
                    </div>
                </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            @if($products->hasPages())
            <div class="pagination-wrapper">
                {{ $products->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
            @endif
        </div>
    </div>
</div>

<style>
/* Breadcrumb */
.breadcrumb-section {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding: 1.5rem 0;
}

.modern-breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
}

.modern-breadcrumb .breadcrumb-item a {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.modern-breadcrumb .breadcrumb-item a:hover {
    color: #667eea;
}

.modern-breadcrumb .breadcrumb-item.active {
    color: var(--text-primary);
    font-weight: 500;
}

/* Category Hero */
.category-hero {
    position: relative;
    background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 100%);
    color: white;
    padding: 4rem 0 3rem;
    margin-bottom: 3rem;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.hero-gradient-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    animation: float 6s ease-in-out infinite;
}

.hero-orb-1 {
    width: 250px;
    height: 250px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.hero-orb-2 {
    width: 180px;
    height: 180px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    bottom: 20%;
    right: 20%;
    animation-delay: 3s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    padding: 0.75rem 1.5rem;
    color: white;
    font-weight: 600;
    margin-bottom: 2rem;
    animation: glow 2s ease-in-out infinite alternate;
}

@keyframes glow {
    from { box-shadow: 0 0 20px rgba(103, 126, 234, 0.3); }
    to { box-shadow: 0 0 30px rgba(103, 126, 234, 0.6); }
}

.hero-title {
    font-size: 3rem;
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 1.5rem;
}

.hero-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 0;
    max-width: 500px;
}

.hero-stats {
    display: flex;
    gap: 2rem;
    justify-content: flex-end;
}

.stat-item {
    text-align: center;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 1.5rem;
}

.stat-number {
    display: block;
    font-size: 2.5rem;
    font-weight: 900;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
}

.stat-label {
    font-size: 0.9rem;
    opacity: 0.8;
    margin-top: 0.5rem;
}

/* Category Info Card */
.category-info-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    margin-bottom: 1.5rem;
    overflow: hidden;
    transition: all 0.3s ease;
}

.category-info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

.category-info-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 1.25rem 1.5rem;
}

.category-info-title {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
}

.category-info-body {
    padding: 1.5rem;
}

.category-description {
    color: var(--text-primary);
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.category-stats-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.stat-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1rem;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
}

.stat-label {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
}

.stat-value {
    color: var(--text-primary);
    font-weight: 600;
}

/* Filter Cards - Réutilisation des styles des produits */
.filter-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    margin-bottom: 1.5rem;
    overflow: hidden;
    transition: all 0.3s ease;
}

.filter-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

.filter-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 1.25rem 1.5rem;
}

.filter-title {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
}

.filter-body {
    padding: 1.5rem;
}

/* Filter Form */
.filter-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.filter-label {
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
}

.price-inputs {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.price-input-group {
    position: relative;
    flex: 1;
}

.price-currency {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(255, 255, 255, 0.6);
    font-weight: 500;
    z-index: 2;
}

.price-input {
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    color: white;
    transition: all 0.3s ease;
}

.price-input:focus {
    outline: none;
    border-color: rgba(103, 126, 234, 0.5);
    box-shadow: 0 0 20px rgba(103, 126, 234, 0.3);
    background: rgba(255, 255, 255, 0.15);
}

.price-input::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.price-separator {
    color: rgba(255, 255, 255, 0.6);
    font-weight: 500;
}

/* Custom Checkbox */
.custom-checkbox {
    position: relative;
}

.custom-checkbox input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.checkbox-label {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-weight: 500;
    color: var(--text-primary);
}

.checkbox-custom {
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 6px;
    margin-right: 0.75rem;
    position: relative;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.1);
}

.checkbox-custom::after {
    content: '';
    position: absolute;
    left: 6px;
    top: 2px;
    width: 6px;
    height: 10px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
    opacity: 0;
    transition: all 0.3s ease;
}

.custom-checkbox input[type="checkbox"]:checked + .checkbox-label .checkbox-custom {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-color: #667eea;
}

.custom-checkbox input[type="checkbox"]:checked + .checkbox-label .checkbox-custom::after {
    opacity: 1;
}

/* Buttons modernes */
.btn-modern {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
}

.btn-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.6s;
}

.btn-modern:hover::before {
    left: 100%;
}

.btn-modern.btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 8px 25px rgba(103, 126, 234, 0.3);
}

.btn-modern.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(103, 126, 234, 0.4);
    color: white;
}

.btn-modern.btn-outline {
    background: transparent;
    color: var(--text-primary);
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.btn-modern.btn-outline:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-3px);
    color: var(--text-primary);
}

.filter-apply-btn {
    width: 100%;
    justify-content: center;
}

.filter-clear-btn {
    width: 100%;
    justify-content: center;
    margin-top: 0.75rem;
}

/* Quick Filters */
.quick-filters {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.quick-filter-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.25rem;
    border-radius: 15px;
    text-decoration: none;
    color: var(--text-primary);
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
    font-weight: 500;
}

.quick-filter-btn:hover {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    border-color: #4facfe;
    transform: translateX(10px);
}

.quick-filter-btn i {
    width: 16px;
    text-align: center;
}

/* Products Header */
.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding: 2rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
}

.products-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin: 0;
    color: var(--text-primary);
}

.products-count {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
    font-size: 0.9rem;
}

.products-controls {
    display: flex;
    align-items: center;
    gap: 1rem;
}

/* View Toggle */
.view-toggle {
    display: flex;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 0.25rem;
}

.view-btn {
    padding: 0.5rem 0.75rem;
    border: none;
    background: transparent;
    border-radius: 8px;
    color: rgba(255, 255, 255, 0.6);
    transition: all 0.3s ease;
    cursor: pointer;
}

.view-btn.active,
.view-btn:hover {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 4px 15px rgba(103, 126, 234, 0.3);
}

/* Sort Dropdown */
.sort-btn {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    padding: 0.5rem 1rem;
    color: var(--text-primary);
    font-weight: 500;
    transition: all 0.3s ease;
}

.sort-btn:hover {
    border-color: rgba(103, 126, 234, 0.5);
    color: var(--text-primary);
    background: rgba(255, 255, 255, 0.15);
}

.sort-menu {
    background: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    padding: 0.5rem;
    margin-top: 0.5rem;
}

.sort-menu .dropdown-item {
    color: rgba(255, 255, 255, 0.8);
    padding: 0.75rem 1rem;
    border-radius: 10px;
    margin: 0.25rem 0;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    font-weight: 500;
}

.sort-menu .dropdown-item:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    transform: translateX(5px);
}

/* Products Grid - Réutilisation des styles des produits */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.product-card-wrapper {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}

.product-card-wrapper.aos-animate {
    opacity: 1;
    transform: translateY(0);
}

/* Product Card */
.product-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25255,255,0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    overflow: hidden;
    transition: all 0.4s ease;
    height: 100%;
    position: relative;
}

.product-card:hover {
    transform: translateY(-15px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
    border-color: rgba(103, 126, 234, 0.3);
}

/* Product Badges */
.product-badges {
    position: absolute;
    top: 1rem;
    left: 1rem;
    z-index: 2;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-new {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.badge-limited {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

/* Product Image */
.product-image {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: all 0.6s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.1);
}

.product-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.4s ease;
}

.product-card:hover .product-overlay {
    opacity: 1;
}

.product-actions {
    display: flex;
    gap: 1rem;
}

.category-card .action-btn {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
}

.action-btn.primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.action-btn.secondary {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
}

.action-btn:hover {
    transform: translateY(-5px) scale(1.1);
    color: white;
}

/* Product Info */
.product-info {
    padding: 1.5rem;
}

.product-title {
    margin-bottom: 1rem;
}

.product-title a {
    color: var(--text-primary);
    text-decoration: none;
    font-size: 1.1rem;
    font-weight: 600;
    line-height: 1.3;
    transition: all 0.3s ease;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-title a:hover {
    color: #667eea;
}

/* Product Rating */
.product-rating {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.product-rating i {
    color: #374151;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.product-rating i.active {
    color: #fbbf24;
}

.rating-count {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.875rem;
}

/* Product Price */
.product-price {
    margin-bottom: 1rem;
}

.current-price {
    font-size: 1.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Product Stock */
.product-stock {
    margin-bottom: 1.5rem;
}

.stock-status {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
}

.stock-status.in-stock {
    color: #10b981;
}

.stock-status.limited-stock {
    color: #f59e0b;
}

.stock-status.out-of-stock {
    color: #ef4444;
}

/* Product Footer */
.product-footer {
    margin-top: auto;
}

.product-btn {
    width: 100%;
    justify-content: center;
}

/* No Products */
.no-products {
    text-align: center;
    padding: 4rem 2rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
}

.no-products-icon {
    font-size: 4rem;
    color: rgba(255, 255, 255, 0.5);
    margin-bottom: 1.5rem;
}

.no-products h3 {
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.no-products p {
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 2rem;
}

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 3rem;
}

/* Responsive */
@media (max-width: 991.98px) {
    .hero-stats {
        justify-content: center;
        margin-top: 2rem;
    }

    .products-header {
        flex-direction: column;
        gap: 1.5rem;
        align-items: stretch;
    }

    .products-controls {
        justify-content: space-between;
    }

    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.5rem;
    }
}

@media (max-width: 767.98px) {
    .hero-title {
        font-size: 2.5rem;
    }

    .price-inputs {
        flex-direction: column;
        gap: 0.75rem;
    }

    .price-separator {
        display: none;
    }

    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1rem;
    }

    .view-toggle {
        display: none;
    }

    .hero-stats {
        flex-direction: column;
        gap: 1rem;
    }
}

/* Animation AOS Simple */
[data-aos] {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.8s ease, transform 0.8s ease;
}

[data-aos="fade-left"] {
    transform: translateX(30px);
}

[data-aos].aos-animate {
    opacity: 1;
    transform: translateY(0) translateX(0);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation simple pour les éléments avec data-aos
    const animateElements = document.querySelectorAll('[data-aos]');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('aos-animate');
                }, entry.target.dataset.aosDelay || 0);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    animateElements.forEach(element => {
        observer.observe(element);
    });

    // Toggle vue grille/liste
    const viewButtons = document.querySelectorAll('.view-btn');
    const productsContainer = document.getElementById('products-container');

    viewButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            viewButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const view = this.dataset.view;
            if (view === 'list') {
                productsContainer.classList.add('list-view');
            } else {
                productsContainer.classList.remove('list-view');
            }
        });
    });
});
</script>
@endsection