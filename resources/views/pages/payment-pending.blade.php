@extends('layouts.app')
@section('title', 'Confirmation du paiement')
@section('content')
    <div class="max-w-lg mx-auto px-6 py-12 text-center">

        <div class="text-6xl mb-6 animate-pulse">📲</div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Confirmez sur votre téléphone</h1>

        @php
            $labels = ['mvola' => 'MVola (Telma)', 'orange' => 'Orange Money', 'airtel' => 'Airtel Money'];
            $label = $labels[$commande->payment_method] ?? $commande->payment_method;
        @endphp

        <p class="text-gray-500 mb-6">
            Une demande de paiement a été envoyée sur votre {{ $label }}
            au numéro <span class="font-bold text-gray-800">{{ $commande->payment_phone }}</span>.
        </p>

        <div class="bg-orange-50 border border-orange-200 rounded-2xl p-6 mb-8">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Référence de transaction</p>
            <p class="text-2xl font-mono font-bold text-orange-600">{{ $reference }}</p>
            <p class="text-xs text-gray-400 mt-2">Conservez cette référence</p>
        </div>

        <div class="bg-gray-50 rounded-2xl p-4 text-sm text-gray-600 mb-8 text-left space-y-2">
            <p class="font-semibold text-gray-800 mb-2">Instructions :</p>
            <p>1. Ouvrez votre application {{ $label }}</p>
            <p>2. Confirmez le paiement de
                <span class="font-bold">{{ number_format($commande->total, 0, ',', ' ') }} Ar</span>
            </p>
            <p>3. Entrez votre code PIN</p>
            <p>4. Cliquez sur "J'ai confirmé" ci-dessous</p>
        </div>

        <div class="flex flex-col gap-3">
            <form action="{{ route('payment.confirm', $commande) }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold
                           py-4 rounded-2xl transition text-base">
                    <i class="fas fa-check-circle"></i> J'ai confirmé le paiement
                </button>
            </form>

            <form action="{{ route('payment.cancel', $commande) }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-500
                           font-semibold py-3 rounded-2xl transition text-sm">
                    Annuler le paiement
                </button>
            </form>
        </div>
    </div>
@endsection
