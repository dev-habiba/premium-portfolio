<?php

namespace Modules\Portfolio\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectCategory extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'project_categories';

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
        return $this->belongsTo(User::class, 'userId', 'userId');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'category_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

}
