<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'AUDEX') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body style="background:#f3f4f6; font-family: Arial, sans-serif;">

<!-- NAVIGATION -->
<header style="background:white; padding:15px; display:flex; justify-content:flex-end; gap:15px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">

    @if (Route::has('login'))
        @auth
            <a href="{{ url('/dashboard') }}"
               style="background:#2563eb; color:white; padding:8px 15px; border-radius:5px; text-decoration:none;">
                Dashboard
            </a>
        @else

            <a href="{{ route('login') }}"
               style="background:#16a34a; color:white; padding:8px 15px; border-radius:5px; text-decoration:none;">
                Se connecter
            </a>

            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                   style="background:#f59e0b; color:white; padding:8px 15px; border-radius:5px; text-decoration:none;">
                    S'inscrire
                </a>
            @endif

        @endauth
    @endif

</header>

<!-- CONTENU PRINCIPAL -->
<main style="text-align:center; margin-top:100px;">

    <h1 style="font-size:40px; color:#111827;">
        Bienvenue sur AUDEX
    </h1>

    <p style="font-size:18px; color:#6b7280; margin-top:10px;">
        Système de gestion de présence des employés
    </p>

    <p style="margin-top:20px; color:#9ca3af;">
        Connectez-vous pour accéder à votre espace de travail
    </p>

</main>

</body>
</html>