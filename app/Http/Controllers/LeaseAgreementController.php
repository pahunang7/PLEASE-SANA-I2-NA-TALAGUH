<?php

namespace App\Http\Controllers;

use App\Models\LeaseAgreement;
use App\Models\PropertyForRent;
use App\Models\Renter;
use App\Models\Staff;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LeaseAgreementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $leases = LeaseAgreement::with(['property', 'renter', 'staff'])->get();
        return view('leases.index', compact('leases'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $properties = PropertyForRent::all();
        $renters = Renter::all();
        $staff = Staff::all();

        return view('leases.create', compact('properties', 'renters', 'staff'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'property_no' => 'required|exists:property_for_rent,property_no',
        'renter_no'   => 'required|exists:renter,renter_no',
        'staff_no'    => 'required|exists:staff,staff_no',
        'lease_start' => 'required|date',
        'lease_end'   => 'required|date|after:lease_start',
        'rent'        => 'required|numeric|min:1',
        'deposit'     => 'required|numeric|min:0',
        'deposit_paid' => 'required|in:Yes,No',
        'payment_method' => 'required|string',
    ]);

    
    $duration = Carbon::parse($request->lease_start)
                ->diffInMonths(Carbon::parse($request->lease_end));

    if ($duration < 3 || $duration > 12) {
        return back()->withErrors([
            'duration' => 'Lease must be between 3 and 12 months'
        ])->withInput();
    }

    $conflict = LeaseAgreement::where('property_no', $request->property_no)
    ->where(function ($query) use ($request) {
        $query->where('lease_start', '<=', $request->lease_end)
              ->where('lease_end', '>=', $request->lease_start);
    })->exists();

    if ($conflict) {
        return back()->withErrors([
            'property_no' => 'This property is already leased during the selected period'
        ])->withInput();
    }

    LeaseAgreement::create([
    'property_no'    => $request->property_no,
    'renter_no'      => $request->renter_no,
    'staff_no'       => $request->staff_no,
    'lease_start'    => $request->lease_start,
    'lease_end'      => $request->lease_end,
    'rent'           => $request->rent,
    'deposit'        => $request->deposit,
    'duration'       => $duration, 
    'deposit_paid'   => $request->deposit_paid,
    'payment_method' => $request->payment_method,
]);

        PropertyForRent::where('property_no', $request->property_no)
    ->update(['status' => 'Rented']);

    return redirect()->route('leases.index')
        ->with('success', 'Lease created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(LeaseAgreement $leaseAgreement)
    {
        return view('leases.show', compact('leaseAgreement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LeaseAgreement $leaseAgreement)
    {
       $properties = PropertyForRent::all();
        $renters = Renter::all();
        $staff = Staff::all();

        return view('leases.edit', compact('leaseAgreement', 'properties', 'renters', 'staff'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LeaseAgreement $leaseAgreement)
    {
$request->validate([
        'property_no' => 'required|exists:property_for_rent,property_no',
        'renter_no'   => 'required|exists:renter,renter_no',
        'staff_no'    => 'required|exists:staff,staff_no',
        'lease_start' => 'required|date',
        'lease_end'   => 'required|date|after:lease_start',
        'rent'        => 'required|numeric|min:1',
        'deposit'     => 'required|numeric|min:0',
        'deposit_paid' => 'required|in:Yes,No',
        'payment_method' => 'required|string',
    ]);

    
    $duration = Carbon::parse($request->lease_start)
                ->diffInMonths(Carbon::parse($request->lease_end));

    if ($duration < 3 || $duration > 12) {
        return back()->withErrors([
            'duration' => 'Lease must be between 3 and 12 months'
        ])->withInput();
    }

    $conflict = LeaseAgreement::where('property_no', $request->property_no)
    ->where('lease_no', '!=', $leaseAgreement->lease_no)
    ->where(function ($query) use ($request) {
        $query->where('lease_start', '<=', $request->lease_end)
              ->where('lease_end', '>=', $request->lease_start);
    })->exists();

if ($conflict) {
    return back()->withErrors([
        'property_no' => 'This property is already leased during the selected period'
    ])->withInput();
}

if ($leaseAgreement->property_no != $request->property_no) {
    PropertyForRent::where('property_no', $leaseAgreement->property_no)
        ->update(['status' => 'Available']);
}

    $leaseAgreement->update([
    'property_no'    => $request->property_no,
    'renter_no'      => $request->renter_no,
    'staff_no'       => $request->staff_no,
    'lease_start'    => $request->lease_start,
    'lease_end'      => $request->lease_end,
    'rent'           => $request->rent,
    'deposit'        => $request->deposit,
    'duration'       => $duration,
    'deposit_paid'   => $request->deposit_paid,
    'payment_method' => $request->payment_method,
]);

PropertyForRent::where('property_no', $request->property_no)
    ->update(['status' => 'Rented']);

    return redirect()->route('leases.index')
        ->with('success', 'Lease updated successfully');       
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LeaseAgreement $leaseAgreement)
    {
        PropertyForRent::where('property_no', $leaseAgreement->property_no)
        ->update(['status' => 'Available']);

         $leaseAgreement->delete();

        return redirect()->route('leases.index')
            ->with('success', 'Lease deleted successfully');
    }
}
