<?php

namespace Modules\Portfolio\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Skill extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'skills';

    protected $fillable = [
        'userId',
        'name',
        'slug',
        'category',
        'icon',
        'proficiency',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'proficiency' => 'integer',
            'sort_order' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'userId',
            'userId'
        );
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
