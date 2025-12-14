<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'subject_type',
        'subject_id',
        'action',
        'description',
        'properties',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'properties' => 'array',
    ];

    /**
     * User who performed this action
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the subject (polymorphic relationship)
     */
    public function subject()
    {
        return $this->morphTo();
    }

    /**
     * Get a formatted description with user name
     */
    public function getFormattedDescriptionAttribute()
    {
        $userName = $this->user ? $this->user->name : 'System';
        return "{$userName} {$this->description}";
    }
}
