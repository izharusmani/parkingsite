<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\RateChart;
use App\ParkingSpace;
use App\VehicleType;
use Illuminate\Support\Facades\Auth;

class RateCardController extends Controller
{
    public function index()
    {
        $ownerId = Auth::guard('owner')->user()->id;
        $rateCharts = RateChart::with('vehicleType', 'ParkingSpace')
            ->whereHas('ParkingSpace', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->get();

        return view('owner.rateChart.index', compact('rateCharts'));
    }

    public function create()
    {
        $ownerId = Auth::guard('owner')->user()->id;
        $vehicleList = VehicleType::where('status', 1)->get();
        $parkingSpaceList = ParkingSpace::where('owner_id', $ownerId)->get();
        
        return view('owner.rateChart.create', compact('vehicleList', 'parkingSpaceList'));
    }

    public function store(Request $request)
    {
        $ownerId = Auth::guard('owner')->user()->id;
        
        $request->merge([
            'from_time' => Carbon::parse($request->from_time)->format('H:i:s'),
            'to_time' => Carbon::parse($request->to_time)->addSecond()->format('H:i:s'),
        ]);

        $request->validate([
            'vehicle_type' => 'required|numeric',
            'parking_space' => 'required|numeric|exists:parking_space,id,owner_id,' . $ownerId,
            'rate' => 'required|numeric',
            'from_time' => 'required|date_format:H:i:s',
            'to_time' => 'required|date_format:H:i:s|after:from_time',
        ]);

        RateChart::create([
            'vehicle_id' => $request->vehicle_type,
            'parking_space' => $request->parking_space,
            'rate' => $request->rate,
            'from_time' => $request->from_time,
            'to_time' => $request->to_time,
        ]);

        return redirect()->route('rate-card.index')->withStatus(__('Rate Chart added successfully.'));
    }

    public function edit($id)
    {
        $ownerId = Auth::guard('owner')->user()->id;
        $rateChart = RateChart::whereHas('ParkingSpace', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->findOrFail($id);
        
        $vehicleList = VehicleType::where('status', 1)->get();
        $parkingSpaceList = ParkingSpace::where('owner_id', $ownerId)->get();

        return view('owner.rateChart.edit', compact('rateChart', 'vehicleList', 'parkingSpaceList'));
    }

    public function update(Request $request, $id)
    {
        $ownerId = Auth::guard('owner')->user()->id;
        
        $request->merge([
            'from_time' => Carbon::parse($request->from_time)->format('H:i:s'),
            'to_time' => Carbon::parse($request->to_time)->addSecond()->format('H:i:s'),
        ]);

        $request->validate([
            'vehicle_type' => 'required|numeric',
            'parking_space' => 'required|numeric|exists:parking_space,id,owner_id,' . $ownerId,
            'rate' => 'required|numeric',
            'from_time' => 'required|date_format:H:i:s',
            'to_time' => 'required|date_format:H:i:s|after:from_time',
        ]);

        $rateChart = RateChart::whereHas('ParkingSpace', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->findOrFail($id);
        
        $rateChart->update([
            'vehicle_id' => $request->vehicle_type,
            'parking_space' => $request->parking_space,
            'rate' => $request->rate,
            'from_time' => $request->from_time,
            'to_time' => $request->to_time,
        ]);

        return redirect()->route('rate-card.index')->withStatus(__('Rate Chart updated successfully.'));
    }

    public function destroy($id)
    {
        $ownerId = Auth::guard('owner')->user()->id;
        
        $rateChart = RateChart::whereHas('ParkingSpace', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->findOrFail($id);
        
        $rateChart->update(['status' => 0]);
        return redirect()->route('rate-card.index')->withStatus(__('Rate Chart deleted successfully.'));
    }
}
