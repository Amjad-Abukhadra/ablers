<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['artwork_id', 'type', 'price', 'description', 'featured', 'images'];

    protected $casts = [
        'price' => 'decimal:2',
        'featured' => 'boolean',
        'images' => 'array',
    ];

    public function artwork(): BelongsTo
    {
        return $this->belongsTo(Artwork::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'tshirt' => 'T-Shirt',
            'hoodie' => 'Hoodie',
            'mug' => 'Mug',
            'phone_case' => 'Phone Case',
            default => ucfirst($this->type),
        };
    }
}
