<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyForRent extends Model
{

protected $table = 'property_for_rent';

protected $primaryKey = 'property_no';
public function getRouteKeyName()
{
    return 'property_no';
}

protected $fillable = [
    'street','area','city','postcode',
    'property_type','no_of_rooms','monthly_rent',
    'owner_no','branch_no','staff_no', 'status'
];

public function viewings()
{
    return $this->hasMany(Viewing::class, 'property_no');
}

public function leases()
{
    return $this->hasMany(LeaseAgreement::class, 'property_no');
}

public function owner()
{
    return $this->belongsTo(Owner::class, 'owner_no');
}

public function staff()
{
    return $this->belongsTo(Staff::class, 'staff_no');
}

public function branch()
{
    return $this->belongsTo(BranchOffice::class, 'branch_no');
}

}
