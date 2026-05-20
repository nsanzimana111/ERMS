<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosition extends Model
{
    protected $fillable = [
        'position_name',
        'department',
        'required_qualifications',
        'descriptions',
    ];

    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }
}
