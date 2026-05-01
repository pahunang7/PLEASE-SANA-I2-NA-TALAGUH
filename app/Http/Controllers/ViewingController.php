<?php

namespace App\Http\Controllers;

use App\Models\Viewing;
use App\Models\PropertyForRent;
use App\Models\Renter;
use Illuminate\Http\Request;

class ViewingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $viewings = Viewing::orderBy('viewing_date', 'desc')->get();

        return view('viewings.index', compact('viewings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $properties = PropertyForRent::where('status', 'Available')->get();
        $renters = Renter::all();

        return view('viewings.create', compact('properties', 'renters'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
        'property_no'  => 'required|exists:property_for_rent,property_no',
        'renter_no'    => 'required|exists:renter,renter_no',
        'viewing_date' => 'required|date',
        'comments'     => 'nullable',
    ]);   

    $exists = Viewing::where([
    'property_no' => $request->property_no,
    'renter_no' => $request->renter_no,
    'viewing_date' => $request->viewing_date,
     ])->exists();

    if ($exists) {
    return back()->withErrors([
        'duplicate' => 'This viewing already exists'
    ])->withInput();
}

    Viewing::create([
        'property_no'  => $request->property_no,
        'renter_no'    => $request->renter_no,
        'viewing_date' => $request->viewing_date,
        'comments'     => $request->comments,
    ]);
 

    return redirect()->route('viewings.index')
        ->with('success', 'Viewing recorded');
    }

    /**
     * Display the specified resource.
     */
    public function show($property_no, $renter_no, $viewing_date)
    {
        $viewing = Viewing::where([
            'property_no' => $property_no,
            'renter_no' => $renter_no,
            'viewing_date' => $viewing_date,
        ])->firstOrFail();

        return view('viewings.show', compact('viewing'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($property_no, $renter_no, $viewing_date)
    {
        $viewing = Viewing::where([
            'property_no' => $property_no,
            'renter_no' => $renter_no,
            'viewing_date' => $viewing_date,
        ])->firstOrFail();

        $properties = PropertyForRent::all();
        $renters = Renter::all();

        return view('viewings.edit', compact('viewing', 'properties', 'renters'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $property_no, $renter_no, $viewing_date)
    {
        $request->validate([
            'comments'     => 'nullable',
        ]);

        $viewing = Viewing::where([
            'property_no' => $property_no,
            'renter_no' => $renter_no,
            'viewing_date' => $viewing_date,
        ])->firstOrFail();

        $viewing->update([
            'comments'     => $request->comments,
        ]);

        return redirect()->route('viewings.index')
            ->with('success', 'Viewing updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($property_no, $renter_no, $viewing_date)
    {
        $viewing = Viewing::where([
            'property_no' => $property_no,
            'renter_no' => $renter_no,
            'viewing_date' => $viewing_date,
        ])->firstOrFail();

        $viewing->delete();

        return redirect()->route('viewings.index')
            ->with('success', 'Viewing deleted');
    }
}
