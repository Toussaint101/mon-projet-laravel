@extends('layouts.app')
@section('title', 'Choisir le paiement')
@section('content')
    <div class="max-w-xl mx-auto px-6 py-12">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Paiement Mobile</h1>
            <p class="text-gray-400 mt-1">Commande <span
                    class="font-semibold text-primary-500">#{{ str_pad($commande->id, 5, '0', STR_PAD_LEFT) }}</span></p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ number_format($total, 0, ',', ' ') }} Ar</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 rounded-2xl px-4 py-3 mb-6 text-sm">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('payment.initiate', $commande) }}" method="POST" class="space-y-6">
            @csrf

            {{-- Choix opérateur --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    Choisissez votre opérateur
                </label>
                <div class="grid grid-cols-3 gap-4">

                    {{-- MVola --}}
                    <label class="cursor-pointer">
                        <input type="radio" name="operator" value="mvola" class="sr-only peer"
                            {{ old('operator') === 'mvola' ? 'checked' : '' }}>
                        <div
                            class="border-2 border-gray-200 peer-checked:border-[#E2001A] peer-checked:bg-red-50
                rounded-2xl p-4 text-center transition hover:border-[#E2001A]">
                            <img src="{{ asset('images/operateurs/mvola.png') }}" alt="MVola"
                                class="h-12 w-auto mx-auto mb-2 object-contain"
                                onerror="this.src='https://placehold.co/80x40?text=MVola'">
                            <div class="font-bold text-[#E2001A] text-sm">MVola</div>
                            <div class="text-xs text-gray-400">Telma</div>
                        </div>
                    </label>

                    {{-- Orange Money --}}
                    <label class="cursor-pointer">
                        <input type="radio" name="operator" value="orange" class="sr-only peer"
                            {{ old('operator') === 'orange' ? 'checked' : '' }}>
                        <div
                            class="border-2 border-gray-200 peer-checked:border-[#FF6600] peer-checked:bg-orange-50
                rounded-2xl p-4 text-center transition hover:border-[#FF6600]">
                            <img src="{{ asset('images/operateurs/orange.png') }}" alt="Orange Money"
                                class="h-12 w-auto mx-auto mb-2 object-contain"
                                onerror="this.src='https://placehold.co/80x40?text=Orange'">
                            <div class="font-bold text-[#FF6600] text-sm">Orange Money</div>
                            <div class="text-xs text-gray-400">Orange</div>
                        </div>
                    </label>

                    {{-- Airtel Money --}}
                    <label class="cursor-pointer">
                        <input type="radio" name="operator" value="airtel" class="sr-only peer"
                            {{ old('operator') === 'airtel' ? 'checked' : '' }}>
                        <div
                            class="border-2 border-gray-200 peer-checked:border-[#E40000] peer-checked:bg-red-50
                rounded-2xl p-4 text-center transition hover:border-[#E40000]">
                            <img src="{{ asset('images/operateurs/airtel.png') }}" alt="Airtel Money"
                                class="h-12 w-auto mx-auto mb-2 object-contain"
                                onerror="this.src='https://placehold.co/80x40?text=Airtel'">
                            <div class="font-bold text-[#E40000] text-sm">Airtel Money</div>
                            <div class="text-xs text-gray-400">Airtel</div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Numéro de téléphone --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Numéro de téléphone
                </label>
                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Ex : 034 12 345 67"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 text-sm
                          focus:outline-none focus:border-orange-400 focus:ring-1 focus:ring-orange-300">
                <p class="text-xs text-gray-400 mt-1">Numéro lié à votre compte Mobile Money</p>
            </div>

            {{-- Récap --}}
            <div class="bg-gray-50 rounded-2xl p-4 text-sm text-gray-600 space-y-1">
                <div class="flex justify-between">
                    <span>Référence commande</span>
                    <span class="font-semibold">#{{ str_pad($commande->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex justify-between font-bold text-gray-900 border-t pt-2 mt-2">
                    <span>Montant à payer</span>
                    <span class="text-primary-500">{{ number_format($total, 0, ',', ' ') }} Ar</span>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-primary-500 hover:bg-primary-600 text-white font-semibold
                       py-4 rounded-2xl transition text-base">
                Continuer →
            </button>
        </form>
    </div>
@endsection
