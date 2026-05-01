<?php

namespace App\Http\Controllers;

use App\Models\Renter;
use App\Models\Staff;
use App\Models\BranchOffice;
use Illuminate\Http\Request;

class RenterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $renters = Renter::with(['staff', 'branch'])->get();

        return view('renters.index', compact('renters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $staff = Staff::all();
        $branches = BranchOffice::all();

        return view('renters.create', compact('staff', 'branches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'first_name' => 'required|string|max:50',
        'last_name'  => 'required|string|max:50',
        'address'    => 'required|string|max:150',
        'telephone_no' => 'required|string|max:20',
        'preferred_type' => 'required',
        'preferred_location' => 'required|string|max:100',
        'max_rent'       => 'required|numeric|min:1',
        'staff_no'       => 'required|exists:staff,staff_no',
        'branch_no'      => 'required|exists:branch_office,branch_no',
    ]);

    Renter::create($request->only([
    'first_name',
    'last_name',
    'address',
    'telephone_no',
    'preferred_type',
    'preferred_location',
    'max_rent',
    'staff_no',
    'branch_no'
]));

    return redirect()->route('renters.index')
        ->with('success', 'Renter created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Renter $renter)
    {
        return view('renters.show', compact('renter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Renter $renter)
    {
        $staff = Staff::all();
        $branches = BranchOffice::all();

        return view('renters.edit', compact('renter', 'staff', 'branches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Renter $renter)
    {
        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'address'    => 'required|string|max:150',
            'telephone_no' => 'required|string|max:20',
            'preferred_type' => 'required',
            'preferred_location' => 'required|string|max:100',
            'max_rent'       => 'required|numeric|min:1',
            'staff_no'       => 'required|exists:staff,staff_no',
            'branch_no'      => 'required|exists:branch_office,branch_no',
        ]);

        $renter->update($request->only([
            'first_name',
            'last_name',
            'address',
            'telephone_no',
            'preferred_type',
            'preferred_location',
            'max_rent',
            'staff_no',
            'branch_no'
        ]));

        return redirect()->route('renters.index')
            ->with('success', 'Renter updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Renter $renter)
    {
        $renter->delete();

        return redirect()->route('renters.index')
            ->with('success', 'Renter deleted successfully');
    }
}
