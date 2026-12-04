<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'brief',
        'technical_challenge',
        'solution',
        'github_url',
        'is_featured',
        'metrics',
    ];

    protected $casts = [
        'title' => 'array',
        'brief' => 'array',
        'technical_challenge' => 'array',
        'solution' => 'array',
        'is_featured' => 'boolean',
        'metrics' => 'array',
    ];

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class);
    }

    public function getTranslated(string $field, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $value = $this->getAttribute($field);

        if (is_array($value)) {
            return $value[$locale]
                ?? $value['en']
                ?? $value['ar']
                ?? (string) reset($value);
        }

        return (string) ($value ?? '');
    }
}