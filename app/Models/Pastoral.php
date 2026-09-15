<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pastoral extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'meeting_time',
        'image_url',
        'is_active',
    ];

    protected $casts = [
        'meeting_time' => 'datetime:H:i',
        'is_active' => 'boolean',
    ];

    public function agents(): HasMany
    {
        return $this->hasMany(Agent::class)->orderBy('order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}