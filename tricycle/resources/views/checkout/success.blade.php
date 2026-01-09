@extends('layouts.app')

@section('title', 'Commande confirmée')

@section('content')
<div class="bg-light py-5 min-vh-100">
    <div class="container">
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-check-circle" style="font-size: 4rem;"></i>
                </div>
                <h1 class="display-4 fw-bold mb-2">Commande confirmée !</h1>
                <p class="fs-5 mb-0">Merci pour votre achat</p>
            </div>
            
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <p class="text-muted mb-2">Votre commande a été traitée avec succès.</p>
                    <p class="fw-semibold">Numéro de commande: <span class="text-primary">#{{ $order->id }}</span></p>
                </div>
                
                <div class="border-top border-bottom py-4 mb-4">
                    <h4 class="fw-bold mb-4">Détails de la commande</h4>
                    
                    <div class="mb-4">
                        @foreach($order->orderItems as $item)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="fw-semibold mb-1">{{ $item->product->name }}</h6>
                                    <small class="text-muted">{{ $item->quantity }} × {{ number_format($item->price, 2) }} X0F</small>
                                </div>
                                <div class="fw-bold">
                                    {{ number_format($item->quantity * $item->price, 2) }} X0F
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between text-muted mb-2">
                            <span>Sous-total</span>
                            <span>{{ number_format($order->total_amount, 2) }} X0F</span>
                        </div>
                        <div class="d-flex justify-content-between text-success mb-3">
                            <span>Livraison</span>
                            <span>Gratuite</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <span class="h5 fw-bold mb-0">Total</span>
                            <span class="h4 fw-bold text-primary mb-0">{{ number_format($order->total_amount, 2) }} X0F</span>
                        </div>
                    </div>
                </div>
                
                <div class="mb-5">
                    <h6 class="fw-semibold mb-2">Adresse de livraison</h6>
                    <p class="text-muted mb-0">{{ $order->shipping_address }}</p>
                </div>
                
                <div class="text-center">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>Continuer vos achats
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-home me-2"></i>Retour à l'accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection