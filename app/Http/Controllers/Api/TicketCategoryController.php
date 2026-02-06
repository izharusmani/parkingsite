<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TicketCategory;
use Illuminate\Http\Request;

class TicketCategoryController extends Controller
{
    public function index()
    {
        return response()->json(TicketCategory::all());
    }

    public function store(Request $request)
    {
        $category = TicketCategory::create($request->all());
        return response()->json($category, 201);
    }

    public function edit(TicketCategory $ticketCategory)
    {
        return response()->json($ticketCategory);
    }

    public function update(Request $request, TicketCategory $ticketCategory)
    {
        $ticketCategory->update($request->all());
        return response()->json($ticketCategory);
    }

    public function destroy($id)
    {
        $ticketCategory = TicketCategory::find($id);

        if (!$ticketCategory) {
            return response()->json([
                'message' => 'Ticket category not found.'
            ], 404);
        }

        $ticketCategory->delete();

        return response()->json([
            'message' => 'Ticket category deleted successfully.'
        ], 200);
    }
}
