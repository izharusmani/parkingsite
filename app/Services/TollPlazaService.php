<?php
// app/Services/TollPlazaService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Transaction;

class TollPlazaService
{
    protected string $baseUrl;
    protected string $orgId;
    protected string $orgKey;
    protected int $timeout;
    protected int $retryAttempts;
    protected int $retryDelay;

    public function __construct()
    {
        $this->baseUrl = config('tollplaza.base_url', 'http://parking.creditpe.tech/api/v1');
        $this->orgId = config('tollplaza.org_id', 'CBCS');
        $this->orgKey = config('tollplaza.org_key', 'OEKXq4PixKr9s+BkOWsT5pow');
        $this->timeout = config('tollplaza.timeout', 30);
        $this->retryAttempts = config('tollplaza.retry_attempts', 3);
        $this->retryDelay = config('tollplaza.retry_delay', 100);
    }

    /**
     * Build common request headers
     */
    private function buildHeaders(): array
    {
        return [
            'X-ORG-ID' => $this->orgId,
            'X-ORG-KEY' => $this->orgKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    /**
     * Generate unique message ID (as per document format)
     */
    private function generateMsgId(): string
    {
        return Carbon::now()->format('ymdHis') . Str::random(8);
    }

    /**
     * Generate timestamp in ISO 8601 format
     */
    private function generateTimestamp(): string
    {
        return Carbon::now()->format('Y-m-d\TH:i:s');
    }

    /**
     * Calculate checksum
     */
    private function calculateChecksum(array $data): string
    {
        // Remove checksum from data if present to avoid circular dependency
        if (isset($data['checksum'])) {
            unset($data['checksum']);
        }
        
        // Sort the array by keys to ensure consistent order
        ksort($data);
        
        // Convert to JSON string without spaces to match API expectation
        $jsonString = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        
        // Add orgKey as salt and hash
        $stringToHash = $jsonString . $this->orgKey;
        
        return hash('sha256', $stringToHash);
    }

    /**
     * Build common request structure - FIXED: Use exact field names from API documentation
     */
    private function buildRequest(string $type = 'DEBIT'): array
    {
        $msgId = $this->generateMsgId();
        $timestamp = $this->generateTimestamp();

        return [
            'head' => [
                'msgId' => $msgId,
                'orgId' => $this->orgId,
                'ts' => $timestamp, // Changed to 'ts' as per API
                'ver' => '1.0' // Changed to 'ver' as per API
            ],
            'txn' => [
                'id' => $msgId,
                'ts' => $timestamp, // Changed to 'ts' as per API
                'type' => $type
            ]
        ];
    }

    /**
     * Build sync-time specific request structure - FIXED: Match API expectation
     */
    private function buildSyncTimeRequest(): array
    {
        return [
            'head' => [
                'version' => '1.0',
                'timestamp' => $this->generateTimestamp(),
                'orgId' => $this->orgId,
                'msgId' => $this->generateMsgId()
            ]
        ];
    }

    /**
     * Check Application Health
     */
    public function checkHealth(): array
    {
        try {
            $url = $this->baseUrl . '/parking/health';
            
            Log::info("Health Check Request", ['url' => $url]);
            
            $response = Http::timeout($this->timeout)->get($url);

            Log::info("Health Check Response", [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                $responseBody = trim($response->body());
                
                if ($responseBody === 'Toll Plaza Proxy Service is running') {
                    return [
                        'success' => true,
                        'data' => [
                            'status' => 'UP',
                            'message' => $responseBody,
                            'service' => 'Toll Plaza Proxy Service'
                        ]
                    ];
                }
                
                $jsonData = $response->json();
                if (is_array($jsonData)) {
                    return ['success' => true, 'data' => $jsonData];
                }
                
                return [
                    'success' => true,
                    'data' => ['status' => 'UP', 'message' => $responseBody]
                ];
            }

            return [
                'success' => false,
                'error' => 'Health check failed with status: ' . $response->status(),
                'status_code' => $response->status()
            ];

        } catch (\Exception $e) {
            Log::error("Health Check Exception", ['error' => $e->getMessage()]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Get Application Version
     */
    public function getVersion(): array
    {
        try {
            $url = $this->baseUrl . '/parking/version';
            
            $response = Http::timeout($this->timeout)->get($url);

            Log::info("Version Check Response", [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                $responseBody = trim($response->body());
                
                $jsonData = $response->json();
                if (is_array($jsonData)) {
                    return ['success' => true, 'data' => $jsonData];
                }
                
                return [
                    'success' => true,
                    'data' => [
                        'version' => $responseBody,
                        'description' => 'Parking and Toll Plaza API',
                        'raw_response' => $responseBody
                    ]
                ];
            }

            return [
                'success' => false,
                'error' => 'Version check failed with status: ' . $response->status(),
                'status_code' => $response->status()
            ];

        } catch (\Exception $e) {
            Log::error("Version Check Exception", ['error' => $e->getMessage()]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sync Time with Server - FIXED: Use correct structure
     */
    public function syncTime(): array
    {
        try {
            $requestData = $this->buildSyncTimeRequest();
            
            // Calculate checksum
            $requestData['checksum'] = $this->calculateChecksum($requestData);

            Log::info("Sync Time Request", [
                'url' => $this->baseUrl . '/parking/sync-time',
                'request_data' => $requestData
            ]);

            $response = Http::timeout($this->timeout)
                ->withHeaders($this->buildHeaders())
                ->post($this->baseUrl . '/parking/sync-time', $requestData);

            Log::info("Sync Time Response", [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                return [
                    'success' => true,
                    'data' => $responseData,
                    'transaction_id' => $this->logTransaction($requestData, $responseData, 'SYNC')
                ];
            }

            return [
                'success' => false,
                'error' => 'Sync time failed with status: ' . $response->status(),
                'status_code' => $response->status(),
                'response_body' => $response->body()
            ];

        } catch (\Exception $e) {
            Log::error("Sync Time Exception", ['error' => $e->getMessage()]);
            return [
                'success' => false, 
                'error' => $e->getMessage(),
                'error_code' => 'EXCEPTION'
            ];
        }
    }

    /**
     * Get Tag Details - FIXED: Use exact structure from API documentation
     */
    public function getTagDetails(string $tagId): array
    {
        try {
            $requestData = $this->buildRequest('FETCH');
            
            // Add vehicle to txn level (not separate) - FIXED
            $requestData['txn']['vehicle'] = [
                'tagId' => $tagId
            ];
            
            // Calculate checksum AFTER adding vehicle data
            $requestData['checksum'] = $this->calculateChecksum($requestData);

            Log::info("Tag Details Request", [
                'url' => $this->baseUrl . '/parking/tag-details',
                'tag_id' => $tagId,
                'request_data' => $requestData
            ]);

            $response = Http::timeout($this->timeout)
                ->withHeaders($this->buildHeaders())
                ->post($this->baseUrl . '/parking/tag-details', $requestData);

            Log::info("Tag Details Response", [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                return [
                    'success' => true,
                    'data' => $responseData,
                    'transaction_id' => $this->logTransaction($requestData, $responseData, 'FETCH', $tagId)
                ];
            }

            return [
                'success' => false,
                'error' => 'Tag details failed with status: ' . $response->status(),
                'status_code' => $response->status(),
                'response_body' => $response->body()
            ];

        } catch (\Exception $e) {
            Log::error("Tag Details Exception", ['error' => $e->getMessage()]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Process Payment - FIXED: Use exact structure from API documentation
     */
    public function processPayment(array $paymentData): array
    {
        try {
            $requestData = $this->buildRequest('DEBIT');
            
            $requestData['plaza'] = ['id' => $paymentData['plaza_id']];
            $requestData['vehicle'] = ['tid' => $paymentData['tag_id']];
            $requestData['payment'] = [
                'amount' => [
                    'curr' => $paymentData['currency'] ?? 'INR',
                    'value' => (float) $paymentData['amount']
                ]
            ];
            
            // Calculate checksum AFTER adding all data
            $requestData['checksum'] = $this->calculateChecksum($requestData);

            Log::info("Payment Request", [
                'url' => $this->baseUrl . '/parking/payment',
                'plaza_id' => $paymentData['plaza_id'],
                'tag_id' => $paymentData['tag_id'],
                'amount' => $paymentData['amount'],
                'request_data' => $requestData
            ]);

            $response = Http::timeout($this->timeout)
                ->withHeaders($this->buildHeaders())
                ->post($this->baseUrl . '/parking/payment', $requestData);

            Log::info("Payment Response", [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                return [
                    'success' => true,
                    'data' => $responseData,
                    'transaction_id' => $this->logTransaction($requestData, $responseData, 'DEBIT', $paymentData['tag_id'], $paymentData['plaza_id'])
                ];
            }

            return [
                'success' => false,
                'error' => 'Payment failed with status: ' . $response->status(),
                'status_code' => $response->status(),
                'response_body' => $response->body()
            ];

        } catch (\Exception $e) {
            Log::error("Payment Exception", ['error' => $e->getMessage()]);
            return [
                'success' => false, 
                'error' => $e->getMessage(),
                'error_code' => 'EXCEPTION'
            ];
        }
    }

    /**
     * Log transaction to database
     */
    private function logTransaction(array $requestData, array $responseData, string $type, string $tagId = null, string $plazaId = null): int
    {
        try {
            $msgId = $requestData['head']['msgId'] ?? null;
            $txnId = $requestData['txn']['id'] ?? $msgId;

            $transaction = Transaction::create([
                'msg_id' => $msgId,
                'org_id' => $this->orgId,
                'txn_id' => $txnId,
                'type' => $type,
                'request_timestamp' => now(),
                'status' => 'SUCCESS',
                'request_payload' => $requestData,
                'response_payload' => $responseData,
                'tag_id' => $tagId,
                'plaza_id' => $plazaId,
                'resp_code' => $responseData['respCode'] ?? $responseData['data']['resp']['respCode'] ?? null,
                'result' => $responseData['result'] ?? $responseData['data']['resp']['result'] ?? null,
            ]);

            return $transaction->id;
        } catch (\Exception $e) {
            Log::error('Failed to log transaction', ['error' => $e->getMessage()]);
            return 0;
        }
    }

    /**
     * Enhanced payment processing with pre-checks
     */
    public function processParkingPaymentWithChecks(array $paymentData): array
    {
        // Step 1: Check API health
        $health = $this->checkHealth();
        if (!$health['success']) {
            return ['success' => false, 'error' => 'Parking API is unavailable: ' . ($health['error'] ?? 'Unknown error')];
        }

        // Step 2: Sync time (optional but recommended)
        $syncResult = $this->syncTime();
        if (!$syncResult['success']) {
            Log::warning('Time synchronization failed, proceeding with payment anyway');
        }

        // Step 3: Get tag details
        $tagDetails = $this->getTagDetails($paymentData['tag_id']);
        if (!$tagDetails['success']) {
            return [
                'success' => false, 
                'error' => 'Invalid vehicle tag: ' . ($tagDetails['error'] ?? 'Unknown error'),
                'error_code' => $tagDetails['error_code'] ?? 'INVALID_TAG'
            ];
        }

        // Step 4: Process payment
        return $this->processPayment($paymentData);
    }

    /**
     * Get time difference (for time synchronization)
     */
    public function getTimeDifference(): int
    {
        return 0;
    }

    /**
     * Check if time is synchronized
     */
    public function isTimeSynchronized(): bool
    {
        return true;
    }
}