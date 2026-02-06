<?php

namespace App\Http\Controllers\Api;

use App\AdminSetting;
use App\AppUsers;
use App\Facilities;
use App\Http\Controllers\AppHelper;
use App\Http\Controllers\Controller;
use App\Notifications\SendPassword;
use App\NotificationTemplate;
use App\ParkingBooking;
use App\ParkingGuard;
use App\ParkingOwner;
use App\ParkingOwnerSetting;
use App\ParkingSpace;
use App\Review;
use App\SpaceZone;
use App\VehicleType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Twilio\Rest\Client;
use App\Models\RateChart;
use App\UserVehicle;
use App\Models\MembershipPlan;
use Illuminate\Support\Str;
use App\Models\Subscription;
use Illuminate\Support\Facades\Validator;

class GuardApiController extends Controller
{

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
            'device_token' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = ParkingGuard::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Save device token if passed
        if ($request->has('device_token')) {
            $user->device_token = $request->device_token;
            $user->save();
        }

        // Generate access token
        $token = $user->createToken('ParkingGuardApp')->accessToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ]);
    }

    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'bail|required|email',
    //         'password' => 'bail|required|min:6',
    //     ]);

    //     $user = ParkingGuard::where('email', $request->email)->first();
    //     if ($user) {
    //         if (Hash::check($request->password, $user->password)) {
    //             $token = $user->createToken('PayParkOwner')->accessToken;
    //             $user['device_token'] = $request->device_token;
    //             $user->save();
    //             $user['token'] = $token;
    //             return response()->json(['msg' => 'lOGIN ', 'data' => $user, 'success' => true], 200);
    //         } else {
    //             return response()->json(['message' => 'Password does not match!'], 401);
    //         }
    //     } else {
    //         return response()->json(['message' => 'User doesn\'t exist!'], 401);
    //     }
    // }

    public function guardForgotPassword(Request $request)
    {
        $password = rand(100000, 999999);
        $setting = AdminSetting::first();
        $gard =  ParkingGuard::where('email', $request->email)->first();
        if ($gard) {
            $gard->password = $password;
            $gard->save();
            $config = array(
                'driver'     => $setting->mail_driver,
                'host'       => $setting->mail_host,
                'port'       => $setting->mail_port,
                'from'       => array('address' => $setting->mail_from_address, 'name' => $setting->mail_from_name),
                'encryption' => $setting->mail_encryption,
                'username'   => $setting->mail_username,
                'password'   => $setting->mail_password
            );
            Config::set('mail', $config);
            $gard->notify(new SendPassword($password));
            return response()->json(['msg' => 'Password send to your email address', 'data' => null, 'success' => true], 200);
        } 
        return response()->json(['msg' => 'No User Found ', 'data' => null, 'success' => false], 200);  
    }
    public function showParkingSpace($id)
    {
        $data['space'] = ParkingSpace::with(['guards', 'zones.slots'])->findOrFail($id)->setAppends(['facilitiesData', 'vehicleTypeData']);
        $data['booking'] = ParkingBooking::with(['user', 'vehicle:id,model,vehicle_no'])->where([['space_id', $id]])->get();//whereDate('arriving_time', Carbon::today())->get();
        return response()->json(['msg' => null, 'data' => $data, 'success' => true], 200);
    }
    public function profileUpdate(Request $request)
    {
        $request->validate([
            'name' => 'bail|required',
            'phone_no' => 'bail|required',
        ]);
        $data = $request->all();
        if ($request->has('image')) {
            $data['image'] = (new AppHelper)->saveBase64($request->image);
        }
        auth()->user()->update($data);
        return response()->json(['msg' => 'Profile Updated', 'data' => null, 'success' => true], 200);
    }
    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'password' => 'bail|required|confirmed|min:6',
        ]);
        auth()->user()->update($request->all());
        return response()->json(['msg' => 'Password is changed', 'data' => null, 'success' => true], 200);
    }
    public function spaceReview($id)
    {
        $review =  Review::with(['user'])->where('space_id', $id)->get();
        return response()->json(['msg' => null, 'data' =>  $review, 'success' => true], 200);
    }
    public function transactionAllInOne($id, $type)
    {
        $date = Carbon::today();
        if ($type === 'week') {
            $data = ParkingBooking::where('space_id', $id)
                ->whereBetween('arriving_time', [$date->startOfWeek()->format('Y-m-d'),  $date->endOfWeek()->format('Y-m-d')])->orderBy('user_id')
                ->get();
            $temp = array();
            foreach ($data as $value) {

                $userCount = ParkingBooking::with(['user'])->where([['space_id', $id], ['user_id', $value['user_id']]])
                    ->whereBetween('arriving_time', [$date->startOfWeek()->format('Y-m-d'),  $date->endOfWeek()->format('Y-m-d')])
                    ->get();
                array_push($temp, [
                    'user' => $userCount[0]['user'],
                    'user_id' => $userCount[0]['user_id'],
                    'total' => $userCount->sum('total_amount')
                ]);
            }
            $coll = collect($temp);
            $unique = $coll->unique('user_id');
            $tempData = array();
            $tempData['grandTotal'] = $unique->sum('total');
            $tempData['data'] = $unique;
            return response()->json(['msg' => null, 'data' => $tempData, 'success' => true], 200);
        } else if ($type === 'day') {
            $data = ParkingBooking::where('space_id', $id)
                ->whereDate('arriving_time', Carbon::today())->orderBy('user_id')
                ->get();
            $temp = array();
            foreach ($data as $value) {
                $userCount = ParkingBooking::with(['user'])->where([['space_id', $id], ['user_id', $value['user_id']]])
                    ->whereDate('arriving_time', Carbon::today())
                    ->get();
                array_push($temp, [
                    'user' => $userCount[0]['user'],
                    'user_id' => $userCount[0]['user_id'],
                    'total' => $userCount->sum('total_amount')
                ]);
            }
            $coll = collect($temp);
            $unique = $coll->unique('user_id');
            $tempData = array();
            $tempData['grandTotal'] = $unique->sum('total');
            $tempData['data'] = array_values($unique->toArray());
            return response()->json(['msg' => null, 'data' => $tempData, 'success' => true], 200);
        } else if ($type === 'month') {
            $data = ParkingBooking::where('space_id', $id)
                ->whereMonth('arriving_time', $date->month)->orderBy('user_id')
                ->get();
            $temp = array();
            foreach ($data as $value) {
                $userCount = ParkingBooking::with(['user'])->where([['space_id', $id], ['user_id', $value['user_id']]])
                    ->whereMonth('arriving_time', $date->month)->whereYear('arriving_time', $date->year)
                    ->get();
                array_push($temp, [
                    'user' => $userCount[0]['user'],
                    'user_id' => $userCount[0]['user_id'],
                    'total' => $userCount->sum('total_amount')
                ]);
            }
            $coll = collect($temp);
            $unique = $coll->unique('user_id');
            $tempData = array();
            $tempData['grandTotal'] = $unique->sum('total');
            $tempData['data'] = array_values($unique->toArray());
            return response()->json(['msg' => null, 'data' => $tempData, 'success' => true], 200);
        }
        ParkingBooking::where('space_id', $id);
    }
    public function transactionCustom(Request $request, $id)
    {
        $Sdate = Carbon::parse($request->start_date);
        $Edate = Carbon::parse($request->end_date);

        $data = ParkingBooking::where('space_id', $id)
            ->whereBetween('arriving_time', [$Sdate->format('Y-m-d'),  $Edate->format('Y-m-d')])->orderBy('user_id')
            ->get();
        $temp = array();
        foreach ($data as $value) {
            $userCount = ParkingBooking::with(['user'])->where([['space_id', $id], ['user_id', $value['user_id']]])
                ->whereBetween('arriving_time', [$Sdate->format('Y-m-d'),  $Edate->format('Y-m-d')])
                ->get();
            array_push($temp, [
                'user' => $userCount[0]['user'],
                'user_id' => $userCount[0]['user_id'],
                'total' => $userCount->sum('total_amount')
            ]);
        }
        $coll = collect($temp);
        $unique = $coll->unique('user_id');
        $tempData = array();
        $tempData['grandTotal'] = $unique->sum('total');
        $tempData['data'] = $unique;
        return response()->json(['msg' => null, 'data' => $tempData, 'success' => true], 200);
    }
    public function ownerShow($id)
    {
        $data = ParkingBooking::with(['user', 'vehicle:id,model,vehicle_no'])->where([['id', $id]])->get()->first();
        return response()->json(['msg' => 'Thanks', 'data' => $data, 'success' => true], 200);
    }
    public function updateParkingBooking(Request $request, $id)
    {
        $data = ParkingBooking::find($id);
        $data->payment_status = $request->payment_status;
        $data->status = $request->status;
        $data->save();
        $app = AdminSetting::get(['id', 'notification'])->first();
        $data = ParkingBooking::with(['user', 'vehicle:id,model,vehicle_no', 'space:id,title,address'])->where([['id', $id]])->get()->first();
        $temp = true;
        $header = '';
        $text = '';
        if ($request->status == '1') {
           
            $header = $data['space']['title'] . ' welcome`s you';
            $text = 'You are check in for ' . $data['space']['title'] . '   parking space';
        } else if ($request->status == '2') {
            $header = 'Parking with ' . $data['space']['title'] . ' complete';

            $text = 'Thanks for park with' . $data['space']['title'] . ' please visit again';
        } else if ($request->status == '2') {
            $header = 'Important notice by' . $data['space']['title'];

            $text = 'Your parking with' . $data['space']['title'] . ' is cancel please contact us for more info';
        } else if ($request->payment_status == '1') {
            $header = 'Payment received';

            $text = 'Payment complete for ' . $data['space']['title'] . ' parking space thanks for payment';
        } else {
            $temp = false;
        }
        try {
            $userId = $data['user']['device_token'];
            if (isset($userId) && $temp === true  && $app->notification == 1) {
                OneSignal::sendNotificationToUser(
                    $text,
                    $userId,
                    $url = null,
                    $data = null,
                    $buttons = null,
                    $schedule = null,
                    $headings = $header

                );
            }

        } catch (\Throwable $th) {
            //throw $th;
        }
        return response()->json(['msg' => 'Thanks', 'data' => $data, 'success' => true], 200);
    }
    public function liveSlotLocation($id)
    {
        $timezone = AdminSetting::first()->timezone;
        $start = Carbon::now($timezone)->format('Y-m-d H:i:s');
        $end = Carbon::now($timezone)->addMinute('60')->format('Y-m-d H:i:s');
        $ps = SpaceZone::with(['slots'])->where('space_id', $id)->get();
        foreach ($ps as  $value) {
            foreach ($value['slots'] as &$slot) {
                $booking = ParkingBooking::with('user:id,name,image','vehicle:id,model,vehicle_no')->where('slot_id', $slot['id'])->whereIn('status', [0, 1])->get();
                if (count($booking) > 0) {
                    foreach ($booking as &$b) 
                    {
                        $a_date = carbon::parse($b->arriving_time)->format('Y-m-d H:i:s');
                        $l_date = carbon::parse($b->leaving_time)->format('Y-m-d H:i:s');
                        $st = carbon::parse($start);
                        $et = Carbon::parse($end);
                     
                        if ($st->between($a_date, $l_date)) {            
                            $slot['available'] = true; 
                            $slot['booking'] = $b->makeHidden(['created_at','updated_at','discount','payment_type','payment_token','payment_status','status']);
                        } else {
                            $slot['available'] = false;
                        }
                    }
                } else {
                    $slot['available'] = false;
                }
            }
        }
        return response()->json(['msg' => null, 'data' => $ps, 'success' => true], 200);
    }
    public function parkingImages($id)
    {
        $data = ParkingImage::where('space_id', $id)->get();
        return response()->json(['msg' => null, 'data' => $data, 'success' => true], 200);
    }
    public function storeParkingImage(Request $request)
    {
        if ($request->images) {
            foreach ($request->images as  $value) {

                $name = (new AppHelper)->saveBase64($value);
                ParkingImage::create([
                    'space_id' => $request->space_id,
                    'image' => $name
                ]);
            }
        }
        return response()->json(['msg' => 'Image Upload ', 'data' => null, 'success' => true], 200);
    }
    public function destroyParkingImage($id)
    {
        ParkingImage::find($id)->delete($id);
        return response()->json(['msg' => 'Image Deleted ', 'data' => null, 'success' => true], 200);
    }
    public function profilePictureUpdate(Request $request)
    {
        $name = (new AppHelper)->saveBase64($request->image);
        auth()->user()->update([
            'image' => $name,
        ]);
        return response()->json(['msg' => 'Profile Updated', 'data' => null, 'success' => true], 200);
    }
    public function allSetting()
    {
        $data = AdminSetting::first()->makeHidden(['paypal_sandbox','paypal_production']);
        $data['country_code'] = $data['country_code'];
        $data['verification'] = $data['verification'];
        return response()->json(['msg' => null, 'data' => $data, 'success' => true], 200);
    }
    public function ownerShowScanner($order)
    {
        $data = ParkingBooking::with(['user', 'vehicle:id,model,vehicle_no'])->where('id', $order)->first();
        return response()->json(['msg' => 'Thanks', 'data' => $data, 'success' => true], 200);
    }
    public function changeStatus(Request $request)
    {
        $request->validate([
            'booking_id' => 'bail|required|numeric|exists:parking_booking,id',
            'payment_status' => 'bail|required|numeric|in:1,2',
        ]);
        ParkingBooking::find($request->booking_id)->update(['payment_status'=> $request->payment_status]);
        return response()->json(['msg' => 'Payment Status change successfully.', 'success' => true]);
    }

    // Controller method
    public function updatePassword(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:parking_guard,id',
            'password' => 'required|min:6',
        ]);

        $user = ParkingGuard::find($request->user_id);
        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json(['message' => 'Password securely updated']);
    }
    public function createGuardUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:parking_guard,email',
            'password' => 'required|min:6',
        ]);

        $user = new ParkingGuard();
        $user->email = $request->email;
        $user->password = Hash::make($request->password); // ✅ GOOD
        $user->save();

        return response()->json(['message' => 'User created successfully', 'user' => $user], 201);
    }
}
