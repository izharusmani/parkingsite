<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnforcementSummaryReportController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\View\View
     */

    public function index(Request $request)
    {
        $currentMonth = now()->format('Y-m');
        $monthFilter = $request->input('month', $currentMonth); // Default to current month
        $parkingSpaceId = $request->input('parking_space_id');

        $query = DB::table('challans')
            ->join('offense_logs', 'challans.offense_log_id', '=', 'offense_logs.id')
            ->leftJoin('user_vehicle', function ($join) {
                $join->on(DB::raw("REPLACE(LOWER(user_vehicle.vehicle_no), '-', '')"), '=', DB::raw("REPLACE(LOWER(offense_logs.vehicle_number), '-', '')"));
            })
            ->leftJoin('vehicle_type', 'vehicle_type.id', '=', 'user_vehicle.vehicle_type_id')
            ->select([
                DB::raw("DATE_FORMAT(offense_logs.offense_date, '%Y-%m') as month"),
                'vehicle_type.title as vehicle_type',
                'offense_logs.parking_space_id',
                DB::raw('COUNT(offense_logs.id) as total_vehicles'),
                DB::raw('SUM(offense_logs.towing_charge * 1.18) as total_amount')
            ])
            ->groupBy('month', 'vehicle_type', 'offense_logs.parking_space_id')
            ->orderBy('month', 'desc');

        // Apply filters
        if ($monthFilter) {
            $query->having('month', '=', $monthFilter);
        }

        if ($parkingSpaceId) {
            $query->where('offense_logs.parking_space_id', $parkingSpaceId);
        }

        $data = $query->get();

        // Group results by month
        $enforcements = $data->groupBy('month');

        // Always display the selected month (fallback to current month)
        $selectedMonth = $monthFilter;
        $selectedData = $enforcements->get($selectedMonth, collect());

        // Group by vehicle type for the selected month
        $grouped = $selectedData->groupBy('vehicle_type');

        // For filters
        $allMonths = $data->pluck('month')->unique()->sortDesc();
        $parkingSpaces = DB::table('parking_space')->pluck('title', 'id');
        $vehicleTypesList = DB::table('vehicle_type')->pluck('title')->toArray();
        return view('reports.enforcement-summary.index', compact(
            'grouped',
            'selectedMonth',
            'allMonths',
            'parkingSpaces',
            'parkingSpaceId',
            'vehicleTypesList'
        ));
    }



}
