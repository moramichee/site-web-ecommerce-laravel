@extends('admin.layouts.app')

@section('title', 'Gestion des commandes')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Gestion des commandes</h1>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-shopping-cart me-1"></i>
            Liste des commandes
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Paiement</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->user->name ?? 'Client inconnu' }}</td>
                            <td>{{ number_format($order->total_amount, 2) }} X0F</td>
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
                            <td>
                                @if($order->payment_status == 'pending')
                                    <span class="badge bg-warning">En attente</span>
                                @elseif($order->payment_status == 'paid')
                                    <span class="badge bg-success">Payée</span>
                                @elseif($order->payment_status == 'failed')
                                    <span class="badge bg-danger">Échouée</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Aucune commande trouvée</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection