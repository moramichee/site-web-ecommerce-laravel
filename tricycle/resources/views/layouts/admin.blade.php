<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ElectroShop - Administration">
    <title>ElectroShop Admin - @yield('title', 'Panneau d\'administration')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #3498db; /* Bleu */
            --secondary-color: #2c3e50; /* Gris foncé */
            --accent-color: #e74c3c; /* Rouge/Orange */
            --light-bg: #f8f9fa; /* Arrière-plan clair */
            --dark-bg: #212529; /* Arrière-plan très foncé pour navbar/sidebar */
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            min-height: 100vh; /* S'assure que le corps prend toute la hauteur */
            display: flex;
            flex-direction: column; /* Permet au footer de rester en bas si vous en ajoutez un */
        }

        /* Styles de la Sidebar */
        .sidebar {
            background-color: var(--dark-bg);
            color: white;
            min-height: calc(100vh - 56px); /* Hauteur de la sidebar (100vh - hauteur de la navbar) */
            width: 250px;
            position: fixed; /* Fixe la sidebar sur le côté */
            top: 56px; /* Commence sous la navbar */
            left: 0;
            z-index: 100;
            padding-top: 20px;
            transition: all 0.3s ease; /* Transition pour l'ouverture/fermeture */
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar-heading {
            padding: 0.875rem 1.25rem;
            font-size: 1.2rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1rem;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1.25rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
            border-radius: 5px; /* Petits coins arrondis */
            margin: 0 10px; /* Marge latérale */
        }

        .sidebar .nav-link:hover {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar .nav-link.active {
            color: white;
            background-color: var(--primary-color);
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .sidebar .nav-link i {
            margin-right: 0.75rem;
            width: 20px; /* Largeur fixe pour les icônes pour l'alignement */
            text-align: center;
        }

        /* Styles du Contenu Principal */
        .content {
            margin-left: 250px; /* Laisse de la place pour la sidebar */
            padding: 56px 0 0 0; /* Padding pour la navbar fixe */
            flex: 1; /* Permet au contenu de s'étendre */
            transition: all 0.3s ease;
        }

        /* Styles de la Navbar (en haut) */
        .navbar {
            background-color: var(--dark-bg);
            padding: 0.5rem 1rem;
            position: fixed; /* Fixe la navbar en haut */
            top: 0;
            right: 0;
            left: 0;
            z-index: 1030; /* Assure que la navbar est au-dessus de tout */
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            font-weight: 700;
            color: white;
            text-decoration: none;
            font-size: 1.25rem;
        }

        .navbar-brand i {
            margin-right: 0.5rem;
            color: var(--accent-color); /* Couleur accent pour l'icône du logo */
        }

        /* Responsive pour la sidebar et le contenu */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px; /* Cache la sidebar sur les petits écrans */
            }

            .sidebar.active {
                margin-left: 0; /* Affiche la sidebar quand elle est active */
            }

            .content {
                margin-left: 0; /* Le contenu prend toute la largeur */
            }

            .content.active {
                margin-left: 250px; /* Déplace le contenu quand la sidebar est ouverte */
            }
        }

        /* Styles généraux pour les cartes et tables en admin */
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .card-header {
            font-weight: 600;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            background-color: white;
            padding: 1rem 1.5rem;
            font-size: 1.1rem;
        }

        .table thead th {
            font-weight: 600;
            background-color: #f2f4f6; /* Un léger gris pour l'en-tête de tableau */
            border-bottom: 2px solid #dee2e6;
        }

        .table tbody tr:hover {
            background-color: #fdfdfe; /* Effet hover sur les lignes de tableau */
        }

        /* Styles pour les formulaires */
        .form-label.required::after {
            content: " *";
            color: var(--accent-color); /* Couleur rouge pour l'astérisque des champs requis */
            margin-left: 5px;
        }

        /* Boutons d'action dans les tableaux */
        .btn-sm {
            padding: 0.3rem 0.6rem;
            font-size: 0.8rem;
            border-radius: 5px;
        }
    </style>

    @stack('styles') {{-- Pour ajouter des styles spécifiques à des vues enfant --}}
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            {{-- Bouton pour ouvrir/fermer la sidebar sur mobile --}}
            <button class="btn btn-dark d-md-none me-2" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>

            {{-- Logo et titre de l'administration --}}
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-bolt"></i> ElectroShop Admin
            </a>

            {{-- Bouton pour le menu déroulant de la navbar sur mobile --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbarContent" aria-controls="adminNavbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Contenu de la navbar (profil utilisateur, déconnexion) --}}
            <div class="collapse navbar-collapse" id="adminNavbarContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i> Voir le site
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-heading">
            Menu principal
        </div>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Tableau de bord
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                    <i class="fas fa-shopping-bag"></i> Produits
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <i class="fas fa-list"></i> Catégories
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.users.index') }}"> {{-- Lien vers la gestion des utilisateurs si implémenté --}}
                    <i class="fas fa-users"></i> Utilisateurs
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.orders.index') }}"> {{-- Lien vers la gestion des commandes si implémenté --}}
                    <i class="fas fa-shopping-cart"></i> Commandes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#"> {{-- Lien vers les statistiques si implémenté --}}
                    <i class="fas fa-chart-bar"></i> Statistiques
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#"> {{-- Lien vers les paramètres si implémenté --}}
                    <i class="fas fa-cog"></i> Paramètres
                </a>
            </li>
        </ul>
    </div>

    <div class="content" id="content">
        {{-- Affichage des messages de session (succès/erreur) --}}
        @if(session('success'))
        <div class="container-fluid mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="container-fluid mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        @endif

        @yield('content') {{-- Ici sera injecté le contenu spécifique de chaque page admin --}}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logique pour le bouton de bascule de la sidebar sur mobile
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('active');
                    content.classList.toggle('active');
                });
            }

            // Initialiser les tooltips Bootstrap (si utilisés)
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    </script>

    @stack('scripts') {{-- Pour ajouter des scripts spécifiques à des vues enfant --}}
</body>
</html>