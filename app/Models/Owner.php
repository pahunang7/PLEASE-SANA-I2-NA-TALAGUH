<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    protected $table = 'owner';
    protected $primaryKey = 'owner_no';
    public function getRouteKeyName()
    {
        return 'owner_no';
    }

    public $timestamps = false;

    protected $fillable = [
        'full_name',
        'address',
        'telephone_no'
    ];
}
