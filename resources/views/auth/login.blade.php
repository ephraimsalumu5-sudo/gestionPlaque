<x-guest-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        /* 1. Structure de base */
        .min-h-screen {
            background-color: #f8fafc !important; /* Gris très clair pro */
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 20px;
        }

        /* 2. Card de connexion élégante */
        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 480px;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.04);
            border: 1px solid #f1f5f9;
        }

        /* 3. En-tête du projet */
        .brand-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .brand-logo {
            width: 60px;
            height: 60px;
            background: #0f172a;
            color: white;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.5rem;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2);
        }

        h1 { font-size: 1.75rem; font-weight: 800; color: #0f172a; letter-spacing: -0.5px; }
        .subtitle { color: #64748b; font-size: 0.95rem; margin-top: 8px; }

        /* 4. Formulaire ultra-pro */
        .form-group { margin-bottom: 20px; }
        
        label { 
            display: block; 
            font-size: 0.85rem; 
            font-weight: 600; 
            color: #334155; 
            margin-bottom: 8px; 
            padding-left: 4px;
        }

        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        input {
            width: 100%;
            padding: 14px 16px 14px 45px !important;
            background: #fdfdfd !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px !important;
            font-size: 0.95rem;
            color: #1e293b;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        input:focus {
            border-color: #0f172a !important;
            background: #fff !important;
            box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.06) !important;
            outline: none;
        }

        /* 5. Bouton d'action principal */
        .btn-login {
            width: 100%;
            padding: 16px;
            background: #0f172a;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            background: #1e293b;
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.15);
        }

        /* 6. Footer et liens */
        .login-footer {
            margin-top: 30px;
            text-align: center;
            font-size: 0.9rem;
            color: #64748b;
        }

        .login-footer a {
            color: #0f172a;
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s;
        }

        .login-footer a:hover { color: #3b82f6; }

        .forgot-pass {
            display: block;
            text-align: right;
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 8px;
            text-decoration: none;
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="login-card">
        <div class="brand-section">
            <div class="brand-logo">
                <i class="fas fa-steering-wheel"></i>
            </div>
            <h1>Espace Chauffeur</h1>
            <p class="subtitle">Connectez-vous pour gérer vos missions</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Identifiant Email</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="votre@email.com" :value="old('email')" required autofocus />
                </div>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="••••••••" required />
                </div>
                <a href="{{ route('password.request') }}" class="forgot-pass">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="btn-login">
                Se connecter <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <div class="login-footer">
            Vous n'avez pas encore de compte ? <br>
            <a href="{{ route('register') }}">Demander l'accès à la flotte</a>
        </div>
    </div>
</x-guest-layout>