<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listings extends Model
{
    protected $table = 'listings';

    protected $fillable = [
        'image',
        'name',
        'description',
        'category',
        'location',
        'start_date',
        'end_date',
        'reserve_price',
        'viewing_days',
        'status',
        'property_document',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}
