<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'details',
        'image_path',
        'category',
        'user_id',
        'category',
    ];

    /**
     * Relation avec l'utilisateur propriétaire du produit.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
