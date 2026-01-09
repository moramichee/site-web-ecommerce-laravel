@extends('layouts.app')

@section('title', 'Mon compte')

@push('styles')
<style>
/* Dashboard Styles utilisant les variables existantes */
.dashboard-section {
    min-height: 100vh;
    padding: 2rem 0;
}

.dashboard-sidebar {
    background: var(--glass-bg);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: var(--border-radius);
    padding: 0;
    overflow: hidden;
    box-shadow: var(--shadow-light);
    position: sticky;
    top: 100px;
}

.sidebar-header {
    background: var(--primary-gradient);
    padding: 1.5rem;
    text-align: center;
    position: relative;
}

.sidebar-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
}

.sidebar-header h5 {
    color: white;
    font-weight: 700;
    margin: 0;
    position: relative;
    z-index: 2;
}

.sidebar-nav {
    padding: 0;
}

.nav-item {
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    transition: var(--transition);
}

.nav-item:last-child {
    border-bottom: none;
}

.nav-link-modern {
    display: flex;
    align-items: center;
    padding: 1rem 1.5rem;
    color: var(--text-secondary);
    text-decoration: none;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.nav-link-modern::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    width: 4px;
    height: 100%;
    background: var(--primary-gradient);
    transform: scaleY(0);
    transition: var(--transition);
}

.nav-link-modern:hover,
.nav-link-modern.active {
    color: var(--text-primary);
    background: rgba(255, 255, 255, 0.05);
    transform: translateX(5px);
}

.nav-link-modern:hover::before,
.nav-link-modern.active::before {
    transform: scaleY(1);
}

.nav-link-modern i {
    margin-right: 0.75rem;
    width: 20px;
    text-align: center;
}

.nav-link-modern.text-danger:hover {
    color: #ff6b6b;
    background: rgba(255, 107, 107, 0.1);
}

/* Welcome Card */
.welcome-card {
    background: var(--glass-bg);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: var(--border-radius);
    padding: 2.5rem;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-light);
}

.welcome-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 200px;
    height: 200px;
    background: var(--primary-gradient);
    border-radius: 50%;
    opacity: 0.1;
    transform: translate(50%, -50%);
}

.welcome-content {
    position: relative;
    z-index: 2;
}

.welcome-title {
    font-size: 2.5rem;
    font-weight: 800;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.5rem;
}

.welcome-subtitle {
    color: var(--text-secondary);
    font-size: 1.1rem;
    margin: 0;
}

.user-avatar {
    width: 100px;
    height: 100px;
    background: var(--primary-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: white;
    box-shadow: 0 10px 30px rgba(103, 126, 234, 0.3);
    animation: pulse-avatar 3s ease-in-out infinite;
}

@keyframes pulse-avatar {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Stats Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: var(--glass-bg);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: var(--border-radius);
    padding: 2rem;
    position: relative;
    overflow: hidden;
    transition: var(--transition);
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-heavy);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--primary-gradient);
}

.stat-card.stat-success::before {
    background: linear-gradient(135deg, #10b981, #059669);
}

.stat-card.stat-info::before {
    background: var(--accent-gradient);
}

.stat-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 900;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.stat-label {
    color: var(--text-secondary);
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: var(--text-primary);
}

/* Content Cards */
.content-card {
    background: var(--glass-bg);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow-light);
    margin-bottom: 2rem;
}

.card-header-modern {
    background: rgba(255, 255, 255, 0.05);
    border-bottom: 1px solid var(--glass-border);
    padding: 1.5rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header-modern h5 {
    color: var(--text-primary);
    font-weight: 700;
    margin: 0;
}

.card-body-modern {
    padding: 2rem;
}

/* Table Styles */
.table-modern {
    background: transparent;
    color: var(--text-primary);
}

.table-modern th {
    background: rgba(255, 255, 255, 0.05);
    border: none;
    color: var(--text-secondary);
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    padding: 1rem;
}

.table-modern td {
    border: none;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    padding: 1rem;
    vertical-align: middle;
}

.table-modern tbody tr {
    transition: var(--transition);
}

.table-modern tbody tr:hover {
    background: rgba(255, 255, 255, 0.03);
}

/* Badges */
.badge-modern {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-warning {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: white;
}

.badge-info {
    background: var(--accent-gradient);
    color: white;
}

.badge-success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.badge-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem;
    color: var(--text-secondary);
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1.5rem;
    opacity: 0.5;
}

.empty-state h5 {
    color: var(--text-primary);
    margin-bottom: 1rem;
}

/* Quick Actions */
.quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.action-btn-modern {
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    border: 1px solid var(--glass-border);
    border-radius: 15px;
    padding: 1.5rem;
    text-decoration: none;
    color: var(--text-primary);
    text-align: center;
    transition: var(--transition);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
}

.action-btn-modern:hover {
    color: var(--text-primary);
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-3px);
    box-shadow: var(--shadow-light);
}

.action-btn-modern i {
    font-size: 2rem;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Responsive */
@media (max-width: 991.98px) {
    .dashboard-sidebar {
        position: static;
        margin-bottom: 2rem;
    }
    
    .welcome-card {
        text-align: center;
    }
    
    .welcome-card .row {
        flex-direction: column-reverse;
    }
    
    .user-avatar {
        margin: 0 auto 1.5rem;
    }
}

@media (max-width: 767.98px) {
    .welcome-title {
        font-size: 2rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
@endpush

@section('content')
<section class="dashboard-section">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 col-md-4">
                <div class="dashboard-sidebar">
                    <div class="sidebar-header">
                        <h5><i class="fas fa-user me-2"></i>Mon compte</h5>
                    </div>
                    <nav class="sidebar-nav">
                        <a href="{{ route('dashboard') }}" class="nav-link-modern active">
                            <i class="fas fa-tachometer-alt"></i>Tableau de bord
                        </a>
                        <a href="#" class="nav-link-modern">
                            <i class="fas fa-shopping-bag"></i>Mes commandes
                        </a>
                        <a href="{{ route('profile.edit') }}" class="nav-link-modern">
                            <i class="fas fa-user-edit"></i>Modifier le profil
                        </a>
                        <a href="#" class="nav-link-modern">
                            <i class="fas fa-lock"></i>Changer le mot de passe
                        </a>
                        <a href="#" class="nav-link-modern text-danger" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i>Déconnexion
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9 col-md-8">
                <!-- Welcome Card -->
                <div class="welcome-card">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="welcome-content">
                                <h1 class="welcome-title">Bienvenue, {{ $user->name }} !</h1>
                                <p class="welcome-subtitle">Gérez votre compte et suivez vos commandes</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="user-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-content">
                            <div>
                                <div class="stat-number">{{ $totalOrders }}</div>
                                <div class="stat-label">Commandes</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card stat-success">
                        <div class="stat-content">
                            <div>
                                <div class="stat-number">{{ number_format($totalSpent, 2) }}€</div>
                                <div class="stat-label">Total dépensé</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-euro-sign"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card stat-info">
                        <div class="stat-content">
                            <div>
                                <div class="stat-number">{{ $user->created_at->diffForHumans() }}</div>
                                <div class="stat-label">Membre depuis</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-calendar"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="content-card">
                    <div class="card-header-modern">
                        <h5>Commandes récentes</h5>
                        <a href="#" class="btn-modern btn-outline">
                            <span>Voir toutes</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="card-body-modern">
                        @if($orders->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-modern">
                                    <thead>
                                        <tr>
                                            <th>Commande</th>
                                            <th>Date</th>
                                            <th>Statut</th>
                                            <th>Total</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orders as $order)
                                            <tr>
                                                <td>
                                                    <strong>#{{ $order->id }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $order->orderItems->count() }} article(s)</small>
                                                </td>
                                                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                                <td>
                                                    @if($order->status == 'pending')
                                                        <span class="badge-modern badge-warning">En attente</span>
                                                    @elseif($order->status == 'processing')
                                                        <span class="badge-modern badge-info">En traitement</span>
                                                    @elseif($order->status == 'completed')
                                                        <span class="badge-modern badge-success">Terminée</span>
                                                    @elseif($order->status == 'cancelled')
                                                        <span class="badge-modern badge-danger">Annulée</span>
                                                    @endif
                                                </td>
                                                <td><strong>{{ number_format($order->total_amount, 2) }}€</strong></td>
                                                <td>
                                                    <a href="#" class="btn-modern btn-outline btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                        <span>Voir</span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">
                                <i class="fas fa-shopping-cart"></i>
                                <h5>Aucune commande</h5>
                                <p>Vous n'avez pas encore passé de commande.</p>
                                <a href="{{ route('products.index') }}" class="btn-modern btn-primary">
                                    <span>Découvrir nos produits</span>
                                    <i class="fas fa-shopping-bag"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="content-card">
                    <div class="card-header-modern">
                        <h5>Actions rapides</h5>
                    </div>
                    <div class="card-body-modern">
                        <div class="quick-actions-grid">
                            <a href="{{ route('products.index') }}" class="action-btn-modern">
                                <i class="fas fa-shopping-bag"></i>
                                <span>Acheter</span>
                            </a>
                            <a href="{{ route('cart.index') }}" class="action-btn-modern">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Mon panier</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="action-btn-modern">
                                <i class="fas fa-user-edit"></i>
                                <span>Mon profil</span>
                            </a>
                            <a href="{{ route('contact') }}" class="action-btn-modern">
                                <i class="fas fa-envelope"></i>
                                <span>Support</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>
@endsection