<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateOccupancyFromAPI extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'occupancy:update-zones';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch and update occupancy data per parking space zone every minute';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $spaces = DB::table('parking_space')->whereNotNull('site_code')->get();

        foreach ($spaces as $space) {
            $base_url = config('services.parkomate.base_url');
            $api_key = config('services.parkomate.api_key');
            $url = $base_url."?property=".$space->site_code."&key=".$api_key."&granularity=sensor";
            //$response = Http::get($url);
            $response = Http::withOptions(['verify' => false])->get($url);

            if ($response->successful()) {
                $zones = $response->json('floors');

                foreach ($zones as $zone) {
                    DB::table('space_zone')
                        ->updateOrInsert(
                            [
                                'space_id' => $space->id,
                                'name' => $zone['floor_name'], // match your API field name
                            ],
                            [
                                'max_slots' => $zone['total'] ?? 0,
                                'occupied_slots' => $zone['occupied'] ?? 0,
                                'available_slots' => $zone['available'] ?? 0,
                                'updated_at' => now()
                            ]
                        );
                }

                $this->info("Updated zones for: " . $space->title);
            } else {
                Log::error("Failed to fetch occupancy for site: {$space->site_code}");
            }
        }
    }
}
