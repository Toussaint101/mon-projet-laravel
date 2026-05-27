@php $p = $produit ?? null; @endphp

<div class="grid grid-cols-2 gap-4">
    <div class="col-span-2">
        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Nom</label>
        <input type="text" name="nom" value="{{ old('nom', $p?->nom) }}" required
               class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">
    </div>

    <div class="col-span-2">
        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Description</label>
        <textarea name="description" rows="3"
                  class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">{{ old('description', $p?->description) }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Prix (Ar)</label>
        <input type="number" name="prix" value="{{ old('prix', $p?->prix) }}" required min="0" step="100"
               class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">
    </div>

    <div>
        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $p?->stock ?? 0) }}" required min="0"
               class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">
    </div>

    <div>
        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Affinage</label>
        <input type="text" name="affinage" value="{{ old('affinage', $p?->affinage) }}"
               placeholder="Ex: 3 mois"
               class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">
    </div>

    <div>
        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Origine du lait</label>
        <input type="text" name="origine_lait" value="{{ old('origine_lait', $p?->origine_lait) }}"
               placeholder="Ex: Vache"
               class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">
    </div>

    <div class="col-span-2">
        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Catégorie</label>
        <select name="categorie_id" required
                class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">
            <option value="">-- Choisir --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('categorie_id', $p?->categorie_id) == $cat->id ? 'selected' : '' }}>
                    {{ $cat->nom }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-span-2">
        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Image</label>
        @if($p?->image)
            <div class="mb-3">
                <img src="{{ Str::startsWith($p->image, 'http') ? $p->image : asset('storage/'.$p->image) }}"
                     class="w-24 h-24 rounded-xl object-cover border border-gray-200">
                <p class="text-xs text-gray-400 mt-1">Image actuelle — laisser vide pour la conserver</p>
            </div>
        @endif
        <input type="file" name="image" accept="image/*"
               class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-orange-100 file:text-orange-700">
    </div>
</div>
