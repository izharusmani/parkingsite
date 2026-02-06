<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MaintenanceTask;

class MaintenanceTaskController extends Controller
{
    // List all maintenance tasks (optionally filter by owner/parking space)
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('Super Admin')) {
            // Admin can see all tasks
            $tasks = MaintenanceTask::all();
        } elseif ($user->hasRole('Site Manager')) {
            // Owner can see only their parking space tasks
            $ownerSpaceIds = \App\ParkingSpace::where('owner_id', $user->id)->pluck('id');
            $tasks = MaintenanceTask::whereIn('parking_space_id', $ownerSpaceIds)->get();
        } elseif ($user->hasRole('Site Engineer')) {
            // Site Engineer can see only assigned tasks
            $tasks = MaintenanceTask::where('assigned_to', $user->id)->get();
        } else {
            // Default: no tasks
            $tasks = collect();
        }

        return response()->json($tasks);
    }

    // Show a single maintenance task
    public function show($id)
    {
        $task = MaintenanceTask::findOrFail($id);
        return response()->json($task);
    }

    // Create a new maintenance task
    public function store(Request $request)
    {
        $task = MaintenanceTask::create($request->all());
        return response()->json($task, 201);
    }

    // Update a maintenance task
    public function update(Request $request, $id)
    {
        $task = MaintenanceTask::findOrFail($id);
        $task->update($request->all());
        return response()->json($task);
    }

    // Delete a maintenance task
    public function destroy($id)
    {
        $task = MaintenanceTask::findOrFail($id);
        $task->delete();
        return response()->json(null, 204);
    }

    // List tasks for a specific parking space
    public function indexBySpace($spaceId)
    {
        $tasks = MaintenanceTask::where('parking_space_id', $spaceId)->get();
        return response()->json($tasks);
    }

    // Create a task for a specific parking space
    public function storeForSpace(Request $request, $spaceId)
    {
        $data = $request->all();
        $data['parking_space_id'] = $spaceId;
        $task = MaintenanceTask::create($data);
        return response()->json($task, 201);
    }
}
