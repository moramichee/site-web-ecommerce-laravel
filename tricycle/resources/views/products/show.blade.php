@extends('layouts.app')

@section('title', $product->name)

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
                    <a href="{{ route('products.index') }}">Produits</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('categories.show', $product->category) }}">{{ $product->category->name }}</a>
                </li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>
    </div>
</section>

<div class="container py-5">
    <div class="row">
        <!-- Galerie d'images -->
        <div class="col-lg-6 mb-4">
            <div class="product-gallery" data-aos="fade-up">
                <div class="main-image">
                    <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/500x400/667eea/ffffff?text=Produit' }}" 
                         alt="{{ $product->name }}" id="mainProductImage" class="img-fluid">
                    <div class="image-zoom-overlay">
                        <i class="fas fa-search-plus"></i>
                    </div>
                </div>
                
                <div class="thumbnail-gallery">
                    <div class="thumbnail active">
                        <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/100x100/667eea/ffffff?text=1' }}" 
                             alt="{{ $product->name }}">
                    </div>
                    <div class="thumbnail">
                        <img src="https://via.placeholder.com/100x100/764ba2/ffffff?text=2" alt="Vue 2">
                    </div>
                    <div class="thumbnail">
                        <img src="https://via.placeholder.com/100x100/4facfe/ffffff?text=3" alt="Vue 3">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Informations du produit -->
        <div class="col-lg-6">
            <div class="product-details" data-aos="fade-up" data-aos-delay="200">
                <!-- Header -->
                <div class="product-header">
                    <div class="product-badges">
                        @if($product->created_at->diffInDays() < 30)
                            <span class="badge badge-new">Nouveau</span>
                        @endif
                        @if($product->stock < 5 && $product->stock > 0)
                            <span class="badge badge-limited">Stock limité</span>
                        @endif
                    </div>
                    
                    <h1 class="product-title">{{ $product->name }}</h1>
                    
                    <div class="product-meta">
                        <span class="product-category">
                            <i class="fas fa-tag"></i>
                            <a href="{{ route('categories.show', $product->category) }}">{{ $product->category->name }}</a>
                        </span>
                        <span class="product-sku">
                            <i class="fas fa-barcode"></i>
                            SKU: {{ $product->id }}
                        </span>
                    </div>
                </div>
                
                <!-- Rating -->
                <div class="product-rating-section">
                    <div class="rating-stars">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= 4 ? 'active' : '' }}"></i>
                        @endfor
                    </div>
                    <span class="rating-text">(4.5/5 - 24 avis)</span>
                    <a href="#reviews" class="rating-link">Voir les avis</a>
                </div>
                
                <!-- Prix -->
                <div class="product-pricing">
                    <div class="price-main">
                        <span class="current-price">{{ number_format($product->price, 2, ',', ' ') }} X0F</span>
                        <span class="price-tax">TTC</span>
                    </div>
                    <div class="price-savings">
                        <span class="savings-text">Économisez jusqu'à 15% avec nos offres groupées</span>
                    </div>
                </div>
                
                <!-- Description courte -->
                <div class="product-description">
                    <p>{{ $product->description }}</p>
                </div>
                
                <!-- Disponibilité -->
                <div class="product-availability">
                    @if($product->stock > 10)
                        <div class="availability-item in-stock">
                            <i class="fas fa-check-circle"></i>
                            <span>En stock ({{ $product->stock }} disponibles)</span>
                        </div>
                    @elseif($product->stock > 0)
                        <div class="availability-item limited-stock">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>Stock limité ({{ $product->stock }} disponibles)</span>
                        </div>
                    @else
                        <div class="availability-item out-of-stock">
                            <i class="fas fa-times-circle"></i>
                            <span>Rupture de stock</span>
                        </div>
                    @endif
                    
                    <div class="availability-item">
                        <i class="fas fa-truck"></i>
                        <span>Livraison gratuite dès 50€</span>
                    </div>
                    
                    <div class="availability-item">
                        <i class="fas fa-undo"></i>
                        <span>Retours gratuits sous 30 jours</span>
                    </div>
                </div>
                
                <!-- Actions d'achat -->
                <div class="product-actions">
                    <form id="add-to-cart-form" action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <div class="quantity-selector">
                            <label class="quantity-label">Quantité:</label>
                            <div class="quantity-controls">
                                <button class="quantity-btn" type="button" id="decrease-quantity">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" class="quantity-input" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                                <button class="quantity-btn" type="button" id="increase-quantity">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="action-buttons">
                            <button type="submit" class="btn-modern btn-primary btn-add-cart" {{ $product->stock == 0 ? 'disabled' : '' }}>
                                <i class="fas fa-shopping-cart"></i>
                                <span>{{ $product->stock == 0 ? 'Rupture de stock' : 'Ajouter au panier' }}</span>
                            </button>
                            
                            <button type="button" class="btn-modern btn-outline btn-wishlist">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </form>
                    
                    <div class="secondary-actions">
                        <button class="btn-modern btn-outline btn-compare">
                            <i class="fas fa-balance-scale"></i>
                            <span>Comparer</span>
                        </button>
                        
                        <div class="share-buttons">
                            <span class="share-label">Partager:</span>
                            <button class="share-btn facebook" title="Partager sur Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </button>
                            <button class="share-btn twitter" title="Partager sur Twitter">
                                <i class="fab fa-twitter"></i>
                            </button>
                            <button class="share-btn whatsapp" title="Partager sur WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Garanties et services -->
                <div class="product-guarantees">
                    <div class="guarantee-item">
                        <i class="fas fa-shield-alt"></i>
                        <div class="guarantee-content">
                            <h6>Garantie 2 ans</h6>
                            <p>Garantie constructeur incluse</p>
                        </div>
                    </div>
                    
                    <div class="guarantee-item">
                        <i class="fas fa-tools"></i>
                        <div class="guarantee-content">
                            <h6>Support technique</h6>
                            <p>Assistance 7j/7 par téléphone</p>
                        </div>
                    </div>
                    
                    <div class="guarantee-item">
                        <i class="fas fa-medal"></i>
                        <div class="guarantee-content">
                            <h6>Produit authentique</h6>
                            <p>100% original et certifié</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Onglets d'informations -->
    <div class="product-tabs-section" data-aos="fade-up">
        <div class="tabs-container">
            <ul class="nav nav-tabs modern-tabs" id="productTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button">
                        <i class="fas fa-info-circle"></i>
                        Description
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="specifications-tab" data-bs-toggle="tab" data-bs-target="#specifications" type="button">
                        <i class="fas fa-cogs"></i>
                        Caractéristiques
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button">
                        <i class="fas fa-star"></i>
                        Avis (24)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button">
                        <i class="fas fa-truck"></i>
                        Livraison
                    </button>
                </li>
            </ul>
            
            <div class="tab-content modern-tab-content" id="productTabsContent">
                <!-- Description -->
                <div class="tab-pane fade show active" id="description" role="tabpanel">
                    <div class="tab-content-wrapper">
                        <h4>Description détaillée</h4>
                        <p>{{ $product->description }}</p>
                        
                        <div class="description-features">
                            <h5>Points forts:</h5>
                            <ul class="features-list">
                                <li><i class="fas fa-check"></i> Design moderne et élégant</li>
                                <li><i class="fas fa-check"></i> Performance exceptionnelle</li>
                                <li><i class="fas fa-check"></i> Facilité d'utilisation</li>
                                <li><i class="fas fa-check"></i> Rapport qualité-prix optimal</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Caractéristiques -->
                <div class="tab-pane fade" id="specifications" role="tabpanel">
                    <div class="tab-content-wrapper">
                        <h4>Caractéristiques techniques</h4>
                        <div class="specifications-table">
                            <div class="spec-row">
                                <div class="spec-label">Marque</div>
                                <div class="spec-value">ElectroTech</div>
                            </div>
                            <div class="spec-row">
                                <div class="spec-label">Modèle</div>
                                <div class="spec-value">ET-{{ $product->id }}</div>
                            </div>
                            <div class="spec-row">
                                <div class="spec-label">Dimensions</div>
                                <div class="spec-value">30 x 20 x 10 cm</div>
                            </div>
                            <div class="spec-row">
                                <div class="spec-label">Poids</div>
                                <div class="spec-value">1.2 kg</div>
                            </div>
                            <div class="spec-row">
                                <div class="spec-label">Garantie</div>
                                <div class="spec-value">2 ans constructeur</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Avis -->
                <div class="tab-pane fade" id="reviews" role="tabpanel">
                    <div class="tab-content-wrapper">
                        <div class="reviews-summary">
                            <div class="rating-overview">
                                <div class="rating-score">
                                    <span class="score-number">4.5</span>
                                    <div class="score-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= 4 ? 'active' : '' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="score-text">Basé sur 24 avis</span>
                                </div>
                                
                                <div class="rating-breakdown">
                                    <div class="rating-bar">
                                        <span class="rating-label">5 étoiles</span>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 60%"></div>
                                        </div>
                                        <span class="rating-count">15</span>
                                    </div>
                                    <div class="rating-bar">
                                        <span class="rating-label">4 étoiles</span>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 25%"></div>
                                        </div>
                                        <span class="rating-count">6</span>
                                    </div>
                                    <div class="rating-bar">
                                        <span class="rating-label">3 étoiles</span>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 10%"></div>
                                        </div>
                                        <span class="rating-count">2</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="reviews-list">
                            <div class="review-item">
                                <div class="review-header">
                                    <div class="reviewer-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="reviewer-info">
                                        <h6 class="reviewer-name">Jean Dupont</h6>
                                        <div class="review-rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star active"></i>
                                            @endfor
                                        </div>
                                        <span class="review-date">Il y a 2 jours</span>
                                    </div>
                                </div>
                                <div class="review-content">
                                    <p>Excellent produit ! La qualité est au rendez-vous et la livraison a été très rapide. Je recommande vivement cet article.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Livraison -->
                <div class="tab-pane fade" id="shipping" role="tabpanel">
                    <div class="tab-content-wrapper">
                        <div class="shipping-options">
                            <div class="shipping-option">
                                <div class="shipping-icon">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="shipping-info">
                                    <h5>Livraison standard</h5>
                                    <p>3-5 jours ouvrables - Gratuite dès 50€</p>
                                    <span class="shipping-price">4,99 X0F</span>
                                </div>
                            </div>
                            
                            <div class="shipping-option">
                                <div class="shipping-icon">
                                    <i class="fas fa-shipping-fast"></i>
                                </div>
                                <div class="shipping-info">
                                    <h5>Livraison express</h5>
                                    <p>1-2 jours ouvrables</p>
                                    <span class="shipping-price">9,99 X0F</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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

/* Product Gallery */
.product-gallery {
    position: sticky;
    top: 2rem;
}

.main-image {
    position: relative;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    overflow: hidden;
    margin-bottom: 1.5rem;
    transition: all 0.3s ease;
}

.main-image:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.main-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    transition: all 0.6s ease;
}

.image-zoom-overlay {
    position: absolute;
    top: 1rem;
    right: 1rem;
    width: 45px;
    height: 45px;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(10px);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    opacity: 0;
}

.main-image:hover .image-zoom-overlay {
    opacity: 1;
}

.image-zoom-overlay:hover {
    background: rgba(0, 0, 0, 0.9);
    transform: scale(1.1);
}

.thumbnail-gallery {
    display: flex;
    gap: 0.75rem;
    overflow-x: auto;
    padding: 0.5rem 0;
}

.thumbnail {
    flex-shrink: 0;
    width: 80px;
    height: 80px;
    border-radius: 15px;
    overflow: hidden;
    border: 2px solid transparent;
    cursor: pointer;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
}

.thumbnail.active {
    border-color: #667eea;
    box-shadow: 0 0 20px rgba(103, 126, 234, 0.4);
}

.thumbnail:hover {
    transform: translateY(-3px);
    border-color: rgba(103, 126, 234, 0.5);
}

.thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Product Details */
.product-details {
    padding-left: 2rem;
}

.product-header {
    margin-bottom: 2rem;
}

.product-badges {
    margin-bottom: 1.5rem;
}

.badge {
    display: inline-block;
    padding: 0.4rem 1rem;
    border-radius: 25px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-right: 0.75rem;
}

.badge-new {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.badge-limited {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.product-title {
    font-size: 2.5rem;
    font-weight: 900;
    color: var(--text-primary);
    margin-bottom: 1.5rem;
    line-height: 1.2;
}

.product-meta {
    display: flex;
    gap: 2rem;
    margin-bottom: 1.5rem;
}

.product-category,
.product-sku {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
}

.product-category a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.product-category a:hover {
    color: #4facfe;
    text-decoration: underline;
}

/* Rating Section */
.product-rating-section {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
}

.rating-stars {
    display: flex;
    gap: 0.25rem;
}

.rating-stars i {
    color: #374151;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.rating-stars i.active {
    color: #fbbf24;
}

.rating-text {
    font-weight: 500;
    color: var(--text-primary);
}

.rating-link {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.rating-link:hover {
    color: #4facfe;
    text-decoration: underline;
}

/* Pricing */
.product-pricing {
    margin-bottom: 2rem;
}

.price-main {
    display: flex;
    align-items: baseline;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
}

.current-price {
    font-size: 3rem;
    font-weight: 900;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.price-tax {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
}

.price-savings {
    color: #10b981;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Description */
.product-description {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    border-left: 4px solid #667eea;
}

.product-description p {
    margin: 0;
    color: var(--text-primary);
    line-height: 1.6;
}

/* Availability */
.product-availability {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
}

.availability-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
    font-weight: 500;
}

.availability-item:last-child {
    margin-bottom: 0;
}

.availability-item.in-stock {
    color: #10b981;
}

.availability-item.limited-stock {
    color: #f59e0b;
}

.availability-item.out-of-stock {
    color: #ef4444;
}

.availability-item:not(.in-stock):not(.limited-stock):not(.out-of-stock) {
    color: rgba(255, 255, 255, 0.8);
}

/* Product Actions */
.product-actions {
    margin-bottom: 2rem;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.quantity-label {
    font-weight: 600;
    color: var(--text-primary);
}

.quantity-controls {
    display: flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 15px;
    overflow: hidden;
}

.quantity-btn {
    width: 45px;
    height: 45px;
    border: none;
    background: transparent;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.quantity-btn:hover {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}

.quantity-input {
    width: 60px;
    height: 45px;
    border: none;
    text-align: center;
    font-weight: 600;
    background: transparent;
    color: var(--text-primary);
}

.quantity-input:focus {
    outline: none;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.btn-add-cart {
    flex: 1;
    justify-content: center;
    padding: 1rem 2rem;
}

.btn-add-cart:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}

.btn-wishlist {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-wishlist:hover {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    border-color: #ef4444;
    color: white;
}

.secondary-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.btn-compare {
    padding: 0.75rem 1.5rem;
}

.share-buttons {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.share-label {
    font-weight: 500;
    color: rgba(255, 255, 255, 0.7);
}

.share-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.share-btn.facebook {
    background: #1877f2;
}

.share-btn.twitter {
    background: #1da1f2;
}

.share-btn.whatsapp {
    background: #25d366;
}

.share-btn:hover {
    transform: translateY(-3px) scale(1.1);
}

/* Guarantees */
.product-guarantees {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
}

.guarantee-item {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.guarantee-item i {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
}

.guarantee-content h6 {
    margin: 0 0 0.25rem 0;
    font-weight: 600;
    color: var(--text-primary);
}

.guarantee-content p {
    margin: 0;
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
}

/* Product Tabs */
.product-tabs-section {
    margin-top: 4rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    overflow: hidden;
}

.tabs-container {
    width: 100%;
}

.modern-tabs {
    border-bottom: 2px solid rgba(255, 255, 255, 0.1);
    background: rgba(255, 255, 255, 0.05);
    margin: 0;
}

.modern-tabs .nav-item {
    margin: 0;
}

.modern-tabs .nav-link {
    border: none;
    border-radius: 0;
    padding: 1.5rem 2rem;
    color: rgba(255, 255, 255, 0.7);
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: transparent;
}

.modern-tabs .nav-link:hover {
    color: #667eea;
    background: rgba(103, 126, 234, 0.1);
}

.modern-tabs .nav-link.active {
    color: #667eea;
    background: rgba(255, 255, 255, 0.1);
    border-bottom: 3px solid #667eea;
}

.modern-tab-content {
    background: transparent;
}

.tab-content-wrapper {
    padding: 2rem;
}

.tab-content-wrapper h4 {
    color: var(--text-primary);
    margin-bottom: 1.5rem;
    font-weight: 700;
}

.tab-content-wrapper h5 {
    color: var(--text-primary);
    margin-bottom: 1rem;
    font-weight: 600;
}

/* Description Features */
.description-features {
    margin-top: 2rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
}

.features-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.features-list li {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
    color: var(--text-primary);
}

.features-list li i {
    color: #10b981;
    font-size: 1.1rem;
}

/* Specifications */
.specifications-table {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.spec-row {
    display: flex;
    padding: 1rem 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
}

.spec-row:nth-child(even) {
    background: rgba(255, 255, 255, 0.08);
}

.spec-label {
    flex: 1;
    font-weight: 600;
    color: var(--text-primary);
}

.spec-value {
    flex: 2;
    color: rgba(255, 255, 255, 0.8);
}

/* Reviews */
.reviews-summary {
    margin-bottom: 2rem;
    padding: 2rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
}

.rating-overview {
    display: flex;
    gap: 3rem;
    align-items: center;
}

.rating-score {
    text-align: center;
}

.score-number {
    font-size: 3.5rem;
    font-weight: 900;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: block;
    line-height: 1;
}

.score-stars {
    margin: 0.5rem 0;
}

.score-stars i {
    color: #fbbf24;
    font-size: 1.2rem;
}

.score-text {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
}

.rating-breakdown {
    flex: 1;
}

.rating-bar {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 0.75rem;
}

.rating-label {
    width: 80px;
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.7);
}

.progress {
    flex: 1;
    height: 8px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    transition: width 0.6s ease;
}

.rating-count {
    width: 30px;
    text-align: right;
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.7);
}

.reviews-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.review-item {
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
}

.review-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.reviewer-avatar {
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

.reviewer-info {
    flex: 1;
}

.reviewer-name {
    margin: 0 0 0.25rem 0;
    font-weight: 600;
    color: var(--text-primary);
}

.review-rating {
    margin-bottom: 0.25rem;
}

.review-rating i {
    color: #fbbf24;
    font-size: 0.9rem;
}

.review-date {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.85rem;
}

.review-content p {
    margin: 0;
    color: var(--text-primary);
    line-height: 1.6;
}

/* Shipping Options */
.shipping-options {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.shipping-option {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
}

.shipping-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.shipping-info {
    flex: 1;
}

.shipping-info h5 {
    margin: 0 0 0.5rem 0;
    color: var(--text-primary);
}

.shipping-info p {
    margin: 0;
    color: rgba(255, 255, 255, 0.7);
}

.shipping-price {
    font-size: 1.2rem;
    font-weight: 700;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Responsive */
@media (max-width: 991.98px) {
    .product-details {
        padding-left: 0;
        margin-top: 2rem;
    }
    
    .product-title {
        font-size: 2rem;
    }
    
    .current-price {
        font-size: 2.5rem;
    }
    
    .rating-overview {
        flex-direction: column;
        gap: 2rem;
    }
    
    .modern-tabs .nav-link {
        padding: 1rem 1.5rem;
    }
    
    .tab-content-wrapper {
        padding: 1.5rem;
    }
}

@media (max-width: 767.98px) {
    .product-meta {
        flex-direction: column;
        gap: 0.75rem;
    }
    
    .product-rating-section {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .secondary-actions {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }
    
    .product-guarantees {
        gap: 1rem;
    }
    
    .guarantee-item {
        flex-direction: column;
        text-align: center;
        gap: 0.75rem;
    }
    
    .modern-tabs {
        overflow-x: auto;
        flex-wrap: nowrap;
    }
    
    .modern-tabs .nav-link {
        white-space: nowrap;
        padding: 1rem;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .current-price {
        font-size: 2rem;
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
    
    // Gestion de la quantité
    const quantityInput = document.getElementById('quantity');
    const decreaseBtn = document.getElementById('decrease-quantity');
    const increaseBtn = document.getElementById('increase-quantity');
    
    if (decreaseBtn && increaseBtn && quantityInput) {
        decreaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            if (value > 1) {
                quantityInput.value = value - 1;
            }
        });
        
        increaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            let max = parseInt(quantityInput.getAttribute('max'));
            if (value < max) {
                quantityInput.value = value + 1;
            }
        });
    }
    
    // Gestion des miniatures
    const thumbnails = document.querySelectorAll('.thumbnail');
    const mainImage = document.getElementById('mainProductImage');
    
    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', function() {
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            const newSrc = this.querySelector('img').src;
            if (mainImage) {
                mainImage.src = newSrc;
            }
        });
    });
    
    // Gestion du wishlist
    const wishlistBtn = document.querySelector('.btn-wishlist');
    if (wishlistBtn) {
        wishlistBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                this.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
                this.style.borderColor = '#ef4444';
                this.style.color = 'white';
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                this.style.background = '';
                this.style.borderColor = '';
                this.style.color = '';
            }
        });
    }
    
    // Gestion du partage
    const shareButtons = document.querySelectorAll('.share-btn');
    shareButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const platform = this.classList.contains('facebook') ? 'facebook' : 
                           this.classList.contains('twitter') ? 'twitter' : 'whatsapp';
            
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            
            let shareUrl = '';
            switch(platform) {
                case 'facebook':
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                    break;
                case 'twitter':
                    shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
                    break;
                case 'whatsapp':
                    shareUrl = `https://wa.me/?text=${title} ${url}`;
                    break;
            }
            
            if (shareUrl) {
                window.open(shareUrl, '_blank', 'width=600,height=400');
            }
        });
    });
    
    // Animation des barres de progression des avis
    const progressBars = document.querySelectorAll('.progress-bar');
    const progressObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const width = entry.target.style.width;
                entry.target.style.width = '0%';
                setTimeout(() => {
                    entry.target.style.width = width;
                }, 100);
            }
        });
    });
    
    progressBars.forEach(bar => progressObserver.observe(bar));
});
</script>
@endsection