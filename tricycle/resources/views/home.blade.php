@extends('layouts.app')

@section('title', 'Accueil - Innovation Technologique')

<!-- CSRF Token pour les requêtes AJAX -->
<meta name="csrf-token" content="{{ csrf_token() }}">
@section('content')

<!-- Hero Section Ultra-Moderne avec Effets 3D -->
<section class="hero-section">
    <div class="hero-background">
        <div class="hero-particles"></div>
        <div class="hero-gradient-orb hero-orb-1"></div>
        <div class="hero-gradient-orb hero-orb-2"></div>
        <div class="hero-gradient-orb hero-orb-3"></div>
    </div>
    
    <div class="container position-relative">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6 hero-content">
                <div class="hero-badge" data-aos="fade-up">
                    <i class="fas fa-rocket me-2"></i>
                    Bienvenue dans le futur
                </div>
                
                <h1 class="hero-title" data-aos="fade-up" data-aos-delay="200">
                    L'<span class="gradient-text">Innovation</span><br>
                    Technologique<br>
                    <span class="gradient-text">Redéfinie</span>
                </h1>
                
                <p class="hero-description" data-aos="fade-up" data-aos-delay="400">
                    Découvrez une nouvelle dimension du shopping électronique. 
                    Des produits révolutionnaires, une expérience immersive et 
                    un service client d'exception vous attendent.
                </p>
                
                <div class="hero-buttons" data-aos="fade-up" data-aos-delay="600">
                    <a href="{{ route('products.index') }}" class="btn-modern btn-primary">
                        <span>Explorer maintenant</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('about') }}" class="btn-modern btn-outline">
                        <span>En savoir plus</span>
                        <i class="fas fa-play"></i>
                    </a>
                </div>
                
                <div class="hero-stats" data-aos="fade-up" data-aos-delay="800">
                    <div class="stat-item">
                        <div class="stat-number">10K+</div>
                        <div class="stat-label">Clients satisfaits</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Produits premium</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Support client</div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 hero-visual" data-aos="fade-left" data-aos-delay="400">
                <div class="hero-3d-container">
                    <div class="floating-device device-1">
                        <div class="device-screen">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <div class="device-glow"></div>
                    </div>
                    <div class="floating-device device-2">
                        <div class="device-screen">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="device-glow"></div>
                    </div>
                    <div class="floating-device device-3">
                        <div class="device-screen">
                            <i class="fas fa-headphones"></i>
                        </div>
                        <div class="device-glow"></div>
                    </div>
                    <div class="hero-center-orb">
                        <div class="orb-inner">
                            <i class="fas fa-bolt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="scroll-indicator" data-aos="fade-up" data-aos-delay="1000">
        <div class="scroll-text">Découvrir</div>
        <div class="scroll-arrow">
            <i class="fas fa-chevron-down"></i>
        </div>
    </div>
</section>

<!-- Section Catégories avec Effets Glassmorphism -->
<section class="categories-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <div class="section-badge">
                <i class="fas fa-grid-2 me-2"></i>
                Explorez nos univers
            </div>
            <h2 class="section-title">Catégories <span class="gradient-text">Premium</span></h2>
            <p class="section-description">
                Plongez dans nos collections soigneusement sélectionnées
            </p>
        </div>
        
        <div class="row g-4">
            @php
                $categoryIcons = [
                    'smartphone' => 'fas fa-mobile-alt',
                    'ordinateur' => 'fas fa-laptop',
                    'audio' => 'fas fa-headphones',
                    'accessoire' => 'fas fa-keyboard',
                    'télévision' => 'fas fa-tv',
                    'photo' => 'fas fa-camera',
                    'gaming' => 'fas fa-gamepad',
                    'default' => 'fas fa-microchip'
                ];
            @endphp
            
            @forelse($categories->take(6) as $index => $category)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="category-card-modern">
                    <div class="category-background"></div>
                    <div class="category-content">
                        <div class="category-icon-modern">
                            @php
                                $icon = 'fas fa-microchip';
                                foreach($categoryIcons as $key => $value) {
                                    if(stripos($category->name, $key) !== false) {
                                        $icon = $value;
                                        break;
                                    }
                                }
                            @endphp
                            <i class="{{ $icon }}"></i>
                        </div>
                        <h3 class="category-title-modern">{{ $category->name }}</h3>
                        <p class="category-description-modern">
                            {{ Str::limit($category->description ?? 'Découvrez notre sélection premium', 80) }}
                        </p>
                        <a href="{{ route('categories.show', $category) }}" class="category-link-modern">
                            <span>Explorer</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="category-hover-effect"></div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h3>Catégories en cours de chargement</h3>
                    <p>Nos collections premium arrivent bientôt</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section Produits Vedette avec Animation 3D -->
<section class="featured-products-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <div class="section-badge">
                <i class="fas fa-star me-2"></i>
                Sélection exclusive
            </div>
            <h2 class="section-title">Produits <span class="gradient-text">Vedette</span></h2>
            <p class="section-description">
                Nos coups de cœur sélectionnés par nos experts
            </p>
        </div>
        
        <div class="row g-4">
            @forelse($featuredProducts ?? [] as $index => $product)
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                <div class="product-card-modern">
                    <div class="product-image-container">
                        <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/300x200/667eea/ffffff?text=Produit' }}" 
                             alt="{{ $product->name }}" class="product-image">
                        <div class="product-overlay">
                            <div class="product-actions">
                                <a href="{{ route('products.show', $product) }}" class="product-action-btn" title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button class="product-action-btn" title="Ajouter au panier">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                                <button class="product-action-btn" title="Favoris">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                        <div class="product-badge">Nouveau</div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">{{ $product->category->name ?? 'Électronique' }}</div>
                        <h3 class="product-title">
                            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                        </h3>
                        <div class="product-rating">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <span class="rating-count">(4.8)</span>
                        </div>
                        <div class="product-price">
                            <span class="current-price">{{ number_format($product->price, 2) }} X0F</span>
                            <span class="original-price">{{ number_format($product->price * 1.2, 2) }} X0F</span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            @for($i = 0; $i < 4; $i++)
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $i * 100 }}">
                <div class="product-card-modern">
                    <div class="product-image-container">
                        <img src="https://via.placeholder.com/300x200/667eea/ffffff?text=Produit+{{ $i + 1 }}" 
                             alt="Produit {{ $i + 1 }}" class="product-image">
                        <div class="product-overlay">
                            <div class="product-actions">
                                <a href="#" class="product-action-btn" title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button class="product-action-btn" title="Ajouter au panier">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                                <button class="product-action-btn" title="Favoris">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                        <div class="product-badge">Nouveau</div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Électronique</div>
                        <h3 class="product-title">
                            <a href="#">Produit Premium {{ $i + 1 }}</a>
                        </h3>
                        <div class="product-rating">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <span class="rating-count">(4.8)</span>
                        </div>
                        <div class="product-price">
                            <span class="current-price">{{ number_format(rand(100, 999), 2) }} X0F</span>
                            <span class="original-price">{{ number_format(rand(1000, 1200), 2) }} X0F</span>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
            @endforelse
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('products.index') }}" class="btn-modern btn-primary btn-lg">
                <span>Voir tous les produits</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Section Avantages avec Animations -->
<section class="features-section py-5">
    <div class="container">
        <div class="row g-4">
            @php
                $features = [
                    ['icon' => 'fas fa-shipping-fast', 'title' => 'Livraison Express', 'desc' => 'Livraison gratuite en 24h partout au Maroc'],
                    ['icon' => 'fas fa-shield-alt', 'title' => 'Paiement Sécurisé', 'desc' => 'Transactions cryptées et protégées'],
                    ['icon' => 'fas fa-undo-alt', 'title' => 'Retours Gratuits', 'desc' => 'Satisfait ou remboursé sous 30 jours'],
                    ['icon' => 'fas fa-headset', 'title' => 'Support 24/7', 'desc' => 'Assistance client disponible en permanence']
                ];
            @endphp
            
            @foreach($features as $index => $feature)
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="feature-card-modern">
                    <div class="feature-icon-container">
                        <div class="feature-icon-bg"></div>
                        <i class="{{ $feature['icon'] }}"></i>
                    </div>
                    <h3 class="feature-title">{{ $feature['title'] }}</h3>
                    <p class="feature-description">{{ $feature['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Section Témoignages -->
<section class="testimonials-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <div class="section-badge">
                <i class="fas fa-quote-left me-2"></i>
                Témoignages clients
            </div>
            <h2 class="section-title">Ce que disent nos <span class="gradient-text">clients</span></h2>
            <p class="section-description">
                Découvrez les avis de nos clients satisfaits
            </p>
        </div>
        
        <div class="row g-4">
            @php
                $testimonials = [
                    ['name' => 'Marie Dupont', 'role' => 'Cliente fidèle', 'rating' => 5, 'text' => 'Service client exceptionnel ! J\'ai reçu ma commande en moins de 24h et le produit est parfait. Je recommande vivement ElectroShop.'],
                    ['name' => 'Ahmed Benali', 'role' => 'Acheteur régulier', 'rating' => 5, 'text' => 'Rapport qualité-prix imbattable ! J\'ai comparé plusieurs sites et ElectroShop propose les meilleurs prix avec une qualité irréprochable.'],
                    ['name' => 'Sophie Martin', 'role' => 'Nouvelle cliente', 'rating' => 4, 'text' => 'J\'ai eu un problème avec ma commande et le service client a été réactif et très professionnel. Problème résolu rapidement !']
                ];
            @endphp
            
            @foreach($testimonials as $index => $testimonial)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="testimonial-card-modern">
                    <div class="testimonial-content">
                        <div class="testimonial-rating">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $testimonial['rating'] ? 'active' : '' }}"></i>
                            @endfor
                        </div>
                        <p class="testimonial-text">"{{ $testimonial['text'] }}"</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="author-info">
                                <h4 class="author-name">{{ $testimonial['name'] }}</h4>
                                <p class="author-role">{{ $testimonial['role'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Section Newsletter Futuriste -->
<section class="newsletter-section py-5" data-aos="fade-up">
    <div class="container">
        <div class="newsletter-container">
            <div class="newsletter-background"></div>
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="newsletter-content">
                        <h3 class="newsletter-title">Restez connecté à l'innovation</h3>
                        <p class="newsletter-description">
                            Recevez en exclusivité nos dernières nouveautés, offres spéciales et conseils d'experts.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <form class="newsletter-form">
                        <div class="form-group-modern">
                            <input type="email" class="form-control-modern" placeholder="Votre adresse email" required>
                            <button type="submit" class="btn-modern btn-primary">
                                <span>S'abonner</span>
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Marques Partenaires -->
<section class="brands-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <div class="section-badge">
                <i class="fas fa-handshake me-2"></i>
                Nos partenaires
            </div>
            <h2 class="section-title">Marques de <span class="gradient-text">confiance</span></h2>
        </div>
        
        <div class="brands-container" data-aos="fade-up">
            @php
                $brands = [
                    ['icon' => 'fab fa-apple', 'name' => 'Apple'],
                    ['icon' => 'fab fa-microsoft', 'name' => 'Microsoft'],
                    ['icon' => 'fab fa-google', 'name' => 'Google'],
                    ['icon' => 'fab fa-android', 'name' => 'Android'],
                    ['icon' => 'fab fa-playstation', 'name' => 'PlayStation'],
                    ['icon' => 'fab fa-xbox', 'name' => 'Xbox']
                ];
            @endphp
            
            @foreach($brands as $brand)
            <div class="brand-item">
                <i class="{{ $brand['icon'] }}"></i>
                <span class="brand-name">{{ $brand['name'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>


<style>
/* Hero Section Ultra-Moderne */
.hero-section {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(ellipse at center, rgba(103, 126, 234, 0.1) 0%, transparent 70%);
}

.hero-gradient-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    animation: float 6s ease-in-out infinite;
}

.hero-orb-1 {
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.hero-orb-2 {
    width: 200px;
    height: 200px;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    top: 60%;
    right: 20%;
    animation-delay: 2s;
}

.hero-orb-3 {
    width: 150px;
    height: 150px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    bottom: 20%;
    left: 60%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

.hero-content {
    z-index: 2;
    position: relative;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    padding: 0.75rem 1.5rem;
    color: var(--text-primary);
    font-weight: 600;
    margin-bottom: 2rem;
    animation: glow 2s ease-in-out infinite alternate;
}

@keyframes glow {
    from { box-shadow: 0 0 20px rgba(103, 126, 234, 0.3); }
    to { box-shadow: 0 0 30px rgba(103, 126, 234, 0.6); }
}

.hero-title {
    font-size: 4rem;
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 2rem;
    color: var(--text-primary);
}

.gradient-text {
    background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradient-shift 3s ease-in-out infinite;
}

@keyframes gradient-shift {
    0%, 100% { filter: hue-rotate(0deg); }
    50% { filter: hue-rotate(90deg); }
}

.hero-description {
    font-size: 1.2rem;
    color: var(--text-secondary);
    margin-bottom: 3rem;
    max-width: 500px;
    line-height: 1.6;
}

.hero-buttons {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 3rem;
    flex-wrap: wrap;
}

.btn-modern {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 2rem;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    border: none;
    cursor: pointer;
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
    box-shadow: 0 10px 30px rgba(103, 126, 234, 0.4);
}

.btn-modern.btn-primary:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 20px 40px rgba(103, 126, 234, 0.6);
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

.hero-stats {
    display: flex;
    gap: 3rem;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 900;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: block;
}

.stat-label {
    color: var(--text-secondary);
    font-size: 0.9rem;
    margin-top: 0.5rem;
}

/* Hero 3D Visual */
.hero-3d-container {
    position: relative;
    height: 500px;
    perspective: 1000px;
}

.floating-device {
    position: absolute;
    width: 120px;
    height: 120px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: float3d 4s ease-in-out infinite;
}

.device-1 {
    top: 20%;
    left: 20%;
    animation-delay: 0s;
}

.device-2 {
    top: 10%;
    right: 10%;
    animation-delay: 1.5s;
}

.device-3 {
    bottom: 20%;
    left: 10%;
    animation-delay: 3s;
}

@keyframes float3d {
    0%, 100% { 
        transform: translateY(0px) rotateX(0deg) rotateY(0deg);
    }
    50% { 
        transform: translateY(-30px) rotateX(10deg) rotateY(10deg);
    }
}

.device-screen {
    font-size: 3rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.device-glow {
    position: absolute;
    top: -20px;
    left: -20px;
    right: -20px;
    bottom: -20px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 30px;
    opacity: 0.3;
    filter: blur(20px);
    z-index: -1;
}

.hero-center-orb {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(30px);
    border: 2px solid rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: pulse-orb 3s ease-in-out infinite;
}

@keyframes pulse-orb {
    0%, 100% { transform: translate(-50%, -50%) scale(1); }
    50% { transform: translate(-50%, -50%) scale(1.1); }
}

.orb-inner {
    font-size: 4rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.scroll-indicator {
    position: absolute;
    bottom: 2rem;
    left: 50%;
    transform: translateX(-50%);
    text-align: center;
    color: var(--text-secondary);
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
    40% { transform: translateX(-50%) translateY(-10px); }
    60% { transform: translateX(-50%) translateY(-5px); }
}

.scroll-text {
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.scroll-arrow {
    font-size: 1.2rem;
}

/* Section Headers */
.section-header {
    margin-bottom: 4rem;
}

.section-badge {
    display: inline-flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    padding: 0.5rem 1.5rem;
    color: var(--text-primary);
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.section-title {
    font-size: 3rem;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.section-description {
    font-size: 1.1rem;
    color: var(--text-secondary);
    max-width: 600px;
    margin: 0 auto;
}

/* Category Cards Modernes */
.category-card-modern {
    position: relative;
    height: 300px;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
}

.category-card-modern:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
}

.category-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(103, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    opacity: 0;
    transition: opacity 0.4s ease;
}

.category-card-modern:hover .category-background {
    opacity: 1;
}

.category-content {
    position: relative;
    z-index: 2;
    padding: 2rem;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
}

.category-icon-modern {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2rem;
    color: white;
    transition: all 0.4s ease;
}

.category-card-modern:hover .category-icon-modern {
    transform: scale(1.1) rotateY(180deg);
}

.category-title-modern {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.category-description-modern {
    color: var(--text-secondary);
    margin-bottom: 1.5rem;
    font-size: 0.95rem;
}

.category-link-modern {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-primary);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.category-link-modern:hover {
    color: #667eea;
    transform: translateX(5px);
}

/* Product Cards Ultra-Modernes */
.product-card-modern {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
}

.product-card-modern:hover {
    transform: translateY(-15px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
}

.product-image-container {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.product-card-modern:hover .product-image {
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
    transition: opacity 0.4s ease;
}

.product-card-modern:hover .product-overlay {
    opacity: 1;
}

.product-actions {
    display: flex;
    gap: 1rem;
}

.product-action-btn {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
}

.product-action-btn:hover {
    background: linear-gradient(135deg, #667eea, #764ba2);
    transform: scale(1.1);
    color: white;
}

.product-badge {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.product-info {
    padding: 1.5rem;
}

.product-category {
    color: var(--text-secondary);
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.product-title {
    margin-bottom: 1rem;
}

.product-title a {
    color: var(--text-primary);
    text-decoration: none;
    font-size: 1.1rem;
    font-weight: 600;
    transition: color 0.3s ease;
}

.product-title a:hover {
    color: #667eea;
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.stars {
    color: #fbbf24;
}

.rating-count {
    color: var(--text-secondary);
    font-size: 0.85rem;
}

.product-price {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.current-price {
    color: #667eea;
    font-size: 1.25rem;
    font-weight: 700;
}

.original-price {
    color: var(--text-secondary);
    font-size: 0.9rem;
    text-decoration: line-through;
}

/* Features Section */
.feature-card-modern {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 2rem;
    text-align: center;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
}

.feature-card-modern:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

.feature-icon-container {
    position: relative;
    width: 80px;
    height: 80px;
    margin: 0 auto 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

.feature-icon-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 20px;
    opacity: 0.1;
}

.feature-icon-container i {
    font-size: 2rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    z-index: 2;
}

.feature-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.feature-description {
    color: var(--text-secondary);
    font-size: 0.95rem;
}

/* Testimonials Section */
.testimonial-card-modern {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 2rem;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
}

.testimonial-card-modern:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

.testimonial-rating {
    margin-bottom: 1.5rem;
}

.testimonial-rating i {
    color: #6b7280;
    font-size: 1.1rem;
    margin-right: 0.25rem;
}

.testimonial-rating i.active {
    color: #fbbf24;
}

.testimonial-text {
    color: var(--text-primary);
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 2rem;
    font-style: italic;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.author-avatar {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
}

.author-name {
    color: var(--text-primary);
    font-size: 1rem;
    font-weight: 600;
    margin: 0;
}

.author-role {
    color: var(--text-secondary);
    font-size: 0.85rem;
    margin: 0;
}

/* Newsletter Section */
.newsletter-section {
    position: relative;
}

.newsletter-container {
    background: linear-gradient(135deg, rgba(103, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 3rem;
    position: relative;
    overflow: hidden;
}

.newsletter-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
    opacity: 0.5;
}

.newsletter-content {
    position: relative;
    z-index: 2;
}

.newsletter-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.newsletter-description {
    color: var(--text-secondary);
    font-size: 1rem;
    margin-bottom: 0;
}

.form-group-modern {
    display: flex;
    gap: 1rem;
    align-items: stretch;
}

.form-control-modern {
    flex: 1;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 25px;
    padding: 1rem 1.5rem;
    color: var(--text-primary);
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-control-modern:focus {
    outline: none;
    background: rgba(255, 255, 255, 0.15);
    border-color: rgba(103, 126, 234, 0.5);
    box-shadow: 0 0 20px rgba(103, 126, 234, 0.3);
}

.form-control-modern::placeholder {
    color: rgba(255, 255, 255, 0.6);
}

/* Brands Section */
.brands-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 2rem;
}

.brand-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    opacity: 0.6;
    transition: all 0.3s ease;
    cursor: pointer;
}

.brand-item:hover {
    opacity: 1;
    transform: translateY(-5px);
}

.brand-item i {
    font-size: 3rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.brand-name {
    color: var(--text-secondary);
    font-size: 0.9rem;
    font-weight: 600;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem;
    color: var(--text-secondary);
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state h3 {
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

/* Responsive Design */
@media (max-width: 991.98px) {
    .hero-title {
        font-size: 3rem;
    }
    
    .section-title {
        font-size: 2.5rem;
    }
    
    .hero-stats {
        gap: 2rem;
        justify-content: center;
    }
    
    .hero-buttons {
        justify-content: center;
    }
    
    .form-group-modern {
        flex-direction: column;
    }
}

@media (max-width: 767.98px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .hero-3d-container {
        height: 300px;
    }
    
    .floating-device {
        width: 80px;
        height: 80px;
    }
    
    .device-screen {
        font-size: 2rem;
    }
    
    .hero-center-orb {
        width: 120px;
        height: 120px;
    }
    
    .orb-inner {
        font-size: 2.5rem;
    }
    
    .brands-container {
        justify-content: center;
    }
    
    .newsletter-container {
        padding: 2rem;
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

[data-aos="zoom-in"] {
    transform: scale(0.8);
}

[data-aos].aos-animate {
    opacity: 1;
    transform: translateY(0) translateX(0) scale(1);
}

/* AJOUTEZ CES STYLES À LA FIN DE VOTRE <style> EXISTANT */

/* STYLES CHATBOT */
.chatbot-widget {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 1000;
}

.chatbot-trigger {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    box-shadow: 0 10px 30px rgba(103, 126, 234, 0.4);
    transition: all 0.3s ease;
    position: relative;
    animation: chatbot-bounce 2s infinite;
}

.chatbot-trigger:hover {
    transform: scale(1.1);
    box-shadow: 0 15px 40px rgba(103, 126, 234, 0.6);
}

@keyframes chatbot-bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-10px); }
    60% { transform: translateY(-5px); }
}

.chatbot-pulse {
    position: absolute;
    top: -5px;
    left: -5px;
    right: -5px;
    bottom: -5px;
    border: 2px solid rgba(103, 126, 234, 0.6);
    border-radius: 50%;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        transform: scale(1);
        opacity: 1;
    }
    100% {
        transform: scale(1.3);
        opacity: 0;
    }
}

.chatbot-modal {
    position: fixed;
    bottom: 100px;
    right: 30px;
    width: 400px;
    height: 500px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    z-index: 999;
    display: none;
    flex-direction: column;
    overflow: hidden;
    animation: chatbot-slide-up 0.3s ease;
}

@keyframes chatbot-slide-up {
    from {
        opacity: 0;
        transform: translateY(20px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.chatbot-modal.active {
    display: flex;
}

.chatbot-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 1rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.chatbot-header-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.chatbot-avatar {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.chatbot-title h4 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
}

.chatbot-title p {
    margin: 0;
    font-size: 0.8rem;
    opacity: 0.9;
}

.chatbot-close {
    background: none;
    border: none;
    color: white;
    font-size: 1.2rem;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 50%;
    transition: background 0.3s ease;
}

.chatbot-close:hover {
    background: rgba(255, 255, 255, 0.2);
}

.chatbot-messages {
    flex: 1;
    padding: 1rem;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    background: rgba(248, 250, 252, 0.8);
}

.message {
    display: flex;
    gap: 0.75rem;
    align-items: flex-start;
}

.message.user-message {
    flex-direction: row-reverse;
}

.message-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.bot-message .message-avatar {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}

.user-message .message-avatar {
    background: linear-gradient(135deg, #f093fb, #f5576c);
    color: white;
}

.message-content {
    max-width: 80%;
    padding: 0.75rem 1rem;
    border-radius: 18px;
    font-size: 0.9rem;
    line-height: 1.4;
}

.bot-message .message-content {
    background: white;
    color: #374151;
    border-bottom-left-radius: 6px;
}

.user-message .message-content {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-bottom-right-radius: 6px;
}

.chatbot-input {
    padding: 1rem;
    background: white;
    border-top: 1px solid rgba(0, 0, 0, 0.1);
}

.chatbot-input form {
    display: flex;
    gap: 0.75rem;
    align-items: center;
}

.chatbot-input input {
    flex: 1;
    padding: 0.75rem 1rem;
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 25px;
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.3s ease;
}

.chatbot-input input:focus {
    border-color: #667eea;
}

.chatbot-input button {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s ease;
}

.chatbot-input button:hover {
    transform: scale(1.1);
}

/* Responsive pour le chatbot */
@media (max-width: 767.98px) {
    .chatbot-modal {
        bottom: 100px;
        right: 15px;
        left: 15px;
        width: auto;
        height: 400px;
    }
    
    .chatbot-widget {
        bottom: 20px;
        right: 20px;
    }
}
</style>

<!-- Scripts pour les animations -->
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
    
    // Effet de parallaxe simple pour les orbes
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const orbs = document.querySelectorAll('.hero-gradient-orb');
        
        orbs.forEach((orb, index) => {
            const speed = 0.5 + (index * 0.1);
            orb.style.transform = `translateY(${scrolled * speed}px)`;
        });
    });
    
    // Animation du compteur (simulation)
    function animateCounter(element, target) {
        let current = 0;
        const increment = target / 100;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current) + (target >= 1000 ? 'K+' : target === 24 ? '/7' : '+');
        }, 20);
    }
    
    // Démarrer l'animation des compteurs quand ils sont visibles
    const statNumbers = document.querySelectorAll('.stat-number');
    const statObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const text = entry.target.textContent;
                const number = parseInt(text.replace(/[^0-9]/g, ''));
                animateCounter(entry.target, number);
                statObserver.unobserve(entry.target);
            }
        });
    });
    
    statNumbers.forEach(stat => {
        statObserver.observe(stat);
    });
});

// AJOUTEZ CES FONCTIONS À LA FIN DE VOTRE <script> EXISTANT

// Fonctions pour le chatbot
function toggleChatbot() {
    const modal = document.getElementById('chatbot-modal');
    modal.classList.toggle('active');
}

// Gestion du formulaire de chat
document.getElementById('chatbot-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const input = document.getElementById('chatbot-message-input');
    const message = input.value.trim();
    
    if (!message) return;
    
    // Ajouter le message de l'utilisateur
    addMessage(message, 'user');
    input.value = '';
    
    // Ajouter un indicateur de frappe
    addTypingIndicator();
    
    try {
        const response = await fetch('/chatbot/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ message: message })
        });
        
        const data = await response.json();
        
        // Supprimer l'indicateur de frappe
        removeTypingIndicator();
        
        // Ajouter la réponse du bot
        addMessage(data.response, 'bot');
        
    } catch (error) {
        removeTypingIndicator();
        addMessage('Désolé, une erreur est survenue. Veuillez réessayer.', 'bot');
    }
});

function addMessage(message, sender) {
    const messagesContainer = document.getElementById('chatbot-messages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${sender}-message`;
    
    const avatarIcon = sender === 'user' ? 'fas fa-user' : 'fas fa-robot';
    
    messageDiv.innerHTML = `
        <div class="message-avatar">
            <i class="${avatarIcon}"></i>
        </div>
        <div class="message-content">
            <p>${message}</p>
        </div>
    `;
    
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function addTypingIndicator() {
    const messagesContainer = document.getElementById('chatbot-messages');
    const typingDiv = document.createElement('div');
    typingDiv.id = 'typing-indicator';
    typingDiv.className = 'message bot-message';
    typingDiv.innerHTML = `
        <div class="message-avatar">
            <i class="fas fa-robot"></i>
        </div>
        <div class="message-content">
            <p style="opacity: 0.7;">Assistant tape...</p>
        </div>
    `;
    messagesContainer.appendChild(typingDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function removeTypingIndicator() {
    const typingIndicator = document.getElementById('typing-indicator');
    if (typingIndicator) {
        typingIndicator.remove();
    }
}

// Fermer le chatbot en cliquant à l'extérieur
document.addEventListener('click', function(e) {
    const modal = document.getElementById('chatbot-modal');
    const widget = document.getElementById('chatbot-widget');
    
    if (modal.classList.contains('active') && 
        !modal.contains(e.target) && 
        !widget.contains(e.target)) {
        modal.classList.remove('active');
    }
});
</script>

<!-- Widget Chatbot Flottant -->
<div id="chatbot-widget" class="chatbot-widget">
    <div class="chatbot-trigger" onclick="toggleChatbot()">
        <i class="fas fa-comments"></i>
        <div class="chatbot-pulse"></div>
    </div>
</div>

<!-- Modal Chatbot -->
<div id="chatbot-modal" class="chatbot-modal">
    <div class="chatbot-container">
        <!-- Header du Chatbot -->
        <div class="chatbot-header">
            <div class="chatbot-header-info">
                <div class="chatbot-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="chatbot-title">
                    <h4>Assistant ElectroShop</h4>
                    <p>Spécialiste en produits électroniques</p>
                </div>
            </div>
            <button class="chatbot-close" onclick="toggleChatbot()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <!-- Messages du Chatbot -->
        <div id="chatbot-messages" class="chatbot-messages">
            <div class="message bot-message">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content">
                    <p>Bonjour ! Je suis votre assistant pour les produits électroniques. Comment puis-je vous aider ?</p>
                </div>
            </div>
        </div>
        
        <!-- Input du Chatbot -->
        <div class="chatbot-input">
            <form id="chatbot-form">
                <input type="text" id="chatbot-message-input" placeholder="Tapez votre message..." required>
                <button type="submit">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
