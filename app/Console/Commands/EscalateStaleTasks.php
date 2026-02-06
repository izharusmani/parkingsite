<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MaintenanceTask;
use App\Models\User;
use Carbon\Carbon;

class EscalateStaleTasks extends Command
{
    protected $signature = 'tasks:escalate-stale';
    protected $description = 'Auto-escalate tasks not updated within 1 day';

    public function handle()
    {
        $staleTasks = MaintenanceTask::where('status', 'pending')
            ->where('is_escalated', 0)
            ->where('created_at', '<=', Carbon::now()->subDay())
            ->get();

        foreach ($staleTasks as $task) {
            // Get the parking space and its owner (Site Manager)
            $parkingSpace = \App\ParkingSpace::find($task->parking_space_id);

            //$this->info(print_r($task));
            if ($parkingSpace && $parkingSpace->owner_id) {
                $task->update([
                    'is_escalated' => 1,
                    'escalated_to' => $parkingSpace->owner_id,
                    'escalated_at' => now(),
                ]);

                // Optional: Notify the site manager
                // $siteManager = User::find($parkingSpace->owner_id);
                // if ($siteManager) {
                //     $siteManager->notify(new TaskEscalatedNotification($task));
                // }
            }
        }

        $this->info($staleTasks->count() . ' tasks escalated.');
    }
}
