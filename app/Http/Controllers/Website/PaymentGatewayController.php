<?php

namespace App\Http\Controllers\Website;

use App\AdminSetting;
use App\AppUsers;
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

class PaymentGatewayController extends Controller
{
    public function razorpayCheckout(Request $request)
    {
        $planId = $request->input('plan_id');

        // Load the plan, user, etc.
        // Show Razorpay payment page or initiate Razorpay API logic

        return view('website.razorpay.checkout', compact('planId'));
    }

    public function stripeCheckout(Request $request)
    {
        $planId = $request->input('plan_id');

        // Load the plan, user, etc.
        // Show Razorpay payment page or initiate Razorpay API logic

        return view('website.stripe.checkout', compact('planId'));
    }

    public function paypalCheckout(Request $request)
    {
        $planId = $request->input('plan_id');

        // Load the plan, user, etc.
        // Show Razorpay payment page or initiate Razorpay API logic

        return view('website.paypal.checkout', compact('planId'));
    }

}