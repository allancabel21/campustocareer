<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GraduateEducation extends Model
{
    protected $table = 'graduate_educations';

    protected $fillable = [
        'graduate_id',
        'level',
        'school_name',
        'degree_course',
        'units_earned',
        'year_from',
        'year_to',
        'honors_received',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public static function levelOptions(): array
    {
        return [
            'Elementary' => 'Elementary',
            'High School' => 'High School',
            'Senior High School' => 'Senior High School',
            'Vocational' => 'Vocational',
            'College' => 'College',
            "Master's" => "Master's",
            'Ph.D.' => 'Ph.D.',
            'Other' => 'Other',
        ];
    }

    public function graduate(): BelongsTo
    {
        return $this->belongsTo(Graduate::class);
    }
}
