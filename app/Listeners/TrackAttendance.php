<?php

namespace App\Listeners;

//use App\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Login;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class TrackAttendance
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\Login  $event
     * @return void
     */
    public function handle(Login $event)
    {
        //Log::info('Login event triggered for user: ' . $event->user->id);

        $user = $event->user;
        $today = Carbon::today();

        // Prevent duplicate login entries for the same day
        Attendance::firstOrCreate([
            'user_id' => $user->id,
            'date' => $today,
        ], [
            'login_time' => Carbon::now()->toTimeString(),
            'ip_address' => request()->ip(),
        ]);
    }
}
