<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::all();
        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'position'   => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'email'      => 'required|email|unique:staff,email',
            'phone'      => 'nullable|string|max:50',
            'role'       => 'required|string|max:100',
        ]);

        Staff::create($request->all());

        return redirect()->route('staff.index')
                         ->with('success', 'Staff added successfully.');
    }

    public function edit(Staff $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'position'   => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'email'      => 'required|email|unique:staff,email,' . $staff->id,
            'phone'      => 'nullable|string|max:50',
            'role'       => 'required|string|max:100',
        ]);

        $staff->update($request->all());

        return redirect()->route('staff.index')
                         ->with('success', 'Staff updated successfully.');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();

        return redirect()->route('staff.index')
                         ->with('success', 'Staff deleted successfully.');
    }
}
