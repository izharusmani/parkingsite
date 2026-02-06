<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MaintenanceTask; // adjust path if your model is under a different namespace
use Carbon\Carbon;
use App\ParkingSpace;

class MaintenanceAnalyticsController extends Controller
{
    /*public function index()
    {
        // Monthly Task Trend
        $monthlyTaskCounts = MaintenanceTask::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        // Status Distribution
        $statusDistribution = MaintenanceTask::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('maintenance.analytics', compact('monthlyTaskCounts', 'statusDistribution'));
    }*/
    public function index()
    {
        $user = auth()->user();
        $query = MaintenanceTask::query();

        if ($user->hasRole('Super Admin')) {
            // No filter, access to all data
        } elseif ($user->hasRole('Site Manager')) {
            $ownedSpaceIds = ParkingSpace::where('owner_id', $user->id)->pluck('id');
            $query->whereIn('parking_space_id', $ownedSpaceIds);
        } else {
            // IT Engineer or other users see only their assigned tasks
            $query->where('assigned_to', $user->id);
        }

        // Monthly Task Trend
        $monthlyTaskCounts = (clone $query)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        // Status Distribution
        $statusDistribution = (clone $query)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('maintenance.analytics', compact('monthlyTaskCounts', 'statusDistribution'));
    }
}
