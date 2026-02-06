<?php
// config/tollplaza.php
return [
    'base_url' => env('PARKING_BASE_URL', 'http://parking.creditpe.tech/api/v1'),
    'org_id' => env('PARKING_ORG_ID', 'CBCS'),
    'org_key' => env('PARKING_ORG_KEY', 'OEKXq4PixKr9s+BkOWsT5pow'),
    
    // Timeout in seconds
    'timeout' => env('PARKING_TIMEOUT', 30),
    
    // Retry configuration
    'retry_attempts' => env('PARKING_RETRY_ATTEMPTS', 3),
    'retry_delay' => env('PARKING_RETRY_DELAY', 100),
];