<?php

namespace App\Http\Controllers;

use App\AdminSetting;
use App\AppUsers;
use App\Facilities;
use App\Mail\TestMail;
use App\ParkingBooking;
use App\ParkingGuard;
use App\ParkingOwner;
use App\ParkingSpace;
use App\MembershipBuy;
use App\User;
use Carbon\Carbon;
use Exception;
use GPBMetadata\Google\Api\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use LicenseBoxExternalAPI;

use function Psy\debug;

class CashierDashboardController extends Controller
{
    public function dashboard()
    {
        $data['user'] = AppUsers::all()->count();
        $data['owner'] = ParkingOwner::all()->count();
        $data['guard'] = ParkingGuard::all()->count();
        $data['space'] = ParkingSpace::all()->count();
        $data['buy'] = MembershipBuy::all()->count();
        $data['verified_space'] = ParkingSpace::where('verified', '1')->get()->count();
        $data['booking'] = ParkingBooking::all()->count();
        $now = Carbon::now();
        $data['month_booking'] = ParkingBooking::whereMonth('created_at', $now->month)->count();
        $Pdata = ParkingOwner::limit(5)->get(['name', 'id']);
        $Pdata->sortBy('total_booking')->toArray();
        foreach ($Pdata as $value) {
            $value['total_space'] = ParkingSpace::where('owner_id', $value['id'])->get()->count();
            $value['total_guard'] = ParkingGuard::where('owner_id', $value['id'])->get()->count();
            $value['total_booking'] = ParkingBooking::where('owner_id', $value['id'])->get()->count();
        }
        $Udata = AppUsers::inRandomOrder()->limit(5)->get(['name', 'id']);

        foreach ($Udata as $value) {
            $value['total_booking'] = ParkingBooking::where('user_id', $value['id'])->get()->count();
            $value['booking'] = rand(0, 100);
        }

        $Vdata = ParkingSpace::where('verified', '1')->get()->each->setAppends(['avg_rating']);
        foreach ($Vdata as $value) {
            $tempData = ParkingBooking::where('space_id', $value['id'])->get();
            $value['total_booking'] = count($tempData);
            $value['total_earning'] = (string) $tempData->sum('total_amount');
        }
        $VsortData = collect($Vdata)->sortByDesc('total_earning')->take(5);
        $facilities_data = Facilities::limit(5)->get();
        return view('cashierdashboard.index', ['data' => $data, 'owner_data' => $Pdata, 'user_data' => $Udata, 'space_data' => $VsortData, 'facilities_data' => $facilities_data]);
    }
}
