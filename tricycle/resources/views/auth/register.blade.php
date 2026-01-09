@extends('layouts.app')

@section('title', 'Inscription')

@push('styles')
<style>
/* Auth Styles utilisant les variables existantes */
.auth-section {
    min-height: 100vh;
    display: flex;
    align-items: center;
}

.auth-card {
    background: var(--glass-bg);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: var(--border-radius);
    padding: 3rem;
    box-shadow: var(--shadow-heavy);
}

.auth-icon {
    width: 80px;
    height: 80px;
    background: var(--primary-gradient);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    font-size: 2rem;
    color: white;
}

.auth-title {
    font-size: 2.5rem;
    font-weight: 800;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.5rem;
}

.auth-subtitle {
    color: var(--text-secondary);
    margin: 0;
}

.form-group-modern .input-container {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 1.25rem;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(255, 255, 255, 0.6);
    z-index: 10;
}

.form-control-modern {
    width: 100%;
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    border: 1px solid var(--glass-border);
    border-radius: 15px;
    padding: 1.25rem 1.25rem 1.25rem 3.5rem;
    color: var(--text-primary);
    font-size: 1rem;
    transition: var(--transition);
}

.form-control-modern:focus {
    outline: none;
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(103, 126, 234, 0.5);
    box-shadow: 0 0 30px rgba(103, 126, 234, 0.3);
}

.form-control-modern::placeholder {
    color: transparent;
}

.floating-label {
    position: absolute;
    left: 3.5rem;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(255, 255, 255, 0.6);
    transition: var(--transition);
    pointer-events: none;
}

.form-control-modern:focus + .floating-label,
.form-control-modern:not(:placeholder-shown) + .floating-label {
    transform: translateY(-2.5rem) scale(0.85);
    color: #667eea;
}

.password-toggle {
    position: absolute;
    right: 1.25rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: rgba(255, 255, 255, 0.6);
    cursor: pointer;
    z-index: 10;
}

.password-toggle:hover {
    color: var(--text-primary);
}

.checkbox-modern {
    display: flex;
    align-items: center;
    cursor: pointer;
}

.checkbox-input {
    display: none;
}

.checkbox-custom {
    width: 20px;
    height: 20px;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 0.75rem;
    transition: var(--transition);
}

.checkbox-custom i {
    opacity: 0;
    transform: scale(0);
    transition: var(--transition);
    color: white;
    font-size: 0.75rem;
}

.checkbox-input:checked + .checkbox-label .checkbox-custom {
    background: var(--primary-gradient);
    border-color: #667eea;
}

.checkbox-input:checked + .checkbox-label .checkbox-custom i {
    opacity: 1;
    transform: scale(1);
}

.checkbox-text {
    color: var(--text-secondary);
    font-size: 0.95rem;
}

.auth-link {
    color: var(--text-secondary);
    text-decoration: none;
    transition: var(--transition);
}

.auth-link:hover {
    color: var(--text-primary);
}

.auth-link-primary {
    color: #667eea;
    font-weight: 600;
}

.error-message {
    color: #ff6b6b;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
}

@media (max-width: 767.98px) {
    .auth-card {
        padding: 2rem 1.5rem;
        margin: 1rem;
    }
    
    .auth-title {
        font-size: 2rem;
    }
}
</style>
@endpush

@section('content')
<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-6 col-md-8">
                <div class="auth-card">
                    <!-- Header -->
                    <div class="auth-header text-center mb-4">
                        <div class="auth-icon mb-3">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h1 class="auth-title">Inscription</h1>
                        <p class="auth-subtitle">Créez votre compte ElectroShop</p>
                    </div>

                    <!-- Formulaire -->
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <!-- Name -->
                        <div class="form-group-modern mb-3">
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <input id="name" 
                                       type="text" 
                                       class="form-control-modern @error('name') is-invalid @enderror" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       required 
                                       autofocus 
                                       autocomplete="name"
                                       placeholder="Nom complet">
                                <label for="name" class="floating-label">Nom complet</label>
                            </div>
                            @error('name')
                                <div class="error-message mt-2">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group-modern mb-3">
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <input id="email" 
                                       type="email" 
                                       class="form-control-modern @error('email') is-invalid @enderror" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autocomplete="username"
                                       placeholder="Adresse e-mail">
                                <label for="email" class="floating-label">Adresse e-mail</label>
                            </div>
                            @error('email')
                                <div class="error-message mt-2">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="form-group-modern mb-3">
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <input id="password" 
                                       type="password" 
                                       class="form-control-modern @error('password') is-invalid @enderror" 
                                       name="password" 
                                       required 
                                       autocomplete="new-password"
                                       placeholder="Mot de passe">
                                <label for="password" class="floating-label">Mot de passe</label>
                                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="error-message mt-2">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group-modern mb-4">
                            <div class="input-container">
                                <div class="input-icon">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <input id="password_confirmation" 
                                       type="password" 
                                       class="form-control-modern @error('password_confirmation') is-invalid @enderror" 
                                       name="password_confirmation" 
                                       required 
                                       autocomplete="new-password"
                                       placeholder="Confirmer le mot de passe">
                                <label for="password_confirmation" class="floating-label">Confirmer le mot de passe</label>
                                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password_confirmation')
                                <div class="error-message mt-2">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid mb-4">
                            <button type="submit" class="btn-modern btn-primary btn-lg">
                                <span>Créer mon compte</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                        
                        <!-- Login Link -->
                        <div class="text-center">
                            <a href="{{ route('login') }}" class="auth-link">
                                <i class="fas fa-sign-in-alt me-1"></i>
                                Déjà inscrit ? Se connecter
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const button = field.parentNode.querySelector('.password-toggle i');
    
    if (field.type === 'password') {
        field.type = 'text';
        button.classList.remove('fa-eye');
        button.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        button.classList.remove('fa-eye-slash');
        button.classList.add('fa-eye');
    }
}
</script>
@endpush
@endsection