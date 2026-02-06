<?php

namespace App\Http\Controllers;

use App\Models\OffenseLog;
use App\Models\OffenseType;
use App\ParkingSpace;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OffenseLogController extends Controller
{
    // public function index()
    // {
    //     $logs = OffenseLog::with(['offenseType', 'parkingSpace', 'creator'])
    //         ->where('status', '=', 1)
    //         ->orderBy('created_at', 'desc')
    //         ->get();

    //     return view('offense_logs.index', compact('logs'));
    // }

    public function index(Request $request)
    {
        $query = OffenseLog::with(['offenseType', 'parkingSpace', 'creator'])
            ->where('status', 1);

        // Search by vehicle number or offense number
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('vehicle_number', 'like', "%$search%")
                ->orWhere('offense_number', 'like', "%$search%");
            });
        }

        // Filter by offense type
        if ($request->filled('offense_type_id')) {
            $query->where('offense_type_id', $request->offense_type_id);
        }

        // Filter by parking space
        if ($request->filled('parking_space_id')) {
            $query->where('parking_space_id', $request->parking_space_id);
        }

        // Optional: Filter by offense date range
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('offense_date', [$request->from_date, $request->to_date]);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(10);

        $offenseTypes = OffenseType::all();
        $parkingSpaces = ParkingSpace::all();

        return view('offense_logs.index', compact('logs', 'offenseTypes', 'parkingSpaces'));
    }

    public function create()
    {
        $offenseTypes = OffenseType::all();
        $parkingSpaces = ParkingSpace::all();
        return view('offense_logs.create', compact('offenseTypes', 'parkingSpaces'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'offense_reason' => 'required|string',
            'offense_time' => 'required',
            'offense_date' => 'required',
            'vehicle_number' => 'required|string',
            'location' => 'nullable|string',
            'ocr_image_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'offense_type_id' => 'required|exists:offense_types,id',
            'towing_charge' => 'nullable|numeric',
            'parking_space_id' => 'required|exists:parking_space,id',
        ]);

        //dd($data);

        if ($request->hasFile('ocr_image_path')) {
            $data['ocr_image_path'] = $request->file('ocr_image_path')->store('ocr_images', 'public');
        }

        $data['offense_number'] = 'OFF' . strtoupper(Str::random(8));
        $data['created_by'] = auth()->id();

        $offenseType = OffenseType::find($data['offense_type_id']);
        
        if ($offenseType && strtolower($offenseType->name) === 'abandoned') {
            //dd(strtolower($offenseType->name));
            // Check for existing abandoned offense in the last 2 days
            $recentAbandoned = OffenseLog::where('vehicle_number', $data['vehicle_number'])
                ->where('status', 2)
                ->whereDate('offense_date', '>=', Carbon::now()->subDays(2)->toDateString())
                ->first();

            if ($recentAbandoned) {
                return redirect()->route('offense-logs.index')
                    ->with('error', 'An abandoned offense already exists for this vehicle in the last 2 days.');
            }

            $data['status'] = 2;
        } else {
            $data['status'] = 1;
        }

        OffenseLog::create($data);

        return redirect()->route('offense-logs.index')->with('success', 'Offense Log Created.');
    }

    public function edit(OffenseLog $offenseLog)
    {
        $offenseTypes = OffenseType::all();
        $parkingSpaces = ParkingSpace::all();
        return view('offense_logs.edit', compact('offenseLog', 'offenseTypes', 'parkingSpaces'));
    }

    public function update(Request $request, OffenseLog $offenseLog)
    {

        
        $data = $request->validate([
            'offense_reason' => 'required|string',
            'offense_time' => 'required',
            'offense_date' => 'required',
            'vehicle_number' => 'required|string',
            'location' => 'nullable|string',
            'ocr_image_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'offense_type_id' => 'required|exists:offense_types,id',
            'towing_charge' => 'nullable|numeric',
            'parking_space_id' => 'required|exists:parking_space,id',
        ]);

        if ($request->hasFile('ocr_image_path')) {
            $data['ocr_image_path'] = $request->file('ocr_image_path')->store('ocr_images', 'public');
        }

        $data['offense_number'] = $offenseLog->offense_number;
        $data['created_by'] = auth()->id();

        $offenseType = OffenseType::find($data['offense_type_id']);
        
        if ($offenseType && strtolower($offenseType->name) === 'abandoned') {
            // Check for existing abandoned offense in the last 2 days
            $recentAbandoned = OffenseLog::where('vehicle_number', $data['vehicle_number'])
                ->where('status', 2)
                ->whereDate('offense_date', '>=', Carbon::now()->subDays(2)->toDateString())
                ->first();

            if ($recentAbandoned) {
                return redirect()->route('offense-logs.index')
                    ->with('error', 'An abandoned offense already exists for this vehicle in the last 2 days.');
            }

            $data['status'] = 2;
        } else {
            $data['status'] = 1;
        }

        // Important: Format offense_date to proper DB format (Y-m-d)
        //$data['offense_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $data['offense_date'])->format('Y-m-d');
        
        $offenseLog->update($data);

        return redirect()->route('offense-logs.index')->with('success', 'Offense Log Updated.');
    }

    public function destroy(OffenseLog $offenseLog)
    {
        $offenseLog->delete();
        return back()->with('success', 'Offense Log Deleted.');
    }
}
