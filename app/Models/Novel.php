<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Novel extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'genre',
        'synopsis',
        'prologue',
        'ar_app_name',
        'ar_app_version',
        'ar_app_url',
        'total_chapters',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'total_chapters' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scenes(): HasMany
    {
        return $this->hasMany(Scene::class)->orderBy('sort_order');
    }

    public function characters(): HasMany
    {
        return $this->hasMany(Character::class)->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function barcodes(): HasManyThrough
    {
        return $this->hasManyThrough(Barcode::class, Scene::class);
    }
}
