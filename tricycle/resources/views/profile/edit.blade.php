@extends('layouts.app')

@section('title', 'Mon profil')

@push('styles')
<style>
/* Profile Styles utilisant les variables existantes */
.profile-section {
    min-height: 100vh;
    padding: 2rem 0;
}

.profile-sidebar {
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

.profile-header {
    background: var(--primary-gradient);
    padding: 2rem;
    text-align: center;
    position: relative;
}

.profile-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
}

.profile-avatar {
    width: 100px;
    height: 100px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: white;
    margin: 0 auto 1rem;
    position: relative;
    z-index: 2;
    border: 4px solid rgba(255, 255, 255, 0.3);
    cursor: pointer;
    transition: var(--transition);
}

.profile-avatar:hover {
    transform: scale(1.05);
    border-color: rgba(255, 255, 255, 0.5);
}

.profile-name {
    color: white;
    font-weight: 700;
    font-size: 1.5rem;
    margin: 0;
    position: relative;
    z-index: 2;
}

.profile-email {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.95rem;
    margin: 0.5rem 0 0;
    position: relative;
    z-index: 2;
}

.profile-nav {
    padding: 0;
}

.profile-nav-item {
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    transition: var(--transition);
}

.profile-nav-item:last-child {
    border-bottom: none;
}

.profile-nav-link {
    display: flex;
    align-items: center;
    padding: 1rem 1.5rem;
    color: var(--text-secondary);
    text-decoration: none;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.profile-nav-link::before {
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

.profile-nav-link:hover,
.profile-nav-link.active {
    color: var(--text-primary);
    background: rgba(255, 255, 255, 0.05);
    transform: translateX(5px);
}

.profile-nav-link:hover::before,
.profile-nav-link.active::before {
    transform: scaleY(1);
}

.profile-nav-link i {
    margin-right: 0.75rem;
    width: 20px;
    text-align: center;
}

/* Content Cards */
.profile-card {
    background: var(--glass-bg);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow-light);
    margin-bottom: 2rem;
}

.profile-card-header {
    background: rgba(255, 255, 255, 0.05);
    border-bottom: 1px solid var(--glass-border);
    padding: 1.5rem 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.profile-card-icon {
    width: 50px;
    height: 50px;
    background: var(--primary-gradient);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
}

.profile-card-title {
    color: var(--text-primary);
    font-weight: 700;
    font-size: 1.25rem;
    margin: 0;
}

.profile-card-subtitle {
    color: var(--text-secondary);
    font-size: 0.9rem;
    margin: 0.25rem 0 0;
}

.profile-card-body {
    padding: 2rem;
}

/* Form Styles */
.form-group-profile {
    margin-bottom: 1.5rem;
}

.form-label-profile {
    display: block;
    color: var(--text-primary);
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.form-control-profile {
    width: 100%;
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    border: 1px solid var(--glass-border);
    border-radius: 12px;
    padding: 1rem 1.25rem;
    color: var(--text-primary);
    font-size: 1rem;
    transition: var(--transition);
}

.form-control-profile:focus {
    outline: none;
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(103, 126, 234, 0.5);
    box-shadow: 0 0 20px rgba(103, 126, 234, 0.2);
}

.form-control-profile::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

/* Password Strength */
.password-strength {
    margin-top: 0.5rem;
}

.strength-bar {
    height: 4px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 0.5rem;
}

.strength-fill {
    height: 100%;
    transition: var(--transition);
    border-radius: 2px;
}

.strength-weak { background: #ef4444; width: 25%; }
.strength-fair { background: #f59e0b; width: 50%; }
.strength-good { background: #10b981; width: 75%; }
.strength-strong { background: #059669; width: 100%; }

.strength-text {
    font-size: 0.8rem;
    color: var(--text-secondary);
}

/* Address Cards */
.address-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.address-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid var(--glass-border);
    border-radius: 12px;
    padding: 1.5rem;
    position: relative;
    transition: var(--transition);
}

.address-card:hover {
    background: rgba(255, 255, 255, 0.05);
    transform: translateY(-2px);
}

.address-card.default {
    border-color: rgba(103, 126, 234, 0.5);
}

.address-card.default::before {
    content: 'Défaut';
    position: absolute;
    top: -8px;
    right: 1rem;
    background: var(--primary-gradient);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.address-type {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.address-type-icon {
    width: 30px;
    height: 30px;
    background: var(--primary-gradient);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.9rem;
}

.address-type-text {
    color: var(--text-primary);
    font-weight: 600;
}

.address-details {
    color: var(--text-secondary);
    line-height: 1.6;
    margin-bottom: 1rem;
}

.address-actions {
    display: flex;
    gap: 0.5rem;
}

/* Notifications */
.notification-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.notification-icon {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-primary);
}

.notification-text {
    color: var(--text-primary);
    font-weight: 500;
}

.notification-desc {
    color: var(--text-secondary);
    font-size: 0.9rem;
    margin-top: 0.25rem;
}

/* Toggle Switch */
.toggle-switch {
    position: relative;
    width: 50px;
    height: 26px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 13px;
    cursor: pointer;
    transition: var(--transition);
}

.toggle-switch.active {
    background: var(--primary-gradient);
}

.toggle-switch::before {
    content: '';
    position: absolute;
    top: 3px;
    left: 3px;
    width: 20px;
    height: 20px;
    background: white;
    border-radius: 50%;
    transition: var(--transition);
}

.toggle-switch.active::before {
    transform: translateX(24px);
}

/* Success Message */
.success-message {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1));
    border: 1px solid rgba(16, 185, 129, 0.3);
    border-radius: 12px;
    padding: 1rem 1.5rem;
    color: #10b981;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}

/* Error Message */
.error-message {
    color: #ff6b6b;
    font-size: 0.85rem;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Responsive */
@media (max-width: 991.98px) {
    .profile-sidebar {
        position: static;
        margin-bottom: 2rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .address-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 767.98px) {
    .profile-section {
        padding: 1rem 0;
    }
    
    .profile-card-body {
        padding: 1.5rem;
    }
}
</style>
@endpush

@section('content')
<section class="profile-section">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 col-md-4">
                <div class="profile-sidebar">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3 class="profile-name">{{ Auth::user()->name }}</h3>
                        <p class="profile-email">{{ Auth::user()->email }}</p>
                    </div>
                    <nav class="profile-nav">
                        <a href="#personal" class="profile-nav-link active" data-tab="personal">
                            <i class="fas fa-user"></i>Informations personnelles
                        </a>
                        <a href="#security" class="profile-nav-link" data-tab="security">
                            <i class="fas fa-shield-alt"></i>Sécurité
                        </a>
                        <a href="#addresses" class="profile-nav-link" data-tab="addresses">
                            <i class="fas fa-map-marker-alt"></i>Adresses
                        </a>
                        <a href="#notifications" class="profile-nav-link" data-tab="notifications">
                            <i class="fas fa-bell"></i>Notifications
                        </a>
                        <a href="{{ route('dashboard') }}" class="profile-nav-link">
                            <i class="fas fa-arrow-left"></i>Retour au tableau de bord
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9 col-md-8">
                <!-- Success Message -->
                @if(session('success'))
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Personal Information Tab -->
                <div id="personal-tab" class="tab-content active">
                    <div class="profile-card">
                        <div class="profile-card-header">
                            <div class="profile-card-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h3 class="profile-card-title">Informations personnelles</h3>
                                <p class="profile-card-subtitle">Gérez vos informations de compte</p>
                            </div>
                        </div>
                        <div class="profile-card-body">
                            <form method="POST" action="{{ route('profile.update') }}">
                                @csrf
                                @method('PATCH')
                                
                                <div class="form-row">
                                    <div class="form-group-profile">
                                        <label for="name" class="form-label-profile">Nom complet</label>
                                        <input type="text" 
                                               id="name" 
                                               name="name" 
                                               class="form-control-profile @error('name') is-invalid @enderror" 
                                               value="{{ old('name', Auth::user()->name) }}" 
                                               required>
                                        @error('name')
                                            <div class="error-message">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="form-group-profile">
                                        <label for="email" class="form-label-profile">Adresse e-mail</label>
                                        <input type="email" 
                                               id="email" 
                                               name="email" 
                                               class="form-control-profile @error('email') is-invalid @enderror" 
                                               value="{{ old('email', Auth::user()->email) }}" 
                                               required>
                                        @error('email')
                                            <div class="error-message">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group-profile">
                                        <label for="phone" class="form-label-profile">Téléphone</label>
                                        <input type="tel" 
                                               id="phone" 
                                               name="phone" 
                                               class="form-control-profile" 
                                               value="{{ old('phone', Auth::user()->phone ?? '') }}" 
                                               placeholder="+33 6 12 34 56 78">
                                    </div>
                                    
                                    <div class="form-group-profile">
                                        <label for="birth_date" class="form-label-profile">Date de naissance</label>
                                        <input type="date" 
                                               id="birth_date" 
                                               name="birth_date" 
                                               class="form-control-profile" 
                                               value="{{ old('birth_date', Auth::user()->birth_date ?? '') }}">
                                    </div>
                                </div>
                                
                                <div class="text-end">
                                    <button type="submit" class="btn-modern btn-primary">
                                        <span>Sauvegarder les modifications</span>
                                        <i class="fas fa-save"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Security Tab -->
                <div id="security-tab" class="tab-content">
                    <div class="profile-card">
                        <div class="profile-card-header">
                            <div class="profile-card-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div>
                                <h3 class="profile-card-title">Sécurité du compte</h3>
                                <p class="profile-card-subtitle">Modifiez votre mot de passe</p>
                            </div>
                        </div>
                        <div class="profile-card-body">
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-group-profile">
                                    <label for="current_password" class="form-label-profile">Mot de passe actuel</label>
                                    <input type="password" 
                                           id="current_password" 
                                           name="current_password" 
                                           class="form-control-profile @error('current_password') is-invalid @enderror" 
                                           required>
                                    @error('current_password')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                
                                <div class="form-group-profile">
                                    <label for="password" class="form-label-profile">Nouveau mot de passe</label>
                                    <input type="password" 
                                           id="password" 
                                           name="password" 
                                           class="form-control-profile @error('password') is-invalid @enderror" 
                                           required>
                                    <div class="password-strength">
                                        <div class="strength-bar">
                                            <div class="strength-fill" id="strength-fill"></div>
                                        </div>
                                        <div class="strength-text" id="strength-text">Entrez un mot de passe</div>
                                    </div>
                                    @error('password')
                                        <div class="error-message">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                
                                <div class="form-group-profile">
                                    <label for="password_confirmation" class="form-label-profile">Confirmer le nouveau mot de passe</label>
                                    <input type="password" 
                                           id="password_confirmation" 
                                           name="password_confirmation" 
                                           class="form-control-profile" 
                                           required>
                                </div>
                                
                                <div class="text-end">
                                    <button type="submit" class="btn-modern btn-primary">
                                        <span>Changer le mot de passe</span>
                                        <i class="fas fa-key"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Addresses Tab -->
                <div id="addresses-tab" class="tab-content">
                    <div class="profile-card">
                        <div class="profile-card-header">
                            <div class="profile-card-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h3 class="profile-card-title">Mes adresses</h3>
                                <p class="profile-card-subtitle">Gérez vos adresses de livraison</p>
                            </div>
                            <div class="ms-auto">
                                <button class="btn-modern btn-outline" onclick="showAddAddressForm()">
                                    <span>Ajouter une adresse</span>
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="profile-card-body">
                            <div class="address-grid">
                                <!-- Address Example -->
                                <div class="address-card default">
                                    <div class="address-type">
                                        <div class="address-type-icon">
                                            <i class="fas fa-home"></i>
                                        </div>
                                        <span class="address-type-text">Domicile</span>
                                    </div>
                                    <div class="address-details">
                                        123 Rue de la Paix<br>
                                        75001 Paris<br>
                                        France
                                    </div>
                                    <div class="address-actions">
                                        <button class="btn-modern btn-outline btn-sm">
                                            <i class="fas fa-edit"></i>
                                            <span>Modifier</span>
                                        </button>
                                        <button class="btn-modern btn-outline btn-sm text-danger">
                                            <i class="fas fa-trash"></i>
                                            <span>Supprimer</span>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="address-card">
                                    <div class="address-type">
                                        <div class="address-type-icon">
                                            <i class="fas fa-building"></i>
                                        </div>
                                        <span class="address-type-text">Bureau</span>
                                    </div>
                                    <div class="address-details">
                                        456 Avenue des Champs<br>
                                        75008 Paris<br>
                                        France
                                    </div>
                                    <div class="address-actions">
                                        <button class="btn-modern btn-outline btn-sm">
                                            <i class="fas fa-edit"></i>
                                            <span>Modifier</span>
                                        </button>
                                        <button class="btn-modern btn-outline btn-sm text-danger">
                                            <i class="fas fa-trash"></i>
                                            <span>Supprimer</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notifications Tab -->
                <div id="notifications-tab" class="tab-content">
                    <div class="profile-card">
                        <div class="profile-card-header">
                            <div class="profile-card-icon">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div>
                                <h3 class="profile-card-title">Préférences de notification</h3>
                                <p class="profile-card-subtitle">Gérez vos notifications</p>
                            </div>
                        </div>
                        <div class="profile-card-body">
                            <div class="notification-item">
                                <div class="notification-info">
                                    <div class="notification-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div>
                                        <div class="notification-text">Notifications par e-mail</div>
                                        <div class="notification-desc">Recevez des e-mails pour les commandes et promotions</div>
                                    </div>
                                </div>
                                <div class="toggle-switch active" onclick="toggleNotification(this)"></div>
                            </div>
                            
                            <div class="notification-item">
                                <div class="notification-info">
                                    <div class="notification-icon">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div>
                                        <div class="notification-text">Suivi des commandes</div>
                                        <div class="notification-desc">Notifications sur l'état de vos commandes</div>
                                    </div>
                                </div>
                                <div class="toggle-switch active" onclick="toggleNotification(this)"></div>
                            </div>
                            
                            <div class="notification-item">
                                <div class="notification-info">
                                    <div class="notification-icon">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <div>
                                        <div class="notification-text">Promotions et offres</div>
                                        <div class="notification-desc">Soyez informé des dernières promotions</div>
                                    </div>
                                </div>
                                <div class="toggle-switch" onclick="toggleNotification(this)"></div>
                            </div>
                            
                            <div class="notification-item">
                                <div class="notification-info">
                                    <div class="notification-icon">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div>
                                        <div class="notification-text">Nouveaux produits</div>
                                        <div class="notification-desc">Découvrez nos nouveautés en avant-première</div>
                                    </div>
                                </div>
                                <div class="toggle-switch" onclick="toggleNotification(this)"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
// Tab Navigation
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.profile-nav-link[data-tab]');
    const tabContents = document.querySelectorAll('.tab-content');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all nav links and tab contents
            navLinks.forEach(nl => nl.classList.remove('active'));
            tabContents.forEach(tc => tc.classList.remove('active'));
            
            // Add active class to clicked nav link
            this.classList.add('active');
            
            // Show corresponding tab content
            const tabId = this.getAttribute('data-tab') + '-tab';
            document.getElementById(tabId).classList.add('active');
        });
    });
});

// Password Strength Checker
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const strengthFill = document.getElementById('strength-fill');
    const strengthText = document.getElementById('strength-text');
    
    let strength = 0;
    let text = '';
    let className = '';
    
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    
    switch (strength) {
        case 0:
        case 1:
            text = 'Très faible';
            className = 'strength-weak';
            break;
        case 2:
            text = 'Faible';
            className = 'strength-weak';
            break;
        case 3:
            text = 'Moyen';
            className = 'strength-fair';
            break;
        case 4:
            text = 'Fort';
            className = 'strength-good';
            break;
        case 5:
            text = 'Très fort';
            className = 'strength-strong';
            break;
    }
    
    strengthFill.className = 'strength-fill ' + className;
    strengthText.textContent = text;
});

// Toggle Notifications
function toggleNotification(element) {
    element.classList.toggle('active');
}

// Show Add Address Form (placeholder)
function showAddAddressForm() {
    alert('Fonctionnalité d\'ajout d\'adresse à implémenter');
}
</script>
@endpush
@endsection