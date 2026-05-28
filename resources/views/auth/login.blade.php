<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - FromaGasy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-orange-50 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md">

        {{-- ✅ Logo centré --}}
        <div class="flex flex-col items-center mb-8">
            <img src="{{ asset('images/logo.png') }}" alt="FromaGasy" class="h-30 w-auto object-contain mx-auto"
                style="max-width: 150px;">
            <p class="text-gray-500 mt-3 text-sm">Connectez-vous à votre compte</p>
        </div>

        {{-- Carte --}}
        <div class="bg-white rounded-3xl shadow-xl p-8">

            {{-- Message de succès --}}
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 rounded-2xl px-4 py-3 mb-6 text-sm">
                    <p>✓ {{ session('success') }}</p>
                </div>
            @endif

            {{-- Erreurs en français --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl px-4 py-3 mb-6 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Adresse email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        placeholder="Veuillez saisir votre email" required autofocus
                        class="w-full border border-gray-200 rounded-2xl px-4 py-3
                                  focus:outline-none focus:ring-2 focus:ring-primary-400
                                  focus:border-transparent transition">
                </div>

                {{-- ✅ Mot de passe avec toggle --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="login-password" placeholder="Votre mot de passe"
                            required
                            class="w-full border border-gray-200 rounded-2xl px-4 py-3 pr-12
                                      focus:outline-none focus:ring-2 focus:ring-primary-400
                                      focus:border-transparent transition">

                        {{-- Bouton toggle --}}
                        <button type="button" onclick="toggleVisibility('login-password', 'eye-login')"
                            class="absolute right-4 top-1/2 -translate-y-1/2
                                       text-gray-400 hover:ring-primary-400 transition">
                            @include('components.eye-icon', ['id' => 'eye-login'])
                        </button>
                    </div>
                </div>

                {{-- Se souvenir + Mot de passe oublié --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded accent-orange-600">
                        Se souvenir de moi
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-primary-600 hover:underline">
                            Mot de passe oublié ?
                        </a>
                    @endif
                </div>

                {{-- Bouton connexion --}}
                <button type="submit"
                    class="w-full bg-primary-500 hover:bg-primary-600 active:scale-95
                               text-white py-4 rounded-2xl font-semibold text-lg transition">
                    Se connecter
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="text-primary-600 font-semibold hover:underline">
                    S'inscrire
                </a>
            </p>
        </div>
    </div>

    {{-- ✅ Script toggle password --}}
    @include('components.toggle-password-script')

</body>

</html>
