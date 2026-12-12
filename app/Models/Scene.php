<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scene extends Model
{
    use HasFactory;

    protected $fillable = [
        'novel_id',
        'chapter_number',
        'scene_code',
        'title',
        'location',
        'dialogue_excerpt',
        'story_summary',
        'animation_title',
        'animation_duration_seconds',
        'evidence_image',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'chapter_number' => 'integer',
            'animation_duration_seconds' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function novel(): BelongsTo
    {
        return $this->belongsTo(Novel::class);
    }

    public function barcodes(): HasMany
    {
        return $this->hasMany(Barcode::class);
    }
}
