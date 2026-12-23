<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'userId',
        'title',
        'icon',
        'url',
        'route',
        'params',
        'parent_id',
        'sort_order',
        'permission',
        'roles',
        'is_active',
        'is_hidden',
        'has_children',
        'module',
        'target',
    ];

    protected function casts(): array
    {
        return [
            'params' => 'array',
            'roles' => 'array',
            'is_active' => 'boolean',
            'is_hidden' => 'boolean',
            'has_children' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId', 'userId');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->orderBy('sort_order');
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }
}
