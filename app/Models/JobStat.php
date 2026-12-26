<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobStat extends Model
{
    protected $fillable = [
        'idno',
        'employer_idno',
        'employment_status',
        'feedback',
    ];

    protected $table = 'jobstat';
}
