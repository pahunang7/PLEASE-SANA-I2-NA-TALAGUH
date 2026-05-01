<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Viewing extends Model
{
    
    protected $table = 'viewing';

    public $incrementing = false;
    protected $primaryKey = null;
    public $timestamps = false;

    protected $fillable = [
    'property_no','renter_no','viewing_date','comments'
];

    protected $casts = [
    'viewing_date' => 'date'
    ];
}
