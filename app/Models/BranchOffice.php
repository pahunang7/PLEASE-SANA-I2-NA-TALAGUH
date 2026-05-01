<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchOffice extends Model
{
    protected $table = 'branch_office';
    protected $primaryKey = 'branch_no';
    public function getRouteKeyName()
{
    return 'branch_no';
}

    public $timestamps = false;

    protected $fillable = [
        'street',
        'area',
        'city',
        'postcode',
        'telephone_no',
        'fax_no'
    ];

    public function staff()
{
    return $this->hasMany(Staff::class, 'branch_no');
}

public function properties()
{
    return $this->hasMany(PropertyForRent::class, 'branch_no');
}

public function renters()
{
    return $this->hasMany(Renter::class, 'branch_no');
}
}
