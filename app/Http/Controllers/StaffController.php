<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\BranchOffice;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $staff = Staff::with(['branch', 'supervisor'])->get();

        return view('staff.index', compact('staff'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branches = BranchOffice::all();
        $staff = Staff::all(); // for supervisor dropdown

        return view('staff.create', compact('branches', 'staff'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'first_name'    => 'required|string|max:50',
        'last_name'     => 'required|string|max:50',
        'address'       => 'required|string|max:150',
        'telephone_no'  => 'required|string|max:20',

        'sex'           => 'required|in:Male,Female',
        'date_of_birth' => 'required|date',

        'NIN'           => 'required|string|max:20|unique:staff,NIN',

        'position'      => 'required|in:Manager,Supervisor,Secretary,Staff',
        'salary'        => 'required|numeric|min:1',

        'date_joined'   => 'required|date',

        'branch_no'     => 'required|exists:branch_office,branch_no',
        'supervisor_staff_no' => 'nullable|exists:staff,staff_no',
    ]);

        Staff::create($request->only([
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
    ]));

        return redirect()->route('staff.index')
        ->with('success', 'Staff created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Staff $staff)
    {
        return view('staff.show', compact('staff'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Staff $staff)
    {
         $branches = BranchOffice::all();
        $staffList = Staff::where('staff_no', '!=', $staff->staff_no)->get();

        return view('staff.edit', compact('staff', 'branches', 'staffList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Staff $staff)
    {
         $request->validate([
            'first_name'    => 'required|string|max:50',
            'last_name'     => 'required|string|max:50',
            'address'       => 'required|string|max:150',
            'telephone_no'  => 'required|string|max:20',

            'sex'           => 'required|in:Male,Female',
            'date_of_birth' => 'required|date',

            'NIN'           => 'required|string|max:20|unique:staff,NIN,' . $staff->staff_no . ',staff_no',

            'position'      => 'required|in:Manager,Supervisor,Secretary,Staff',
            'salary'        => 'required|numeric|min:1',

            'date_joined'   => 'required|date',

            'branch_no'     => 'required|exists:branch_office,branch_no',
            'supervisor_staff_no' => 'nullable|exists:staff,staff_no',
        ]);

        // prevent self-supervision
        if ($request->supervisor_staff_no && $request->supervisor_staff_no == $staff->staff_no) {
            return back()->withErrors([
                'supervisor_staff_no' => 'Staff cannot supervise themselves'
            ])->withInput();
        }

        $staff->update($request->only([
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
        ]));

        return redirect()->route('staff.index')
            ->with('success', 'Staff updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Staff $staff)
    {
        $staff->delete();

        return redirect()->route('staff.index')
            ->with('success', 'Staff deleted successfully');
    }
}
