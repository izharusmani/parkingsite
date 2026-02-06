<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'parking_space_id',
        'vehicle_id',
        'in_time',
        'out_time',
        'vehicle_number',
        'actual_amount',
        'collected_amount',
        'transaction_date',
        'status',
        // Toll Plaza/Parking API fields
        'msg_id',
        'org_id',
        'txn_id',
        'type', // SYNC, FETCH, DEBIT, HEALTH, VERSION, PARKING_ENTRY, PARKING_EXIT
        'request_timestamp',
        'response_timestamp',
        'request_payload',
        'response_payload',
        'tag_id',
        'tid', // Added for vehicle tid field
        'approval_num',
        'fare_type',
        'payment_mode',
        'plaza_id',
        'lane_id',
        'resp_code',
        'result', // Added for API response result (SUCCESS/FAILURE)
        'bank_reference',
        'err_code', // Added for error code from API
        'sett_currency', // Added for settlement currency
        // Sync fields
        'sync_status',
        'server_id',
        'sync_attempts',
        'last_sync_attempt',
        'is_offline',
        'api_version' // Added for API version tracking
    ];

    protected $casts = [
        'in_time' => 'datetime',
        'out_time' => 'datetime',
        'transaction_date' => 'date',
        'request_timestamp' => 'datetime',
        'response_timestamp' => 'datetime',
        'request_payload' => 'array',
        'response_payload' => 'array',
        'actual_amount' => 'decimal:2',
        'collected_amount' => 'decimal:2',
        'is_offline' => 'boolean',
        'last_sync_attempt' => 'datetime',
    ];

    // Sync status constants
    const SYNC_PENDING = 'pending';
    const SYNC_COMPLETED = 'completed';
    const SYNC_FAILED = 'failed';

    // Transaction status constants (aligned with API)
    const STATUS_SUCCESS = 'SUCCESS';
    const STATUS_FAILED = 'FAILED';
    const STATUS_PENDING = 'PENDING';

    // Transaction type constants (aligned with API)
    const TYPE_SYNC = 'SYNC';
    const TYPE_FETCH = 'FETCH';
    const TYPE_DEBIT = 'DEBIT';
    const TYPE_HEALTH = 'HEALTH';
    const TYPE_VERSION = 'VERSION';
    const TYPE_PARKING_ENTRY = 'PARKING_ENTRY';
    const TYPE_PARKING_EXIT = 'PARKING_EXIT';

    // Response code constants
    const RESP_CODE_SUCCESS = '000';
    const RESP_CODE_FAILURE = '500';

    // Add default values
    protected $attributes = [
        'sync_status' => self::SYNC_PENDING,
        'sync_attempts' => 0,
        'is_offline' => false,
        'status' => self::STATUS_PENDING,
        'api_version' => '1.0',
    ];

    /**
     * Relationship with AppUsers (Who made the transaction)
     */
    public function user()
    {
        return $this->belongsTo(AppUsers::class, 'user_id');
    }

    /**
     * Relationship with ParkingSpace
     */
    public function parkingSpace()
    {
        return $this->belongsTo(ParkingSpace::class, 'parking_space_id', 'id');
    }

    /**
     * Relationship with VehicleType
     */
    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_id', 'id');
    }

    /**
     * Relationship with RateChart (Parking pricing model)
     */
    public function rateChart()
    {
        return $this->belongsTo(RateChart::class);
    }

    /**
     * Relationship with CashCollection (Tracking cash collected)
     */
    public function cashCollection()
    {
        return $this->hasOne(CashCollection::class);
    }

    /**
     * Scope for Parking API transactions
     */
    public function scopeParkingApi($query)
    {
        return $query->whereIn('type', [self::TYPE_SYNC, self::TYPE_FETCH, self::TYPE_DEBIT, self::TYPE_HEALTH, self::TYPE_VERSION]);
    }

    /**
     * Scope for Parking business transactions
     */
    public function scopeParkingBusiness($query)
    {
        return $query->whereIn('type', [self::TYPE_PARKING_ENTRY, self::TYPE_PARKING_EXIT]);
    }

    /**
     * Scope for Successful transactions
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', self::STATUS_SUCCESS);
    }

    /**
     * Scope for Failed transactions
     */
    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    /**
     * Scope for Pending transactions
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope by response code
     */
    public function scopeByRespCode($query, $respCode)
    {
        return $query->where('resp_code', $respCode);
    }

    /**
     * Scope for successful API responses (respCode = 000)
     */
    public function scopeApiSuccessful($query)
    {
        return $query->where('resp_code', self::RESP_CODE_SUCCESS)
                    ->where('result', self::STATUS_SUCCESS);
    }

    /**
     * Scope for failed API responses
     */
    public function scopeApiFailed($query)
    {
        return $query->where('resp_code', '!=', self::RESP_CODE_SUCCESS)
                    ->orWhere('result', self::STATUS_FAILED);
    }

    /**
     * Scope for pending sync records
     */
    public function scopePendingSync($query)
    {
        return $query->where('sync_status', self::SYNC_PENDING);
    }

    /**
     * Scope for failed sync records
     */
    public function scopeFailedSync($query)
    {
        return $query->where('sync_status', self::SYNC_FAILED);
    }

    /**
     * Scope for completed sync records
     */
    public function scopeCompletedSync($query)
    {
        return $query->where('sync_status', self::SYNC_COMPLETED);
    }

    /**
     * Scope for offline records
     */
    public function scopeOffline($query)
    {
        return $query->where('is_offline', true);
    }

    /**
     * Scope for online records
     */
    public function scopeOnline($query)
    {
        return $query->where('is_offline', false);
    }

    /**
     * Scope for records that need sync (pending or failed with less than max attempts)
     */
    public function scopeNeedsSync($query, $maxAttempts = 3)
    {
        return $query->where(function($q) use ($maxAttempts) {
            $q->where('sync_status', self::SYNC_PENDING)
              ->orWhere(function($q2) use ($maxAttempts) {
                  $q2->where('sync_status', self::SYNC_FAILED)
                     ->where('sync_attempts', '<', $maxAttempts);
              });
        });
    }

    /**
     * Get transactions by tag ID
     */
    public function scopeByTag($query, $tagId)
    {
        return $query->where('tag_id', $tagId);
    }

    /**
     * Get transactions by TID (vehicle tid)
     */
    public function scopeByTid($query, $tid)
    {
        return $query->where('tid', $tid);
    }

    /**
     * Get transactions by message ID
     */
    public function scopeByMsgId($query, $msgId)
    {
        return $query->where('msg_id', $msgId);
    }

    /**
     * Get transactions by plaza ID
     */
    public function scopeByPlaza($query, $plazaId)
    {
        return $query->where('plaza_id', $plazaId);
    }

    /**
     * Get transactions by server ID
     */
    public function scopeByServerId($query, $serverId)
    {
        return $query->where('server_id', $serverId);
    }

    /**
     * Get transactions within date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }

    /**
     * Check if transaction is successful
     */
    public function isSuccessful()
    {
        return $this->status === self::STATUS_SUCCESS;
    }

    /**
     * Check if API call was successful
     */
    public function isApiSuccessful()
    {
        return $this->resp_code === self::RESP_CODE_SUCCESS && 
               $this->result === self::STATUS_SUCCESS;
    }

    /**
     * Check if transaction is a parking business transaction
     */
    public function isParkingBusinessTransaction()
    {
        return in_array($this->type, [self::TYPE_PARKING_ENTRY, self::TYPE_PARKING_EXIT]);
    }

    /**
     * Check if transaction is a parking API transaction
     */
    public function isParkingApiTransaction()
    {
        return in_array($this->type, [self::TYPE_SYNC, self::TYPE_FETCH, self::TYPE_DEBIT, self::TYPE_HEALTH, self::TYPE_VERSION]);
    }

    /**
     * Check if transaction is a payment transaction
     */
    public function isPaymentTransaction()
    {
        return $this->type === self::TYPE_DEBIT;
    }

    /**
     * Check if transaction needs sync
     */
    public function needsSync($maxAttempts = 3)
    {
        return $this->sync_status === self::SYNC_PENDING || 
               ($this->sync_status === self::SYNC_FAILED && $this->sync_attempts < $maxAttempts);
    }

    /**
     * Mark transaction as success
     */
    public function markAsSuccess($responseData = [])
    {
        $this->update([
            'status' => self::STATUS_SUCCESS,
            'response_payload' => $responseData,
            'response_timestamp' => now(),
            'resp_code' => self::RESP_CODE_SUCCESS,
            'result' => self::STATUS_SUCCESS
        ]);
    }

    /**
     * Mark transaction as failed
     */
    public function markAsFailed($errorCode = null, $responseData = [])
    {
        $this->update([
            'status' => self::STATUS_FAILED,
            'response_payload' => $responseData,
            'response_timestamp' => now(),
            'resp_code' => self::RESP_CODE_FAILURE,
            'result' => self::STATUS_FAILED,
            'err_code' => $errorCode
        ]);
    }

    /**
     * Mark transaction as sync pending
     */
    public function markAsSyncPending()
    {
        $this->update([
            'sync_status' => self::SYNC_PENDING,
            'sync_attempts' => 0,
            'last_sync_attempt' => null
        ]);
    }

    /**
     * Mark transaction as sync completed
     */
    public function markAsSynced($serverId = null)
    {
        $this->update([
            'sync_status' => self::SYNC_COMPLETED,
            'server_id' => $serverId ?: $this->server_id,
            'is_offline' => false,
            'last_sync_attempt' => now()
        ]);
    }

    /**
     * Mark transaction as sync failed
     */
    public function markAsSyncFailed()
    {
        $this->update([
            'sync_status' => self::SYNC_FAILED,
            'sync_attempts' => $this->sync_attempts + 1,
            'last_sync_attempt' => now()
        ]);
    }

    /**
     * Reset sync attempts
     */
    public function resetSyncAttempts()
    {
        $this->update([
            'sync_attempts' => 0,
            'last_sync_attempt' => null
        ]);
    }

    /**
     * Check if transaction is offline
     */
    public function isOffline()
    {
        return $this->is_offline === true;
    }

    /**
     * Mark transaction as offline
     */
    public function markAsOffline()
    {
        $this->update([
            'is_offline' => true,
            'sync_status' => self::SYNC_PENDING
        ]);
    }

    /**
     * Mark transaction as online
     */
    public function markAsOnline()
    {
        $this->update([
            'is_offline' => false
        ]);
    }

    /**
     * Get error message from response
     */
    public function getErrorMessage()
    {
        if ($this->response_payload && isset($this->response_payload['data']['resp']['ref']['errCode'])) {
            return $this->response_payload['data']['resp']['ref']['errCode'];
        }
        
        return $this->err_code ?: 'UNKNOWN_ERROR';
    }

    /**
     * Get settlement currency
     */
    public function getSettlementCurrency()
    {
        if ($this->response_payload && isset($this->response_payload['data']['resp']['ref']['settCurrency'])) {
            return $this->response_payload['data']['resp']['ref']['settCurrency'];
        }
        
        return $this->sett_currency ?: 'INR';
    }

    /**
     * Get approval number
     */
    public function getApprovalNumber()
    {
        if ($this->response_payload && isset($this->response_payload['data']['resp']['approvalNum'])) {
            return $this->response_payload['data']['resp']['approvalNum'];
        }
        
        return $this->approval_num;
    }

    /**
     * Calculate duration in minutes
     */
    public function getDurationInMinutes()
    {
        if ($this->in_time && $this->out_time) {
            return $this->in_time->diffInMinutes($this->out_time);
        }
        
        return null;
    }
}