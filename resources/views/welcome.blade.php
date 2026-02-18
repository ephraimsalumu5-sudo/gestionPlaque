<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GESTION PLAQUE - Gestion de Contrôle Routier</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }

        /* CONFIGURATION DE L'IMAGE D'ARRIÈRE-PLAN */
        .hero-section {
            position: relative;
            height: 100vh;
            min-height: 500px;
            /* REMPLACE l'URL CI-DESSOUS PAR TON IMAGE (ex: asset('images/bg.jpg')) */
            background: url('/images/bg-police.jpg') no-repeat center center;
            background-size: cover;
            display: flex;
            align-items: center;
            color: white;
        }

        /* Filtre sombre pour rendre le texte lisible sur l'image */
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6); /* Ajuste l'opacité ici (0.6 = 60%) */
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .navbar {
            background: rgba(0, 0, 0, 0.8) !important;
            backdrop-filter: blur(5px);
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            padding: 12px 30px;
            font-weight: bold;
            border-radius: 50px;
        }

        .feature-icon {
            font-size: 2.5rem;
            color: #0d6efd;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-shield-alt me-2 text-primary"></i>GESTION PLAQUE
            </a>
            <div class="ms-auto">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-light btn-sm">Mon Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-link text-white text-decoration-none me-3">Connexion</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">S'enregistrer</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container hero-content text-center">
            <h1 class="display-2 fw-bold mb-4">Sécurité Routière <br><span class="text-primary">Connectée</span></h1>
            <p class="lead mb-5 px-md-5">Système intelligent de vérification de plaques et de gestion des infractions en temps réel pour les forces de l'ordre.</p>
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5">Lancer une Patrouille</a>
                <button class="btn btn-outline-light btn-lg px-5">En savoir plus</button>
            </div>
        </div>
    </header>

    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="p-4">
                        <i class="fas fa-search feature-icon"></i>
                        <h3 class="fw-bold">Recherche Rapide</h3>
                        <p class="text-muted">Accédez instantanément aux données d'un véhicule grâce à sa plaque d'immatriculation.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4">
                        <i class="fas fa-file-invoice-dollar feature-icon text-danger"></i>
                        <h3 class="fw-bold">PV Électronique</h3>
                        <p class="text-muted">Générez des rapports d'infraction numériques avec preuve photo directement sur le terrain.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4">
                        <i class="fas fa-chart-line feature-icon text-success"></i>
                        <h3 class="fw-bold">Statistiques</h3>
                        <p class="text-muted">Suivez l'activité des agents et l'évolution de la sécurité routière via un dashboard admin.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container text-center">
            <p class="mb-0 small text-uppercase fw-light tracking-wider">
                &copy; 2026 SécurePlate - Système de Gestion Plaque - République
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>