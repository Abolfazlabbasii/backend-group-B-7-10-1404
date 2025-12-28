<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class passenger extends Model
{
    protected $fillable =
        [
            'passanger_id',
            'full_name',
            'national_code'
        ]

    ;
}
