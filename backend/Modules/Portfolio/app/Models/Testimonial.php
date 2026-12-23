<?php

namespace Modules\Portfolio\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\Models\Media;

class Testimonial extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'testimonials';

    protected $fillable = [
        'userId',
        'client_name',
        'client_position',
        'company_name',
        'client_image_id',
        'content',
        'rating',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'client_image_id' => 'integer',
            'rating' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId', 'userId');
    }

    public function clientImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'client_image_id', 'id');
    }
}
