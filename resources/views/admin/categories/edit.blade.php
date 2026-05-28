@extends('admin.layouts.app')

@section('title', 'Modifier catégorie')
@section('header', 'Modifier : ' . $categorie->nom)

@section('content')
    <div class="max-w-2xl">
        <form method="POST" action="{{ route('admin.categories.update', $categorie) }}"
            class="bg-white rounded-3xl shadow-sm p-8 space-y-6">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-4 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Nom de la
                    catégorie</label>
                <input type="text" name="nom" value="{{ old('nom', $categorie->nom) }}" required
                    class="w-full border border-gray-200 bg-gray-50 rounded-2xl px-5 py-3 focus:outline-none focus:border-orange-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Description</label>
                <textarea name="description" rows="4"
                    class="w-full border border-gray-200 bg-gray-50 rounded-2xl px-5 py-3 focus:outline-none focus:border-orange-400">{{ old('description', $categorie->description) }}</textarea>
            </div>

            <div class="flex items-center gap-4 pt-4">
                <button type="submit"
                    class="bg-primary-500 hover:bg-primary-600 text-white px-8 py-3 rounded-2xl font-semibold">
                    Enregistrer les modifications
                </button>
                <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-gray-700">Annuler</a>
            </div>
        </form>
    </div>
@endsection
