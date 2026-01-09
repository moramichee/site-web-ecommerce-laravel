@extends('layouts.app')

@section('title', 'Finaliser votre commande')

@section('content')
<div class="bg-light py-5 min-vh-100">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-3">Finaliser votre commande</h1>
            <p class="text-muted">Remplissez les informations ci-dessous pour compléter votre achat</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Formulaire standard pour saisir les adresses --}}
        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
            @csrf

            {{-- Adresse de livraison --}}
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Adresse de livraison</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="shipping_address" class="form-label fw-semibold">Adresse complète *</label>
                        <textarea name="shipping_address" id="shipping_address" rows="3" required
                            class="form-control @error('shipping_address') is-invalid @enderror">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Adresse de facturation --}}
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Adresse de facturation</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" id="same-address" class="form-check-input">
                            <label class="form-check-label" for="same-address">
                                Identique à l'adresse de livraison
                            </label>
                        </div>
                    </div>
                    
                    <div id="billing-fields">
                        <div class="mb-3">
                            <label for="billing_address" class="form-label fw-semibold">Adresse complète</label>
                            <textarea name="billing_address" id="billing_address" rows="3"
                                class="form-control @error('billing_address') is-invalid @enderror">{{ old('billing_address') }}</textarea>
                            @error('billing_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Méthode de paiement --}}
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Méthode de paiement</h4>
                </div>
                <div class="card-body">
                    <div class="form-check p-3 border rounded">
                        <input type="radio" name="payment_method" value="kkiapay" class="form-check-input" id="payment-kkiapay">
                        <label class="form-check-label fw-semibold" for="payment-kkiapay">
                            <i class="fas fa-wallet me-2"></i>Kkiapay
                        </label>
                    </div>
                    {{-- Ici tu peux ajouter d'autres méthodes si nécessaire --}}
                </div>
            </div>

            {{-- Notes --}}
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Notes de commande</h4>
                </div>
                <div class="card-body">
                    <textarea name="notes" id="notes" rows="3" placeholder="Instructions spéciales pour la livraison..."
                        class="form-control">{{ old('notes') }}</textarea>
                </div>
            </div>

            {{-- Résumé de la commande --}}
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Résumé de la commande</h4>
                </div>
                <div class="card-body">
                    @php $total = 0; @endphp
                    @foreach($cart as $item)
                        @php $total += $item['price'] * $item['quantity']; @endphp
                        <div class="d-flex justify-content-between pb-3 border-bottom mb-3">
                            <div>
                                <h6 class="fw-semibold mb-1">{{ $item['name'] }}</h6>
                                <small class="text-muted">{{ $item['quantity'] }} × {{ number_format($item['price'], 2) }} X0F</small>
                            </div>
                            <div class="fw-bold">
                                {{ number_format($item['quantity'] * $item['price'], 2) }} X0F
                            </div>
                        </div>
                    @endforeach

                    <div class="mb-4">
                        <div class="d-flex justify-content-between text-muted mb-2">
                            <span>Sous-total</span>
                            <span>{{ number_format($total, 2) }} X0F</span>
                        </div>
                        <div class="d-flex justify-content-between text-success mb-2">
                            <span>Livraison</span>
                            <span>Gratuite</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mb-4">
                        <span class="h5 fw-bold mb-0">Total</span>
                        <span class="h4 fw-bold text-primary mb-0">{{ number_format($total, 2) }} x0F</span>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg" id="confirm-btn">
                            <i class="fas fa-check me-2"></i>Confirmer la commande
                        </button>
                    </div>
                    
                    <p class="text-muted small mt-3 text-center">
                        En passant commande, vous acceptez nos <a href="#" class="text-primary">conditions générales de vente</a>
                    </p>
                </div>
            </div>
        </form>

        {{-- Conteneur pour Kkiapay --}}
        <div id="kkiapay-container" style="display:none; text-align:center; margin-top:30px;">
            <h4>Paiement via Kkiapay</h4>
            <button id="kkiapay-btn" class="btn btn-success btn-lg">
                <i class="fas fa-wallet me-2"></i>Payer avec Kkiapay
            </button>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sameAddressCheckbox = document.getElementById('same-address');
    const shippingAddress = document.getElementById('shipping_address');
    const billingAddress = document.getElementById('billing_address');
    const billingFields = document.getElementById('billing-fields');
    const form = document.getElementById('checkout-form');
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const kkiapayContainer = document.getElementById('kkiapay-container');
    const kkiapayBtn = document.getElementById('kkiapay-btn');

    // Synchroniser les adresses
    sameAddressCheckbox.addEventListener('change', function() {
        if (this.checked) {
            billingAddress.value = shippingAddress.value;
            billingFields.style.opacity = '0.5';
        } else {
            billingFields.style.opacity = '1';
        }
    });

    shippingAddress.addEventListener('input', function() {
        if (sameAddressCheckbox.checked) {
            billingAddress.value = this.value;
        }
    });

    // Afficher le bouton Kkiapay
    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'kkiapay') {
                form.style.display = 'none';
                kkiapayContainer.style.display = 'block';
            } else {
                form.style.display = 'block';
                kkiapayContainer.style.display = 'none';
            }
        });
    });

    // Rediriger vers la page Kkiapay après soumission du formulaire
    kkiapayBtn.addEventListener('click', function() {
        form.submit(); // la route store() va créer la commande puis rediriger vers kkiapay.blade.php
    });
});
</script>
@endsection
