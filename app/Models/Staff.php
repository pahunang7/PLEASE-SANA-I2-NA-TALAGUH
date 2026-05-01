<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
     protected $table = 'staff';
    protected $primaryKey = 'staff_no';
    public function getRouteKeyName()
{
    return 'staff_no';
}

    public $timestamps = false;

    protected $fillable = [
        'first_name',
        'last_name',
        'address',
        'telephone_no',
        'sex',
        'date_of_birth',
        'NIN',
        'position',
        'salary',
        'date_joined',
        'branch_no',
        'supervisor_staff_no'
    ];

    public function branch()
{
    return $this->belongsTo(BranchOffice::class, 'branch_no');
}

public function supervisor()
{
    return $this->belongsTo(Staff::class, 'supervisor_staff_no');
}

public function subordinates()
{
    return $this->hasMany(Staff::class, 'supervisor_staff_no');
}
}
