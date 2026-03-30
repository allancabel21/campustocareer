<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlumniActivityRegistration extends Model
{
    protected $table = 'alumni_activity_registrations';

    protected $fillable = [
        'alumni_activity_id',
        'user_id',
        'registered_at',
        'attended',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
        'attended' => 'boolean',
    ];

    public function alumniActivity(): BelongsTo
    {
        return $this->belongsTo(AlumniActivity::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
