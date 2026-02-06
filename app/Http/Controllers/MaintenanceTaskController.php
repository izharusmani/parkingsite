<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceTask;
use App\Models\Equipment;
use App\ParkingSpace;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceTaskController extends Controller
{
    /*public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('Super Admin')) {
            $tasks = MaintenanceTask::with(['equipment', 'assignedUser', 'parkingSpace'])->paginate(10);
        } elseif ($user->hasRole('IT Engineer')) {
            $tasks = MaintenanceTask::with(['equipment', 'assignedUser', 'parkingSpace'])
                ->where('assigned_to', $user->id)
                ->paginate(10);
        } elseif ($user->hasRole('Site Manager')) {
            // Get parking spaces managed by this user
            $spaceIds = ParkingSpace::where('owner_id', $user->id)->pluck('id');

            $tasks = MaintenanceTask::with(['equipment', 'assignedUser', 'parkingSpace'])
                ->whereIn('parking_space_id', $spaceIds)
                ->paginate(10);
        } else {
            abort(403);
        }

        return view('maintenance_tasks.index', compact('tasks'));
    }*/

    /*public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('Super Admin')) {
            $tasks = MaintenanceTask::with(['equipment', 'assignedUser', 'parkingSpace'])->paginate(10);
        
        } elseif ($user->hasRole('IT Engineer')) {
            $tasks = MaintenanceTask::with(['equipment', 'assignedUser', 'parkingSpace'])
                ->where('assigned_to', $user->id)
                ->paginate(10);
        
            } elseif ($user->hasRole('Site Manager')) {
            $spaceIds = ParkingSpace::where('owner_id', $user->id)->pluck('id');

            $tasks = MaintenanceTask::with(['equipment', 'assignedUser', 'parkingSpace'])
                ->whereIn('parking_space_id', $spaceIds)
                ->paginate(10);
        
        } else {
            abort(403);
        }

        return view('maintenance_tasks.index', compact('tasks'));
    }*/

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = MaintenanceTask::with(['equipment', 'assignedUser', 'parkingSpace']);

        // Role-based filtering
        if ($user->hasRole('Super Admin')) {
            // No additional constraints
        } elseif ($user->hasRole('IT Engineer')) {
            $query->where('assigned_to', $user->id);
        } elseif ($user->hasRole('Site Manager')) {
            $spaceIds = ParkingSpace::where('owner_id', $user->id)->pluck('id');
            $query->whereIn('parking_space_id', $spaceIds);
        } else {
            abort(403);
        }

        // Additional filters
        if ($request->filled('parking_space_id')) {
            $query->where('parking_space_id', $request->parking_space_id);
        }

        if ($request->filled('equipment_id')) {
            $query->where('equipment_id', $request->equipment_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        if ($request->has('escalated')) {
            $query->where('is_escalated', true);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('scheduled_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('scheduled_at', '<=', $request->to_date);
        }

        $tasks = $query->orderByDesc('updated_at')->paginate(30);

        $parkingSpaces = ParkingSpace::orderBy('title')->get();
        $equipments = Equipment::orderBy('name')->get();
        $users = User::role('IT Engineer')->get();

        return view('maintenance_tasks.index', compact('tasks', 'parkingSpaces', 'equipments', 'users'));
    }

    public function create()
    {
        $user = Auth::user();
        $equipments = Equipment::all();
        $users = User::role('IT Engineer')->get();

        if ($user->hasRole('Super Admin')) {
            $parkingSpaces = ParkingSpace::all();
        } elseif ($user->hasRole('Site Manager')) {
            $parkingSpaces = ParkingSpace::where('owner_id', auth()->id())->get();
        } else {
            abort(403);
        }

        return view('maintenance_tasks.create', compact('equipments', 'users', 'parkingSpaces'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'parking_space_id' => 'required|exists:parking_space,id',
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'scheduled_at' => 'required|date',
            'status' => 'required|in:pending,in_progress,completed,overdue',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        MaintenanceTask::create($request->all());

        return redirect()->route('maintenance-tasks.index')->with('success', 'Maintenance task created successfully.');
    }

    public function show(MaintenanceTask $maintenanceTask)
    {
        return view('maintenance_tasks.show', compact('maintenanceTask'));
    }

    public function edit(MaintenanceTask $maintenanceTask)
    {
        $user = Auth::user();
        $equipments = Equipment::all();
        $users = User::role('IT Engineer')->get();

        if ($user->hasRole('Super Admin')) {
            $parkingSpaces = ParkingSpace::all();
        } elseif ($user->hasRole('Site Manager')) {
            $parkingSpaces = ParkingSpace::where('owner_id', auth()->id())->get();
        } else {
            abort(403);
        }

        return view('maintenance_tasks.edit', compact('maintenanceTask', 'equipments', 'users', 'parkingSpaces'));
    }

    public function update(Request $request, MaintenanceTask $maintenanceTask)
    {
        $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'parking_space_id' => 'required|exists:parking_space,id',
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'scheduled_at' => 'required|date',
            'status' => 'required|in:pending,in_progress,completed,overdue',
            'assigned_to' => 'nullable|exists:users,id',
            'completed_at' => 'nullable|date'
        ]);

        $data = $request->all();

        if ($maintenanceTask->assigned_to != $request->assigned_to) {
            $data['is_escalated'] = false;
        }

        // Allow manual reset via checkbox
        if ($request->has('reset_escalation')) {
            $data['is_escalated'] = false;
        }

        $maintenanceTask->update($data);

        return redirect()->route('maintenance-tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(MaintenanceTask $maintenanceTask)
    {
        $maintenanceTask->delete();
        return redirect()->route('maintenance-tasks.index')->with('success', 'Task deleted successfully.');
    }

    public function statusUpdateForm(MaintenanceTask $task)
    {
        if (!auth()->user()->hasRole('IT Engineer')) {
            abort(403);
        }

        return view('maintenance_tasks.status-update', compact('task'));
    }

    public function statusUpdate(Request $request, MaintenanceTask $task)
    {
        if (!auth()->user()->hasRole('IT Engineer')) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:in_progress,completed,overdue,pending',
            'remarks' => 'nullable|string',
        ]);

        $data = [
            'status' => $request->status,
            'remarks' => $request->remarks,
        ];

        // Set completed_at only if status is 'completed'
        if ($request->status === 'completed') {
            $data['completed_at'] = now();
        } else {
            $data['completed_at'] = null; // optional: reset if not completed
        }

        $task->update($data);

        return redirect()->route('maintenance-tasks.index')->with('success', 'Task status and remarks updated successfully.');
    }

    public function reschedule(Request $request, MaintenanceTask $task)
    {
        $request->validate([
            'rescheduled_date' => 'required|date'
        ]);

        $task->update([
            'scheduled_at' => $request->rescheduled_date
        ]);

        return response()->json(['success' => true]);
    }

    public function calendarCreate(Request $request)
    {
        $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'parking_space_id' => 'required|exists:parking_space,id',
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'scheduled_at' => 'required|date',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $task = MaintenanceTask::create([
            'equipment_id' => $request->equipment_id,
            'parking_space_id' => $request->parking_space_id,
            'title' => $request->title,
            'description' => $request->description,
            'scheduled_at' => $request->scheduled_at,
            'status' => 'pending', // set default status here
            'assigned_to' => $request->assigned_to,
        ]);

        return response()->json(['success' => true, 'task' => $task]);
    }
}
