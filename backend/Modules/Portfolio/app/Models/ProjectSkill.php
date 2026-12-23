<?php

namespace Modules\Portfolio\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class ProjectSkill extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'project_skill';

    protected $fillable = [
        'userId',
        'project_id',
        'skill_id',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class, 'skill_id');
    }

    public function projects(): BelongsToMany
{
    return $this->belongsToMany(
        Project::class,
        'project_skill',
        'skill_id',
        'project_id'
    )->withPivot('userId')->withTimestamps();
}
}
