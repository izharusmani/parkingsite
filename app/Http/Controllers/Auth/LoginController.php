<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use LicenseBoxExternalAPI;
use App\AdminSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */


    //protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function credentials(Request $request)
    {
        //dd($request->all());
        $data = AdminSetting::find(1);
        $api = new LicenseBoxExternalAPI();
        $res = $api->verify_license();
        if ($res['status'] != true)
        {
            $data->license_status = 0;
            $data->save();
        }
        else
        {
            $data->license_status = 1;
            $data->save();
        }
        return ['email'=>$request->{$this->username()},'password'=>$request->password];    
    }

    public function login(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        
        $user = \App\User::where('email', $request->email)->first();
        if ($user) {
            if (Hash::check($request->password, $user->password)) {
                Log::info('Password matched manually for: ' . $user->password);
            } else {
                Log::warning('Manual password check failed for: ' . $user->password);
            }
        }

        $credentials = $this->credentials($request); // you can skip this if not needed
        //dd($credentials);
        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            Log::info("Login success for: " . $credentials['email']);
            return $this->sendLoginResponse($request);
        }

        Log::warning("Login failed for: " . $credentials['email']);
        return $this->sendFailedLoginResponse($request);
    }

    protected function authenticated(Request $request, $user)
    {
        if ($user->hasRole('Super Admin')) {
            return redirect('/home'); // Redirect Super Admin
        } elseif ($user->hasRole('Cashier')) {
            return redirect('/home'); // Redirect Cashier
        }  elseif ($user->hasRole('Area Manager')) {
            return redirect('/home'); // Redirect Cashier
        }

        return redirect('/home'); // Redirect others to a default page
    }
}
