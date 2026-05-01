<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaseAgreement extends Model
{
    protected $table = 'lease_agreement';
    protected $primaryKey = 'lease_no';

    public function getRouteKeyName()
    {
        return 'lease_no';
    }

    public $timestamps = false;

    protected $fillable = [
        'property_no',
        'renter_no',
        'staff_no',
        'lease_start',
        'lease_end',
        'rent',
        'duration',
        'deposit_paid',
        'payment_method',
        'deposit'
    ];

    protected $casts = [
        'lease_start' => 'date',
        'lease_end'   => 'date',
        'rent'        => 'decimal:2',
        'deposit'     => 'decimal:2',
    ];

    public function property()
{
    return $this->belongsTo(PropertyForRent::class, 'property_no');
}

public function renter()
{
    return $this->belongsTo(Renter::class, 'renter_no');
}

public function staff()
{
    return $this->belongsTo(Staff::class, 'staff_no');
}
}
