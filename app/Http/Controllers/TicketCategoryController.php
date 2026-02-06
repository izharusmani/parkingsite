<?php

namespace App\Http\Controllers;

use App\Models\TicketCategory;
use Illuminate\Http\Request;

class TicketCategoryController extends Controller
{
    // List all categories
    public function index()
    {
        $categories = TicketCategory::latest()->paginate(10);
        return view('ticket_categories.index', compact('categories'));
    }

    // Show create form
    public function create()
    {
        return view('ticket_categories.create');
    }

    // Store new category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:ticket_categories,name|string|max:255',
        ]);

        TicketCategory::create([
            'name' => $request->name
        ]);

        return redirect()->route('ticket-categories.index')->with('success', 'Category created successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $category = TicketCategory::findOrFail($id);
        return view('ticket_categories.edit', compact('category'));
    }

    // Update category
    public function update(Request $request, $id)
    {
        $category = TicketCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:ticket_categories,name,' . $id,
        ]);

        $category->update([
            'name' => $request->name
        ]);

        return redirect()->route('ticket_categories.index')->with('success', 'Category updated successfully.');
    }

    // Delete category
    public function destroy($id)
    {
        $category = TicketCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('ticket_categories.index')->with('success', 'Category deleted successfully.');
    }
}
