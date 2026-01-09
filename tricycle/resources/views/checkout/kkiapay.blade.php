@extends('layouts.app')

@section('title', 'Paiement Kkiapay')

@section('content')
<div class="bg-light py-5 min-vh-100">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-3">Paiement de votre commande</h1>
            <p class="text-muted">
                Vous allez être redirigé vers Kkiapay pour finaliser le paiement de votre commande #{{ $order->id }}
            </p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Résumé de la commande</h4>
            </div>
            <div class="card-body">
                @php $total = 0; @endphp
                @foreach($order->orderItems as $item)
                    @php $total += $item->price * $item->quantity; @endphp
                    <div class="d-flex justify-content-between pb-3 border-bottom mb-3">
                        <div>
                            <h6 class="fw-semibold mb-1">{{ $item->product->name }}</h6>
                            <small class="text-muted">{{ $item->quantity }} × {{ $item->price }} XOF</small>
                        </div>
                        <div class="fw-bold">
                            {{ $item->quantity * $item->price }} XOF
                        </div>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between text-success mb-2">
                    <span>Livraison</span>
                    <span>Gratuite</span>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top mb-4">
                    <span class="h5 fw-bold mb-0">Total</span>
                    <span class="h4 fw-bold text-primary mb-0">{{ $total }} XOF</span>
                </div>

                <div class="d-grid">
                    <button type="button" id="payBtn" class="btn btn-success btn-lg">
                        💳 Payer maintenant avec Kkiapay
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SDK Kkiapay --}}
<script src="https://cdn.kkiapay.me/k.js"></script>
<script>
document.getElementById('payBtn').addEventListener('click', function() {
    // Le montant en entier, pas de virgule
    const amount = parseInt(@json($order->total_amount), 10); // XOF ne supporte pas les décimales
    const transactionId = "order_{{ $order->id }}_{{ time() }}";
    const userName = @json(auth()->user()->name);
    const userEmail = @json(auth()->user()->email);
    const userPhone = @json(auth()->user()->phone ?? '22961000000');

    openKkiapayWidget({
        amount: amount,
        key: "{{ env('KKIAPAY_PUBLIC_KEY') }}",
        transaction_id: transactionId,
        sandbox: {{ env('KKIAPAY_SANDBOX', true) ? 'true' : 'false' }},
        name: userName,
        email: userEmail,
        phone: userPhone,
        position: "center",
        theme: "green",
        callback_url: "{{ route('checkout.kkiapay.callback') }}",
        metadata: {
            order_id: {{ $order->id }},
            user_id: {{ auth()->id() }}
        }
    });
});
</script>
@endsection
