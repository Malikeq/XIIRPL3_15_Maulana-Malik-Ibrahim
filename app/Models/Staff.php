<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'notes',
    ];

    /**
     * Events this staff is assigned to.
     */
    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_staff')->withTimestamps();
    }
}


