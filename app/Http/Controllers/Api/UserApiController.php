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
//use Laravel\Passport\Client;
use Twilio\Rest\Client;
use App\Models\RateChart;
use App\UserVehicle;
use App\Models\MembershipPlan;
use Illuminate\Support\Str;
use App\Models\Subscription;

class UserApiController extends Controller
{
    public function displayVehicleType()
    {
        //
        return response()->json(['msg' => null, 'data' => VehicleType::where('status', 1)->get(), 'success' => true], 200);
    }
    public function storeParkingBooking(Request $request)
    {
        $request->validate([
            'owner_id' => 'bail|required|exists:parking_owner,id',
            'space_id' => 'bail|required|exists:parking_space,id',
            //'slot_id' => 'bail|required|exists:space_slot,id',
            'vehicle_id' => 'bail|required|exists:user_vehicle,id',
            'arriving_time' => 'bail|required|date',
            'leaving_time' => 'bail|required|after:arriving_time',
            'total_amount' => 'bail|required|min:1',
        ]);
        $reqData = $request->all();
        $reqData['arriving_time'] = Carbon::parse($request->arriving_time)->format('Y-m-d H:i:s');
        $reqData['leaving_time'] = Carbon::parse($request->leaving_time)->format('Y-m-d H:i:s');
        $reqData['user_id'] = Auth::user()->id;
        $reqData['order_no'] = uniqid();
        $data = ParkingBooking::create($reqData);
        if ($reqData['payment_type'] == 'stripe') {
            $pq = ParkingOwner::find($reqData['owner_id']);
            $reqData['payment_token'] = $this->paymentByStripe($pq->stripe_sk, $reqData['payment_token'], $reqData['total_amount']);
            $reqData['payment_status'] = 1;
        }

        $spaceData = ParkingSpace::find($reqData['space_id']);
        try {
            $app = AdminSetting::get(['id', 'notification','app_id','rest_api_key','user_auth_key','owner_app_id',
            'owner_rest_api_key','owner_auth_key','guard_app_id','guard_rest_api_key','guard_auth_key'])->first();
            $notification_template1 = NotificationTemplate::where('title','create appointment')->first();
            $msg_content = $notification_template1->msg_content;
            $mail_content = $notification_template1->mail_content;
            $detail1['User_Name'] = auth()->user()->name;
            $detail1['StartTime'] = $data->arriving_time;
            $detail1['EndTime'] = $data->leaving_time;
            $detail1['Payment_Method'] = $data->payment_type;
            $detail1['App_Name'] = AdminSetting::first()->name;
            $content = ["{User_Name}","{StartTime}","{EndTime}","{Payment_Method}","{App_Name}"];
            $mail = str_replace($content, $detail1, $mail_content);
            $message = str_replace($content, $detail1, $msg_content);
            $user = AppUsers::find($reqData['user_id']);
            $owner=  ParkingOwner::where('id',$request->owner_id)->first()->device_token;
            $userId = $user['device_token'];
           
            $ownerheader=  'New user booked  Your space';
            $ownermsg='Space is ' .$spaceData['title'];
            $guardheader=  'New user booked  Your space';
            $guardmsg='Space is ' .$spaceData['title'];
            $guard=ParkingGuard::where('owner_id',$request->owner_id)->where('space_id',$request->space_id)->first()->device_token;
            if (isset($userId) && $app->notification == 1) {
                try {
                    $content1 = array(
                        "en" => $message
                        );
                    
                    $fields1 = array(
                        'app_id' => $app->app_id,
                        'include_player_ids' => array($userId),
                        'data' => null,
                        'contents' => $content1
                    );
                    
                    $fields1 = json_encode($fields1);
    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8'));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                    curl_setopt($ch, CURLOPT_HEADER, FALSE);
                    curl_setopt($ch, CURLOPT_POST, TRUE);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields1);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            
                    $response = curl_exec($ch);
                    curl_close($ch);
                } catch (\Throwable $th) {
                }
            }
            if (isset($guard) && $app->notification == 1) {
                try {
                    $content1 = array(
                        "en" => $guardmsg
                        );
                    
                    $fields1 = array(
                        'app_id' => $app->guard_app_id,
                        'include_player_ids' => array($guard),
                        'data' => null,
                        'contents' => $content1
                    );
                    
                    $fields1 = json_encode($fields1);
    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8'));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                    curl_setopt($ch, CURLOPT_HEADER, FALSE);
                    curl_setopt($ch, CURLOPT_POST, TRUE);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields1);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            
                    $response = curl_exec($ch);
                    curl_close($ch);
                } catch (\Throwable $th) {
                }               
            }
            if (isset($owner) && $app->notification == 1) {
                try {
                    $content1 = array(
                        "en" => $ownermsg
                        );
                    
                    $fields1 = array(
                        'app_id' => $app->owner_app_id,
                        'include_player_ids' => array($owner),
                        'data' => null,
                        'contents' => $content1
                    );
                    
                    $fields1 = json_encode($fields1);
    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8'));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                    curl_setopt($ch, CURLOPT_HEADER, FALSE);
                    curl_setopt($ch, CURLOPT_POST, TRUE);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields1);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            
                    $response = curl_exec($ch);
                    curl_close($ch);
                } catch (\Throwable $th) {
                }       
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
        $header = "Reminder from  " . $spaceData['title'];
        $text = 'Your parking with ' . $spaceData['title'] . ' is schedule at :- ' . $reqData['arriving_time'];
       
        $data['header'] = $header;
        $data['text'] = $text;
        return response()->json(['msg' => 'Thanks', 'data' => $data, 'success' => true], 200);
    }
    
    public function bookingCancel($id)
    {
        $data = ParkingBooking::find($id);
        $data->status = 3;
        $data->save();
        $data = ParkingBooking::with(['user', 'space:id,title,address'])->where([['id', $id]])->get()->first();
        $appuser = AppUsers::find($data->user_id)->name;
        $owner = ParkingOwner::find($data->owner_id)->device_token;
        try {
            $notification_template1 = NotificationTemplate::where('title', 'cancel appointment')->first();
            $msg_content = $notification_template1->msg_content;
            $detail1['spaceName'] = $data['space']['title'];
            $detail1['user']=$appuser ;
            $content = ["{spaceName}","{user}"];
            $message = str_replace($content, $detail1, $msg_content);
            $header =  'Sorry for inconvenience';
            $app = AdminSetting::get(['id', 'notification'])->first();
            $userId = $data['user']['device_token'];
            $app_id = AdminSetting::first()->owner_app_id;
            if ($owner && $app->notification == 1) {
                $content1 = array(
                    "en" => $message
                );
                $fields1 = array(
                    'app_id' => $app_id,
                    'include_player_ids' => array($owner),
                    'data' => null,
                    'contents' => $content1
                );
                $fields1 = json_encode($fields1);
                
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8'));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                curl_setopt($ch, CURLOPT_HEADER, FALSE);
                curl_setopt($ch, CURLOPT_POST, TRUE);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $fields1);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
                $response = curl_exec($ch);
                curl_close($ch);
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }

        return response()->json(['msg' => 'Booking Is Cancel', 'data' => null, 'success' => true], 200);
    }
    public function storeReview(Request $request)
    {
        //
        $reqData = $request->all();
        $reqData['user_id'] = Auth::user()->id;
        Review::create($reqData);
        return response()->json(['msg' => 'Thanks', 'data' =>  null, 'success' => true], 200);
    }
    public function showParkingBooking($id)
    {
        $data = ParkingBooking::with(['space:id,title,address,lat,lng'])->where('id', $id)->first();
        return response()->json(['msg' => 'Thanks', 'data' => $data, 'success' => true], 200);
    }
    public function displayParkingBooking()
    {
        $data = array();
        $dataCurrant = ParkingBooking::with(['space:id,title,address'])->where([['user_id', Auth::user()->id]])->whereIn('status', [0, 1])->get();
        $dataOld = ParkingBooking::with(['space:id,title,address'])->where([['user_id', Auth::user()->id]])->whereIn('status', [2, 3])->get();
        $data['currant'] = $dataCurrant;
        $data['old'] = $dataOld;
        return response()->json(['msg' => 'Thanks', 'data' => $data, 'success' => true], 200);
    }
    public function profileUpdate(Request $request)
    {
        $request->validate([

            'name' => 'bail|required',
            'phone_no' => 'bail|required',
        ]);
        auth()->user()->update($request->all());
        return response()->json(['msg' => 'Profile Updated', 'data' => null, 'success' => true], 200);
    }
    public function profilePictureUpdate(Request $request)
    {
        $request->validate([
            'image' => 'required|file|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        try {
            $image = $request->file('image');
            $filename = uniqid() . '.' . $image->getClientOriginalExtension();
            $folder = 'profile_uploads';
            $path = public_path($folder);

            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }

            // Move the file to the public folder
            $image->move($path, $filename);

            // Generate full URL
            $fullImagePath = asset($folder . '/' . $filename); // e.g., http://yourdomain.com/profile_uploads/abc123.jpg

            auth()->user()->update([
                'image' => $fullImagePath,
            ]);

            return response()->json(['msg' => 'Profile Updated', 'data' => $fullImagePath, 'success' => true], 200);
        } catch (\Exception $e) {
            return response()->json([
                'msg' => $e->getMessage(),
                'data' => null,
                'success' => false
            ], 422);
        }
    }
    public function deleteAccount()
    {
        $user = auth()->user();
        $booking = ParkingBooking::where('user_id',$user->id)->where('payment_status',0)->first();
        if(isset($booking) && $user->email == 'demouser@saasmonks.in')
        {
            return response()->json(['success' => false,'message' => 'Account Cant\'t Delete']);
        }
        else{
            $timezone = AdminSetting::first()->timezone;
            $user->name = 'Deleted User';
            $user->email = ' deleteduser_'.Carbon::now($timezone)->format('Y_m_d_H_i_s').'@saasmonks.in';
            $user->phone_no = '0000000000';
            $user->verified = 0;
            $user->status = 0;
            $user->save();
            Auth::user()->tokens->each(function ($token,$key) {
                $token->delete();
            });
        }
        return response()->json(['success' => true,'message' => 'Account Delete Successfully!']);
    }
    public function settingShow($id)
    {
        $settings = ParkingOwnerSetting::where('owner_id',$id)->first();
        return response()->json(['msg' => 'Setting Updated', 'data' => $settings, 'success' => true], 200);
    }
    public function allSetting()
    {
        $data = AdminSetting::first(['currency','currency_symbol','app_id']);
        $data['country_code'] = $data['country_code'];
        $data['verification'] = $data['verification'];
        return response()->json(['msg' => null, 'data' => $data, 'success' => true], 200);
    }
    public function forgotPassword(Request $request)
    {
        $password = rand(100000, 999999);
        $setting = AdminSetting::first();
        //$gard =  ParkingOwner::where('email', $request->email)->first();
        $gard =  AppUsers::where('email', $request->email)->first();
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
    public function storeUser(Request $request)
    {
        //
    
        $request->validate([
            'email' => 'bail|required|email|unique:app_users,email',
            'name' => 'bail|required',
            // 'password' => 'bail|required|confirmed|min:6',
        ]);
        $reqData = $request->all();

        $app = AdminSetting::get(['id', 'verification'])->first();
        $flow =    $app->verification == 1 ? 'verification' : 'home';
        $reqData['verified'] = 0;
        // if ($app->verification != 1) {
        //     $reqData['verified'] = 1;
        // }
        $data = AppUsers::create($reqData);
        $token = $data->createToken('ParingAppUser')->accessToken;
        $data['token'] = $token;
        return response()->json(['nextStep' => $flow, 'msg' => 'Registered Successfully', 'data' => $data, 'success' => true], 200);
    }
    public function reqForOTP(Request $request)
    {
        $request->validate([

            'email' => 'bail|required',
            'phone_no' => 'bail|required',
        ]);
        $userData = AppUsers::Where([['email', $request->email]])->first();

        if ($userData && $userData['verified'] === 1) {
            return response()->json(['msg' => 'You already verify ', 'data' => null, 'success' => false, 'redirect' => 'login'], 200);
        } else if ($userData && $userData['verified'] !== 1) {
            $string = '0123456789';
            $string_shuffled = str_shuffle($string);
            //$password = substr($string_shuffled, 1, 4);
            $password = '123456';
            $userData->phone_no = $request->phone_no;
            $message = $password . ' your verification code.';
            try {
                $account_sid = 'SK62b9966bd6e2e40c6eaf0c1d150fcbb3'; //env("TWILIO_SID");
                $auth_token = '1ae02d4236946be605a35f94dec3e2b0'; //env("TWILIO_AUTH_TOKEN");
                $twilio_number = '+16206282371'; //'+918356909497'; //env("TWILIO_NUMBER");
                $client = new Client($account_sid, $auth_token);
                $client->messages->create(
                    $request->phone_no,
                    ['from' => $twilio_number, 'body' => $message]
                );
            } catch (\Exception $e) {
            }

            $userData->OTP = $password;
            $userData->verified = 0;
            $userData->save();
            return response()->json(['msg' => 'Verification code send you in Number', 'data' => null, 'success' => true], 200);
        } else {
            return response()->json(['msg' => 'We cant find you in our system', 'data' => null, 'success' => false, 'redirect' => 'login'], 200);
        }
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'bail|required|email',
            'password' => 'bail|required|min:6',
        ]);
        $user = AppUsers::where('email', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            if ($user['verified'] != 1) {
                return response()->json(['msg' => 'Please Verify your email', 'data' => null, 'success' => false], 200);
            }
            $token = $user->createToken('PayParkOwner')->accessToken;
            
            $user['device_token'] = $request->device_token;

            $user->save();
            $user['token'] = $token;

            return response()->json(['msg' => 'lOGIN ', 'data' => $user, 'success' => true], 200);
        } else {
            return response()->json(['message' => 'Your email and password not match with record'], 401);
        }
    }
    
    public function verifyMe(Request $request)
    {
        $request->validate([

            'email' => 'bail|required',
            'phone_no' => 'bail|required',

        ]);
        $userData = AppUsers::Where([['email', $request->email], ['phone_no', $request->phone_no]])->first();
        if ($userData && $userData['verified'] === 1) {
            return response()->json(['msg' => 'You already verify ', 'data' => null, 'success' => false, 'redirect' => 'login'], 200);
        } else if ($userData && $userData['verified'] !== 1) {

            if ($userData['OTP'] === $request->OTP) {
                $userData->OTP = '';
                $userData->verified = 1;
                $userData->save();
                $token = $userData->createToken('ParingAppUser')->accessToken;
                $userData['token'] = $token;
                return response()->json(['msg' => 'Thanks For being With us', 'data' => $userData, 'success' => true], 200);
            }
            return response()->json(['msg' => 'OTP is Wrong', 'data' => null, 'success' => false], 200);
        } else {
            return response()->json(['msg' => 'Email and number are attached with different account', 'data' => null, 'success' => false, 'redirect' => 'login'], 200);
        }
    }
    public function getNearByParking(Request $request)
    {
        $request->validate([
            'lat' => 'required',
            'lng' => 'required',
        ]);
        $apo = ParkingOwner::where([['status', 1],['membership_status',1]])->get(['id']);

        $array = array();
        foreach ($apo as $value) {
            array_push($array, $value['id']);
        }
        $temp = [];
        $data = ParkingSpace::withCount(['reviews'])->where('verified',1)->where('status', 1)->whereIn('owner_id', $array)->get()->each->setAppends(['avg_rating']);
        foreach ($data as  $ps) {
            $ps['distance'] = (new AppHelper)->distance($ps->lat, $ps->lng, $request->lat, $request->lng, 'K');
            if ($ps['distance'] > 10) {
            }
            // Get the lowest rate from the rate chart
            $ps['base_price'] = RateChart::where('parking_space', $ps->id)
                ->orderBy('rate', 'asc')
                ->value('rate');
        }
        $data = $data->sortBy('distance')->toArray();       
        $data = array_values($data);

        return response()->json(['msg' => null, 'data' => $data, 'success' => true], 200);
    }
    public function getNearByParkingSingle(Request $request, $id)
    {
        $request->validate([
            'lat' => 'required',
            'lng' => 'required',
        ]);
        $ps = ParkingSpace::withCount(['reviews'])->with(['reviews.user', 'images'])->findOrFail($id)->setAppends(['facilitiesData', 'avg_rating']);
        $ps['distance'] = (new AppHelper)->distance($ps->lat, $ps->lng, $request->lat, $request->lng, 'K');
        $ps['base_price'] = RateChart::where('parking_space', $id)
                ->orderBy('rate', 'asc')
                ->value('rate');
        return response()->json(['msg' => null, 'data' => $ps, 'success' => true], 200);
    }

    public function getParkingZone(request $request, $id)
    {
        $start =  Carbon::parse($request->startTime)->format('Y-m-d H:i:s');
        $end =  Carbon::parse($request->endTime)->format('Y-m-d H:i:s');

        $ps = SpaceZone::with(['slots'])->where('space_id', $id)->get();
      
        foreach ($ps as  $value) {
            foreach ($value['slots'] as &$slot) {
                $booking = ParkingBooking::where('slot_id', $slot['id'])->whereIn('status', [0, 1])->get();
                if (count($booking) > 0) {
                    foreach ($booking as &$b) {
                        $a_date = carbon::parse($b->arriving_time)->format('Y-m-d H:i:s');
                        $l_date = carbon::parse($b->leaving_time)->format('Y-m-d H:i:s');
                        $st = carbon::parse($start);
                        $et = Carbon::parse($end);
                        if ($st->between($a_date, $l_date)) {
                            $slot['available'] = false;
                        } else {
                            $slot['available'] = true;                            
                        }
                    }
                } else {
                    $slot['available'] = true;
                }
            }
        }
        return response()->json(['msg' => null, 'data' => $ps, 'success' => true], 200);
    }
    public function displayFacilities()
    {
        return response()->json(['msg' => null, 'data' => Facilities::all(), 'success' => true], 200);
    }
    public function ppApi()
    {
        $pp = AdminSetting::get()->first();
        return response()->json(['msg' => null, 'data' => $pp, 'success' => true], 200);
    } 

    public function calculatePrice(Request $request)
    {
        $arriving = Carbon::parse($request->arriving_time);
        $leaving = Carbon::parse($request->leaving_time);
        $spaceId = $request->space_id;
        $userVehicle = UserVehicle::find($request->vehicle_id);
        if ($userVehicle) {
            $vehicleTypeId = $userVehicle->vehicle_type_id;
        }

        $total = 0;

        while ($arriving < $leaving) {
            $hourStart = $arriving->copy()->startOfHour(); // e.g., 21:00
            $hourEnd = $hourStart->copy()->addHour();      // e.g., 22:00

            $currentTime = $hourStart->format('H:i'); // Use H:i to match varchar format in DB

            $rate = RateChart::where('parking_space', $spaceId)
                ->where('vehicle_id', $vehicleTypeId)
                ->where('from_time', '<=', $currentTime)
                ->where('to_time', '>', $currentTime)
                ->first();

            if ($rate) {
                $overlapStart = $arriving->greaterThan($hourStart) ? $arriving : $hourStart;
                $overlapEnd = $leaving->lessThan($hourEnd) ? $leaving : $hourEnd;
                $minutes = $overlapEnd->diffInMinutes($overlapStart);

                $proratedPrice = ($rate->rate / 60) * $minutes;
                $total += $proratedPrice;
            }

            $arriving = $hourEnd;
        }

        $taxMultiplier = AdminSetting::value('tax_multiplier') ?? 1.18;
        //$taxMultiplier = 1.18;
        $basePrice = $total / $taxMultiplier;
        $tax = $total - $basePrice;

        return response()->json([
            'msg' => null,
            'base_price' => round($basePrice, 2),
            'tax' => round($tax, 2),
            'total_price' => round($total, 2),
            'success' => true,
        ], 200);
    }


    public function getTimePolicy(Request $request)
    {
        $settings = AdminSetting::first();
        $minTime = $settings->min_time;
        $maxTime = $settings->max_time;
        $isParkingAllowed = $settings->is_parking_allowed;

        return response()->json([
            'min_time' => $minTime,
            'max_time' => $maxTime,
            'is_parking_allowed' => $isParkingAllowed,
        ]);
    }

    public function getMembershipPlans(Request $request)
    {
        $query = MembershipPlan::with(['space', 'vehicleType', 'planType']);

        if ($request->filled('parking_space_id')) {
            $query->where('space_id', $request->parking_space_id);
        }

        if ($request->filled('vehicle_type_id')) {
            $query->where('vehicle_type_id', $request->vehicle_type_id);
        }

        $plans = $query->get()->map(function ($plan) {
            return [
                'id' => $plan->id,

                // Plan Type
                'plan_type_id' => $plan->plan_type,
                'plan_type' => $plan->planType->name ?? 'N/A',

                // Vehicle Type
                'vehicle_type_id' => $plan->vehicle_type_id,
                'vehicle_type' => $plan->vehicleType->title ?? 'N/A',

                // Parking Space
                'parking_space_id' => $plan->space_id,
                'parking_space' => $plan->space->title ?? 'N/A',

                // Pricing and Duration
                'price' => $plan->price,
                'duration' => $plan->duration_days,

                // Optional Features
                'features' => $plan->features ?? '',
            ];
        });

        return response()->json([
            'msg' => null,
            'palns' => $plans,
            'success' => true,
        ]);
    }

    public function billingPlan(Request $request)
    {
        $gateway = $request->payment_gateway;
        $planId = $request->plan_id;
        $userId = $request->user_id;
        $duration = (int) $request->duration;
        $amount = $request->paid_amount;

        if ($gateway === 'cod') {
            // Calculate dates
            $startDate = Carbon::now();
            $endDate = $startDate->copy()->addDays($duration);

            // Create dummy transaction ID
            $transactionId = 'COD-' . strtoupper(Str::random(10));

            // Save subscription
            Subscription::create([
                'user_id' => $userId,
                'membership_plan_id' => $planId,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'status' => 'active',
                'payment_method' => 'cod',
                'payment_status' => 0,
                'transaction_id' => $transactionId,
                'paid_amount' => $amount
            ]);

            return response()->json([
                'msg' => 'Plan purchased successfully.',
                'success' => true,
                'data' => [
                    'transaction_id' => $transactionId,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'payment_method' => 'cod',
                    'payment_status' => 0,
                    'paid_amount' => $amount,
                    'status' => 'active'
                ]
            ]);
        }
    }

    public function membershipByUser(Request $request)
    {
        $userId = $request->user_id;

        // Active memberships where end_date is today or in the future
        $currentMemberships = Subscription::with([
            'membershipPlan.planType:id,name',
            'membershipPlan.space:id,title',
            'membershipPlan.vehicleType:id,title',
        ])
            ->where('user_id', $userId)
            ->whereDate('end_date', '>=', now())
            ->orderBy('start_date', 'desc')
            ->get();

        // Expired memberships where end_date is in the past
        $expiredMemberships = Subscription::with([
            'membershipPlan.planType:id,name',
            'membershipPlan.space:id,title',
            'membershipPlan.vehicleType:id,title',
        ])
            ->where('user_id', $userId)
            ->whereDate('end_date', '<', now())
            ->orderBy('end_date', 'desc')
            ->get();

        $settings = AdminSetting::first('currency');
        
        return response()->json([
            'msg' => null,
            'currentMemberships' => $currentMemberships,
            'expiredMemberships' => $expiredMemberships,
            'settings' => $settings,
            'success' => true,
        ]);
    }
    
}
