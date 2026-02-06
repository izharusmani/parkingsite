<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OffenseLog;
use App\Models\OffenseType;
use App\ParkingSpace;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OffenseLogApiController extends Controller
{
    public function index(Request $request)
    {
        $query = OffenseLog::with(['offenseType', 'parkingSpace', 'creator'])
            ->where('status', 1);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('vehicle_number', 'like', "%$search%")
                    ->orWhere('offense_number', 'like', "%$search%");
            });
        }

        if ($request->filled('offense_type_id')) {
            $query->where('offense_type_id', $request->offense_type_id);
        }

        if ($request->filled('parking_space_id')) {
            $query->where('parking_space_id', $request->parking_space_id);
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('offense_date', [$request->from_date, $request->to_date]);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $logs,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'offense_reason' => 'required|string',
            'offense_time' => 'required',
            'offense_date' => 'required|date',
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

        $data['offense_number'] = 'OFF' . strtoupper(Str::random(8));
        $data['created_by'] = auth()->id();

        $offenseType = OffenseType::find($data['offense_type_id']);

        if ($offenseType && strtolower($offenseType->name) === 'abandoned') {
            $recentAbandoned = OffenseLog::where('vehicle_number', $data['vehicle_number'])
                ->where('status', 2)
                ->whereDate('offense_date', '>=', Carbon::now()->subDays(2)->toDateString())
                ->first();

            if ($recentAbandoned) {
                return response()->json([
                    'success' => false,
                    'message' => 'An abandoned offense already exists for this vehicle in the last 2 days.'
                ]);
            }

            $data['status'] = 2;
        } else {
            $data['status'] = 1;
        }

        $log = OffenseLog::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Offense Log Created.',
            'data' => $log
        ]);
    }

    public function show($id)
    {
        $log = OffenseLog::with(['offenseType', 'parkingSpace', 'creator'])->find($id);

        if (!$log) {
            return response()->json(['success' => false, 'message' => 'Offense log not found.'], 404);
        }

        return response()->json(['success' => true, 'data' => $log]);
    }

    public function update(Request $request, $id)
    {
        $offenseLog = OffenseLog::find($id);

        if (!$offenseLog) {
            return response()->json(['success' => false, 'message' => 'Offense log not found.'], 404);
        }

        $data = $request->validate([
            'offense_reason' => 'required|string',
            'offense_time' => 'required',
            'offense_date' => 'required|date',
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
            $recentAbandoned = OffenseLog::where('vehicle_number', $data['vehicle_number'])
                ->where('status', 2)
                ->whereDate('offense_date', '>=', Carbon::now()->subDays(2)->toDateString())
                ->first();

            if ($recentAbandoned) {
                return response()->json([
                    'success' => false,
                    'message' => 'An abandoned offense already exists for this vehicle in the last 2 days.'
                ]);
            }

            $data['status'] = 2;
        } else {
            $data['status'] = 1;
        }

        $offenseLog->update($data);

        return response()->json(['success' => true, 'message' => 'Offense Log Updated.', 'data' => $offenseLog]);
    }

    public function destroy($id)
    {
        $offenseLog = OffenseLog::find($id);

        if (!$offenseLog) {
            return response()->json(['success' => false, 'message' => 'Offense log not found.'], 404);
        }

        $offenseLog->delete();

        return response()->json(['success' => true, 'message' => 'Offense Log Deleted.']);
    }
}
