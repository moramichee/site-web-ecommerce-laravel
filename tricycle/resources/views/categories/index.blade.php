@extends('layouts.app')

@section('title', 'Toutes les catégories')

@section('content')
<!-- Hero Section Moderne -->
<section class="categories-hero">
    <div class="hero-background">
        <div class="hero-gradient-orb hero-orb-1"></div>
        <div class="hero-gradient-orb hero-orb-2"></div>
        <div class="hero-gradient-orb hero-orb-3"></div>
    </div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="hero-content" data-aos="fade-up">
                    <div class="hero-badge">
                        <i class="fas fa-th-large me-2"></i>
                        Explorez nos catégories
                    </div>
                    <h1 class="hero-title">Découvrez nos <span class="gradient-text">catégories</span></h1>
                    <p class="hero-subtitle">Trouvez facilement les produits qui vous intéressent grâce à notre organisation par catégories</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-left">
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">{{ $categories->count() }}</div>
                        <div class="stat-label">Catégories</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">{{ $totalProducts ?? 0 }}</div>
                        <div class="stat-label">Produits</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <!-- Header avec recherche -->
    <div class="categories-header" data-aos="fade-up">
        <div class="categories-info">
            <h2 class="categories-title">Toutes les catégories</h2>
            <p class="categories-count">{{ $categories->count() }} catégorie(s) disponible(s)</p>
        </div>
        
        <div class="categories-search">
            <form class="search-form" action="{{ route('categories.index') }}" method="GET">
                <div class="search-input-group">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" name="search" 
                           placeholder="Rechercher une catégorie..." 
                           value="{{ request('search') }}">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Grille des catégories -->
    <div class="categories-grid">
        @forelse($categories as $category)
        <div class="category-card-wrapper" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <div class="category-card">
                <div class="category-image">
                    <img src="{{ $category->image ? asset('storage/'.$category->image) : 'https://via.placeholder.com/400x250/667eea/ffffff?text='.urlencode($category->name) }}" 
                         alt="{{ $category->name }}" loading="lazy">
                    <div class="category-overlay">
                        <div class="category-actions">
                            <a href="{{ route('categories.show', $category) }}" class="action-btn primary" title="Voir la catégorie">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="action-btn secondary" title="Aperçu rapide">
                                <i class="fas fa-search-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="category-badge">
                        <span class="product-count">{{ $category->products->count() }}</span>
                        <span class="product-label">produit{{ $category->products->count() > 1 ? 's' : '' }}</span>
                    </div>
                </div>
                
                <div class="category-info">
                    <h3 class="category-title">
                        <a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a>
                    </h3>
                    
                    <p class="category-description">
                        {{ $category->description ?? 'Découvrez notre sélection de produits dans cette catégorie.' }}
                    </p>
                    
                    <div class="category-stats">
                        <div class="stat-item">
                            <i class="fas fa-box"></i>
                            <span>{{ $category->products->count() }} produits</span>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-star"></i>
                            <span>4.5/5</span>
                        </div>
                    </div>
                    
                    <div class="category-footer">
                        <a href="{{ route('categories.show', $category) }}" class="btn-modern btn-primary category-btn">
                            <i class="fas fa-arrow-right me-2"></i>
                            <span>Explorer</span>
                        </a>
                        
                        <div class="category-price-range">
                            @if($category->products->count() > 0)
                                <span class="price-from">À partir de</span>
                                <span class="price-value">{{ number_format($category->products->min('price'), 0, ',', ' ') }} X0F</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="no-categories">
                <div class="no-categories-icon">
                    <i class="fas fa-th-large"></i>
                </div>
                <h3>Aucune catégorie trouvée</h3>
                <p>Aucune catégorie ne correspond à votre recherche.</p>
                <a href="{{ route('categories.index') }}" class="btn-modern btn-primary">
                    <span>Voir toutes les catégories</span>
                </a>
            </div>
        </div>
        @endforelse
    </div>
    
    <!-- Section catégories populaires -->
    @if($categories->count() > 0)
    <div class="popular-categories-section" data-aos="fade-up">
        <div class="section-header">
            <h3 class="section-title">Catégories populaires</h3>
            <p class="section-subtitle">Les catégories les plus consultées par nos clients</p>
        </div>
        
        <div class="popular-categories-list">
            @foreach($categories->sortByDesc(function($cat) { return $cat->products->count(); })->take(6) as $popularCategory)
            <a href="{{ route('categories.show', $popularCategory) }}" class="popular-category-item">
                <div class="popular-category-icon">
                    <i class="fas fa-tag"></i>
                </div>
                <div class="popular-category-info">
                    <h6 class="popular-category-name">{{ $popularCategory->name }}</h6>
                    <span class="popular-category-count">{{ $popularCategory->products->count() }} produits</span>
                </div>
                <i class="fas fa-chevron-right popular-category-arrow"></i>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<style>
/* Hero Section */
.categories-hero {
    position: relative;
    background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 100%);
    color: white;
    padding: 6rem 0 4rem;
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
    animation: float 8s ease-in-out infinite;
}

.hero-orb-1 {
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    top: 10%;
    left: 5%;
    animation-delay: 0s;
}

.hero-orb-2 {
    width: 200px;
    height: 200px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    bottom: 10%;
    right: 10%;
    animation-delay: 3s;
}

.hero-orb-3 {
    width: 150px;
    height: 150px;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    top: 50%;
    right: 30%;
    animation-delay: 6s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(-20px) rotate(120deg); }
    66% { transform: translateY(10px) rotate(240deg); }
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
    font-size: 3.5rem;
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 1.5rem;
}

.gradient-text {
    background: linear-gradient(135deg, #667eea, #764ba2, #4facfe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.2rem;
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

/* Categories Header */
.categories-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 3rem;
    padding: 2rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
}

.categories-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin: 0;
    color: var(--text-primary);
}

.categories-count {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
    font-size: 0.9rem;
}

/* Search Form */
.search-form {
    min-width: 300px;
}

.search-input-group {
    position: relative;
    display: flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.search-input-group:focus-within {
    border-color: rgba(103, 126, 234, 0.5);
    box-shadow: 0 0 20px rgba(103, 126, 234, 0.3);
}

.search-icon {
    position: absolute;
    left: 1rem;
    color: rgba(255, 255, 255, 0.6);
    z-index: 2;
}

.search-input {
    flex: 1;
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border: none;
    background: transparent;
    color: white;
    font-size: 0.9rem;
}

.search-input:focus {
    outline: none;
}

.search-input::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.search-btn {
    padding: 0.75rem 1.25rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-btn:hover {
    background: linear-gradient(135deg, #764ba2, #667eea);
}

/* Categories Grid */
.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 2rem;
    margin-bottom: 4rem;
}

.category-card-wrapper {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}

.category-card-wrapper.aos-animate {
    opacity: 1;
    transform: translateY(0);
}

/* Category Card */
.category-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    overflow: hidden;
    transition: all 0.4s ease;
    height: 100%;
    position: relative;
}

.category-card:hover {
    transform: translateY(-15px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
    border-color: rgba(103, 126, 234, 0.3);
}

/* Category Image */
.category-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: all 0.6s ease;
}

.category-card:hover .category-image img {
    transform: scale(1.1);
}

.category-overlay {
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

.category-card:hover .category-overlay {
    opacity: 1;
}

.category-actions {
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

.category-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-align: center;
    box-shadow: 0 4px 15px rgba(240, 147, 251, 0.3);
}

.product-count {
    display: block;
    font-size: 1.2rem;
    font-weight: 900;
    line-height: 1;
}

.product-label {
    font-size: 0.7rem;
    opacity: 0.9;
}

/* Category Info */
.category-info {
    padding: 1.5rem;
}

.category-title {
    margin-bottom: 1rem;
}

.category-title a {
    color: var(--text-primary);
    text-decoration: none;
    font-size: 1.3rem;
    font-weight: 700;
    line-height: 1.3;
    transition: all 0.3s ease;
}

.category-title a:hover {
    color: #667eea;
}

.category-description {
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 1.5rem;
    line-height: 1.6;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.category-stats {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.category-stats .stat-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
    background: none;
    border: none;
    padding: 0;
}

.category-stats .stat-item i {
    color: #4facfe;
}

.category-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
}

.category-btn {
    padding: 0.75rem 1.5rem;
    font-size: 0.9rem;
}

.category-price-range {
    text-align: right;
}

.price-from {
    display: block;
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.6);
}

.price-value {
    font-size: 1.1rem;
    font-weight: 700;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* No Categories */
.no-categories {
    text-align: center;
    padding: 4rem 2rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
}

.no-categories-icon {
    font-size: 4rem;
    color: rgba(255, 255, 255, 0.5);
    margin-bottom: 1.5rem;
}

.no-categories h3 {
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.no-categories p {
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 2rem;
}

/* Popular Categories Section */
.popular-categories-section {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 3rem;
    margin-top: 4rem;
}

.section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.section-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.section-subtitle {
    color: rgba(255, 255, 255, 0.7);
    font-size: 1.1rem;
}

.popular-categories-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
}

.popular-category-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    text-decoration: none;
    color: var(--text-primary);
    transition: all 0.3s ease;
}

.popular-category-item:hover {
    background: rgba(103, 126, 234, 0.2);
    border-color: rgba(103, 126, 234, 0.3);
    transform: translateX(10px);
    color: white;
}

.popular-category-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.popular-category-info {
    flex: 1;
}

.popular-category-name {
    margin: 0 0 0.25rem 0;
    font-weight: 600;
    font-size: 1rem;
}

.popular-category-count {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
}

.popular-category-arrow {
    color: rgba(255, 255, 255, 0.6);
    transition: all 0.3s ease;
}

.popular-category-item:hover .popular-category-arrow {
    color: white;
    transform: translateX(5px);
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

/* Responsive */
@media (max-width: 991.98px) {
    .hero-stats {
        justify-content: center;
        margin-top: 2rem;
    }

    .categories-header {
        flex-direction: column;
        gap: 1.5rem;
        align-items: stretch;
    }

    .search-form {
        min-width: auto;
        width: 100%;
    }

    .categories-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .popular-categories-list {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 767.98px) {
    .hero-title {
        font-size: 2.5rem;
    }

    .categories-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .hero-stats {
        flex-direction: column;
        gap: 1rem;
    }

    .popular-categories-section {
        padding: 2rem 1.5rem;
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
});
</script>
@endsection