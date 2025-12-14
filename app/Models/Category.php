<?php

namespace App\Models;

use App\Traits\LogsActivity;use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Items in this category
     */
    public function items()
    {
        return $this->hasMany(Item::class);
    }

    /**
     * Check if category can be deleted
     */
    public function canDelete(): bool
    {
        return $this->items()->count() === 0;
    }
}
