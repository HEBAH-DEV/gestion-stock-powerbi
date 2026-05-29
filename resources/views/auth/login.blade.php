<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-background {
            height: 100vh;
            background: linear-gradient(135deg, #1a61cb, #02244b);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: #e0e7ffc4;
            padding: 40px;
            border-radius: 20px;
            width: 400px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        .login-logo {
            height: 100px;
            margin-bottom: 8px;
        }

        .login-title {
            font-weight: 700;
            font-size: 24px;
            color: #1a237e;
            margin-bottom: 5px;
        }

        .login-subtitle {
            font-size: 14px;
            color: #3f51b5;
            margin-bottom: 25px;
        }

        .login-label {
            display: block;
            text-align: left;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .login-input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: none;
            border-radius: 12px;
            background-color: #f0f0f0;
        }

        .login-button {
            width: 100%;
            padding: 12px;
            background-color: #2962ff;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .login-button:hover {
            background-color: #0039cb;
        }

        .login-register {
            margin-top: 20px;
            font-size: 13px;
        }

        .login-register a {
            color: #2962ff;
            text-decoration: none;
            font-weight: 500;
        }

        .login-error {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="login-background">
        <div class="login-card">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="login-logo">
            <h2 class="login-title">Connexion</h2>
            <p class="login-subtitle">Accédez à votre espace</p>

            @if(session('error'))
                <div class="login-error">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label for="email" class="login-label">Email</label>
                <input id="email" type="email" name="email" required placeholder="ex: user@gmail.com" class="login-input">

                <label for="password" class="login-label">Mot de passe</label>
                <input id="password" type="password" name="password" required placeholder="••••••••" class="login-input">

                <button type="submit" class="login-button">Se connecter</button>
            </form>

            <p class="login-register">
                Vous n’avez pas encore de compte ? 
                <a href="{{ route('register') }}">Créer un compte</a>
            </p>
        </div>
    </div>
</body>
</html>
