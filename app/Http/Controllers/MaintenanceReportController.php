<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceTask;
use Illuminate\Http\Request;
use App\ParkingSpace;

class MaintenanceReportController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = MaintenanceTask::query();

        // Role-based scoping
        if ($user->hasRole('Site Manager')) {
            $parkingSpaceIds = ParkingSpace::where('owner_id', $user->id)->pluck('id');
            $query->whereIn('parking_space_id', $parkingSpaceIds);
        } elseif (!$user->hasRole('Super Admin')) {
            // Any other role like IT Engineer
            $query->where('assigned_to', $user->id);
        }

        // Final counts
        $totalTasks = $query->count();

        $statusCounts = (clone $query)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $escalatedTasks = (clone $query)
            ->where('is_escalated', true)
            ->count();

        return view('reports.maintenance.index', compact(
            'totalTasks',
            'statusCounts',
            'escalatedTasks'
        ));
    }

}
