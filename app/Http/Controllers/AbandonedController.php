<?php

namespace App\Http\Controllers;

use App\Models\OffenseLog;
use App\Models\OffenseType;
use App\ParkingSpace;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\ParkingBooking;
use App\UserVehicle;

class AbandonedController extends Controller
{
    public function index()
    {
        $logs = OffenseLog::with(['offenseType', 'parkingSpace', 'creator'])
            ->where('status', 2)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('abandoned_logs.index', compact('logs'));
    }

    public function edit(OffenseLog $offenseLog)
    {
        $offenseTypes = OffenseType::all();
        $parkingSpaces = ParkingSpace::all();
        return view('abandoned_logs.edit', compact('offenseLog', 'offenseTypes', 'parkingSpaces'));
    }

    public function update(Request $request, OffenseLog $offenseLog)
    {
        $data = $request->validate([
            'offense_reason' => 'required|string',
            'offense_time' => 'required',
            'offense_date' => 'required',
            'vehicle_number' => 'required|string|max:20',
            'location' => 'nullable|string',
            'ocr_image_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'offense_type_id' => 'required|exists:offense_types,id',
            'towing_charge' => 'nullable|numeric',
            'parking_space_id' => 'required|exists:parking_space,id',
            'status' => 'required|in:1,2',
        ]);

        if ($data['status'] == 1) {
            $createdAt = Carbon::parse($offenseLog->created_at);
            $now = Carbon::now();

            // 1. Block if less than 2 days since creation
            if ($createdAt->diffInDays($now) < 2) {
                return redirect()->route('abandoned.index')
                    ->with('error', 'Status can only be changed to actionable (1) after 2 days from creation.');
            }

            // 2. Block if vehicle has booking within last 2 days
            $vehicle = \App\UserVehicle::where('vehicle_no', $offenseLog->vehicle_number)->first();

            if ($vehicle) {
                $recentBooking = ParkingBooking::where('vehicle_id', $vehicle->id)
                    ->where('created_at', '>=', Carbon::now()->subDays(2))
                    ->exists();

                if ($recentBooking) {
                    return redirect()->route('abandoned.index')
                        ->with('error', 'Status cannot be changed to actionable because the vehicle has a parking booking in the last 2 days.');
                }
            }
        }

        if ($request->hasFile('ocr_image_path')) {
            $data['ocr_image_path'] = $request->file('ocr_image_path')->store('ocr_images', 'public');
        }

        $data['created_by'] = auth()->id();

        $offenseLog->update($data);

        return redirect()->route('abandoned.index')->with('success', 'Abandoned Offense Log Updated.');
    }

    public function destroy(OffenseLog $offenseLog)
    {
        $offenseLog->delete();
        return redirect()->route('abandoned.index')->with('success', 'Abandoned Offense Log Deleted.');
    }
}
