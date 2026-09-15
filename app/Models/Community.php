<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
    use HasFactory;

    public const TYPE_MATRIZ = 'matriz';
    public const TYPE_CAPELA = 'capela';

    protected $fillable = [
        'name',
        'type',
        'address',
        'mass_times',
        'description',
        'image_url',
        'contact',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function isMatriz(): bool
    {
        return $this->type === self::TYPE_MATRIZ;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }
}
