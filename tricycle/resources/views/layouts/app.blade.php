<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ElectroShop') }} - @yield('title', 'Boutique en ligne')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ===================== Variables CSS ===================== */
        :root {
            /* Gradients */
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --accent-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --dark-gradient: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 100%);

            /* Glass Effect */
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);

            /* Typography */
            --text-primary: #ffffff;
            --text-secondary: rgba(255, 255, 255, 0.8);
            --text-dark: #1a1a2e;

            /* Navbar & Buttons */
            --bg-navbar: rgba(0,0,0,0.95);
            --bg-navpills: rgba(255,255,255,0.05);
            --btn-bg: linear-gradient(135deg,#4facfe,#00f2fe);
            --btn-text: #ffffff;
            --dropdown-bg: rgba(0,0,0,0.95);
            --dropdown-item: rgba(255,255,255,0.8);
            --dropdown-item-hover: #ffffff;
            --cart-badge: linear-gradient(135deg,#f093fb,#f5576c);

            /* Effects */
            --border-radius: 20px;
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow-light: 0 8px 32px rgba(31, 38, 135, 0.37);
            --shadow-heavy: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        /* ===================== Mode Clair ===================== */
        html[data-theme="light"] {
            --bg-navbar: #ffffff;
            --bg-navpills: rgba(0,0,0,0.05);
            --text-primary: #1a1a2e;
            --text-secondary: rgba(0,0,0,0.7);
            --btn-bg: linear-gradient(135deg,#667eea,#764ba2);
            --btn-text: #ffffff;
            --dropdown-bg: #f8f9fa;
            --dropdown-item: #1a1a2e;
            --dropdown-item-hover: #764ba2;
            --cart-badge: linear-gradient(135deg,#667eea,#764ba2);
        }

        /* ===================== Reset & Base ===================== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-gradient);
            color: var(--text-primary);
            overflow-x: hidden;
            line-height: 1.6;
            transition: background 0.4s, color 0.4s;
        }

        a { text-decoration: none; }

        /* ===================== Navbar ===================== */
        .navbar { 
            background: var(--bg-navbar);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 0.5rem 0; 
            position: fixed; width: 100%; top: 0; z-index: 1000; 
            transition: background 0.4s, backdrop-filter 0.4s, box-shadow 0.4s;
        }
        .navbar.scrolled { backdrop-filter: blur(30px); box-shadow: 0 4px 20px rgba(0,0,0,0.3); }

        .navbar .container { display: flex; align-items: center; justify-content: space-between; max-width: 1400px; }

        .navbar-brand {
            font-size: 1.5rem; font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            display: flex; align-items: center; gap: 0.4rem; margin-right: 1.5rem; flex-shrink: 0;
            transition: all 0.3s;
        }
        .navbar-brand i {
            background: var(--accent-gradient);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            font-size: 1.6rem;
            animation: rotate 3s linear infinite;
        }
        @keyframes rotate { from{transform:rotate(0deg);} to{transform:rotate(360deg);} }

        .navbar-toggler {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 8px;
            padding: 0.4rem;
            transition: all 0.3s;
        }
        .navbar-toggler:hover { background: rgba(255,255,255,0.15); transform: translateY(-2px); }

        .navbar-toggler-icon { color: var(--text-primary); font-size: 1rem; }

        /* ===================== Nav Pills ===================== */
        .nav-pills-container { display: flex; align-items: center; gap: 0.3rem; background: var(--bg-navpills); backdrop-filter: blur(10px); border-radius: 20px; padding: 0.3rem; transition: all 0.4s; }
        .nav-pill, .nav-pill-link { display: flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.8rem; border-radius: 15px; font-weight: 500; font-size: 0.85rem; color: var(--text-secondary); transition: all 0.3s; position: relative; white-space: nowrap; }
        .nav-pill i, .nav-pill-link i { font-size: 0.8rem; }
        .nav-pill span { font-weight: 600; }

        .nav-pill.active, .nav-pill:hover,
        .nav-pill.dropdown:hover .nav-pill-link { color: var(--dropdown-item-hover); background: var(--primary-gradient); transform: translateY(-1px); box-shadow: 0 4px 15px rgba(103,126,234,0.3); }

        .nav-pill.dropdown { position: relative; }

        /* ===================== Navbar Actions ===================== */
        .navbar-actions { display: flex; align-items: center; gap: 0.6rem; flex-shrink: 0; }
        .search-form-modern { position: relative; }
        .search-input-container { position: relative; display: flex; align-items: center; }
        .search-input { background: var(--glass-bg); backdrop-filter: blur(10px); border: 1px solid var(--glass-border); border-radius: 20px; padding: 0.6rem 0.8rem 0.6rem 2.2rem; color: var(--text-primary); font-size: 0.85rem; width: 180px; transition: all 0.3s ease; }
        .search-input:focus { outline: none; background: rgba(255,255,255,0.15); width: 220px; border-color: rgba(103,126,234,0.5); box-shadow: 0 0 20px rgba(103,126,234,0.3); }

        .search-icon { position: absolute; left: 0.8rem; color: rgba(255,255,255,0.6); z-index: 10; font-size: 0.8rem; }

        .action-btn { display: flex; align-items: center; gap: 0.4rem; padding: 0.6rem 1rem; border-radius: 15px; font-weight: 600; font-size: 0.8rem; text-decoration: none; transition: all 0.3s ease; position: relative; border: none; cursor: pointer; white-space: nowrap; }

        .cart-btn { background: var(--btn-bg); color: var(--btn-text); box-shadow: 0 4px 15px rgba(79,172,254,0.3); }
        .cart-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(79,172,254,0.4); }

        .account-btn { background: var(--glass-bg); color: var(--text-primary); border: 1px solid var(--glass-border); }
        .account-btn:hover { background: rgba(255,255,255,0.15); transform: translateY(-2px); box-shadow: 0 4px 15px rgba(255,255,255,0.1); }

        .cart-badge { position: absolute; top: -6px; right: -6px; background: var(--cart-badge); color: white; border-radius: 50%; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 700; animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100%{transform:scale(1);}50%{transform:scale(1.1);} }

        .modern-dropdown { background: var(--dropdown-bg); backdrop-filter: blur(20px); border-radius: 15px; border: 1px solid var(--glass-border); box-shadow: 0 10px 40px rgba(0,0,0,0.3); margin-top:0.5rem; padding:0.5rem; min-width:180px; transition: all 0.3s; }
        .modern-dropdown .dropdown-item { color: var(--dropdown-item); padding:0.6rem 0.8rem; border-radius:8px; margin:0.2rem 0; display:flex; align-items:center; font-weight:500; font-size:0.85rem; transition:all 0.3s; }
        .modern-dropdown .dropdown-item:hover { color: var(--dropdown-item-hover); background: rgba(255,255,255,0.1); transform: translateX(5px); }
        .modern-dropdown .dropdown-item.text-danger { color: #ff6b6b; }
        .modern-dropdown .dropdown-item.text-danger:hover { background: rgba(255,107,107,0.1); color: #ff6b6b; }
        .modern-dropdown .dropdown-divider { border-color: rgba(255,255,255,0.1); margin:0.4rem 0; }

        /* ===================== Main ===================== */
        main { margin-top: 80px; min-height: calc(100vh - 80px); }

        /* ===================== Footer ===================== */
        footer { background: rgba(0,0,0,0.8); backdrop-filter: blur(20px); border-top:1px solid rgba(255,255,255,0.1); padding:4rem 0 2rem; margin-top:5rem; transition: all 0.4s; }
        footer h5 { background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight:700; margin-bottom:1.5rem; position: relative; }
        footer h5::after { content:''; position:absolute; bottom:-5px; left:0; width:50px; height:3px; background: var(--accent-gradient); border-radius:2px; }
        footer a { color: var(--text-secondary); display:flex; align-items:center; gap:0.5rem; text-decoration:none; padding:0.5rem 0; transition: var(--transition); }
        footer a:hover { color: var(--text-primary); transform: translateX(10px); }
        footer a i { background: var(--accent-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .social-links { display:flex; gap:1rem; margin-top:1rem; }
        .social-links a { width:50px;height:50px;background: var(--glass-bg); border:1px solid var(--glass-border); border-radius:15px; display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden; transition:var(--transition);}
        .social-links a::before { content:''; position:absolute;top:0;left:0;width:100%;height:100%;background: var(--primary-gradient);opacity:0;transition:var(--transition);}
        .social-links a:hover::before { opacity:1;}
        .social-links a:hover { transform:translateY(-5px) scale(1.1); box-shadow: var(--shadow-light);}
        .social-links a i { position: relative; z-index: 2; color: var(--text-primary); }

        /* Scrollbar */
        ::-webkit-scrollbar { width:8px; }
        ::-webkit-scrollbar-track { background: rgba(255,255,255,0.1); }
        ::-webkit-scrollbar-thumb { background: var(--primary-gradient); border-radius:4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--secondary-gradient); }

        /* Responsive */
        @media(max-width:1200px){ .search-input{width:150px;} .search-input:focus{width:180px;} .nav-pill span{font-size:0.8rem;} }
        @media(max-width:991.98px){ .navbar-collapse{flex-direction:column;gap:1rem;background:var(--bg-navbar);padding:1.5rem;border-radius:15px;border:1px solid var(--glass-border);} .nav-pills-container{flex-direction:column;width:100%;gap:0.5rem;background:transparent;border:none;padding:0;} .nav-pill{width:100%;justify-content:center;padding:1rem;} .navbar-actions{width:100%;flex-direction:column;gap:1rem;} .search-input{width:100%;} .search-input:focus{width:100%;} .action-btn{width:100%;justify-content:center;} }
        @media(max-width:767.98px){ .navbar-brand{font-size:1.3rem;} .btn-text{display:none;} .nav-pill span{display:none;} .nav-pill{padding:0.6rem;justify-content:center;} }
    </style>
    @stack('styles')
</head>
<body>
    <div class="min-h-screen">
        @include('layouts.navigation')

        <main>
            <!-- Alerts -->
            @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
            @endif
            @if(session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
            @endif

            @yield('content')
        </main>

        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-4">
                        <h5>ElectroShop</h5>
                        <p class="mb-4">Votre destination pour tous les produits électroniques de qualité. Innovation, performance et style réunis.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5>Navigation</h5>
                        <ul class="list-unstyled">
                            <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Accueil</a></li>
                            <li><a href="{{ route('products.index') }}"><i class="fas fa-shopping-bag"></i> Produits</a></li>
                            <li><a href="{{ route('about') }}"><i class="fas fa-info-circle"></i> À propos</a></li>
                            <li><a href="{{ route('contact') }}"><i class="fas fa-envelope"></i> Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <h5>Catégories</h5>
                        <ul class="list-unstyled">
                            @forelse($categories ?? [] as $cat)
                                <li><a href="{{ route('categories.show', $cat) }}"><i class="fas fa-tag"></i> {{ $cat->name }}</a></li>
                            @empty
                                <li><a href="#"><i class="fas fa-tag"></i> Smartphones</a></li>
                                <li><a href="#"><i class="fas fa-tag"></i> Ordinateurs</a></li>
                                <li><a href="#"><i class="fas fa-tag"></i> Audio</a></li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <h5>Contact</h5>
                        <address>
                            <p><i class="fas fa-map-marker-alt"></i> Avenue Mohammed V, Rabat</p>
                            <p><i class="fas fa-phone"></i> +212 10 20 30 10</p>
                            <p><i class="fas fa-envelope"></i> info@electroshop.com</p>
                        </address>
                    </div>
                </div>
                <div class="row mt-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.1);">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0">&copy; {{ date('Y') }} ElectroShop. Tous droits réservés.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <p class="mb-0">Conçu avec ❤️ pour l'innovation</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const root = document.documentElement;
            const toggle = document.getElementById('themeToggle');
            const icon = toggle ? toggle.querySelector('i') : null;
            const savedTheme = localStorage.getItem('theme');
            
            if(savedTheme){ 
                root.setAttribute('data-theme', savedTheme);
                if(icon) icon.className = savedTheme==='dark'?'fas fa-sun':'fas fa-moon';
            }

            if(toggle){
                toggle.addEventListener('click',()=>{
                    const isDark = root.getAttribute('data-theme')==='dark';
                    root.setAttribute('data-theme', isDark?'light':'dark');
                    localStorage.setItem('theme', isDark?'light':'dark');
                    icon.className = isDark?'fas fa-moon':'fas fa-sun';
                });
            }

            // Navbar scroll
            const navbar = document.querySelector('.navbar');
            window.addEventListener('scroll', function(){ if(window.scrollY>50){navbar.classList.add('scrolled');}else{navbar.classList.remove('scrolled');} });

            // Tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(t){ return new bootstrap.Tooltip(t); });
        });
    </script>
    @stack('scripts')
</body>
</html>
