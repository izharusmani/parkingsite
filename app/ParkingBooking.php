<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class ParkingBooking extends Model
{
    protected $fillable = [
        'order_no', 'owner_id', 'space_id', 'user_id', 'vehicle_id', 
        'payment_type', 'payment_status', 'status', 'arriving_time', 
        'leaving_time', 'total_amount', 'tax', 'base_price', 'discount', 
        'slot_id', 'payment_token', 'sync_status', 'local_id', 'server_id',
        'last_sync_at', 'is_offline', 'conflict_resolved',
        // Add missing sync fields
        'sync_attempts', 'last_sync_attempt'
    ];
    
    protected $table = 'parking_booking';

    // Sync status constants
    const SYNC_PENDING = 'pending';
    const SYNC_COMPLETED = 'completed';
    const SYNC_FAILED = 'failed';
    const SYNC_CONFLICT = 'conflict';

    // Booking status constants
    const STATUS_BOOKED = 'booked';
    const STATUS_ARRIVED = 'arrived';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    // Payment status constants
    const PAYMENT_PENDING = 'pending';
    const PAYMENT_COMPLETED = 'completed';
    const PAYMENT_FAILED = 'failed';
    const PAYMENT_REFUNDED = 'refunded';

    // Payment type constants
    const PAYMENT_CASH = 'cash';
    const PAYMENT_CARD = 'card';
    const PAYMENT_WALLET = 'wallet';
    const PAYMENT_UPI = 'upi';

    protected $casts = [
        'arriving_time' => 'datetime',
        'leaving_time' => 'datetime',
        'last_sync_at' => 'datetime',
        'last_sync_attempt' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'total_amount' => 'decimal:2',
        'base_price' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'is_offline' => 'boolean',
        'conflict_resolved' => 'boolean',
    ];

    // Add default values
    protected $attributes = [
        'sync_status' => self::SYNC_PENDING,
        'sync_attempts' => 0,
        'is_offline' => false,
        'conflict_resolved' => false,
        'payment_status' => self::PAYMENT_PENDING,
        'status' => self::STATUS_BOOKED,
    ];

    public function User()
    {
        return $this->belongsTo('App\User', 'user_id', 'id');
    }
    
    public function Owner()
    {
        return $this->belongsTo('App\User', 'owner_id', 'id');
    }
    
    public function Space()
    {
        return $this->belongsTo('App\ParkingSpace', 'space_id', 'id');
    }
    
    public function Vehicle()
    {
        return $this->belongsTo('App\UserVehicle', 'vehicle_id', 'id');
    }
    
    public function SpaceSlot()
    {
        return $this->belongsTo('App\SpaceSlot','slot_id','id');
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
     * Scope for conflict sync records
     */
    public function scopeConflictSync($query)
    {
        return $query->where('sync_status', self::SYNC_CONFLICT);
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
     * Scope for active bookings (booked or arrived)
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::STATUS_BOOKED, self::STATUS_ARRIVED]);
    }

    /**
     * Scope for completed bookings
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope for cancelled bookings
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    /**
     * Scope for paid bookings
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', self::PAYMENT_COMPLETED);
    }

    /**
     * Scope for unpaid bookings
     */
    public function scopeUnpaid($query)
    {
        return $query->where('payment_status', self::PAYMENT_PENDING);
    }

    /**
     * Get bookings by server ID
     */
    public function scopeByServerId($query, $serverId)
    {
        return $query->where('server_id', $serverId);
    }

    /**
     * Get bookings by order number
     */
    public function scopeByOrderNo($query, $orderNo)
    {
        return $query->where('order_no', $orderNo);
    }

    /**
     * Check if booking needs sync
     */
    public function needsSync($maxAttempts = 3)
    {
        return $this->sync_status === self::SYNC_PENDING || 
               ($this->sync_status === self::SYNC_FAILED && $this->sync_attempts < $maxAttempts);
    }

    /**
     * Mark booking as sync pending
     */
    public function markAsPending()
    {
        $this->update([
            'sync_status' => self::SYNC_PENDING,
            'sync_attempts' => 0,
            'last_sync_attempt' => null
        ]);
    }

    /**
     * Mark booking as sync completed
     */
    public function markAsSynced($serverId = null)
    {
        $this->update([
            'sync_status' => self::SYNC_COMPLETED,
            'server_id' => $serverId ?: $this->server_id,
            'is_offline' => false,
            'last_sync_at' => now(),
            'conflict_resolved' => false
        ]);
    }

    /**
     * Mark booking as sync failed
     */
    public function markAsFailed()
    {
        $this->update([
            'sync_status' => self::SYNC_FAILED,
            'sync_attempts' => $this->sync_attempts + 1,
            'last_sync_attempt' => now()
        ]);
    }

    /**
     * Mark booking as sync conflict
     */
    public function markAsConflict()
    {
        $this->update([
            'sync_status' => self::SYNC_CONFLICT,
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
     * Check if booking is offline
     */
    public function isOffline()
    {
        return $this->is_offline === true;
    }

    /**
     * Mark booking as offline
     */
    public function markAsOffline()
    {
        $this->update([
            'is_offline' => true,
            'sync_status' => self::SYNC_PENDING
        ]);
    }

    /**
     * Mark booking as online
     */
    public function markAsOnline()
    {
        $this->update([
            'is_offline' => false
        ]);
    }

    /**
     * Check if booking is active
     */
    public function isActive()
    {
        return in_array($this->status, [self::STATUS_BOOKED, self::STATUS_ARRIVED]);
    }

    /**
     * Check if booking is completed
     */
    public function isCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if booking is cancelled
     */
    public function isCancelled()
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Check if payment is completed
     */
    public function isPaid()
    {
        return $this->payment_status === self::PAYMENT_COMPLETED;
    }

    /**
     * Check if booking has conflict
     */
    public function hasConflict()
    {
        return $this->sync_status === self::SYNC_CONFLICT;
    }

    /**
     * Resolve conflict
     */
    public function resolveConflict()
    {
        $this->update([
            'sync_status' => self::SYNC_COMPLETED,
            'conflict_resolved' => true,
            'last_sync_at' => now()
        ]);
    }

    /**
     * Calculate parking duration in hours
     */
    public function getDurationHoursAttribute()
    {
        if (!$this->arriving_time || !$this->leaving_time) {
            return 0;
        }

        return $this->arriving_time->diffInHours($this->leaving_time);
    }

    /**
     * Calculate parking duration in minutes
     */
    public function getDurationMinutesAttribute()
    {
        if (!$this->arriving_time || !$this->leaving_time) {
            return 0;
        }

        return $this->arriving_time->diffInMinutes($this->leaving_time);
    }

    /**
     * Check if booking is currently active (within arriving and leaving time)
     */
    public function isCurrentlyActive()
    {
        $now = now();
        return $this->isActive() && 
               $this->arriving_time <= $now && 
               $this->leaving_time >= $now;
    }

    /**
     * Check if booking is upcoming
     */
    public function isUpcoming()
    {
        return $this->status === self::STATUS_BOOKED && $this->arriving_time > now();
    }

    /**
     * Check if booking is overdue (should have left but still marked as active)
     */
    public function isOverdue()
    {
        return $this->isActive() && $this->leaving_time < now();
    }

    /**
     * Generate offline order number
     */
    public static function generateOfflineOrderNo()
    {
        return 'OFFLINE-' . time() . '-' . rand(1000, 9999);
    }

    /**
     * Get bookings that need status update (arrived bookings that should be marked as completed)
     */
    public function scopeNeedStatusUpdate($query)
    {
        return $query->where('status', self::STATUS_ARRIVED)
                    ->where('leaving_time', '<', now());
    }
}