<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MembershipType;

class MembershipTypesController extends Controller
{
    public function index()
    {
        $membershipTypes = MembershipType::paginate(10);
        return view('membership_types.index', compact('membershipTypes'));
    }

    public function create()
    {
        return view('membership_types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        MembershipType::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
            'created_by' => auth()->id()
        ]);

        return redirect()->route('membership_types.index')->with('status', 'Membership type created successfully.');
    }

    public function edit($id)
    {
        $membershipType = MembershipType::findOrFail($id);
        return view('membership_types.edit', compact('membershipType'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $membershipType = MembershipType::findOrFail($id);
        $membershipType->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('membership_types.index')->with('status', 'Membership type updated successfully.');
    }

    public function destroy($id)
    {
        MembershipType::findOrFail($id)->delete();
        return redirect()->route('membership_types.index')->with('status', 'Membership type deleted.');
    }
}
