<?php

namespace App\Http\Controllers;

use App\Models\Challan;
use App\Models\OffenseLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\ParkingSpace;
use App\Models\OffenseType;

class ChallanController extends Controller
{
    // public function index()
    // {
    //     $challans = Challan::with('offenseLog')->get();
    //     return view('challans.index', compact('challans'));
    // }

    public function index(Request $request)
    {
        $query = Challan::with(['offenseLog.offenseType', 'offenseLog.parkingSpace']);

        if ($request->filled('challan_number')) {
            $query->where('challan_number', 'like', '%' . $request->challan_number . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('vehicle_number')) {
            $query->whereHas('offenseLog', function ($q) use ($request) {
                $q->where('vehicle_number', 'like', '%' . $request->vehicle_number . '%');
            });
        }

        if ($request->filled('offense_type_id')) {
            $query->whereHas('offenseLog', function ($q) use ($request) {
                $q->where('offense_type_id', $request->offense_type_id);
            });
        }

        if ($request->filled('parking_space_id')) {
            $query->whereHas('offenseLog', function ($q) use ($request) {
                $q->where('parking_space_id', $request->parking_space_id);
            });
        }

        if ($request->filled('offense_date')) {
            $query->whereHas('offenseLog', function ($q) use ($request) {
                $q->whereDate('offense_date', $request->offense_date);
            });
        }

        $challans = $query->orderBy('created_at', 'desc')->paginate(10);

        // For dropdowns
        $offenseTypes = OffenseType::all();
        $parkingSpaces = ParkingSpace::all();

        return view('challans.index', compact('challans', 'offenseTypes', 'parkingSpaces'));
    }


    public function create()
    {
        $offenseLogs = OffenseLog::where('status', 1)
            ->doesntHave('challan')
            ->get();
        return view('challans.create', compact('offenseLogs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'offense_log_id' => 'required|unique:challans,offense_log_id',
        ]);

        $data['challan_number'] = 'CHL' . strtoupper(Str::random(8));
        $data['status'] = 'pending';

        Challan::create($data);
        return redirect()->route('challans.index')->with('success', 'Challan created successfully.');
    }

    public function show(Challan $challan)
    {
        return view('challans.show', compact('challan'));
    }
}
