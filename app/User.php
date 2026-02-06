<?php

namespace App;

use Illuminate\Support\Facades\Hash;
use Laravel\Passport\HasApiTokens;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, HasRoles;

    // Sync status constants
    const SYNC_PENDING = 'pending';
    const SYNC_COMPLETED = 'completed';
    const SYNC_FAILED = 'failed';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 
        'role_type', 
        'email', 
        'phone_no', 
        'OTP', 
        'email_otp', 
        'verified', 
        'email_verified',
        'status', 
        'image', 
        'password', 
        'device_token',
        // Sync fields
        'sync_status',
        'is_offline',
        'sync_attempts',
        'last_sync_attempt',
        'server_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 
        'remember_token',
        'OTP',
        'email_otp'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'verified' => 'boolean',
        'email_verified' => 'boolean',
        'is_offline' => 'boolean',
        'sync_attempts' => 'integer',
        'last_sync_attempt' => 'datetime',
    ];

    /**
     * The attributes that have default values.
     *
     * @var array
     */
    protected $attributes = [
        'sync_status' => self::SYNC_COMPLETED,
        'is_offline' => false,
        'sync_attempts' => 0,
        'verified' => false,
        'email_verified' => false,
        'status' => 'active',
        'role_type' => 'customer',
    ];

    protected $appends = ['imageUri'];

    /**
     * Set the correct guard for Spatie Permissions.
     */
    protected $guard_name = 'web';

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
     * Scope for offline created records
     */
    public function scopeOfflineCreated($query)
    {
        return $query->where('is_offline', true);
    }

    /**
     * Scope for records that need sync (pending or failed)
     */
    public function scopeNeedsSync($query)
    {
        return $query->whereIn('sync_status', [self::SYNC_PENDING, self::SYNC_FAILED]);
    }

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for users by role type
     */
    public function scopeByRoleType($query, $roleType)
    {
        return $query->where('role_type', $roleType);
    }

    /**
     * Scope for customers
     */
    public function scopeCustomers($query)
    {
        return $query->where('role_type', 'customer');
    }

    /**
     * Scope for parking owners
     */
    public function scopeOwners($query)
    {
        return $query->where('role_type', 'owner');
    }

    /**
     * Mark record as synced successfully
     */
    public function markAsSynced($serverId = null)
    {
        $this->update([
            'sync_status' => self::SYNC_COMPLETED,
            'sync_attempts' => 0,
            'last_sync_attempt' => now(),
            'is_offline' => false,
            'server_id' => $serverId
        ]);
    }

    /**
     * Mark record as sync failed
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
     * Reset sync attempts for retry
     */
    public function resetSyncAttempts()
    {
        $this->update([
            'sync_attempts' => 0,
            'last_sync_attempt' => null
        ]);
    }

    /**
     * Check if record is synced
     */
    public function isSynced()
    {
        return $this->sync_status === self::SYNC_COMPLETED;
    }

    /**
     * Check if record needs sync
     */
    public function needsSync()
    {
        return in_array($this->sync_status, [self::SYNC_PENDING, self::SYNC_FAILED]);
    }

    /**
     * Check if user is active and verified
     */
    public function isActiveAndVerified()
    {
        return $this->status === 'active' && $this->verified && $this->isSynced();
    }

    /**
     * Prepare data for sync (exclude sensitive fields)
     */
    public function toSyncArray()
    {
        return [
            'local_id' => $this->id,
            'server_id' => $this->server_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone_no' => $this->phone_no,
            'role_type' => $this->role_type,
            'verified' => $this->verified,
            'email_verified' => $this->email_verified,
            'status' => $this->status,
            'image' => $this->image,
            'device_token' => $this->device_token,
            'sync_status' => $this->sync_status,
            'is_offline' => $this->is_offline,
            'sync_attempts' => $this->sync_attempts,
            'last_sync_attempt' => $this->last_sync_attempt,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'email_verified_at' => $this->email_verified_at
        ];
    }

    /**
     * Update from sync data (exclude password and OTP fields)
     */
    public function updateFromSyncArray(array $data)
    {
        $updateData = [
            'server_id' => $data['server_id'] ?? $this->server_id,
            'name' => $data['name'] ?? $this->name,
            'email' => $data['email'] ?? $this->email,
            'phone_no' => $data['phone_no'] ?? $this->phone_no,
            'role_type' => $data['role_type'] ?? $this->role_type,
            'verified' => $data['verified'] ?? $this->verified,
            'email_verified' => $data['email_verified'] ?? $this->email_verified,
            'status' => $data['status'] ?? $this->status,
            'image' => $data['image'] ?? $this->image,
            'device_token' => $data['device_token'] ?? $this->device_token,
            'sync_status' => self::SYNC_COMPLETED,
            'is_offline' => false,
            'updated_at' => now()
        ];

        // Only update email_verified_at if provided and different
        if (isset($data['email_verified_at']) && $data['email_verified_at'] != $this->email_verified_at) {
            $updateData['email_verified_at'] = $data['email_verified_at'];
        }

        $this->update($updateData);

        // Sync roles if provided
        if (isset($data['roles']) && is_array($data['roles'])) {
            $this->syncRoles($data['roles']);
        }
    }

    /**
     * Create or update from sync data
     */
    public static function createOrUpdateFromSync(array $data)
    {
        // Try to find by server_id first
        if (isset($data['server_id'])) {
            $user = static::where('server_id', $data['server_id'])->first();
        }

        // If not found by server_id, try by local_id
        if (!isset($user) && isset($data['local_id'])) {
            $user = static::find($data['local_id']);
        }

        // If still not found, try by email or phone
        if (!isset($user)) {
            if (isset($data['email'])) {
                $user = static::where('email', $data['email'])->first();
            }
            
            if (!isset($user) && isset($data['phone_no'])) {
                $user = static::where('phone_no', $data['phone_no'])->first();
            }
        }

        if (isset($user)) {
            // Update existing user
            $user->updateFromSyncArray($data);
        } else {
            // Create new user - generate temporary password for offline users
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone_no' => $data['phone_no'] ?? null,
                'role_type' => $data['role_type'] ?? 'customer',
                'verified' => $data['verified'] ?? false,
                'email_verified' => $data['email_verified'] ?? false,
                'status' => $data['status'] ?? 'active',
                'image' => $data['image'] ?? null,
                'device_token' => $data['device_token'] ?? null,
                'server_id' => $data['server_id'] ?? null,
                'sync_status' => self::SYNC_COMPLETED,
                'is_offline' => false,
                'password' => Hash::make($data['password'] ?? 'temporary_password_' . time())
            ];

            // Set email verification if provided
            if (isset($data['email_verified_at'])) {
                $userData['email_verified_at'] = $data['email_verified_at'];
            }

            $user = static::create($userData);

            // Assign roles if provided
            if (isset($data['roles']) && is_array($data['roles'])) {
                $user->syncRoles($data['roles']);
            }
        }

        return $user;
    }

    /**
     * Create offline user with pending sync status
     */
    public static function createOffline(array $data)
    {
        $userData = array_merge($data, [
            'sync_status' => self::SYNC_PENDING,
            'is_offline' => true,
            'sync_attempts' => 0,
            'server_id' => null
        ]);

        return static::create($userData);
    }

    /**
     * Get users with their related data for comprehensive sync
     */
    public function toComprehensiveSyncArray()
    {
        $userData = $this->toSyncArray();
        
        // Include vehicles if needed
        $userData['vehicles'] = $this->vehicle->map(function ($vehicle) {
            return $vehicle->toSyncArray();
        })->toArray();

        // Include parking spaces if user is an owner
        if ($this->role_type === 'owner') {
            $userData['parking_spaces'] = $this->parkingSpaces->map(function ($space) {
                return $space->toSyncArray();
            })->toArray();
        }

        return $userData;
    }

    // Original methods and relationships
    public function getImageUriAttribute()
    {
        if (isset($this->attributes['image'])) {
            return url('upload/') . '/' . $this->attributes['image'];
        }
        return null;
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    public function Vehicle()
    {
        return $this->hasMany('App\UserVehicle', 'user_id', 'id');
    }

    public function Reviews()
    {
        return $this->hasMany('App\Review', 'user_id', 'id');
    }

    public function parkingSpaces()
    {
        return $this->hasMany(\App\ParkingSpace::class, 'owner_id');
    }

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();

        // Set sync status to pending for new offline records
        static::creating(function ($model) {
            if (!isset($model->sync_status)) {
                $model->sync_status = self::SYNC_COMPLETED; // Default to completed for online creations
            }
        });

        // Log sync status changes
        static::updated(function ($model) {
            if ($model->isDirty('sync_status')) {
                \Log::info('User sync status changed', [
                    'id' => $model->id,
                    'email' => $model->email,
                    'from' => $model->getOriginal('sync_status'),
                    'to' => $model->sync_status,
                    'server_id' => $model->server_id
                ]);
            }
        });

        // Ensure unique email and phone for offline users
        static::saving(function ($model) {
            if ($model->is_offline) {
                // Check for duplicate email among non-offline users
                if ($model->email) {
                    $existing = static::where('email', $model->email)
                                     ->where('is_offline', false)
                                     ->where('id', '!=', $model->id)
                                     ->exists();
                    if ($existing) {
                        throw new \Exception("Email already exists in online records");
                    }
                }

                // Check for duplicate phone among non-offline users
                if ($model->phone_no) {
                    $existing = static::where('phone_no', $model->phone_no)
                                     ->where('is_offline', false)
                                     ->where('id', '!=', $model->id)
                                     ->exists();
                    if ($existing) {
                        throw new \Exception("Phone number already exists in online records");
                    }
                }
            }
        });
    }
}