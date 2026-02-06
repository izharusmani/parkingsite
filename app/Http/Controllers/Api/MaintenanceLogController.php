<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MaintenanceLog;

class MaintenanceLogController extends Controller
{
    // List all logs for a specific maintenance task
    public function index($maintenance_task_id)
    {
        $user = auth()->user();
    
        if ($user->hasRole('Super Admin')) {
            // Admin sees all logs for the task
            $logs = MaintenanceLog::where('task_id', $maintenance_task_id)->get();
        } elseif ($user->hasRole('IT Engineer')) {
            // Site Engineer sees only their own logs
            $logs = MaintenanceLog::where('task_id', $maintenance_task_id)
                ->where('user_id', $user->id)
                ->get();
        } elseif ($user->hasRole('Site Manager')) {
            // Owner sees logs for tasks assigned to their parking space
            // Assuming you have a relation: $user->parkingSpaces()->pluck('id')
            // And MaintenanceTask has parking_space_id
            $parkingSpaceIds = $user->parkingSpaces()->pluck('id');
            $logs = MaintenanceLog::where('task_id', $maintenance_task_id)
                ->whereHas('task', function ($query) use ($parkingSpaceIds) {
                    $query->whereIn('parking_space_id', $parkingSpaceIds);
                })
                ->get();
        } else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    
        return response()->json($logs);
    }

    // Create a new log for a specific maintenance task
    public function store(Request $request, $maintenance_task_id)
    {
        $user = auth()->user();
        if (!$user->hasRole('IT Engineer')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'action' => 'required|string',
            'status' => 'required|string',
            'logged_at' => 'nullable|date',
        ]);

        $log = MaintenanceLog::create([
            'task_id' => $maintenance_task_id,
            'user_id' => $user->id,
            'action' => $validated['action'],
            'status' => $validated['status'],
            'logged_at' => $validated['logged_at'] ?? now(),
        ]);

        return response()->json($log, 201);
    }

    // Show a specific log for a maintenance task
    public function show($maintenance_task_id, $id)
    {
        $log = MaintenanceLog::where('task_id', $maintenance_task_id)->findOrFail($id);
        return response()->json($log);
    }

    // Update a specific log for a maintenance task
    public function update(Request $request, $maintenance_task_id, $id)
    {
        $user = auth()->user();
        if (!$user->hasRole('Site Engineer')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $log = MaintenanceLog::where('task_id', $maintenance_task_id)->findOrFail($id);

        $validated = $request->validate([
            'action' => 'sometimes|required|string',
            'status' => 'sometimes|required|string',
            'logged_at' => 'nullable|date',
        ]);

        $log->update($validated);

        return response()->json($log);
    }

    // Delete a specific log for a maintenance task
    public function destroy($maintenance_task_id, $id)
    {
        $user = auth()->user();
        if (!$user->hasRole('Site Engineer')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $log = MaintenanceLog::where('task_id', $maintenance_task_id)->findOrFail($id);
        $log->delete();

        return response()->json(null, 204);
    }
}