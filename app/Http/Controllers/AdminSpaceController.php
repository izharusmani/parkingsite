<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use App\ParkingOwner;
use App\AdminSetting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Facilities;
use App\ParkingSpace;
use App\SpaceZone;
use App\SpaceSlot;
use App\Models\ParkingType;
use App\ParkingImage;
use App\Review;
use App\Membership;
use App\MembershipBuy;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class AdminSpaceController extends Controller
{
    /**
     * Display a listing of all parking spaces (Admin Access)
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     // Admin can see all parking spaces
    //     $parkingSpace = ParkingSpace::with('parkingType')->orderBy('id', 'desc')->get();
    //     $parkingSpace_count = ParkingSpace::count();
        
    //     return view('parking-spaces.index', compact('parkingSpace', 'parkingSpace_count'));
    // }

    public function index(Request $request)
    {
        $user = Auth::user();

        $query = ParkingSpace::with('parkingType')->orderBy('id', 'desc');

        // Apply role-based visibility
        if ($user->hasRole('Area Manager')) {
            $query->where('area_manager_id', $user->id);
        } elseif ($user->hasRole('Site Manager')) {
            $query->where('owner_id', $user->id);
        } elseif (!$user->hasRole('Super Admin')) {
            // Other roles see nothing
            $query->whereRaw('1 = 0');
        }

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                ->orWhere('description', 'like', "%$search%")
                ->orWhere('address', 'like', "%$search%");
            });
        }

        // Apply parking type filter
        if ($request->filled('parking_type_id')) {
            $query->where('parking_type_id', $request->parking_type_id);
        }

        $parkingSpace = $query->paginate(10);

        $parkingSpace_count = $parkingSpace->total();

        // Fetch parking types for dropdown
        $parkingTypes = ParkingType::all();

        return view('parking-spaces.index', compact('parkingSpace', 'parkingSpace_count', 'parkingTypes'));
    }

    /**
     * Show the form for creating a new parking space.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $facilites = Facilities::all();
        $adminsetting = AdminSetting::first(['map_key']);
        $owners = User::whereHas('roles', function ($query) {
            $query->where('name', 'Site Manager');
        })->get(); //ParkingOwner::all(); // Fetch parking owners
        $parkingTypes = ParkingType::all(); // Fetch parking types
        $areaManagers = User::whereHas('roles', function ($query) {
            $query->where('name', 'Area Manager');
        })->get();

        return view('parking-spaces.create', compact('facilites', 'adminsetting', 'owners', 'parkingTypes', 'areaManagers'));
    }

    /**
     * Store a newly created parking space (Admin Access)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'bail|required|image',
            'phone' => 'bail|required|numeric',
            'description' => 'bail|required',
            'owner_id' => 'required|exists:users,id', // Admin must select an owner
            'parking_type_id' => 'required|exists:parking_types,id',
            'area_manager_id' => 'required|exists:users,id',
        ]);

        $googleApiKey = 'AIzaSyDOTUdEXU7R5x0faCDk1XCE48qPr5v5sdY'; // Make sure this key is set in your .env file
        $address = urlencode($request->address);
        $geocodeUrl = "https://maps.googleapis.com/maps/api/geocode/json?address=".$address."&key=".$googleApiKey;
        $response = Http::withoutVerifying()->get($geocodeUrl);

        //print_r($response->body());

        $data = $response->json(); // ✅ decode JSON response
        // if ($response->successful() && $data['status'] === 'OK') {
        //     $location = $data['results'][0]['geometry']['location'];
        //     $lat = $location['lat'];
        //     $lng = $location['lng'];
        // } else {
        //     return response()->json([
        //         'msg' => 'Unable to fetch lat/lng from Google Maps',
        //         'google_error' => $data['status'] ?? 'UNKNOWN',
        //         'success' => false
        //     ], 422);
        // }

        $space = new ParkingSpace;
        $space->owner_id = $request->owner_id; // Admin assigns an owner
        $space->area_manager_id = $request->area_manager_id;
        $space->title = $request->spacename;
        $space->site_code = $request->site_code;
        $space->description = $request->description;
        $space->phone_number = $request->phone;
        $space->facilities = $request->facilites ?? [];
        $space->address = $request->address;
        //$space->lat = ($lat) ? $lat : $request->lat;
        //$space->lng = ($lng) ? $lng : $request->lng;
        $space->parking_type_id = $request->parking_type_id; // Save Parking Type ID
        $space->verified = 1;

        if ($request->available) {
            $space->available_all_day = $request->available;
        } else {
            $space->available_all_day = 0;
            $space->open_time = Carbon::parse($request->open_time)->format('H:i:s');
            $space->close_time = Carbon::parse($request->close_time)->format('H:i:s');
        }

        // Handle image upload and store to imageUri
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imageName = (new AppHelper)->saveImage($request); // returns just the filename
            $space->imageUri = 'upload/' . $imageName; // set imageUri (e.g., 'upload/parking1.jpg')
        }

        $space->offline_payment = $request->offlinepayment;
        $space->status = $request->status;
        $space->save();

        // Handle space zones and slots
        /*if ($request->spacezone) {
            $zoneData = SpaceZone::create([
                'space_id' => $space->id,
                'owner_id' => $space->owner_id,
                'name' => $request->spacezone
            ]);

            $slot = [];
            for ($i = 1; $i <= (int) $request->size; $i++) {
                $slot[] = [
                    'zone_id' => $zoneData->id,
                    'space_id' => $space->id,
                    'name' => $request->spacezone . ' ' . $i,
                    'ip_address' => '0.0.0.0/255',
                    'floor_number' => '1',
                    'vehicle_type_id' => $request->vehicle_type_id,
                    'status'=> 1,
                    'position' => $i,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            SpaceSlot::insert($slot);
        }*/

        return redirect('parking-spaces')->with('status', 'Parking Space Successfully Added');
    }

    /**
     * Show the form for editing a parking space.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $facilites = Facilities::all();
        $parkingSpace = ParkingSpace::findOrFail($id);
        $adminsetting = AdminSetting::first(['map_key']);
        $owners = User::whereHas('roles', function ($query) {
            $query->where('name', 'Site Manager');
        })->get(); //ParkingOwner::all(); // Fetch owners
        $parkingTypes = ParkingType::all(); // Fetch parking types
        $areaManagers = User::whereHas('roles', function ($query) {
            $query->where('name', 'Area Manager');
        })->get();

        return view('parking-spaces.edit', compact('parkingSpace', 'facilites', 'adminsetting', 'owners', 'parkingTypes', 'areaManagers'));
    }

    /**
     * Update a parking space (Admin Access)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $space = ParkingSpace::findOrFail($request->id);

        $request->validate([
            'image' => 'nullable|image', // Optional image upload
            'phone' => 'required|numeric',
            'description' => 'required',
            'owner_id' => 'required|exists:users,id',
            'parking_type_id' => 'required|exists:parking_types,id',
            'area_manager_id' => 'required|exists:users,id',
        ]);

        $googleApiKey = 'AIzaSyDOTUdEXU7R5x0faCDk1XCE48qPr5v5sdY'; // Make sure this key is set in your .env file
        $address = urlencode($request->address);
        $geocodeUrl = "https://maps.googleapis.com/maps/api/geocode/json?address=".$address."&key=".$googleApiKey;
        $response = Http::withoutVerifying()->get($geocodeUrl);
        
        //print_r($response->body());

        $data = $response->json(); // ✅ decode JSON response
        // if ($response->successful() && $data['status'] === 'OK') {
        //     $location = $data['results'][0]['geometry']['location'];
        //     $lat = $location['lat'];
        //     $lng = $location['lng'];
        // } else {
        //     return response()->json([
        //         'msg' => 'Unable to fetch lat/lng from Google Maps',
        //         'google_error' => $data['status'] ?? 'UNKNOWN',
        //         'success' => false
        //     ], 422);
        // }

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Optionally delete the old image here
            if ($space->imageUri && file_exists(public_path($space->imageUri))) {
                unlink(public_path($space->imageUri));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('upload'), $imageName);
            $space->imageUri = 'upload/' . $imageName;
        }

        $space->owner_id = $request->owner_id;
        $space->area_manager_id = $request->area_manager_id;
        $space->title = $request->spacename;
        $space->site_code = $request->site_code;
        $space->description = $request->description;
        $space->phone_number = $request->phone;
        $space->facilities = $request->facilites ?? [];
        $space->address = $request->address;
        //$space->lat = ($lat) ? $lat : $request->lat;
        //$space->lng = ($lng) ? $lng : $request->lng;
        $space->parking_type_id = $request->parking_type_id;

        if ($request->available) {
            $space->open_time = null;
            $space->close_time = null;
            $space->available_all_day = $request->available;
        } else {
            $space->available_all_day = 0;
            $space->open_time = Carbon::parse($request->open_time)->format('H:i:s');
            $space->close_time = Carbon::parse($request->close_time)->format('H:i:s');
        }

        $space->offline_payment = $request->offlinepayment;
        $space->status = $request->status;
        $space->save();

        return redirect('parking-spaces')->with('status', 'Parking Space Successfully Updated');
    }

    /**
     * Remove a parking space (Admin Access)
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $parkingSpace = ParkingSpace::findOrFail($id);
        $parkingSpace->delete();

        return redirect('parking-spaces')->with('status', 'Parking Space Successfully Deleted');
    }

    /**
     * Show all reviews for all parking spaces (Admin Access)
     *
     * @return \Illuminate\Http\Response
     */
    public function review()
    {
        $reviews = Review::all();

        return view('review.review', compact('reviews'));
    }
}
