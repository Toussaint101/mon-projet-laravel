<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $table = 'commandes';

    protected $fillable = [
        'user_id',
        'total',
        'statut',
        'adresse_livraison',
        'date_commande',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'date_commande' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'commande_produit')
                    ->withPivot('quantite', 'prix_unitaire')
                    ->withTimestamps();
    }

    // Accessor bonus : total formaté
    public function getTotalFormateAttribute(): string
    {
        return number_format($this->total, 0, ',', ' ') . ' Ar';
    }
}
