<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Association extends Model
{
    protected $fillable = [
        'name',
        'description',
        'address',
        'city',
        'postal_code',
        'phone',
        'email',
        'creation_date',
        'member_count'
    ];

    protected $casts = [
        'creation_date' => 'date',
        'member_count' => 'integer'
    ];
}
