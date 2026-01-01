<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'name',
        'image',
        'category',
        'durability',
        'condition',
        'hp',
        'attack',
        'defence',
        'condition_usage',
        'strength_needed',
    ];

    protected $casts = [
        'durability' => 'integer',
        'hp' => 'integer',
        'attack' => 'integer',
        'defence' => 'integer',
        'strength_needed' => 'integer',
    ];

    public function scopeSearch($query, $searchTerm)
    {
        return $query->where('name', 'like', "%{$searchTerm}%")
                     ->orWhere('category', 'like', "%{$searchTerm}%");
    }
}
