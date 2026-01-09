@extends('admin.layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0 text-gray-800">Tableau de bord</h1>
        <p class="text-muted">Aperçu de votre boutique en ligne</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3 class="stats-number">{{ $totalOrders ?? 0 }}</h3>
            <p class="stats-label">Commandes totales</p>
            <p class="stats-change positive">
                <i class="fas fa-arrow-up"></i> +12% ce mois
            </p>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                <i class="fas fa-euro-sign"></i>
            </div>
            <h3 class="stats-number">{{ number_format($totalRevenue ?? 0, 0) }}€</h3>
            <p class="stats-label">Chiffre d'affaires</p>
            <p class="stats-change positive">
                <i class="fas fa-arrow-up"></i> +8% ce mois
            </p>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="stats-number">{{ $totalUsers ?? 0 }}</h3>
            <p class="stats-label">Utilisateurs</p>
            <p class="stats-change positive">
                <i class="fas fa-arrow-up"></i> +15% ce mois
            </p>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #fa709a, #fee140);">
                <i class="fas fa-box"></i>
            </div>
            <h3 class="stats-number">{{ $totalProducts ?? 0 }}</h3>
            <p class="stats-label">Produits</p>
            <p class="stats-change negative">
                <i class="fas fa-arrow-down"></i> -2% ce mois
            </p>
        </div>
    </div>
</div>

<!-- Charts and Recent Activity -->
<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Ventes mensuelles</h6>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        Cette année
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Cette année</a></li>
                        <li><a class="dropdown-item" href="#">Année dernière</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <canvas id="salesChart" width="100" height="40"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-lg-5">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Commandes récentes</h6>
            </div>
            <div class="card-body">
                @if(isset($recentOrders) && $recentOrders->count() > 0)
                    @foreach($recentOrders as $order)
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-shopping-bag text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small text-gray-500">Commande #{{ $order->id }}</div>
                                <div class="font-weight-bold">{{ number_format($order->total_amount, 2) }}X0F</div>
                            </div>
                            <div class="text-end">
                                <div class="small text-gray-500">{{ $order->created_at->diffForHumans() }}</div>
                                <span class="badge bg-success">{{ ucfirst($order->status) }}</span>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Aucune commande récente</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Actions rapides</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-plus mb-2"></i><br>
                            Ajouter un produit
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-tags mb-2"></i><br>
                            Nouvelle catégorie
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-info btn-lg w-100">
                            <i class="fas fa-list mb-2"></i><br>
                            Voir les commandes
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-warning btn-lg w-100">
                            <i class="fas fa-users mb-2"></i><br>
                            Gérer les utilisateurs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Sales Chart
const ctx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
        datasets: [{
            label: 'Ventes (€)',
            data: [1200, 1900, 3000, 5000, 2000, 3000, 4500, 3200, 2800, 4200, 3800, 5200],
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79, 70, 229, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0,0,0,0.1)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>
@endpush