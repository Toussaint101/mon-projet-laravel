@extends('admin.layouts.app')

@section('title', 'Catégories')
@section('header', 'Gestion des catégories')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <p class="text-gray-500">{{ $categories->count() }} catégories au total</p>
        <a href="{{ route('admin.categories.create') }}"
            class="bg-primary-500 hover:bg-primary-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-2">
            + Nouvelle catégorie
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Produits</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($categories as $categorie)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-semibold text-gray-900">{{ $categorie->nom }}</td>
                        <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $categorie->slug }}</td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ Str::limit($categorie->description, 80) }}
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-flex items-center justify-center w-6 h-6 bg-orange-100 text-orange-700 rounded-lg text-xs font-bold">
                                {{ $categorie->produits_count }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.categories.edit', $categorie) }}"
                                class="text-blue-600 hover:underline text-xs font-medium mr-4">Modifier</a>

                            <form action="{{ route('admin.categories.destroy', $categorie) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Supprimer cette catégorie ? (Attention : elle contient {{ $categorie->produits_count }} produits)')"
                                    class="text-red-500 hover:underline text-xs font-medium">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
