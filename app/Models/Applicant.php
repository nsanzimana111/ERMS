<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Applicant extends Model
{
    protected $fillable = [
        'job_position_id',
        'applicant_name',
        'national_id',
        'email',
        'contact_number',
        'application_date',
    ];

    public function jobPosition(): BelongsTo
    {
        return $this->belongsTo(JobPosition::class);
    }

    public function mark(): HasOne
    {
        return $this->hasOne(Mark::class);
    }
}
