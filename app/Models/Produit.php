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

    // Accessor : URL de l'image
    public function getImageUrlAttribute(): string
    {
        if (!$this->image) {
            return 'https://picsum.photos/400/300?random=' . $this->id;
        }

        // Si c'est déjà une URL externe
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        // Convertir le chemin relatif en URL complète
        return asset('storage/' . $this->image);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
