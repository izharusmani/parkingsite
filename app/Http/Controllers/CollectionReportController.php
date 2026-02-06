<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\ParkingSpace;
use App\AppUsers;
use App\VehicleType;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CollectionReportExport;

class CollectionReportController extends Controller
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
        $spaces = ParkingSpace::all();
        $users = AppUsers::all();
        $vehicleTypes = VehicleType::all();

        $startDate = $request->start_date ? Carbon::parse($request->start_date) : null;
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : null;

        $query = Transaction::with(['user', 'parkingSpace', 'vehicleType']);

        if ($startDate && $endDate) {
            $query->whereBetween('transaction_date', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('transaction_date', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('transaction_date', '<=', $endDate);
        }

        if ($request->parking_space_id) {
            $query->where('parking_space_id', $request->parking_space_id);
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->vehicle_id) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        $transactions = $query->latest()->paginate(50);

        return view('reports.collection.index', compact(
            'transactions', 'spaces', 'users', 'vehicleTypes',
            'startDate', 'endDate'
        ));
    }

    public function export(Request $request)
    {
        return Excel::download(new CollectionReportExport($request), 'collection-report.xlsx');
    }
}
