<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcements extends Model
{
    protected $fillable = [
        'idno',
        'title',
        'details',
    ];
    protected $table = 'announcement';
}
