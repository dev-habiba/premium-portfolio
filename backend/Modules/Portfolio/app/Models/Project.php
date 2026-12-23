<?php

namespace Modules\Portfolio\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\Models\Media;


class Project extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'projects';

    protected $fillable = [
        'userId',
        'category_id',
        'thumbnail_id',
        'title',
        'slug',
        'short_description',
        'description',
        'project_url',
        'github_url',
        'client_name',
        'project_date',
        'is_featured',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'project_date' => 'date',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId', 'userId');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'category_id');
    }

    public function thumbnail(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'thumbnail_id');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(
            Skill::class,
            'project_skill',
            'project_id',
            'skill_id'
        )->withPivot('userId')->withTimestamps();
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class, 'project_id')
            ->orderBy('sort_order');
    }
}
