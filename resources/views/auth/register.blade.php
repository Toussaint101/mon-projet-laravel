<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - FromaGasy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FDF8F3] min-h-screen flex items-center justify-center py-12 px-4">

    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="flex flex-col items-center mb-8">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="FromaGasy" class="h-30 w-auto object-contain mx-auto"
                    style="max-width: 150px;">
            </a>
            <p class="text-gray-600 mt-4 text-sm">Créez votre compte client</p>
        </div>

        {{-- Carte --}}
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 mb-6 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                {{-- Nom --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nom complet
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                        placeholder="Ex : Jean Rakoto"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3
                               focus:outline-none focus:border-[#D99018] focus:ring-2 focus:ring-[#D99018]/20
                               transition duration-200">
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Adresse email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        placeholder="votre@email.com"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3
                               focus:outline-none focus:border-[#D99018] focus:ring-2 focus:ring-[#D99018]/20
                               transition duration-200">
                </div>

                {{-- Mot de passe --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="register-password" placeholder="Min. 8 caractères"
                            required
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 pr-12
                                   focus:outline-none focus:border-[#D99018] focus:ring-2 focus:ring-[#D99018]/20
                                   transition duration-200">
                        <button type="button" onclick="toggleVisibility('register-password', 'eye-register-pwd')"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400  transition">
                            @include('components.eye-icon', ['id' => 'eye-register-pwd'])
                        </button>
                    </div>
                </div>

                {{-- Confirmation --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Confirmer le mot de passe
                    </label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="register-password-confirm"
                            placeholder="Répétez le mot de passe" required
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 pr-12
                                   focus:outline-none focus:border-[#D99018] focus:ring-2 focus:ring-[#D99018]/20
                                   transition duration-200">
                        <button type="button"
                            onclick="toggleVisibility('register-password-confirm', 'eye-register-confirm')"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 transition">
                            @include('components.eye-icon', ['id' => 'eye-register-confirm'])
                        </button>
                    </div>
                </div>

                {{-- Bouton --}}
                <button type="submit"
                    class="w-full bg-[#D99018] hover:bg-[#C08010] text-white font-semibold py-3.5 rounded-xl
                           transition duration-200 shadow-md hover:shadow-lg">
                    Créer mon compte
                </button>
            </form>

            <p class="text-center text-sm text-gray-600 mt-6">
                Déjà un compte ?
                <a href="{{ route('login') }}"
                    class="text-[#D99018] hover:text-[#C08010] font-semibold hover:underline">
                    Se connecter
                </a>
            </p>
        </div>
    </div>

    @include('components.toggle-password-script')
</body>

</html>
