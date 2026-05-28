@extends('admin.layouts.app')
@section('title', 'Commandes')
@section('subtitle', $commandes->total() . ' commande(s)')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-400 uppercase">#</th>
                    <th class="text-left px-4 py-4 text-xs font-semibold text-gray-400 uppercase">Client</th>
                    <th class="text-left px-4 py-4 text-xs font-semibold text-gray-400 uppercase">Date</th>
                    <th class="text-left px-4 py-4 text-xs font-semibold text-gray-400 uppercase">Total</th>
                    <th class="text-left px-4 py-4 text-xs font-semibold text-gray-400 uppercase">Statut</th>
                    <th class="px-4 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($commandes as $commande)
                    @php
                        $couleurs = [
                            'en_attente' => 'bg-yellow-100 text-yellow-700',
                            'payée' => 'bg-blue-100 text-blue-700',
                            'expédiée' => 'bg-purple-100 text-purple-700',
                            'livrée' => 'bg-green-100 text-green-700',
                            'annulée' => 'bg-red-100 text-red-600',
                        ];
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-bold text-gray-900">#{{ str_pad($commande->id, 5, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="px-4 py-4 text-gray-700">{{ $commande->user->name ?? 'Invité' }}</td>
                        <td class="px-4 py-4 text-gray-400 text-xs">{{ $commande->date_commande->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-4 font-semibold">{{ number_format($commande->total, 0, ',', ' ') }} Ar</td>
                        <td class="px-4 py-4">
                            <form action="{{ route('admin.commandes.statut', $commande) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <select name="statut" onchange="this.form.submit()"
                                    class="border border-gray-200 rounded-xl px-3 py-1.5 text-xs font-medium {{ $couleurs[$commande->statut] ?? '' }} focus:outline-none cursor-pointer">
                                    @foreach (['en_attente' => '<i class="fas fa-hourglass-half"></i> En attente', 'payée' => '<i class="fas fa-credit-card"></i> Payée', 'expédiée' => '<i class="fas fa-truck"></i> Expédiée', 'livrée' => '<i class="fas fa-box-open"></i> Livrée', 'annulée' => '<i class="fas fa-times-circle"></i> Annulée'] as $val => $label)
                                        <option value="{{ $val }}"
                                            {{ $commande->statut === $val ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-4">
                            <a href="{{ route('admin.commandes.show', $commande) }}"
                                class="text-xs text-primary-600 hover:underline font-medium">Détail →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center text-gray-400">Aucune commande</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-50">{{ $commandes->links() }}</div>
    </div>
@endsection
