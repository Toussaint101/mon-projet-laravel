<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',          // ← champ rôle admin/client
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ✅ Relation commandes — résout tous les "Undefined method 'commandes'"
    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class);
    }

    // ✅ Relation contacts (conversations)
    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class)->orderBy('created_at', 'desc');
    }

    // ✅ Relation messages
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    // ✅ Helper rôle
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }
}
