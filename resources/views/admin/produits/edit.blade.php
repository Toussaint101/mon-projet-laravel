@extends('admin.layouts.app')
@section('title', 'Modifier : ' . $produit->nom)

@section('actions')
    <a href="{{ route('admin.produits.index') }}" class="text-sm text-gray-500 hover:text-orange-600">← Retour</a>
@endsection

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl shadow-sm p-8">

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 mb-6 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.produits.update', $produit) }}" method="POST" enctype="multipart/form-data"
                class="space-y-5">
                @csrf @method('PUT')
                @include('admin.produits._form')
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.produits.index') }}"
                        class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-sm font-medium transition">
                        Annuler
                    </a>
                    <button type="submit"
                        class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl text-sm font-semibold transition">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
