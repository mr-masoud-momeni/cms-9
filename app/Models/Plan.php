<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'products_limit',
        'articles_limit',
        'features',
    ];

    protected $casts = [
        'products_limit' => 'integer',
        'articles_limit' => 'integer',
        'features' => 'array',
    ];

    public function hasFeature(string $feature): bool
    {
        return (bool) data_get($this->features ?? [], $feature, false);
    }

    public function shops()
    {
        return $this->hasMany(Shop::class);
    }
}
