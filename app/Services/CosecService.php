<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CosecService
{
    protected $baseUrl;
    protected $timeout;
    protected $retryAttempts;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('COSEC_BASE_URL', 'http://192.168.2.17'), '/');
        $this->timeout = (int) env('COSEC_TIMEOUT', 10); // Increased timeout
        $this->retryAttempts = (int) env('COSEC_RETRY_ATTEMPTS', 2);
        $this->username = env('COSEC_USERNAME', 'admin');
        $this->password = env('COSEC_PASSWORD', 'admin');
    }

    /**
     * Generic call to COSEC API with retry mechanism
     */
    public function call($action, $retryCount = 0)
    {
        $url = "{$this->baseUrl}/device.cgi/command?action={$action}";

        try {
            Log::info("COSEC API Attempt: {$url}", ['attempt' => $retryCount + 1]);

            $response = Http::timeout($this->timeout)
                ->retry(3, 100) // 3 retries with 100ms delay
                ->withBasicAuth($this->username, $this->password)
                ->withHeaders([
                    'User-Agent' => 'Laravel App/1.0',
                    'Accept' => 'application/json',
                ])
                ->get($url);

            Log::info("COSEC API Response: {$url}", [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ];
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'body' => $response->body(),
            ];

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error("COSEC Connection Error: {$url}", [
                'error' => $e->getMessage(),
                'attempt' => $retryCount + 1
            ]);

            // Retry logic
            if ($retryCount < $this->retryAttempts) {
                Log::info("Retrying COSEC API call...", ['next_attempt' => $retryCount + 1]);
                return $this->call($action, $retryCount + 1);
            }

            return [
                'success' => false,
                'error' => 'Connection timeout: Device unreachable',
                'details' => $e->getMessage(),
            ];

        } catch (\Exception $e) {
            Log::error("COSEC API Error: {$url}", ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Test device connectivity
     */
    public function testConnection()
    {
        return $this->call('normalizedoor');
    }

    public function lockDoor()
    {
        return $this->call('lockdoor');
    }

    public function unlockDoor()
    {
        return $this->call('unlockdoor');
    }

    public function normalizeDoor()
    {
        return $this->call('normalizedoor');
    }
}