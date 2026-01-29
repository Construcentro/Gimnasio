<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Routine extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'level',
        'goal',
        'duration',
        'media_path',
        'media_type',
        'instructions',
        'content',
        'is_featured',
        'created_by',
    ];

    protected $casts = [
        'content' => 'array',
        'is_featured' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($routine) {
            if (!$routine->slug && $routine->name) {
                $routine->slug = Str::slug($routine->name);
            }
        });

        static::updating(function ($routine) {
            if ($routine->isDirty('name') && !$routine->isDirty('slug')) {
                $routine->slug = Str::slug($routine->name);
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
