<?php

namespace App\Listeners;

//use App\Events\Logout;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Logout;
use App\Models\Attendance;
use Carbon\Carbon;

class UpdateLogoutTime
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
     * @param  \App\Events\Logout  $event
     * @return void
     */
    public function handle(Logout $event)
    {
        $user = $event->user;
        Attendance::where('user_id', $user->id)
            ->where('date', Carbon::today())
            ->update(['logout_time' => Carbon::now()->toTimeString()]);
    }
}
