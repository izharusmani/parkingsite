<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\RateChart;
use App\Models\ParkingHours;
use App\ParkingSpace;
use App\VehicleType;
use App\SpaceZone;
use App\User;
use Illuminate\Support\Facades\Auth;

class RateChartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */ 

    public function index(Request $request)
    {
        $vehicleTypeFilter = $request->get('vehicle_type');
        $parkingSpaceFilter = $request->get('parking_space');
        $zoneFilter = $request->get('zone_id');
        $searchQuery = $request->get('search');
        $user = auth()->user();

        // Get parking_space IDs where logged-in user is the owner
        $ownedParkingSpaceIds = ParkingSpace::where('owner_id', $user->id)->pluck('id');

        $rateCharts = RateChart::with('vehicleType', 'ParkingHours', 'ParkingSpace', 'zone')
            ->when($vehicleTypeFilter, fn($q) => $q->where('vehicle_id', $vehicleTypeFilter))
            ->when($parkingSpaceFilter, fn($q) => $q->where('parking_space', $parkingSpaceFilter))
            ->when($zoneFilter, fn($q) => $q->where('zone_id', $zoneFilter))
            ->when($searchQuery, function ($query, $searchQuery) {
                $query->where(function ($q) use ($searchQuery) {
                    $q->whereHas('vehicleType', fn($q) => $q->where('title', 'like', "%$searchQuery%"))
                    ->orWhereHas('ParkingSpace', fn($q) => $q->where('title', 'like', "%$searchQuery%"))
                    ->orWhereHas('zone', fn($q) => $q->where('title', 'like', "%$searchQuery%"))
                    ->orWhere('rate', 'like', "%$searchQuery%");
                });
            })
            // Show only rate charts related to parking spaces owned by this user (unless Super Admin)
            ->when(!$user->hasRole('Super Admin'), function ($q) use ($ownedParkingSpaceIds) {
                $q->whereIn('parking_space', $ownedParkingSpaceIds);
            })
            ->orderBy('from_time', 'asc')
            ->paginate(20);

        $vehicleList = VehicleType::where('status', 1)->get();

        // Optional: restrict parking space list to owned ones for dropdown
        $parkingSpaceList = $user->hasRole('Super Admin')
            ? ParkingSpace::all()
            : ParkingSpace::whereIn('id', $ownedParkingSpaceIds)->get();

        $zones = SpaceZone::all();

        return view('rateChart.rate_chart_list', compact('rateCharts', 'vehicleList', 'parkingSpaceList', 'zones'));
    }

    /*public function index(Request $request)
    {
        $vehicleTypeFilter = $request->get('vehicle_type');
        $parkingSpaceFilter = $request->get('parking_space');
        $zoneFilter = $request->get('zone_id');
        $searchQuery = $request->get('search');

        $rateCharts = RateChart::with('vehicleType', 'ParkingHours', 'ParkingSpace', 'zone') // include zone
            ->when($vehicleTypeFilter, function ($query, $vehicleTypeFilter) {
                return $query->where('vehicle_id', $vehicleTypeFilter);
            })
            ->when($parkingSpaceFilter, function ($query, $parkingSpaceFilter) {
                return $query->where('parking_space', $parkingSpaceFilter);
            })
            ->when($zoneFilter, function ($query, $zoneFilter) {
                return $query->where('zone_id', $zoneFilter);
            })
            ->when($searchQuery, function ($query, $searchQuery) {
                return $query->where(function ($q) use ($searchQuery) {
                    $q->whereHas('vehicleType', function ($q) use ($searchQuery) {
                        $q->where('title', 'like', "%$searchQuery%");
                    })
                    ->orWhereHas('ParkingSpace', function ($q) use ($searchQuery) {
                        $q->where('title', 'like', "%$searchQuery%");
                    })
                    ->orWhereHas('zone', function ($q) use ($searchQuery) {
                        $q->where('title', 'like', "%$searchQuery%");
                    })
                    ->orWhere('rate', 'like', "%$searchQuery%");
                });
            })
            ->orderBy('from_time', 'asc')
            ->paginate(20);

        $vehicleList = VehicleType::where('status', 1)->get();
        $parkingSpaceList = ParkingSpace::all();
        $zones = SpaceZone::all(); // Fetch zones

        return view('rateChart.rate_chart_list', compact('rateCharts', 'vehicleList', 'parkingSpaceList', 'zones'));
    }*/

    public function show($id)
    {
        $rateChart = RateChart::with('vehicleType', 'ParkingHours', 'ParkingSpace')->findOrFail($id);

        // Fetch all rate charts that belong to the same vehicle type
        $rateCharts = RateChart::with('vehicleType', 'ParkingHours', 'ParkingSpace')
                                ->where('vehicle_id', $id)
                                ->get();

        return view('rateChart.rate_chart_list', compact('rateChart', 'rateCharts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $vehicleList = VehicleType::where('status',1)->get();
        $parkingHoursList = ParkingHours::where('status',1)->get();

        $user = Auth::user();
        $parkingSpaceList = Auth::user()->hasRole('Super Admin')
            ? ParkingSpace::all()
            : ParkingSpace::where('owner_id', Auth::id())->get();

        //$parkingSpaceList = ParkingSpace::all(); // Fetch available parking spaces
        return view('rateChart.create', compact('vehicleList','parkingHoursList', 'parkingSpaceList'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_type' => 'bail|required|numeric',
            'parking_space' => 'required|numeric',
            'zone_id' => 'required|numeric',
            'rate' => 'bail|required|numeric',
            'from_time' => 'required',
            'to_time' => 'required',
        ]);

        $rateChart = RateChart::where('vehicle_id', $request->vehicle_type)
                            ->where('parking_space', $request->parking_space)
                            ->where('zone_id', $request->zone_id)
                            ->where('from_time', $request->from_time)
                            ->where('to_time', $request->to_time)
                            ->where('status', 1)
                            ->first();

        if ($rateChart) {
            $rateChart->rate = $request->rate;
            $rateChart->from_time = $request->from_time;
            $rateChart->to_time = $request->to_time;
            $rateChart->save();
        } else {
            RateChart::create([
                'vehicle_id' => $request->vehicle_type,
                'parking_space' => $request->parking_space,
                'zone_id' => $request->zone_id,
                'rate' => $request->rate,
                'from_time' => $request->from_time,
                'to_time' => $request->to_time,
                'status' => 1,
            ]);
        }

        return redirect()->route('rate_chart.index')->withStatus(__('Rate Chart added successfully.'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //$zones = SpaceZone::all();
        $rateChart = RateChart::findOrFail($id);
        $vehicleList = VehicleType::where('status', 1)->get();
        $parkingHoursList = ParkingHours::where('status', 1)->get();

        $user = Auth::user();
        // Check if Super Admin
        $isSuperAdmin = $user->hasRole('Super Admin');
        // Parking Spaces: all if Super Admin, else only owned ones
        $parkingSpaceList = $isSuperAdmin
            ? ParkingSpace::all()
            : ParkingSpace::where('owner_id', $user->id)->get();
        //$parkingSpaceList = ParkingSpace::all();

        // Load only zones related to the current parking space
        $zones = SpaceZone::where('space_id', $rateChart->parking_space)->get();

        return view('rateChart.edit', compact('rateChart', 'vehicleList', 'parkingHoursList', 'parkingSpaceList', 'zones'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
         // Convert `datetime-local` format to `Y-m-d H:i:s`
        // $request->merge([
        //     'from_time' => Carbon::parse($request->from_time)->format('H:i:s'),
        //     'to_time' => Carbon::parse($request->to_time)->format('H:i:s'), //->addSecond()
        // ]);
        
  
        $request->validate([
            'vehicle_type' => 'required|numeric',
            'parking_space' => 'required|numeric',
            'zone_id' => 'required|numeric',
            'rate' => 'required|numeric',
            'from_time' => 'required',
            'to_time' => 'required',
        ]);
        
        
        
        $rateChart = RateChart::findOrFail($id);
        $rateChart->vehicle_id = $request->vehicle_type;
        //$rateChart->parking_hours = $request->praking_hours;
        $rateChart->parking_space = $request->parking_space;
        $rateChart->zone_id = $request->zone_id;
        $rateChart->rate = $request->rate;
        $rateChart->from_time = $request->from_time;
        $rateChart->to_time = $request->to_time;

        
        $rateChart->save();

        return redirect()->route('rate_chart.index')->withStatus(__('Rate Chart updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        RateChart::where('id', $id)->update(['status' => 0]);
        return redirect()->route('rate_chart.index')->withStatus(__('Rate Chart deleted successfully.'));
    }

    public function getZonesByParkingSpace($parkingSpaceId)
    {
        $zones = SpaceZone::where('space_id', $parkingSpaceId)->get();
        return response()->json($zones);
    }
}
