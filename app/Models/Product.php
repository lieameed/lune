<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $attributes = [
        'is_new' => false,
    ];

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'image_path',
        'is_new',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_new' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
