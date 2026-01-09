@extends('admin.layouts.app')

@section('title', 'Détails de la commande #' . $order->id)

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Commande #{{ $order->id }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour aux commandes
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <!-- Informations générales -->
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-info-circle me-1"></i>
                    Informations de la commande
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>Détails</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th>ID:</th>
                                    <td>{{ $order->id }}</td>
                                </tr>
                                <tr>
                                    <th>Date:</th>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Statut:</th>
                                    <td>
                                        @if($order->status == 'pending')
                                            <span class="badge bg-warning">En attente</span>
                                        @elseif($order->status == 'processing')
                                            <span class="badge bg-info">En traitement</span>
                                        @elseif($order->status == 'completed')
                                            <span class="badge bg-success">Terminée</span>
                                        @elseif($order->status == 'cancelled')
                                            <span class="badge bg-danger">Annulée</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Paiement:</th>
                                    <td>
                                        @if($order->payment_status == 'pending')
                                            <span class="badge bg-warning">En attente</span>
                                        @elseif($order->payment_status == 'paid')
                                            <span class="badge bg-success">Payé</span>
                                        @elseif($order->payment_status == 'failed')
                                            <span class="badge bg-danger">Échoué</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Méthode:</th>
                                    <td>{{ ucfirst($order->payment_method) }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Client</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th>Nom:</th>
                                    <td>{{ $order->user->name ?? 'Client inconnu' }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $order->user->email ?? 'Email inconnu' }}</td>
                                </tr>
                                <tr>
                                    <th>ID Client:</th>
                                    <td>{{ $order->user_id ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Inscrit le:</th>
                                    <td>{{ $order->user->created_at->format('d/m/Y') ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h5>Adresse de livraison</h5>
                            <div class="border p-3 rounded bg-light">
                                <p class="mb-0">{{ $order->shipping_address }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Adresse de facturation</h5>
                            <div class="border p-3 rounded bg-light">
                                <p class="mb-0">{{ $order->billing_address ?? $order->shipping_address }}</p>
                            </div>
                        </div>
                    </div>

                    @if($order->notes)
                        <div class="mt-3">
                            <h5>Notes</h5>
                            <div class="border p-3 rounded bg-light">
                                <p class="mb-0">{{ $order->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Articles commandés -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-shopping-basket me-1"></i>
                    Articles commandés
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Prix unitaire</th>
                                    <th>Quantité</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}" class="me-2" style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <div class="bg-secondary me-2" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-image text-white"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <strong>{{ $item->product->name ?? 'Produit inconnu' }}</strong>
                                                    <br>
                                                    <small class="text-muted">ID: {{ $item->product_id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ number_format($item->price, 2) }} X0F</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->price * $item->quantity, 2) }} X0F</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Sous-total:</strong></td>
                                    <td>{{ number_format($order->total_amount, 2) }} X0F</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Livraison:</strong></td>
                                    <td>Gratuite</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>{{ number_format($order->total_amount, 2) }} X0F</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions et résumé -->
        <div class="col-xl-4">
            <!-- Résumé -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-euro-sign me-1"></i>
                    Résumé financier
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Sous-total:</span>
                        <span>{{ number_format($order->total_amount, 2) }} X0F</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Livraison:</span>
                        <span>Gratuite</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="h5">Total:</span>
                        <span class="h5">{{ number_format($order->total_amount, 2) }} X0F</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-tasks me-1"></i>
                    Actions
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="status" class="form-label">Statut de la commande</label>
                            <select name="status" id="status" class="form-select">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>En traitement</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Terminée</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-1"></i> Mettre à jour le statut
                        </button>
                    </form>

                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="payment_status" class="form-label">Statut du paiement</label>
                            <select name="payment_status" id="payment_status" class="form-select">
                                <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Payé</option>
                                <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Échoué</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-money-bill me-1"></i> Mettre à jour le paiement
                        </button>
                    </form>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Retour
                        </a>
                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')">
                                <i class="fas fa-trash me-1"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Historique -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-history me-1"></i>
                    Historique
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Commande créée</strong>
                                <br>
                                <small class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <span class="badge bg-primary rounded-pill">1</span>
                        </li>
                        @if($order->status != 'pending')
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Statut mis à jour</strong>
                                    <br>
                                    <small class="text-muted">{{ $order->updated_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <span class="badge bg-primary rounded-pill">2</span>
                            </li>
                        @endif
                        @if($order->payment_status == 'paid')
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Paiement reçu</strong>
                                    <br>
                                    <small class="text-muted">{{ $order->updated_at->format('d/m/Y H:i') }}</small>
                                </div>
                                <span class="badge bg-success rounded-pill">3</span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection