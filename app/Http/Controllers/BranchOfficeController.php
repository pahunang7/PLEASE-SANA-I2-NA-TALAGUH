<?php

namespace App\Http\Controllers;

use App\Models\BranchOffice;
use Illuminate\Http\Request;

class BranchOfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $branches = BranchOffice::all();

        return view('branches.index', compact('branches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('branches.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'street'        => 'required|string|max:100',
        'area'          => 'required|string|max:100',
        'city'          => 'required|string|max:100',
        'postcode'      => 'required|string|max:20',
        'telephone_no'  => 'required|string|max:20',
        'fax_no'        => 'nullable|string|max:20',
    ]);

    BranchOffice::create($request->only([
        'street',
        'area',
        'city',
        'postcode',
        'telephone_no',
        'fax_no'
    ]));

    return redirect()->route('branches.index')
        ->with('success', 'Branch created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(BranchOffice $branchOffice)
    {
        return view('branches.show', compact('branchOffice'));
    
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BranchOffice $branchOffice)
    {
        return view('branches.edit', compact('branchOffice'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BranchOffice $branchOffice)
    {
        $request->validate([
            'street'        => 'required|string|max:100',
            'area'          => 'required|string|max:100',
            'city'          => 'required|string|max:100',
            'postcode'      => 'required|string|max:20',
            'telephone_no'  => 'required|string|max:20',
            'fax_no'        => 'nullable|string|max:20',
        ]);

        $branchOffice->update($request->only([
            'street',
            'area',
            'city',
            'postcode',
            'telephone_no',
            'fax_no'
        ]));

        return redirect()->route('branches.index')
            ->with('success', 'Branch updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BranchOffice $branchOffice)
    {
       $branchOffice->delete();

        return redirect()->route('branches.index')
            ->with('success', 'Branch deleted successfully');

    }
}
