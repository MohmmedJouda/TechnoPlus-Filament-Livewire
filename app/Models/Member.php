<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'id',
        'name',
        'designation',
        'fb_url',
        'tw_url',
        'in_url',
        'image',
        'status'
    ];
}
