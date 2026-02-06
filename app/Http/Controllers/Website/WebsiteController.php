<?php

namespace App\Http\Controllers\Website;

use App\AdminSetting;
use App\AppUsers;
use App\User;
use App\Facilities;
use App\FAQ;
use App\Http\Controllers\AppHelper;
use App\Http\Controllers\Controller;
use App\Mail\ContactUsMail;
use App\Mail\EmailVerificationMail;
use App\Notifications\SendPassword;
use App\NotificationTemplate;
use App\ParkingBooking;
use App\ParkingImage;
use App\ParkingOwner;
use App\ParkingSpace;
use App\Review;
use App\SpaceSlot;
use App\SpaceZone;
use App\UserVehicle;
use Exception;
use Carbon\Carbon;
use Stripe\StripeClient;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelLow;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\Writer\SvgWriter;
use Symfony\Component\Mailer\Transport\Dsn;
use App\Models\RateChart;
use App\Models\AdminSlots;
use App\VehicleType;
use App\Models\MembershipPlan;
use Illuminate\Support\Str;
use App\Models\Subscription;
use App\Models\ParkingSpaceDetail;
use App\Models\Feedback; 

class WebsiteController extends Controller
{
    // public function dashboard()
    // {
    //     $services = Facilities::all();
    //     $duplicateIds = ParkingBooking::select('slot_id')->groupBy('slot_id')->havingRaw('COUNT(*) > 1')->take(3)->pluck('slot_id')->toArray();
    //     $spaceslots = SpaceSlot::whereIn('id', $duplicateIds)->get();
    //     foreach ($spaceslots as $key => $value) {
    //         $value->address = ParkingSpace::find($value->space_id)->address;
    //         $value->image = ParkingImage::find($value->space_id);
    //         $value->rate = Review::find($value->space_id);
    //     }
    //     return view('website.home', compact('services', 'duplicateIds', 'spaceslots'));
    // }

    public function dashboard()
    {
        $services = Facilities::all();

        // Get all parking spaces with images and reviews
        $parkingSpaces = ParkingSpace::with('Reviews')->latest()->take(6)->get();

        return view('website.home', compact('services', 'parkingSpaces'));
    }

    public function logOut()
    {
        if (Auth::guard('appuser')->check()) {
            Auth::guard('appuser')->logout();
            return redirect('/');
        }
    }
    public function userLogin(Request $request)
    {
        $rules = [
            'email' => 'bail|required|email',
            'password' => 'bail|required|min:6',
        ];
        $validate = Validator::make($request->all(), $rules);
        if ($validate->fails()) {
            return response()->json($validate->errors(), 400);
        }
        if (Auth::guard('appuser')->attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::guard('appuser')->user();
            if ($user->email_verified == 1) {
                return response()->json(['success' => true, 'message' => 'Login successfully', 'redirect_location' => url("/")]);
            } else {
                Auth::guard('appuser')->logout();
                $email = $user->email;
                return response()->json(['success' => false, 'message' => 'Please verify your email', 'data' => $email, 'email' => $request->email]);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid credentials']);
        }
    }

    public function userRegister(Request $request)
    {
        $rules = [
            'email' => 'bail|required|email|unique:users,email',
            'name' => 'bail|required|max:20',
            'password' => 'required|string|min:6',
            'confirmpassword' => 'required|min:6|same:password',
            'role_type' => 'required|in:customer,corporate',
        ];
        $validate = Validator::make($request->all(), $rules);
        if ($validate->fails()) {
            return response()->json($validate->errors(), 400);
        }

        $reqData = $request->all();
        // ✅ Convert role_type to numeric value
        $reqData['role_type'] = $request->role_type === 'customer' ? 1 : 2;

        $settings = AdminSetting::first();

        $email_otp = rand(100000, 999999);
        $reqData['email_otp'] = $email_otp;
        $user = User::create($reqData);

        if ($settings->email_verification == 1) {
            $reqData['email_verified'] = 0;
            try {
                $setting = AdminSetting::first();
                $subject = 'Email Verification';
                $useremail = $reqData['email'];
                $otp = $reqData['email_otp'];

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
                Mail::to($request->email)->send(new EmailVerificationMail($subject, $setting->name, $useremail, $otp));
                return response()->json(['success' => true, 'message' => 'Email verification OTP has been sent to your registered email, Please login verify with that code
                ']);
            } catch (Exception $e) {
                return response()->json(['success' => false, 'data' => $e, "redirect_location" => url("/")]);
            }
        } else {
            $reqData['email_verified'] = 1;
            $user->update(['email_verified' => 1]);
        }
        return response()->json(['success' => true, 'message' => 'Registered successfully']);
    }

    public function resendMail(Request $request)
    {
        $email = $request->email;
        $email_otp = rand(100000, 999999);
        if ($email) {
            try {
                $user = AppUsers::where('email', $email)->first();

                if ($user) {
                    $setting = AdminSetting::first();
                    $subject = 'Email Verification';
                    $useremail = $user->email;

                    // Update email_otp in the user record
                    $user->email_otp = $email_otp;
                    $user->save();

                    $otp = $email_otp;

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
                    Mail::to($useremail)->send(new EmailVerificationMail($subject, $setting->name, $useremail, $otp));

                    return response()->json(['success' => true, 'message' => 'Email verification OTP has been sent to your registered email.']);
                } else {
                    return response()->json(['success' => false, 'message' => 'User not found']);
                }
            } catch (Exception $e) {
                return response()->json(['success' => false, 'data' => $e, 'redirect_location' => url("/")]);
            }
        }
    }


    public function userVerify(Request $request)
    {
        $rules = [
            'otp' => 'bail|required|min:6',
        ];
        $validate = Validator::make($request->all(), $rules);
        if ($validate->fails()) {
            return response()->json($validate->errors(), 400);
        }
        $userData = AppUsers::where('email_otp', $request->otp)->first();

        if ($userData && $userData['email_otp'] == $request->otp) {
            Auth::guard('appuser')->login($userData);
            $userData->email_verified = 1;
            $userData->save();
            return response()->json(['success' => true, 'data' => $userData, 'redirect_location' => url("/"), 'message' => 'Email verified successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'OTP is invalid']);
        }
    }


    public function userProfile()
    {
        return view('website.profile');
    }

    public function userChangePassword(Request $request)
    {
        $rules = [
            'currentpassword' => 'required',
            'password' => 'required|string|min:6',
            'confirmpassword' => 'required|min:6|same:password',
        ];
        $validate = Validator::make($request->all(), $rules);
        if ($validate->fails()) {
            return response()->json($validate->errors(), 400);
        }
        if (Hash::check($request->currentpassword, Auth::guard('appuser')->user()->password)) {
            $passwords = $request->password;
            AppUsers::findOrFail(Auth::guard('appuser')->user()->id)->update(['password' => $passwords]);
            return response()->json(['success' => true, 'message' => 'Change password successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Current password does not match']);
        }
    }

    public function updateUserProfile(Request $request)
    {
        $rules = [
            'name' => 'bail|required',
            'phone' => 'bail|required|size:10',
        ];
        $validate = Validator::make($request->all(), $rules);
        if ($validate->fails()) {
            return response()->json($validate->errors(), 400);
        }
        $data = Auth::guard('appuser')->user();
        $data->name = $request->name;
        $data->phone_no = $request->phone;
        $data->update();
        return response()->json(['success' => true, 'message' => 'Profile updated successfully']);
    }

    public function updateUserProfileImage(Request $request)
    {
        $data = Auth::guard('appuser')->user();
        $img = $request->image;
        $img = str_replace('data:image/png;base64,', '', $img);
        $img = str_replace(' ', '+', $img);
        $img_code = base64_decode($img);
        $Iname = uniqid();
        $file = public_path('upload/') . $Iname . ".png";
        $success = file_put_contents($file, $img_code);
        $image_name = $Iname . ".png";
        $data->image = $image_name;
        $data->update();
        return response()->json(['data' => $data]);
    }

    public function getSettings($view, $data)
    {
        $settings = AdminSetting::first();
        return view($view, array_merge(compact('settings'), $data));
    }
    public function getAboutUs()
    {
        return $this->getSettings('website.aboutus', []);
    }
    public function getPrivacyPolicy()
    {
        return $this->getSettings('website.privacypolicy', []);
    }
    public function getTermsCondition()
    {
        return $this->getSettings('website.tc', []);
    }

    public function getContactUs()
    {
        $contactus = AdminSetting::first(['address', 'email', 'phone', 'facebook_url', 'linkdin_url', 'instagram_url', 'twitter_url']);
        return view('website.contactus', compact('contactus'));
    }

    public function contactusMail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'message' => 'required'
        ]);
        $data = $request->all();
        try {
            $setting = AdminSetting::first();
            $subject = 'Contact Us';
            $message = $data['message'];
            $useremail = $data['email'];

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
            Mail::to($setting->queriemail)->send(new ContactUsMail($message, $subject, $setting->name, $useremail));
            return redirect('/contact_us')->with('success', 'Mail send successfully');
        } catch (Exception $e) {
            return response()->json(['success' => false, 'data' => $e]);
        }
    }
    public function getParkingBooking()
    {
        $userId = Auth::guard('appuser')->user()->id;

        $now = now(); // current datetime

        // Upcoming (current or future bookings)
        $dataCurrant = ParkingBooking::with(['space:id,title,address'])
            ->where('user_id', $userId)
            ->where('leaving_time', '>=', $now)
            ->orderBy('arriving_time', 'asc')
            ->get();

        // Past bookings (already left)
        $dataOld = ParkingBooking::with(['space:id,title,address'])
            ->where('user_id', $userId)
            ->where('leaving_time', '<', $now)
            ->orderBy('leaving_time', 'desc')
            ->get();

        $settings = AdminSetting::first('currency');

        return view('website.displaybookings', compact('dataCurrant', 'dataOld', 'settings'));
    }
    /*public function getParkingMapList()
    {
        $parkingspace = ParkingSpace::where('status', 1)->get();
        foreach ($parkingspace as $key => $value) {
            $value->rating = Review::where('space_id', $value->id)->get()->avg('star');
        }
        $adminsetting = AdminSetting::first(['currency_symbol', 'map_key']);
        return view('website.map-list', compact('parkingspace', 'adminsetting'));
    }*/
    public function getParkingMapList()
    {
        $parkingspace = ParkingSpace::where('status', 1)->get();

        foreach ($parkingspace as $key => $value) {
            $value->rating = Review::where('space_id', $value->id)->avg('star');

            // Get the lowest rate from rate_chart for this parking space
            $value->lowest_rate = RateChart::where('parking_space', $value->id)
                ->orderBy('rate', 'asc')
                ->value('rate'); // get only the lowest rate value
        }

        //dd($parkingspace);

        $adminsetting = AdminSetting::first(['currency_symbol', 'map_key']);

        return view('website.map-list', compact('parkingspace', 'adminsetting'));
    }

    public function searchQuery(Request $request)
    {
        $request->validate([
            'search' => 'required|regex:/^[A-Za-z\s]+$/'
        ]);
        $parkingspace = ParkingSpace::where([['title', 'LIKE', "%$request->search%"], ['status', 1]])->get();
        $adminsetting = AdminSetting::first(['currency_symbol', 'map_key']);
        return view('website.map-list', compact('parkingspace', 'adminsetting'));
    }

    public function getParkingSpaceDetails($id)
    {
        $parkingdetails = ParkingSpace::where('id', $id)->get();
        $rating = Review::where('space_id', $id)->avg('star');
        $parkingimage = ParkingImage::where('space_id', $id)->get();
        $count_parkingimage = count($parkingimage);
        $reviews = Review::with('User')->where('space_id', $id)->get();
        $settings = AdminSetting::first('currency_symbol');
        $total_count_review = count($reviews);
        $all_reviews  = (new AppHelper)->All_Reviews();

        $vehicles = UserVehicle::where('user_id', Auth::guard('appuser')->user()->id)->get();
        $vehicletype = VehicleType::all();

        // Get all zones for this parking space
        $zones = ParkingSpaceDetail::where('space_id', $id)
            ->pluck('name', 'id'); // [id => name] for dropdown

        foreach ($parkingdetails as $p) {
            if (count($p->facilities) > 0) {
                $facilities = Facilities::whereIn('id', $p->facilities)->get();
            } else {
                $facilities = NULL;
            }
        }
        return view('website.parkingdetails', compact('parkingdetails', 'parkingimage', 'reviews', 'total_count_review', 'count_parkingimage', 'facilities', 'rating', 'settings', 'vehicles', 'all_reviews', 'vehicletype', 'zones'));
    }


    public function getParkingSlots(Request $request)
    {

        $id = SpaceSlot::pluck('id');

        $parkingspacedata = Session::get('parkingspace');
        $start =  Carbon::parse($parkingspacedata['arriving_time'])->format('Y-m-d H:i:s');

        $end =  Carbon::parse($parkingspacedata['leaving_time'])->format('Y-m-d H:i:s');

        $ps = SpaceZone::with(['slots'])->whereIn('space_id', $id)->get();
        $bookedslot = [];
        $slot = [];
        foreach ($ps as  $value) {
            foreach ($value['slots'] as $slot) {
                $booking = ParkingBooking::where('slot_id', $slot['id'])->whereIn('status', [0, 1])->get();

                if (count($booking) > 0) {
                    foreach ($booking as &$b) {
                            $a_date = carbon::parse($b->arriving_time)->format('Y-m-d H:i:s');
                            $l_date = carbon::parse($b->leaving_time)->format('Y-m-d H:i:s');

                            $st = carbon::parse($start);

                            $et = Carbon::parse($end);

                            if ($st->between($a_date, $l_date)) {
                                $bookedslot[] = $slot->id;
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

        $spacezones = SpaceZone::where([['status', 1],['space_id',$parkingspacedata['space_id']]])->get();
        $spaceslots = SpaceSlot::all();
        foreach ($spaceslots as $key => $value) {
           foreach ($bookedslot as $key => $value1) {
            if ($value1 == $value->id) {
                $value['available'] = true;
            }else{
                $value['available'] = false;
            }
           }
        }
        foreach ($spaceslots as $key => $value) {
            $parkingSpace = ParkingSpace::find($value->space_id);
            if ($parkingSpace) {
                $value->price_par_hour = $parkingSpace->price_par_hour;
            } else {
                $value->price_par_hour = null;
            }
        }

        $bookslots = ParkingBooking::whereIn('slot_id', $id)->pluck('slot_id', 'arriving_time', 'leaving_time')->all();
        $adminsetting = AdminSetting::first(['timezone']);

        $now = Carbon::now($adminsetting->timezone)->format('Y-m-d H:i:s');
        $booking = ParkingBooking::whereIn('slot_id', $bookslots)
            ->whereIn('status', [0, 1])->where('arriving_time', '<=', $now)
            ->where('leaving_time', '>=', $now)
            ->get();



        return view('website.parkingslots', compact('spacezones', 'spaceslots', 'id', 'bookslots', 'booking', 'adminsetting', 'ps', 'slot'));
    }
    // public function getCheckout()
    // {
    //     $adminsetting = AdminSetting::first(['paypal_status', 'razorpay_status', 'stripe_status', 'flutterwave_status', 'stripe_public', 'razorpay_key', 'flutterwave_key', 'currency', 'paypal_sandbox']);
    //     $vehicles = UserVehicle::where('user_id', Auth::guard('appuser')->user()->id)->get();
    //     $parkingspace = session('parkingspace');
    //     $space = ParkingSpace::find($parkingspace['space_id']);
    //     $cod = $space->offline_payment;
    //     $arrivingtime = Carbon::parse($parkingspace['arriving_time']);
    //     $leavingtime = Carbon::parse($parkingspace['leaving_time']);
    //     $duration = $leavingtime->diff($arrivingtime);
    //     $dayDifference = $duration->d;
    //     $hourDifference = $duration->h;
    //     $minuteDifference = $duration->i;
    //     $secondDifference = $duration->s;

    //     $hourdifference = $leavingtime->diffInHours($arrivingtime);
    //     return view('website.checkout', compact('adminsetting', 'vehicles', 'hourdifference', 'dayDifference', 'hourDifference', 'minuteDifference', 'secondDifference','cod'));
    // }


    public function getCheckout()
    {
        $parkingspace = session('parkingspace');

        if (!$parkingspace) {
            return redirect('/')->with('error', 'Session expired. Please select your parking again.');
        }

        $adminsetting = AdminSetting::first([
            'paypal_status',
            'razorpay_status',
            'stripe_status',
            'flutterwave_status',
            'stripe_public',
            'razorpay_key',
            'flutterwave_key',
            'currency',
            'paypal_sandbox'
        ]);

        $vehicles = UserVehicle::where('user_id', Auth::guard('appuser')->user()->id)->get();
        $space = ParkingSpace::find($parkingspace['space_id']);

        if (!$space) {
            return redirect('/')->with('error', 'Selected parking space does not exist.');
        }

        $cod = $space->offline_payment;
        $arrivingtime = Carbon::parse($parkingspace['arriving_time']);
        $leavingtime = Carbon::parse($parkingspace['leaving_time']);
        $duration = $leavingtime->diff($arrivingtime);
        $dayDifference = $duration->d;
        $hourDifference = $duration->h;
        $minuteDifference = $duration->i;
        $secondDifference = $duration->s;
        $hourdifference = $leavingtime->diffInHours($arrivingtime);

        // Fetch the vehicle based on the ID in the session
        $vehicle = UserVehicle::find($parkingspace['vehicle_id']);

        return view('website.checkout', compact(
            'adminsetting',
            'vehicles',
            'hourdifference',
            'dayDifference',
            'hourDifference',
            'minuteDifference',
            'secondDifference',
            'cod',
            'vehicle'
        ));
    }


    public function getFaqs()
    {
        $faq = FAQ::all();
        return view('website.faq', compact('faq'));
    }

    public function userForgotPassword(Request $request)
    {
        $rules = [
            'email' => 'required|email',
        ];
        $validate = Validator::make($request->all(), $rules);
        if ($validate->fails()) {
            return response()->json($validate->errors(), 400);
        }
        $password = rand(100000, 999999);
        $setting = AdminSetting::first();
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
            return response()->json(['success' => false, 'message' => 'Password send to your email address', 'redirect_location' => url("/")]);
        }
        return response()->json(['success' => false, 'message' => 'There is no user account with this email address']);
    }

    public function deleteAccount(Request $request)
    {
        $rules = [
            'accountPassword' => 'bail|required',
        ];
        $validate = Validator::make($request->all(), $rules);
        if ($validate->fails()) {
            return response()->json($validate->errors(), 400);
        }
        $user = Auth::guard('appuser')->user();


        if (Hash::check($request->accountPassword, $user->password)) {
            $booking = ParkingBooking::where('user_id', $user->id)->where('payment_status', 0)->first();
            if (isset($booking)) {
                return response()->json(['success' => false, 'message' => 'Account Can\'t Delete', 'data' => $booking]);
            }

            $user->name = 'Deleted User';
            $user->email = 'deleteduser_' . uniqid();
            $user->phone_no = '0000000000';
            $user->verified = 0;
            $user->status = 0;
            $user->save();

            Auth::guard('appuser')->user()->tokens->each(function ($token, $key) {
                $token->delete();
            });

            return response()->json(['success' => true, 'message' => 'Account Delete Successfully!', 'redirect_location' => url("/user_profile")]);
        }

        return response()->json(['success' => false, 'message' => 'Password Not Match']);
    }

    public function parkingSpaceBooking(Request $request)
    {
        $request->validate([
            'owner_id' => 'required',
            'space_id' => 'required',
            'user_id' => 'required',
            'price_par_hour' => 'required',
            'arriving_time' => 'bail|required',
            'leaving_time' => 'bail|required|after:arriving_time',
            'vehicle_id' => 'required',
            'tax' => 'required',
            'base_price' => 'required',
        ]);
        $parkingspace = $request->all();
        Session::put('parkingspace', $parkingspace);

        //return redirect('/parking_slots');
        return redirect('/checkout');
    }

    public function parkingSlotBooking(Request $request)
    {
        $request->validate([
            'slot_id' => 'required'
        ]);
        $parkingslot = $request->all();

        session()->put('parkingslot', $parkingslot);

        return redirect('/checkout');
    }

    public function billing(Request $request)
    {
        $requestData = $request->all();
        
        $currency = AdminSetting::find(1)->currency;

        // Convert input arriving/leaving time from `d-m-Y h:i A` to `Y-m-d H:i:s`
        if (!empty($requestData['arriving_time'])) {
            $requestData['arriving_time'] = Carbon::createFromFormat('d-m-Y h:i A', $requestData['arriving_time'])->format('Y-m-d H:i:s');
        }

        if (!empty($requestData['leaving_time'])) {
            $requestData['leaving_time'] = Carbon::createFromFormat('d-m-Y h:i A', $requestData['leaving_time'])->format('Y-m-d H:i:s');
        }

        if (isset($requestData['payment_type']) && $requestData['payment_type'] == 'STRIPE') {
            $amount = $requestData['total_amount'] * 100;
            $stripe_sk = AdminSetting::first()->stripe_secret;
            $stripe = new StripeClient($stripe_sk);
            $charge = $stripe->charges->create([
                "amount" => $amount,
                "currency" => $currency,
                "source" => $requestData['payment_token'],
            ]);
            $requestData['payment_token'] = $charge->id;
        }

        // Create parking booking
        $requestData['slot_id'] = 1; 
        $parkingBooking = ParkingBooking::create([
            'order_no' => uniqid(),
            'owner_id' => $requestData['owner_id'],
            'space_id' => $requestData['space_id'],
            'user_id' => $requestData['user_id'],
            'arriving_time' => $requestData['arriving_time'],
            'leaving_time' => $requestData['leaving_time'],
            'vehicle_id' => $requestData['vehicle_id'],
            //'slot_id' => $requestData['slot_id'],
            'total_amount' => $requestData['total_amount'],
            'tax' => $requestData['tax'],
            'base_price' => $requestData['base_price'],
            'payment_token' => $requestData['payment_token']?? null,
            'payment_type' => $requestData['payment_type'] ?? null,
            'payment_status' => $requestData['payment_status'] ?? 0,
        ]);

        $parkingBooking->save();
        $request->session()->forget(['parkingspace', 'parkingslot']);
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Parking booking successfully', 'redirect_location' => url("/display_parking_booking")]);
        }else{
            return redirect('/display_parking_booking');
        }
    }


    public function getOrderDetails($id)
    {
        $orderdetails = ParkingBooking::findOrFail($id);
        $setting = AdminSetting::first('currency');

        $arrivingTime = Carbon::parse($orderdetails->arriving_time);
        $leavingTime = Carbon::parse($orderdetails->leaving_time);

        $duration = $leavingTime->diff($arrivingTime);
        $dayDifference = $duration->d;
        $hourDifference = $duration->h;
        $minuteDifference = $duration->i;
        $secondDifference = $duration->s;

        $review = Review::where('space_id', $orderdetails->space_id)->where('user_id', Auth::guard('appuser')->user()->id)->get();

        $ordernumber = $orderdetails->id;
        $ordernumber = (string) $ordernumber;
        $orderPageUrl = url('/order_details/' . $ordernumber);

        // Create QR code
        $qrcode = new QrCode($orderPageUrl);
        $qrcode->setEncoding(new Encoding('UTF-8'));
        $qrcode->setErrorCorrectionLevel(new ErrorCorrectionLevelLow());
        $qrcode->setSize(300);
        $qrcode->setMargin(10);
        $qrcode->setRoundBlockSizeMode(new RoundBlockSizeModeMargin());
        $qrcode->setForegroundColor(new Color(0, 0, 0));
        $qrcode->setBackgroundColor(new Color(255, 255, 255));
        
        // Save QR code image to file
        // $writer = new PngWriter();
        // $result = $writer->write($qrcode)->getString();

        $writer = new SvgWriter();
        $result = $writer->write($qrcode)->getString();

        return view('website.orderdetails', compact('orderdetails', 'setting', 'hourDifference', 'review', 'qrcode', 'result', 'minuteDifference', 'secondDifference', 'dayDifference'));
    }

    public function review(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'space_id' => 'required',
            'star' => 'required',
            'description' => 'required'
        ]);
        $review = new Review;

        $review->user_id = $request->user_id;
        $review->space_id = $request->space_id;
        $review->star = $request->star;
        $review->description = $request->description;

        $review->save();
        return redirect()->back()->with('success', 'Thanks');
    }

    public function editReview(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'space_id' => 'required',
            'star' => 'required',
            'description' => 'required'
        ]);

        $review = Review::where('user_id', $request->user_id)
            ->where('space_id', $request->space_id)
            ->first();

        $review->star = $request->star;
        $review->description = $request->description;
        $review->save();
        return redirect()->back()->with('success', 'Review updated successfully');
    }

    public function bookingCancel($id)
    {
        $data = ParkingBooking::find($id);
        $data->status = 3;
        $data->save();
        return redirect('/display_parking_booking')->with('fail', 'Booking is cancel');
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
            'success' => true,
            'base_price' => round($basePrice, 2),
            'tax' => round($tax, 2),
            'total_price' => round($total, 2)
        ]);
    }

    public function getAvailableSlots(Request $request)
    {
        $vehicle_id = $request->vehicle_id;
        $spaceId = $request->space_id;
        $arrivingTime = Carbon::parse($request->arriving_time)->format('Y-m-d H:i:s');
        $leavingTime = Carbon::parse($request->leaving_time)->format('Y-m-d H:i:s');

        $userVehicle = UserVehicle::find($vehicle_id);
        if (!$userVehicle) {
            return response()->json(['success' => false, 'message' => 'Vehicle not found']);
        }

        $vehicleTypeId = $userVehicle->vehicle_type_id;

        // Total slots available for this space and vehicle type
        $totalSlots = AdminSlots::where('vehicle_type_id', $vehicleTypeId)
            ->where('space_id', $spaceId)
            ->count();

        // Count of bookings that overlap with requested time
        $bookedCount = ParkingBooking::where('space_id', $spaceId)
            ->whereHas('Vehicle', function ($q) use ($vehicleTypeId) {
                $q->where('vehicle_type_id', $vehicleTypeId);
            })
            ->where(function ($query) use ($arrivingTime, $leavingTime) {
                $query->whereBetween('arriving_time', [$arrivingTime, $leavingTime])
                    ->orWhereBetween('leaving_time', [$arrivingTime, $leavingTime])
                    ->orWhere(function ($q2) use ($arrivingTime, $leavingTime) {
                        $q2->where('arriving_time', '<', $arrivingTime)
                            ->where('leaving_time', '>', $leavingTime);
                    });
            })
            ->count();
        $availableSlots = max($totalSlots - $bookedCount, 0);

        return response()->json([
            'success' => true,
            'available_slots' => $availableSlots,
        ]);
    }

    public function getPlans(Request $request)
    {
        $query = MembershipPlan::with(['space', 'vehicleType', 'planType'])
            ->whereHas('planType', function ($q) {
                $q->where('name', '!=', 'Free'); // or use slug: $q->where('slug', '!=', 'free');
            });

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

        return response()->json($plans);
    }


    public function showMembershipPlans()
    {
        $parkingSpaces = ParkingSpace::all();
        $vehicleTypes = VehicleType::all();

        return view('website.membership_plans', compact('parkingSpaces', 'vehicleTypes'));
    }

    public function planSummary(Request $request)
    {
        $plan = [
            'id' => $request->plan_id,
            'type' => $request->plan_type,
            'price' => $request->price,
            'duration' => $request->duration,
            'parking' => $request->parking,
            'vehicle' => $request->vehicle,
            'vehicle_type' => $request->vehicle_type,
            'parking_space' => $request->parking_space,
        ];
    
        return view('website.membership.summary', compact('plan'));
    }

    public function purchaseMembership(Request $request)
    {
        $gateway = $request->payment_gateway;
        $planId = $request->plan_id;
        $userId = $request->user_id;
        $duration = (int) $request->duration;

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
                'paid_amount' => $request->paid_amount
            ]);

            return redirect()->route('membership.success')->with('success', 'Your subscription has been successfully activated via Cash on Delivery.');
        }

        // For online payment methods, redirect to respective gateways
        switch ($gateway) {
            case 'razorpay':
                return redirect()->route('razorpay.checkout')->with([
                    'plan_id' => $planId,
                    'user_id' => $request->user_id,
                    'amount' => $request->paid_amount,
                    'duration' => $request->duration,
                ]);
            case 'stripe':
                return redirect()->route('stripe.checkout')->with([
                    'plan_id' => $planId,
                    'user_id' => $request->user_id,
                    'amount' => $request->paid_amount,
                    'duration' => $request->duration,
                ]);
            case 'paypal':
                return redirect()->route('paypal.checkout')->with([
                    'plan_id' => $planId,
                    'user_id' => $request->user_id,
                    'amount' => $request->paid_amount,
                    'duration' => $request->duration,
                ]);
            default:
                return back()->with('error', 'Invalid payment gateway selected.');
        }
    }

    public function getPurchasedMemberships()
    {
        $userId = Auth::guard('appuser')->user()->id;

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

        return view('website.displaymembership', compact('currentMemberships', 'expiredMemberships', 'settings'));
    }

    public function getZoneSlots($zoneId)
    {
        $zone = ParkingSpaceDetail::find($zoneId);

        if (!$zone) {
            return response()->json(['available_slots' => 0], 404);
        }

        return response()->json(['available_slots' => $zone->available_slots]);
    }

    /**
     * Display the feedback page
     */
    public function feedback()
    {
        // Check if Feedback model exists, if not use dummy data
        if (class_exists('App\Models\Feedback')) {
            // Get all active feedbacks with pagination
            $feedbacks = Feedback::where('status', 'active')
                                ->orderBy('created_at', 'desc')
                                ->paginate(6);
            
            // Calculate statistics
            $averageRating = Feedback::where('status', 'active')->avg('rating');
            $totalFeedbacks = Feedback::where('status', 'active')->count();
            $positiveFeedbacks = Feedback::where('status', 'active')
                                        ->where('rating', '>=', 4)
                                        ->count();
            $satisfactionRate = $totalFeedbacks > 0 ? round(($positiveFeedbacks / $totalFeedbacks) * 100) : 0;

            $stats = [
                'averageRating' => round($averageRating, 1) ?: 4.8,
                'totalFeedbacks' => $totalFeedbacks ?: '1,250+',
                'satisfactionRate' => $satisfactionRate ?: 98,
            ];
        } else {
            // Use dummy data if Feedback model doesn't exist
            $feedbacks = collect([]);
            $stats = [
                'averageRating' => 4.8,
                'totalFeedbacks' => '1,250+',
                'satisfactionRate' => 98,
            ];
        }

        return view('website.feedbacks', compact('feedbacks', 'stats'));
    }
    
    /**
     * Store a new feedback (optional - if you want form submission)
     */
    public function storeFeedback(Request $request)
    {
        // Simple validation
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'rating' => 'required|integer|between:1,5',
            'title' => 'required|string|max:255',
            'feedback' => 'required|string',
        ]);

        // Only save if Feedback model exists
        if (class_exists('App\Models\Feedback')) {
            Feedback::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'parking_location' => $request->parking_location,
                'rating' => $request->rating,
                'title' => $request->title,
                'feedback' => $request->feedback,
                'status' => 'active',
            ]);
        }

        return redirect()->route('feedback')
                        ->with('success', 'Thank you for your feedback!');
    }

}
