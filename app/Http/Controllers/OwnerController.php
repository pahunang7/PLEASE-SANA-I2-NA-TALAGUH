<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $owners = Owner::all();
        return view('owners.index', compact('owners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('owners.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'full_name'    => 'required|string|max:100',
        'address'      => 'required|string|max:150',
        'telephone_no' => 'required|string|max:20',
    ]);

    Owner::create($request->only([
        'full_name',
        'address',
        'telephone_no'
    ]));

    return redirect()->route('owners.index')
        ->with('success', 'Owner created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Owner $owner)
    {
       return view('owners.show', compact('owner'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Owner $owner)
    {
        return view('owners.edit', compact('owner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Owner $owner)
    {
        $request->validate([
            'full_name'    => 'required|string|max:100',
            'address'      => 'required|string|max:150',
            'telephone_no' => 'required|string|max:20',
        ]);

        $owner->update($request->only([
            'full_name',
            'address',
            'telephone_no'
        ]));

        return redirect()->route('owners.index')
            ->with('success', 'Owner updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Owner $owner)
    {
        $owner->delete();

        return redirect()->route('owners.index')
            ->with('success', 'Owner deleted');
    }
}
