<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /**
     * Database Table
     */
    protected $table = 'settings';

    /**
     * Mass Assignable Fields
     */
    protected $fillable = [
        'userId',
        'group_name',
        'setting_key',
        'setting_value',
        'type',
        'label',
        'description',
        'is_public',
    ];

    /**
     * Attribute Casting
     */
    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
        ];
    }

    /**
     * User Relationship
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'userId',
            'userId'
        );
    }
}
