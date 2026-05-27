@extends('admin.layouts.app')

@section('title', 'Produits')
@section('subtitle', $produits->total() . ' produit(s) au total')

@section('actions')
    <a href="{{ route('admin.produits.create') }}"
        class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition">
        + Nouveau produit
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wide">Produit</th>
                    <th class="text-left px-4 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wide">Catégorie
                    </th>
                    <th class="text-left px-4 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wide">Prix</th>
                    <th class="text-left px-4 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wide">Stock</th>
                    <th class="px-4 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($produits as $produit)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $produit->image ? (Str::startsWith($produit->image, 'http') ? $produit->image : asset('storage/' . $produit->image)) : 'https://picsum.photos/id/292/60/60' }}"
                                    class="w-12 h-12 rounded-xl object-cover">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $produit->nom }}</p>
                                    <p class="text-xs text-gray-400">{{ $produit->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-medium">
                                {{ $produit->category->nom ?? '—' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 font-semibold text-gray-900">
                            {{ number_format($produit->prix, 0, ',', ' ') }} Ar
                        </td>
                        <td class="px-4 py-4">
                            <span class="font-medium {{ $produit->stock > 5 ? 'text-green-600' : 'text-red-500' }}">
                                {{ $produit->stock }}
                            </span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-2 justify-end">
                                <a href="{{ route('admin.produits.edit', $produit) }}"
                                    class="bg-gray-100 hover:bg-orange-100 hover:text-orange-600 px-3 py-2 rounded-xl text-xs font-medium transition">
                                    ✏️ Modifier
                                </a>
                                <form action="{{ route('admin.produits.destroy', $produit) }}" method="POST"
                                    onsubmit="return confirm('Supprimer ce produit ?')">
                                    @csrf @method('DELETE')
                                    <button
                                        class="bg-gray-100 hover:bg-red-100 hover:text-red-600 px-3 py-2 rounded-xl text-xs font-medium transition">
                                        🗑 Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-gray-400">
                            Aucun produit. <a href="{{ route('admin.produits.create') }}"
                                class="text-orange-600 hover:underline">Créer le premier</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-50">
            {{ $produits->links() }}
        </div>
    </div>
@endsection
