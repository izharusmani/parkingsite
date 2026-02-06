<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\ParkingBooking;
use App\VehicleType;
use Carbon\Carbon;
use App\ParkingSpace;

class ParkingReportController extends Controller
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
        $vehicleTypes = VehicleType::all();
        $spaces = ParkingSpace::all(); // for dropdown

        // Filters
        $selectedSpace = $request->space_id;
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now();

        $dailySummaries = [];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $summary = [];
            $totalIn = $totalOut = 0;
            $totalTaxOut = $totalAmountOut = 0;

            foreach ($vehicleTypes as $type) {
                // IN
                $inQuery = ParkingBooking::whereHas('Vehicle', function ($q) use ($type) {
                    $q->where('vehicle_type_id', $type->id);
                })->whereDate('arriving_time', $date)
                ->where('status', 0);

                if ($selectedSpace) {
                    $inQuery->where('space_id', $selectedSpace);
                }

                $inCount = $inQuery->count();
                $inTax = $inQuery->sum('tax');
                $inAmount = $inQuery->sum('base_price');

                // OUT
                $outQuery = ParkingBooking::whereHas('Vehicle', function ($q) use ($type) {
                    $q->where('vehicle_type_id', $type->id);
                })->whereDate('leaving_time', $date)
                ->where('status', 2);

                if ($selectedSpace) {
                    $outQuery->where('space_id', $selectedSpace);
                }

                $outCount = $outQuery->count();
                $outTax = $outQuery->sum('tax');
                $outAmount = $outQuery->sum('base_price');

                $summary[] = [
                    'type' => $type->title,
                    'in' => ['count' => $inCount, 'tax' => $inTax, 'amount' => $inAmount],
                    'out' => ['count' => $outCount, 'tax' => $outTax, 'amount' => $outAmount],
                ];

                $totalIn += $inCount;
                $totalOut += $outCount;
                $totalTaxOut += $outTax;
                $totalAmountOut += $outAmount;
            }

            $dailySummaries[$date->format('Y-m-d')] = [
                'summary' => $summary,
                'totalIn' => $totalIn,
                'totalOut' => $totalOut,
                'totalTaxOut' => $totalTaxOut,
                'totalAmountOut' => $totalAmountOut,
            ];
        }

        return view('reports.parking.index', [
            'dailySummaries' => array_reverse($dailySummaries), // ⬅ REVERSE for latest first
            'spaces' => $spaces,
            'selectedSpace' => $selectedSpace,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
    
}
