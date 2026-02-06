<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnforcementReportController extends Controller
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
        $query = DB::table('challans')
            ->join('offense_logs', 'challans.offense_log_id', '=', 'offense_logs.id')
            ->join('offense_types', 'offense_logs.offense_type_id', '=', 'offense_types.id')
            ->leftJoin('pavtis', 'pavtis.challan_id', '=', 'challans.id')
            ->leftJoin('users', 'users.id', '=', 'offense_logs.created_by')
            ->leftJoin('user_vehicle', 'user_vehicle.vehicle_no', '=', 'offense_logs.vehicle_number')
            ->leftJoin('vehicle_type', 'vehicle_type.id', '=', 'user_vehicle.vehicle_type_id')
            ->select([
                'challans.challan_number as challan_no',
                'offense_logs.offense_date as date',
                'offense_types.name as offense_type',
                'offense_logs.vehicle_number as vehicle_no',
                'offense_logs.location',
                'offense_logs.towing_charge as violation_charge',
                DB::raw('ROUND(offense_logs.towing_charge * 0.18, 2) as gst_charge'),
                DB::raw('ROUND(offense_logs.towing_charge * 1.18, 2) as total_charge'),
                'challans.status as payment_type',
                'pavtis.payment_date',
                'users.name as operator',
                'offense_logs.photo_path as image',
                'vehicle_type.title as vehicle_type'
            ]);

        // Filters
        if ($request->filled('start_date')) {
            $query->where('offense_logs.offense_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->where('offense_logs.offense_date', '<=', $request->end_date);
        }

        if ($request->filled('offense_type')) {
            $query->where('offense_types.name', $request->offense_type);
        }

        if ($request->filled('vehicle_type')) {
            $query->where('vehicle_type.title', $request->vehicle_type);
        }

        if ($request->filled('payment_type')) {
            $query->where('challans.status', $request->payment_type);
        }

        $enforcements = $query->orderByDesc('offense_logs.offense_date')->get();
        //dd($enforcements);
        // For dropdowns
        $vehicleTypes = DB::table('vehicle_type')->pluck('title');
        $offenseTypes = DB::table('offense_types')->pluck('name');

        return view('reports.enforcement.index', compact('enforcements', 'vehicleTypes', 'offenseTypes'));
    }


    public function export(Request $request)
    {
        $query = DB::table('challans')
            ->join('offense_logs', 'challans.offense_log_id', '=', 'offense_logs.id')
            ->join('offense_types', 'offense_logs.offense_type_id', '=', 'offense_types.id')
            ->leftJoin('pavtis', 'pavtis.challan_id', '=', 'challans.id')
            ->leftJoin('users', 'users.id', '=', 'offense_logs.created_by')
            ->leftJoin('user_vehicle', function ($join) {
                $join->on(DB::raw("REPLACE(LOWER(user_vehicle.vehicle_no), '-', '')"), '=', DB::raw("REPLACE(LOWER(offense_logs.vehicle_number), '-', '')"));
            })
            ->leftJoin('vehicle_type', 'vehicle_type.id', '=', 'user_vehicle.vehicle_type_id')
            ->selectRaw("
                challans.challan_number as `Challan No`,
                offense_logs.offense_date as `Date`,
                offense_types.name as `Offense Type`,
                vehicle_type.title as `Vehicle Type`,
                IF(challans.status = 'paid', 'Paid', 'Pending') as `Payment Type`,
                offense_logs.vehicle_number as `Vehicle No`,
                offense_logs.location as `Location`,
                pavtis.payment_date as `Payment Time`,
                offense_logs.towing_charge as `Violation Charge`,
                ROUND(offense_logs.towing_charge * 0.18, 2) as `GST Charge`,
                ROUND(offense_logs.towing_charge * 1.18, 2) as `Total Charge`,
                users.name as `Operator`
            ");

        // Apply filters (same as index)
        if ($request->filled('start_date')) {
            $query->where('offense_logs.offense_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('offense_logs.offense_date', '<=', $request->end_date);
        }
        if ($request->filled('offense_type')) {
            $query->where('offense_types.name', $request->offense_type);
        }
        if ($request->filled('vehicle_type')) {
            $query->where('vehicle_type.title', $request->vehicle_type);
        }
        if ($request->filled('payment_type')) {
            $query->where('challans.status', $request->payment_type);
        }

        $enforcements = $query->orderByDesc('offense_logs.offense_date')->get();

        $filename = 'enforcement_report_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($enforcements) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, array_keys((array) $enforcements->first()));

            foreach ($enforcements as $row) {
                fputcsv($handle, (array) $row);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }



}
