@extends('layouts.app')

@section('title', 'Panier')

@section('content')
<div class="bg-light py-5 min-vh-100">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-3 text-dark">🛒 Votre panier</h1>
            <p class="text-muted">Vérifiez vos articles avant de finaliser votre commande</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('cart') && count(session('cart')) > 0)
            <div class="card shadow">
                <!-- Section Articles -->
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h2 class="h4 mb-0">Articles ({{ count(session('cart')) }})</h2>
                    <form method="POST" action="{{ route('cart.clear') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm" 
                                onclick="return confirm('Êtes-vous sûr de vouloir vider complètement le panier ?')"
                                title="Vider le panier">
                            <i class="fas fa-trash me-1"></i>
                            Vider le panier
                        </button>
                    </form>
                </div>
                                
                <div class="card-body">
                    @php $total = 0; @endphp
                    @foreach(session('cart') as $id => $item)
                        @php $total += $item['price'] * $item['quantity']; @endphp
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <div class="d-flex align-items-center flex-grow-1">
                                <div class="bg-primary bg-opacity-10 rounded p-3 me-3">
                                    <i class="fas fa-mobile-alt text-primary fs-4"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="mb-1 fw-semibold">{{ $item['name'] }}</h5>
                                    <small class="text-muted">{{ $item['quantity'] }} × {{ $item['price'] }} XOF</small>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center gap-3">
                                <!-- Prix total de l'article -->
                                <div class="h4 fw-bold text-primary mb-0">
                                    {{ $item['quantity'] * $item['price'] }} XOF
                                </div>
                                
                                <!-- Bouton supprimer l'article individuel -->
                                <form method="POST" action="{{ route('cart.remove') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $id }}">
                                    <button type="submit" class="btn btn-outline-danger btn-sm" 
                                            onclick="return confirm('Supprimer cet article du panier ?')"
                                            title="Supprimer cet article">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Section Résumé -->
                <div class="card-footer bg-light">
                    <h5 class="fw-semibold mb-4">Résumé</h5>
                                        
                    <div class="mb-4">
                        <div class="d-flex justify-content-between text-muted mb-2">
                            <span>Sous-total</span>
                            <span>{{ $total }} XOF</span>
                        </div>
                        <div class="d-flex justify-content-between text-success mb-2">
                            <span>Livraison</span>
                            <span>Gratuite</span>
                        </div>
                    </div>
                                        
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mb-4">
                        <span class="h5 fw-bold mb-0">Total</span>
                        <span class="h4 fw-bold text-primary mb-0">{{ $total }} XOF</span>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="d-grid gap-2 d-md-flex mb-3">
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg flex-md-fill">
                            🧾 Passer à la commande
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-lg flex-md-fill">
                            ← Continuer mes achats
                        </a>
                    </div>

                    <!-- Bouton Vider le panier (version alternative en bas) -->
                    <div class="d-grid">
                        <form method="POST" action="{{ route('cart.clear') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100" 
                                    onclick="return confirm('Êtes-vous sûr de vouloir vider complètement le panier ?')">
                                <i class="fas fa-trash me-2"></i>
                                Vider complètement le panier
                            </button>
                        </form>
                    </div>
                                        
                    <!-- Infos supplémentaires -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="row g-3 text-muted small">
                            <div class="col-md-4 d-flex align-items-center">
                                <i class="fas fa-truck text-success me-2"></i>
                                Livraison gratuite
                            </div>
                            <div class="col-md-4 d-flex align-items-center">
                                <i class="fas fa-shield-alt text-primary me-2"></i>
                                Paiement sécurisé
                            </div>
                            <div class="col-md-4 d-flex align-items-center">
                                <i class="fas fa-undo text-warning me-2"></i>
                                Retours 30 jours
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card shadow text-center py-5">
                <div class="card-body">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                        <i class="fas fa-shopping-cart text-muted fs-1"></i>
                    </div>
                    <h2 class="fw-bold mb-3">Votre panier est vide</h2>
                    <p class="text-muted mb-4">Découvrez nos produits électroniques de qualité</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>
                        Voir nos produits
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
