@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<!-- Hero Section Moderne -->
<section class="contact-hero">
    <div class="hero-background">
        <div class="hero-gradient-orb hero-orb-1"></div>
        <div class="hero-gradient-orb hero-orb-2"></div>
    </div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content" data-aos="fade-up">
                    <div class="hero-badge">
                        <i class="fas fa-envelope me-2"></i>
                        Contactez-nous
                    </div>
                    <h1 class="hero-title">Nous sommes là pour <span class="gradient-text">vous aider</span></h1>
                    <p class="hero-subtitle">
                        Notre équipe est disponible pour répondre à toutes vos questions. N'hésitez pas à nous contacter !
                    </p>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="hero-illustration">
                    <div class="contact-icon-wrapper">
                        <i class="fas fa-headset"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row g-5">
        <!-- Formulaire de contact -->
        <div class="col-lg-8">
            <div class="contact-form-card" data-aos="fade-up">
                <div class="form-header">
                    <h3 class="form-title">
                        <i class="fas fa-paper-plane me-2"></i>
                        Envoyez-nous un message
                    </h3>
                    <p class="form-subtitle">
                        Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.
                    </p>
                </div>
                
                <!-- Messages de succès/erreur -->
                @if(session('success'))
                    <div class="alert-modern alert-success" data-aos="fade-down">
                        <div class="alert-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="alert-content">
                            <strong>Succès !</strong>
                            <p>{{ session('success') }}</p>
                        </div>
                        <button class="alert-close">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-modern alert-error" data-aos="fade-down">
                        <div class="alert-icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="alert-content">
                            <strong>Erreur !</strong>
                            <p>{{ session('error') }}</p>
                        </div>
                        <button class="alert-close">&times;</button>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user me-2"></i>
                                    Nom complet *
                                </label>
                                <input type="text" name="name" class="form-control-modern @error('name') is-invalid @enderror" 
                                       value="{{ old('name') }}" placeholder="Votre nom complet" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-2"></i>
                                    Adresse email *
                                </label>
                                <input type="email" name="email" class="form-control-modern @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" placeholder="votre@email.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-phone me-2"></i>
                                    Téléphone
                                </label>
                                <input type="tel" name="phone" class="form-control-modern @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone') }}" placeholder="+33 1 23 45 67 89">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-tag me-2"></i>
                                    Sujet *
                                </label>
                                <select name="subject" class="form-select-modern @error('subject') is-invalid @enderror" required>
                                    <option value="">Choisir un sujet</option>
                                    <option value="Information produit" {{ old('subject') == 'Information produit' ? 'selected' : '' }}>Information produit</option>
                                    <option value="Commande" {{ old('subject') == 'Commande' ? 'selected' : '' }}>Problème de commande</option>
                                    <option value="Service client" {{ old('subject') == 'Service client' ? 'selected' : '' }}>Service client</option>
                                    <option value="Réclamation" {{ old('subject') == 'Réclamation' ? 'selected' : '' }}>Réclamation</option>
                                    <option value="Partenariat" {{ old('subject') == 'Partenariat' ? 'selected' : '' }}>Partenariat</option>
                                    <option value="Autre" {{ old('subject') == 'Autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-comment me-2"></i>
                                    Votre message *
                                </label>
                                <textarea name="message" rows="6" class="form-control-modern @error('message') is-invalid @enderror" 
                                          placeholder="Décrivez votre demande en détail..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-check-modern">
                                <input class="form-check-input-modern" type="checkbox" name="newsletter" id="newsletter" value="1"
                                       {{ old('newsletter') ? 'checked' : '' }}>
                                <label class="form-check-label-modern" for="newsletter">
                                    <span class="checkmark"></span>
                                    Je souhaite recevoir la newsletter d'ElectroShop
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn-modern btn-primary btn-submit">
                                <i class="fas fa-paper-plane me-2"></i>
                                <span>Envoyer le message</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informations de contact -->
        <div class="col-lg-4">
            <!-- Coordonnées -->
            <div class="contact-info-card" data-aos="fade-up" data-aos-delay="100">
                <div class="info-header">
                    <h4 class="info-title">
                        <i class="fas fa-info-circle me-2"></i>
                        Nos coordonnées
                    </h4>
                </div>
                
                <div class="contact-items">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h6>Adresse</h6>
                            <p>Avenue Mohammed V<br>10120 Rabat, Maroc</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h6>Téléphone</h6>
                            <p>+212 10 20 30 10</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h6>Email</h6>
                            <p>info@electroshop.com</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-details">
                            <h6>Horaires</h6>
                            <p>Lun - Ven: 9h00 - 18h00<br>Sam: 10h00 - 16h00</p>
                        </div>
                    </div>
                </div>

                <div class="social-section">
                    <h5 class="social-title">Suivez-nous</h5>
                    <div class="social-links">
                        <a href="#" class="social-link facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link linkedin">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- FAQ rapide -->
            <div class="faq-card" data-aos="fade-up" data-aos-delay="200">
                <div class="faq-header">
                    <h5 class="faq-title">
                        <i class="fas fa-question-circle me-2"></i>
                        Questions fréquentes
                    </h5>
                </div>
                
                <div class="faq-items">
                    <div class="faq-item">
                        <button class="faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            <span>Délais de livraison ?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div id="faq1" class="faq-answer collapse">
                            <p>Nous livrons sous 24-48h en France métropolitaine.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <button class="faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            <span>Retours et échanges ?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div id="faq2" class="faq-answer collapse">
                            <p>Retours gratuits sous 30 jours, produits neufs et dans leur emballage.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <button class="faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            <span>Garantie produits ?</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div id="faq3" class="faq-answer collapse">
                            <p>Tous nos produits bénéficient de la garantie constructeur.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Section -->
<section class="map-section" data-aos="fade-up">
    <div class="container">
        <div class="map-header">
            <h3 class="map-title">
                <i class="fas fa-map-marked-alt me-2"></i>
                Nous trouver
            </h3>
            <p class="map-subtitle">Venez nous rendre visite dans nos locaux</p>
        </div>
        
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3571.1891480175523!2d-6.838149097657995!3d34.01662423144368!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda76d43a9cbbb97%3A0xaa33d2e6ee960119!2sGare%20Rabat%20Ville!5e0!3m2!1sfr!2sma!4v1749906411462!5m2!1sfr!2sma" 
                width="100%" 
                height="400" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</section>

<style>
/* Contact Hero */
.contact-hero {
    position: relative;
    background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 100%);
    color: white;
    padding: 6rem 0 4rem;
    margin-bottom: 4rem;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.hero-gradient-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    animation: float 8s ease-in-out infinite;
}

.hero-orb-1 {
    width: 250px;
    height: 250px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.hero-orb-2 {
    width: 180px;
    height: 180px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    bottom: 20%;
    right: 20%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    padding: 0.75rem 1.5rem;
    color: white;
    font-weight: 600;
    margin-bottom: 2rem;
    animation: glow 2s ease-in-out infinite alternate;
}

@keyframes glow {
    from { box-shadow: 0 0 20px rgba(103, 126, 234, 0.3); }
    to { box-shadow: 0 0 30px rgba(103, 126, 234, 0.6); }
}

.hero-title {
    font-size: 3rem;
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 1.5rem;
}

.gradient-text {
    background: linear-gradient(135deg, #667eea, #764ba2, #4facfe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 0;
    max-width: 500px;
}

/* Hero Illustration */
.hero-illustration {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 300px;
}

.contact-icon-wrapper {
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 5rem;
    animation: pulse 3s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(103, 126, 234, 0.7); }
    50% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(103, 126, 234, 0); }
}

/* Contact Form Card */
.contact-form-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 3rem;
    transition: all 0.3s ease;
}

.contact-form-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
}

.form-header {
    text-align: center;
    margin-bottom: 3rem;
}

.form-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

.form-subtitle {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

/* Alert Modern */
.alert-modern {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.5rem;
    border-radius: 15px;
    margin-bottom: 2rem;
    position: relative;
    backdrop-filter: blur(20px);
    border: 1px solid;
}

.alert-modern.alert-success {
    background: rgba(16, 185, 129, 0.2);
    border-color: rgba(16, 185, 129, 0.5);
    color: #10b981;
}

.alert-modern.alert-error {
    background: rgba(239, 68, 68, 0.2);
    border-color: rgba(239, 68, 68, 0.5);
    color: #ef4444;
}

.alert-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
}

.alert-content {
    flex: 1;
}

.alert-content strong {
    display: block;
    margin-bottom: 0.25rem;
}

.alert-content p {
    margin: 0;
    opacity: 0.9;
}

.alert-close {
    background: none;
    border: none;
    color: inherit;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.alert-close:hover {
    background: rgba(255, 255, 255, 0.2);
}

/* Form Controls */
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: flex;
    align-items: center;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.75rem;
}

.form-control-modern,
.form-select-modern {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    color: white;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-control-modern:focus,
.form-select-modern:focus {
    outline: none;
    border-color: rgba(103, 126, 234, 0.5);
    box-shadow: 0 0 20px rgba(103, 126, 234, 0.3);
    background: rgba(255, 255, 255, 0.15);
}

.form-control-modern::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.form-select-modern option {
    background: #1a1a2e;
    color: white;
}

/* Custom Checkbox */
.form-check-modern {
    position: relative;
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
}

.form-check-input-modern {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.form-check-label-modern {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-weight: 500;
    color: var(--text-primary);
    padding-left: 2rem;
    position: relative;
}

.checkmark {
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 6px;
    background: rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.checkmark::after {
    content: '';
    position: absolute;
    left: 6px;
    top: 2px;
    width: 6px;
    height: 10px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
    opacity: 0;
    transition: all 0.3s ease;
}

.form-check-input-modern:checked + .form-check-label-modern .checkmark {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-color: #667eea;
}

.form-check-input-modern:checked + .form-check-label-modern .checkmark::after {
    opacity: 1;
}

/* Submit Button */
.btn-submit {
    width: 100%;
    justify-content: center;
    padding: 1.25rem 2rem;
    font-size: 1.1rem;
}

/* Validation Styles */
.is-invalid {
    border-color: #ef4444 !important;
    box-shadow: 0 0 20px rgba(239, 68, 68, 0.3) !important;
}

.invalid-feedback {
    display: block;
    width: 100%;
    margin-top: 0.5rem;
    font-size: 0.875rem;
    color: #ef4444;
    font-weight: 500;
}

/* Contact Info Card */
.contact-info-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    transition: all 0.3s ease;
}

.contact-info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
}

.info-header {
    text-align: center;
    margin-bottom: 2rem;
}

.info-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
}

.contact-items {
    margin-bottom: 2rem;
}

.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 15px;
    transition: all 0.3s ease;
}

.contact-item:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateX(10px);
}

.contact-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.contact-details h6 {
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.contact-details p {
    color: rgba(255, 255, 255, 0.8);
    margin: 0;
    line-height: 1.5;
}

/* Social Section */
.social-section {
    text-align: center;
    padding-top: 2rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.social-title {
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1.5rem;
}

.social-links {
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.social-link {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 1.2rem;
}

.social-link:hover {
    transform: translateY(-3px) scale(1.1);
    color: white;
}

.social-link.facebook { background: #1877f2; }
.social-link.twitter { background: #1da1f2; }
.social-link.instagram { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); }
.social-link.linkedin { background: #0077b5; }

/* FAQ Card */
.faq-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 2.5rem;
    transition: all 0.3s ease;
}

.faq-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
}

.faq-header {
    text-align: center;
    margin-bottom: 2rem;
}

.faq-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
}

.faq-items {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.faq-item {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item:hover {
    background: rgba(255, 255, 255, 0.1);
}

.faq-question {
    width: 100%;
    padding: 1.25rem 1.5rem;
    background: transparent;
    border: none;
    color: var(--text-primary);
    font-weight: 600;
    text-align: left;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.faq-question:hover {
    color: #4facfe;
}

.faq-question i {
    transition: transform 0.3s ease;
}

.faq-question[aria-expanded="true"] i {
    transform: rotate(180deg);
}

.faq-answer {
    padding: 0 1.5rem 1.25rem;
}

.faq-answer p {
    color: rgba(255, 255, 255, 0.8);
    margin: 0;
    line-height: 1.6;
}

/* Map Section */
.map-section {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 4rem 2rem;
    margin: 4rem 0;
}

.map-header {
    text-align: center;
    margin-bottom: 3rem;
}

.map-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

.map-subtitle {
    color: rgba(255, 255, 255, 0.7);
    font-size: 1.1rem;
    margin: 0;
}

.map-container {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    transition: all 0.3s ease;
}

.map-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
}

.map-container iframe {
    width: 100%;
    height: 400px;
    border: none;
}

/* Buttons modernes */
.btn-modern {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 2rem;
    border-radius: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    border: none;
    cursor: pointer;
    font-size: 1rem;
}

.btn-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.6s;
}

.btn-modern:hover::before {
    left: 100%;
}

.btn-modern.btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 8px 25px rgba(103, 126, 234, 0.3);
}

.btn-modern.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(103, 126, 234, 0.4);
    color: white;
}

/* Responsive */
@media (max-width: 991.98px) {
    .hero-title {
        font-size: 2.5rem;
    }

    .hero-illustration {
        height: 200px;
        margin-top: 2rem;
    }

    .contact-icon-wrapper {
        width: 150px;
        height: 150px;
        font-size: 4rem;
    }

    .contact-form-card {
        padding: 2rem;
    }

    .contact-info-card,
    .faq-card {
        padding: 2rem;
    }
}

@media (max-width: 767.98px) {
    .hero-title {
        font-size: 2rem;
    }

    .form-title {
        font-size: 1.5rem;
    }

    .contact-form-card {
        padding: 1.5rem;
    }

    .contact-info-card,
    .faq-card {
        padding: 1.5rem;
    }

    .social-links {
        flex-wrap: wrap;
    }

    .btn-submit {
        padding: 1rem 1.5rem;
    }

    .map-section {
        padding: 2rem 1rem;
    }

    .map-container iframe {
        height: 300px;
    }
}

/* Animation AOS Simple */
[data-aos] {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.8s ease, transform 0.8s ease;
}

[data-aos="fade-left"] {
    transform: translateX(30px);
}

[data-aos="fade-down"] {
    transform: translateY(-30px);
}

[data-aos].aos-animate {
    opacity: 1;
    transform: translateY(0) translateX(0);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation simple pour les éléments avec data-aos
    const animateElements = document.querySelectorAll('[data-aos]');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('aos-animate');
                }, entry.target.dataset.aosDelay || 0);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    animateElements.forEach(element => {
        observer.observe(element);
    });

    // Fermeture des alertes
    const alertCloseButtons = document.querySelectorAll('.alert-close');
    alertCloseButtons.forEach(button => {
        button.addEventListener('click', function() {
            const alert = this.closest('.alert-modern');
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 300);
        });
    });

    // Auto-fermeture des alertes après 5 secondes
    const alerts = document.querySelectorAll('.alert-modern');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 300);
        }, 5000);
    });

    // Animation des icônes FAQ
    const faqButtons = document.querySelectorAll('.faq-question');
    faqButtons.forEach(button => {
        button.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
        });
    });
});
</script>
@endsection