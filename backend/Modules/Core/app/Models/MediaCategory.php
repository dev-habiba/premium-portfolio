<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaCategory extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'media_categories';

    protected $fillable = [
        'userId',
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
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
