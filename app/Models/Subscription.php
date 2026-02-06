<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;
use App\User;

class Subscription extends Model
{
    use HasFactory;

    protected $table = 'subscriptions';

    protected $fillable = [
        'user_id',
        'membership_plan_id',
        'start_date',
        'end_date',
        'status', // subscription status
        'payment_status',
        'payment_method',
        'transaction_id',
        'paid_amount',
        'notes',
        'auto_renew',
        'sync_status', 'local_id', 'server_id',
        'last_sync_at', 'is_offline', 'conflict_resolved',
        // Add missing sync fields
        'sync_attempts', 'last_sync_attempt'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'paid_amount' => 'decimal:2',
        'auto_renew' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Sync status constants
    const SYNC_PENDING = 'pending';
    const SYNC_COMPLETED = 'completed';
    const SYNC_FAILED = 'failed';

    // Status constants
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';
    const STATUS_EXPIRED = 'expired';
    const STATUS_CANCELLED = 'cancelled';

    // Payment status constants
    const PAYMENT_PENDING = 'pending';
    const PAYMENT_COMPLETED = 'completed';
    const PAYMENT_FAILED = 'failed';
    const PAYMENT_REFUNDED = 'refunded';

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function membershipPlan()
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    // Access related info through membership plan relationships
    public function parkingSpace()
    {
        return $this->membershipPlan->space ?? null;
    }

    public function vehicleType()
    {
        return $this->membershipPlan->vehicleType ?? null;
    }

    public function planType()
    {
        return $this->membershipPlan->planType ?? null;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                    ->whereDate('end_date', '>=', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired')
                    ->orWhereDate('end_date', '<', now());
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 1);
    }

    public function scopePendingPayment($query)
    {
        return $query->where('payment_status', 0);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByPlan($query, $planId)
    {
        return $query->where('membership_plan_id', $planId);
    }

    // Accessors
    protected function remainingDays(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->end_date ? Carbon::parse($this->end_date)->diffInDays(now(), false) : null
        );
    }

    protected function isActive(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status === 'active' && 
                         $this->end_date && 
                         Carbon::parse($this->end_date)->isFuture()
        );
    }

    protected function isExpired(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->end_date && 
                         Carbon::parse($this->end_date)->isPast()
        );
    }

    protected function totalValue(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->membershipPlan->price ?? 0
        );
    }

    // Methods
    public function markAsPaid($transactionId = null)
    {
        $this->update([
            'payment_status' => 1,
            'transaction_id' => $transactionId ?? $this->transaction_id,
            'status' => 'active'
        ]);
        
        return $this;
    }

    public function markAsFailed()
    {
        $this->update([
            'payment_status' => 2,
            'status' => 'expired'
        ]);
        
        return $this;
    }

    public function cancel()
    {
        $this->update([
            'status' => 'cancelled',
            'auto_renew' => false
        ]);
        
        return $this;
    }

    public function renew()
    {
        if ($this->membershipPlan && $this->end_date) {
            $newEndDate = Carbon::parse($this->end_date)
                ->addDays($this->membershipPlan->duration_days);

            $this->update([
                'end_date' => $newEndDate,
                'payment_status' => 0, // Reset payment status for renewal
                'status' => 'active',
                'auto_renew' => 1 // Keep auto_renew as is
            ]);
        }
        
        return $this;
    }

    public function extend($days)
    {
        $newEndDate = Carbon::parse($this->end_date)->addDays($days);
        $this->update(['end_date' => $newEndDate]);
        
        return $this;
    }

    public function calculateRefundAmount()
    {
        if (!$this->end_date || !$this->paid_amount) {
            return 0;
        }

        $totalDays = Carbon::parse($this->start_date)->diffInDays($this->end_date);
        $usedDays = Carbon::parse($this->start_date)->diffInDays(now());
        $dailyRate = $this->paid_amount / $totalDays;
        
        return max(0, ($totalDays - $usedDays) * $dailyRate);
    }

    // Status check methods
    public function isActiveSubscription()
    {
        return $this->status === 'active' && 
               $this->end_date && 
               Carbon::parse($this->end_date)->isFuture();
    }

    public function isPaid()
    {
        return $this->payment_status === 1;
    }

    public function needsRenewal()
    {
        return $this->isActiveSubscription() && 
               $this->end_date && 
               Carbon::parse($this->end_date)->diffInDays(now()) <= 7; // 7 days before expiry
    }

    // Static methods
    public static function createSubscription($userId, $planId, $paymentData = [])
    {
        $plan = MembershipPlan::findOrFail($planId);
        
        $startDate = $paymentData['start_date'] ?? now();
        $endDate = Carbon::parse($startDate)->addDays($plan->duration_days);

        return self::create([
            'user_id' => $userId,
            'membership_plan_id' => $planId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'paid_amount' => $paymentData['paid_amount'] ?? $plan->price,
            'payment_method' => $paymentData['payment_method'] ?? 'card',
            'payment_status' => 0,
            'status' => 'active',
            'transaction_id' => $paymentData['transaction_id'] ?? null,
            'auto_renew' => $paymentData['auto_renew'] ?? false,
            'notes' => $paymentData['notes'] ?? null
        ]);
    }

    public static function getActiveUserSubscription($userId, $planId = null)
    {
        $query = self::with(['membershipPlan', 'user'])
            ->where('user_id', $userId)
            ->where('status', 'active') // ✅ check active = 1
            ->where('payment_status', 1); // ✅ assuming paid = 1

        if ($planId) {
            $query->where('membership_plan_id', $planId);
        }

        return $query->first();
    }

    public static function getRevenueStats($startDate = null, $endDate = null)
    {
        $query = self::paid();

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        } 

        return [
            'total_revenue' => $query->sum('paid_amount'),
            'total_subscriptions' => $query->count(),
            'average_value' => $query->count() > 0 ? $query->sum('paid_amount') / $query->count() : 0
        ];
    }

    /**
     * Get subscriptions that are about to expire (within 7 days)
     */
    public static function getExpiringSubscriptions($days = 7)
    {
        return self::with(['user', 'membershipPlan'])
            ->active()
            ->whereDate('end_date', '<=', now()->addDays($days))
            ->whereDate('end_date', '>=', now())
            ->get();
    }

    /**
     * Get subscriptions that need auto-renewal
     */
    public static function getSubscriptionsForAutoRenewal()
    {
        return self::with(['user', 'membershipPlan'])
            ->where('auto_renew', true)
            ->active()
            ->paid()
            ->whereDate('end_date', '<=', now()->addDays(3)) // Renew 3 days before expiry
            ->get();
    }

    /**
     * Accessor for backward compatibility (if needed)
     */
    protected function subscriptionStatus(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status,
            set: fn ($value) => ['status' => $value]
        );
    }

    /**
     * Accessor for backward compatibility (if needed)
     */
    protected function amountPaid(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->paid_amount,
            set: fn ($value) => ['paid_amount' => $value]
        );
    }
}