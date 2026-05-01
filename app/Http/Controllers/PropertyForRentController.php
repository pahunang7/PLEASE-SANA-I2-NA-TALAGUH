<?php

namespace App\Http\Controllers;

use App\Models\PropertyForRent;
use App\Models\Owner;
use App\Models\Staff;
use App\Models\BranchOffice;
use Illuminate\Http\Request;

class PropertyForRentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $properties = PropertyForRent::with(['owner','staff','branch','viewings','leases'])
        ->orderBy('city')
        ->get();
        return view('properties.index', compact('properties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $owners = Owner::all();
        $staff = Staff::orderBy('last_name')->get();
        $branches = BranchOffice::all();

        return view('properties.create', compact('owners', 'staff', 'branches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'street' => 'required|string|max:100',
        'area'   => 'required|string|max:100',
        'city'   => 'required|string|max:100',
        'postcode' => 'required|string|max:20',
        'property_type' => 'required|in:House,Flat,Apartment',
        'no_of_rooms'     => 'required|integer|min:1',
        'monthly_rent'    => 'required|numeric|min:1',
        'owner_no'        => 'required|exists:owner,owner_no',
        'staff_no'        => 'required|exists:staff,staff_no',
        'branch_no'       => 'required|exists:branch_office,branch_no',
        'status'          => 'nullable|in:Available,Rented,Reserved'
    ]);

    $staff = Staff::findOrFail($request->staff_no);

if ($staff->branch_no != $request->branch_no) {
    return back()->withErrors([
        'branch_no' => 'Staff must belong to the same branch as the property'
    ])->withInput();
}


    $data = $request->only([
    'street','area','city','postcode',
    'property_type','no_of_rooms','monthly_rent',
    'owner_no','staff_no','branch_no','status'
]);

$data['status'] = $data['status'] ?? 'Available';

PropertyForRent::create($data);

    return redirect()->route('properties.index')
        ->with('success', 'Property created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(PropertyForRent $property)
    {
       $property->load(['owner','staff','branch','viewings','leases']);
       return view('properties.show', compact('property'));
    }   
   

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PropertyForRent $property)
    {
        $owners = Owner::all();
        $staff = Staff::all();
        $branches = BranchOffice::all();

        return view('properties.edit', compact('property', 'owners', 'staff', 'branches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PropertyForRent $property)
    {
        $request->validate([
            'street' => 'required|string|max:100',
            'area'   => 'required|string|max:100',
            'city'   => 'required|string|max:100',
            'postcode' => 'required|string|max:20',
            'property_type' => 'required|in:House,Flat,Apartment',
            'no_of_rooms'  => 'required|integer|min:1',
            'monthly_rent' => 'required|numeric|min:1',
            'owner_no'     => 'required|exists:owner,owner_no',
            'staff_no'     => 'required|exists:staff,staff_no',
            'branch_no'    => 'required|exists:branch_office,branch_no',
            'status' => 'nullable|in:Available,Rented,Reserved'
        ]);

        $staff = Staff::findOrFail($request->staff_no);

if ($staff->branch_no != $request->branch_no) {
    return back()->withErrors([
        'branch_no' => 'Staff must belong to the same branch as the property'
    ])->withInput();
}


        $data = $request->only([
    'street','area','city','postcode',
    'property_type','no_of_rooms','monthly_rent',
    'owner_no','staff_no','branch_no','status'
]);

     $data['status'] = $data['status'] ?? 'Available';

     $property->update($data);
        

        return redirect()->route('properties.index')
            ->with('success', 'Property updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PropertyForRent $property)
    {
        if ($property->leases()->exists() || $property->viewings()->exists()) {
        return back()->withErrors([
            'delete' => 'Cannot delete property with existing records'
        ]);
    }

    $property->delete();

    return redirect()->route('properties.index')
        ->with('success', 'Property deleted');
    }
}
