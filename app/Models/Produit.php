<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Produit extends Model
{
    use HasFactory;

    protected $table = 'produits';

    protected $fillable = [
        'nom',
        'slug',
        'description',
        'prix',
        'image',
        'stock',
        'affinage',
        'origine_lait',
        'categorie_id',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'stock' => 'integer',
    ];

    // Relation
    public function category()
    {
        return $this->belongsTo(Category::class, 'categorie_id');
    }

    public function commandes()
    {
        return $this->belongsToMany(Commande::class, 'commande_produit')
            ->withPivot('quantite', 'prix_unitaire')
            ->withTimestamps();
    }

    // Accessor : prix formaté "10 000 Ar"
    public function getPrixFormateAttribute(): string
    {
        return number_format($this->prix, 0, ',', ' ') . ' Ar';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
