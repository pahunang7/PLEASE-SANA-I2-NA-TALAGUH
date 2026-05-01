<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Renter extends Model
{
    protected $primaryKey = 'renter_no';
    public function getRouteKeyName()
{
    return 'renter_no';
}
 
    public $timestamps = false;

protected $fillable = [
    'first_name','last_name','address','telephone_no',
    'preferred_type','preferred_location','max_rent',
    'staff_no','branch_no'
];

public function viewings()
{
    return $this->hasMany(Viewing::class, 'renter_no');
}

public function branch()
{
    return $this->belongsTo(BranchOffice::class, 'branch_no');
}

public function staff()
{
    return $this->belongsTo(Staff::class, 'staff_no');
}
}
