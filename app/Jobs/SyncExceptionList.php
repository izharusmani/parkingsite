<?php
// app/Jobs/SyncExceptionList.php
namespace App\Jobs;

use App\Services\TollPlazaService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SyncExceptionList implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public function handle(TollPlazaService $tollPlazaService): void
    {
        try {
            $exceptions = [
                [
                    'excCode' => '01',
                    'lastFetchTime' => Cache::get('last_exception_sync', now()->subDays(1)->format('Y-m-d\TH:i:s'))
                ]
            ];

            $result = $tollPlazaService->queryExceptionList($exceptions);

            if ($result['success']) {
                $this->updateExceptionCache($result['data']['exceptions'] ?? []);
                Cache::put('last_exception_sync', now()->format('Y-m-d\TH:i:s'));
                Log::info("Exception list synced successfully");
            }
        } catch (\Exception $e) {
            Log::error("Exception list sync failed", ['error' => $e->getMessage()]);
        }
    }

    private function updateExceptionCache(array $exceptions): void
    {
        foreach ($exceptions as $exception) {
            foreach ($exception['tags'] ?? [] as $tag) {
                if ($tag['op'] === 'ADD') {
                    Cache::put("exception_tag_{$tag['tagId']}", true, now()->addHours(24));
                } elseif ($tag['op'] === 'REMOVE') {
                    Cache::forget("exception_tag_{$tag['tagId']}");
                }
            }
        }
    }
}