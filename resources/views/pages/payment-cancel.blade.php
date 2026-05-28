@extends('layouts.app')
@section('title', 'Paiement annulé')
@section('content')
    <div class="max-w-2xl mx-auto px-6 py-20 text-center">
        <div class="text-7xl mb-6"><i class="fas fa-times-circle text-red-500"></i></div>
        <h1 class="text-3xl font-bold text-gray-900 mb-3">Paiement annulé</h1>
        <p class="text-gray-400 mb-10">Votre commande est conservée. Vous pouvez réessayer.</p>
        <a href="{{ route('panier.index') }}"
            class="bg-orange-600 hover:bg-orange-700 text-white px-8 py-3 rounded-2xl font-semibold transition">
            Retour au panier
        </a>
    </div>
@endsection
