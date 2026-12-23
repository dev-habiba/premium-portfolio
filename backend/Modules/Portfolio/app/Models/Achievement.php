<?php

namespace Modules\Portfolio\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\Models\Media;

class Achievement extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'achievements';

    protected $fillable = [
        'userId',
        'title',
        'issuer',
        'description',
        'achievement_date',
        'credential_url',
        'media_id',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'achievement_date' => 'date',
            'media_id' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId', 'userId');
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'media_id', 'id');
    }
}
