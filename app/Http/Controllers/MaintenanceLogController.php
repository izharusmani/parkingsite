<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceLog;
use App\Models\MaintenanceTask;
use App\User;
use App\ParkingSpace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceLogController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('Super Admin')) {
            // See all logs
            $logs = MaintenanceLog::with(['task', 'user'])->latest()->get();
        } elseif ($user->hasRole('Site Manager')) {
            // See logs for own parking spaces
            $spaceIds = ParkingSpace::where('owner_id', $user->id)->pluck('id');

            $taskIds = MaintenanceTask::whereIn('parking_space_id', $spaceIds)->pluck('id');

            $logs = MaintenanceLog::with(['task', 'user'])
                ->whereIn('task_id', $taskIds)
                ->latest()
                ->get();
        } elseif ($user->hasRole('IT Engineer')) {
            // See own logs
            $logs = MaintenanceLog::with(['task', 'user'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        } else {
            abort(403); // Unauthorized
        }

        return view('maintenance_logs.index', compact('logs'));
    }

    public function create()
    {
        $user = Auth::user();

        // Task visibility based on role
        if ($user->hasRole('Super Admin')) {
            // Show all tasks
            $tasks = MaintenanceTask::all();
        } elseif ($user->hasRole('Site Manager')) {
            // Show tasks for the Site Manager's parking spaces
            $spaceIds = ParkingSpace::where('owner_id', $user->id)->pluck('id');
            $tasks = MaintenanceTask::whereIn('parking_space_id', $spaceIds)->get();
        } elseif ($user->hasRole('IT Engineer')) {
            // Show tasks assigned to the logged-in IT Engineer
            $tasks = MaintenanceTask::where('assigned_to', $user->id)->get();
        } else {
            // If role is not authorized
            abort(403);
        }

        // User dropdown visibility
        if ($user->hasRole('IT Engineer')) {
            $users = User::where('id', $user->id)->get();
        } else {
            $users = User::role('IT Engineer')->get();
        }

        return view('maintenance_logs.create', compact('tasks', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'task_id' => 'required|exists:maintenance_tasks,id',
            'user_id' => 'nullable|exists:users,id',
            'action' => 'required|string',
            'logged_at' => 'required|date',
            'status' => 'nullable|in:pending,in_progress,completed,overdue',
        ]);

        MaintenanceLog::create($validated);

        return redirect()->route('maintenance-logs.index')->with('success', 'Maintenance log created successfully.');
    }

    public function show(MaintenanceLog $maintenanceLog)
    {
        $maintenanceLog->load(['task', 'user']);
        return view('maintenance_logs.show', compact('maintenanceLog'));
    }

    public function edit(MaintenanceLog $maintenanceLog)
    {
        $user = Auth::user();

        // Task visibility based on role
        if ($user->hasRole('Super Admin')) {
            // Show all tasks
            $tasks = MaintenanceTask::all();
        } elseif ($user->hasRole('Site Manager')) {
            // Show tasks for the Site Manager's parking spaces
            $spaceIds = ParkingSpace::where('owner_id', $user->id)->pluck('id');
            $tasks = MaintenanceTask::whereIn('parking_space_id', $spaceIds)->get();
        } elseif ($user->hasRole('IT Engineer')) {
            // Show tasks assigned to the logged-in IT Engineer
            $tasks = MaintenanceTask::where('assigned_to', $user->id)->get();
        } else {
            abort(403);
        }

        // User dropdown visibility
        if ($user->hasRole('IT Engineer')) {
            $users = User::where('id', $user->id)->get();
        } else {
            $users = User::role('IT Engineer')->get();
        }

        return view('maintenance_logs.edit', compact('maintenanceLog', 'tasks', 'users'));
    }


    public function update(Request $request, MaintenanceLog $maintenanceLog)
    {
        $validated = $request->validate([
            'task_id' => 'required|exists:maintenance_tasks,id',
            'user_id' => 'nullable|exists:users,id',
            'action' => 'required|string',
            'logged_at' => 'required|date',
            'status' => 'nullable|in:pending,in_progress,completed,overdue',
        ]);

        $maintenanceLog->update($validated);

        return redirect()->route('maintenance-logs.index')->with('success', 'Maintenance log updated successfully.');
    }

    public function destroy(MaintenanceLog $maintenanceLog)
    {
        $maintenanceLog->delete();
        return redirect()->route('maintenance-logs.index')->with('success', 'Maintenance log deleted successfully.');
    }
}
