<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un compte</title>
    
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome (pour les icônes) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            height: 100%;
        }

        .register-background {
            height: 100vh;
            background: linear-gradient(135deg, #1a61cb, #02244b);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-card {
          background: #e0e7ffc4;
            padding: 40px;
            border-radius: 20px;
            width: 500px;
            max-width: 90%;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .register-logo {
            height: 70px;
            margin: 0 auto 15px;
            display: block;
        }

        .register-title {
            font-weight: 700;
            font-size: 24px;
            color: #1a237e;
            text-align: center;
            margin-bottom: 5px;
        }

        .register-subtitle {
            font-size: 14px;
            color: #3f51b5;
            text-align: center;
            margin-bottom: 25px;
        }

        .register-label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .input-icon {
            position: relative;
            margin-bottom: 20px;
        }

        .input-icon i {
            position: absolute;
            top: 13px;
            left: 12px;
            color: #777;
        }

        .register-input {
            width: 100%;
            padding: 12px 12px 12px 36px;
            padding-right: 0px;
            border: none;
            border-radius: 16px;
            background-color: #f0f0f0;
            font-size: 14px;
        }

        .register-button {
            width: 100%;
            padding: 12px;
            background-color: #2962ff;
            color: white;
            border: none;
            border-radius: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .register-button:hover {
            background-color: #0039cb;
            transform: translateY(-2px);
        }

        .register-login {
            margin-top: 20px;
            font-size: 13px;
            text-align: center;
        }

        .register-login a {
            color: #2962ff;
            text-decoration: none;
            font-weight: 500;
        }

        .register-error {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }

        ul {
            padding: 0;
            list-style: none;
        }
    </style>
</head>
<body>
    <div class="register-background">
        <div class="register-card">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="register-logo">
            <h2 class="register-title">Créer un compte</h2>
            <p class="register-subtitle">Inscrivez-vous pour accéder à la plateforme</p>

            @if ($errors->any())
                <div class="register-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <label for="name" class="register-label">Nom</label>
                <div class="input-icon">
                    <i class="fas fa-user"></i>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="register-input">
                </div>

                <label for="email" class="register-label">Email</label>
                <div class="input-icon">
                    <i class="fas fa-envelope"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="register-input">
                </div>

                <label for="password" class="register-label">Mot de passe</label>
                <div class="input-icon">
                    <i class="fas fa-lock"></i>
                    <input id="password" type="password" name="password" required class="register-input">
                </div>

                <label for="password_confirmation" class="register-label">Confirmer le mot de passe</label>
                <div class="input-icon">
                    <i class="fas fa-lock"></i>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="register-input">
                </div>

                <button type="submit" class="register-button">S’inscrire</button>
            </form>

            <p class="register-login">
                Vous avez déjà un compte ? 
                <a href="{{ route('login') }}">Se connecter</a>
            </p>
        </div>
    </div>
</body>
</html>

