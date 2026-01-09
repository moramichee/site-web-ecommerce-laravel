@extends('layouts.app')

@section('title', 'À propos')

@section('content')
<!-- Hero Section Moderne -->
<section class="about-hero">
    <div class="hero-background">
        <div class="hero-gradient-orb hero-orb-1"></div>
        <div class="hero-gradient-orb hero-orb-2"></div>
        <div class="hero-gradient-orb hero-orb-3"></div>
    </div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content" data-aos="fade-up">
                    <div class="hero-badge">
                        <i class="fas fa-bolt me-2"></i>
                        À propos d'ElectroShop
                    </div>
                    <h1 class="hero-title">Votre partenaire <span class="gradient-text">technologique</span></h1>
                    <p class="hero-subtitle">
                        Depuis plus de 10 ans, nous rendons la technologie accessible à tous avec des produits de qualité et un service exceptionnel.
                    </p>
                    <div class="hero-actions">
                        <a href="{{ route('products.index') }}" class="btn-modern btn-primary">
                            <i class="fas fa-shopping-bag me-2"></i>
                            <span>Découvrir nos produits</span>
                        </a>
                        <a href="{{ route('contact') }}" class="btn-modern btn-outline">
                            <i class="fas fa-envelope me-2"></i>
                            <span>Nous contacter</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="hero-illustration">
                    <div class="floating-icon icon-1">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <div class="floating-icon icon-2">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="floating-icon icon-3">
                        <i class="fas fa-headphones"></i>
                    </div>
                    <div class="floating-icon icon-4">
                        <i class="fas fa-tablet-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <!-- Notre Histoire -->
    <section class="story-section" data-aos="fade-up">
        <div class="section-header">
            <h2 class="section-title">Notre Histoire</h2>
            <p class="section-subtitle">
                Fondée en 2014, ElectroShop est née de la passion de rendre la technologie accessible à tous.
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="story-card">
                    <div class="story-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <div class="story-content">
                        <h4 class="story-title">Notre Mission</h4>
                        <p class="story-description">
                            Démocratiser l'accès aux dernières technologies en proposant des produits électroniques 
                            de qualité à des prix compétitifs, avec un service client exceptionnel.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="story-card">
                    <div class="story-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="story-content">
                        <h4 class="story-title">Notre Vision</h4>
                        <p class="story-description">
                            Devenir la référence en ligne pour l'achat de produits électroniques en France, 
                            en alliant innovation, qualité et satisfaction client.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nos Valeurs -->
    <section class="values-section" data-aos="fade-up">
        <div class="section-header">
            <h2 class="section-title">Nos Valeurs</h2>
            <p class="section-subtitle">
                Les principes qui guident chacune de nos actions au quotidien.
            </p>
        </div>
        
        <div class="values-grid">
            <div class="value-card" data-aos="fade-up" data-aos-delay="100">
                <div class="value-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h5 class="value-title">Confiance</h5>
                <p class="value-description">
                    Nous garantissons l'authenticité de tous nos produits et la sécurité de vos transactions.
                </p>
            </div>
            
            <div class="value-card" data-aos="fade-up" data-aos-delay="200">
                <div class="value-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h5 class="value-title">Excellence</h5>
                <p class="value-description">
                    Nous sélectionnons rigoureusement nos produits pour vous offrir le meilleur de la technologie.
                </p>
            </div>
            
            <div class="value-card" data-aos="fade-up" data-aos-delay="300">
                <div class="value-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h5 class="value-title">Passion</h5>
                <p class="value-description">
                    Notre équipe partage la même passion pour la technologie et l'innovation.
                </p>
            </div>
            
            <div class="value-card" data-aos="fade-up" data-aos-delay="400">
                <div class="value-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h5 class="value-title">Proximité</h5>
                <p class="value-description">
                    Nous cultivons une relation de proximité avec nos clients et restons à leur écoute.
                </p>
            </div>
            
            <div class="value-card" data-aos="fade-up" data-aos-delay="500">
                <div class="value-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h5 class="value-title">Responsabilité</h5>
                <p class="value-description">
                    Nous nous engageons pour un commerce responsable et respectueux de l'environnement.
                </p>
            </div>
            
            <div class="value-card" data-aos="fade-up" data-aos-delay="600">
                <div class="value-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h5 class="value-title">Innovation</h5>
                <p class="value-description">
                    Nous restons à la pointe de la technologie pour vous proposer les dernières innovations.
                </p>
            </div>
        </div>
    </section>

    <!-- Statistiques -->
    <section class="stats-section" data-aos="fade-up">
        <div class="stats-container">
            <div class="stats-background">
                <div class="stats-orb stats-orb-1"></div>
                <div class="stats-orb stats-orb-2"></div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Clients satisfaits</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-number">1000+</div>
                        <div class="stat-label">Produits disponibles</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-thumbs-up"></i>
                        </div>
                        <div class="stat-number">99%</div>
                        <div class="stat-label">Taux de satisfaction</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Support client</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Notre Équipe -->
    <section class="team-section" data-aos="fade-up">
        <div class="section-header">
            <h2 class="section-title">Notre Équipe</h2>
            <p class="section-subtitle">
                Rencontrez les passionnés qui font d'ElectroShop une expérience unique.
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="team-info">
                        <h5 class="team-name">Alexandre Martin</h5>
                        <p class="team-role">Fondateur & CEO</p>
                        <p class="team-description">
                            Passionné de technologie depuis l'enfance, Alexandre a créé ElectroShop pour partager sa passion.
                        </p>
                        <div class="team-social">
                            <a href="#" class="social-link linkedin">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="social-link twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="team-info">
                        <h5 class="team-name">Sophie Dubois</h5>
                        <p class="team-role">Directrice Technique</p>
                        <p class="team-description">
                            Experte en nouvelles technologies, Sophie veille à la qualité de notre sélection produits.
                        </p>
                        <div class="team-social">
                            <a href="#" class="social-link linkedin">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="social-link instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <div class="team-info">
                        <h5 class="team-name">Thomas Leroy</h5>
                        <p class="team-role">Responsable Client</p>
                        <p class="team-description">
                            Thomas et son équipe s'assurent que chaque client vive une expérience exceptionnelle.
                        </p>
                        <div class="team-social">
                            <a href="#" class="social-link linkedin">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="social-link whatsapp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section" data-aos="fade-up">
        <div class="cta-container">
            <div class="cta-background">
                <div class="cta-orb cta-orb-1"></div>
                <div class="cta-orb cta-orb-2"></div>
            </div>
            <div class="cta-content">
                <h3 class="cta-title">Prêt à découvrir nos produits ?</h3>
                <p class="cta-subtitle">
                    Rejoignez des milliers de clients satisfaits et découvrez notre sélection de produits électroniques.
                </p>
                <div class="cta-actions">
                    <a href="{{ route('products.index') }}" class="btn-modern btn-primary">
                        <i class="fas fa-shopping-bag me-2"></i>
                        <span>Voir nos produits</span>
                    </a>
                    <a href="{{ route('contact') }}" class="btn-modern btn-outline">
                        <i class="fas fa-phone me-2"></i>
                        <span>Nous contacter</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
/* About Hero */
.about-hero {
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
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    top: 10%;
    left: 5%;
    animation-delay: 0s;
}

.hero-orb-2 {
    width: 200px;
    height: 200px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    bottom: 10%;
    right: 10%;
    animation-delay: 3s;
}

.hero-orb-3 {
    width: 150px;
    height: 150px;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    top: 50%;
    right: 30%;
    animation-delay: 6s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(-20px) rotate(120deg); }
    66% { transform: translateY(10px) rotate(240deg); }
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
    font-size: 3.5rem;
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
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 2.5rem;
    max-width: 500px;
}

.hero-actions {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
}

/* Hero Illustration */
.hero-illustration {
    position: relative;
    height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.floating-icon {
    position: absolute;
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
    animation: floatIcon 4s ease-in-out infinite;
}

.icon-1 {
    top: 20%;
    left: 20%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    animation-delay: 0s;
}

.icon-2 {
    top: 20%;
    right: 20%;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    animation-delay: 1s;
}

.icon-3 {
    bottom: 20%;
    left: 20%;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    animation-delay: 2s;
}

.icon-4 {
    bottom: 20%;
    right: 20%;
    background: linear-gradient(135deg, #a8edea, #fed6e3);
    animation-delay: 3s;
}

@keyframes floatIcon {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

/* Sections communes */
.section-header {
    text-align: center;
    margin-bottom: 4rem;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.1rem;
    color: rgba(255, 255, 255, 0.7);
    max-width: 600px;
    margin: 0 auto;
}

/* Story Section */
.story-section {
    margin-bottom: 6rem;
}

.story-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 2.5rem;
    height: 100%;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.story-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    transition: left 0.6s;
}

.story-card:hover::before {
    left: 100%;
}

.story-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    border-color: rgba(103, 126, 234, 0.3);
}

.story-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 2rem;
    color: white;
    font-size: 2rem;
}

.story-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.story-description {
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.6;
    margin: 0;
}

/* Values Section */
.values-section {
    margin-bottom: 6rem;
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.value-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 2rem;
    text-align: center;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.value-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    transition: left 0.6s;
}

.value-card:hover::before {
    left: 100%;
}

.value-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    border-color: rgba(79, 172, 254, 0.3);
}

.value-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: white;
    font-size: 2rem;
}

.value-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.value-description {
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.6;
    margin: 0;
}

/* Stats Section */
.stats-section {
    margin-bottom: 6rem;
}

.stats-container {
    position: relative;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 4rem 2rem;
    overflow: hidden;
}

.stats-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.stats-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(40px);
    animation: float 6s ease-in-out infinite;
}

.stats-orb-1 {
    width: 200px;
    height: 200px;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.stats-orb-2 {
    width: 150px;
    height: 150px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    bottom: 20%;
    right: 10%;
    animation-delay: 3s;
}

.stat-item {
    text-align: center;
    position: relative;
    z-index: 2;
}

.stat-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    color: white;
    font-size: 1.5rem;
}

.stat-number {
    font-size: 3rem;
    font-weight: 900;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
    margin-bottom: 0.5rem;
}

.stat-label {
    color: rgba(255, 255, 255, 0.8);
    font-size: 1rem;
    font-weight: 500;
}

/* Team Section */
.team-section {
    margin-bottom: 6rem;
}

.team-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 2.5rem;
    text-align: center;
    height: 100%;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.team-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    transition: left 0.6s;
}

.team-card:hover::before {
    left: 100%;
}

.team-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
    border-color: rgba(240, 147, 251, 0.3);
}

.team-avatar {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    color: white;
    font-size: 3rem;
}

.team-name {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.team-role {
    color: #4facfe;
    font-weight: 600;
    margin-bottom: 1rem;
}

.team-description {
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.6;
    margin-bottom: 2rem;
}

.team-social {
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.social-link {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link:hover {
    transform: translateY(-3px) scale(1.1);
    color: white;
}

.social-link.linkedin { background: #0077b5; }
.social-link.twitter { background: #1da1f2; }
.social-link.instagram { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); }
.social-link.whatsapp { background: #25d366; }

/* CTA Section */
.cta-section {
    margin-bottom: 4rem;
}

.cta-container {
    position: relative;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 4rem 2rem;
    text-align: center;
    overflow: hidden;
}

.cta-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.cta-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(40px);
    animation: float 8s ease-in-out infinite;
}

.cta-orb-1 {
    width: 200px;
    height: 200px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.cta-orb-2 {
    width: 150px;
    height: 150px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    bottom: 10%;
    right: 10%;
    animation-delay: 4s;
}

.cta-content {
    position: relative;
    z-index: 2;
}

.cta-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
}

.cta-subtitle {
    font-size: 1.1rem;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 2.5rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.cta-actions {
    display: flex;
    gap: 1.5rem;
    justify-content: center;
    flex-wrap: wrap;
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

.btn-modern.btn-outline {
    background: transparent;
    color: var(--text-primary);
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.btn-modern.btn-outline:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-3px);
    color: var(--text-primary);
}

/* Responsive */
@media (max-width: 991.98px) {
    .hero-title {
        font-size: 2.5rem;
    }

    .hero-actions {
        justify-content: center;
    }

    .hero-illustration {
        height: 300px;
        margin-top: 2rem;
    }

    .floating-icon {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }

    .values-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .cta-actions {
        flex-direction: column;
        align-items: center;
    }
}

@media (max-width: 767.98px) {
    .hero-title {
        font-size: 2rem;
    }

    .section-title {
        font-size: 2rem;
    }

    .cta-title {
        font-size: 2rem;
    }

    .hero-actions,
    .cta-actions {
        flex-direction: column;
        align-items: center;
    }

    .btn-modern {
        width: 100%;
        justify-content: center;
        max-width: 300px;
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
});
</script>
@endsection