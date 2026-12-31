<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// categories table
class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];
// casts default boolean of 1, 0 to true , false
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
// one category can have multiple subcategories
    public function subcategories(): HasMany
    {
        return $this->hasMany(Subcategory::class);
    }
}