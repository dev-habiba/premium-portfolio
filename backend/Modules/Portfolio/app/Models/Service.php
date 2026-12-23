<?php

namespace Modules\Portfolio\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\Models\Media;

class Service extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'services';

    protected $fillable = [
        'userId',
        'title',
        'slug',
        'icon',
        'image_id',
        'short_description',
        'description',
        'price',
        'duration',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'image_id' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId', 'userId');
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id', 'id');
    }
}
