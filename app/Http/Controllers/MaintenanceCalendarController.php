<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MaintenanceTask;
use App\ParkingSpace;
use App\Models\Equipment;
use App\User;
use Illuminate\Support\Facades\Auth;

class MaintenanceCalendarController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $equipments = Equipment::all();
        $users = User::role('IT Engineer')->get();

        if ($user->hasRole('Super Admin')) {
            $sites = ParkingSpace::all();
        } elseif ($user->hasRole('Site Manager')) {
            $sites = ParkingSpace::where('owner_id', auth()->id())->get();
        } else {
            abort(403);
        }
        return view('maintenance.calendar', compact('sites', 'equipments', 'users'));
    }

    public function events(Request $request)
    {
        $user = Auth::user();
        $query = MaintenanceTask::query();

        // Filter by site if passed
        if ($request->filled('site_id')) {
            $query->where('parking_space_id', $request->site_id);
        }

        // Apply role-based scoping
        if ($user->hasRole('Site Manager')) {
            $ownedSiteIds = ParkingSpace::where('owner_id', $user->id)->pluck('id');
            $query->whereIn('parking_space_id', $ownedSiteIds);
        } elseif (!$user->hasRole('Super Admin')) {
            // IT Engineer or any other role sees only their assigned tasks
            $query->where('assigned_to', $user->id);
        }

        $tasks = $query->get()->map(function ($task) {
            return [
                'id' => $task->id,
                'title' => $task->title,
                'start' => $task->scheduled_at,
                'color' => $this->getStatusColor($task->status),
                'url' => route('maintenance-tasks.show', $task->id),
            ];
        });

        return response()->json($tasks);
    }

    protected function getStatusColor($status)
    {
        return match ($status) {
            'pending' => '#ffc107',
            'in_progress' => '#17a2b8',
            'completed' => '#28a745',
            'overdue' => '#dc3545',
            default => '#6c757d',
        };
    }
}
