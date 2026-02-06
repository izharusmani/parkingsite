<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserVehicle extends Model
{
    // Sync status constants
    const SYNC_PENDING = 'pending';
    const SYNC_COMPLETED = 'completed';
    const SYNC_FAILED = 'failed';

    protected $fillable = [
        'user_id', 
        'brand', 
        'model', 
        'vehicle_no', 
        'default_vehicle', 
        'vehicle_type_id', 
        'rc', 
        'color',
        // Sync fields
        'sync_status',
        'is_offline',
        'sync_attempts',
        'last_sync_attempt',
        'server_id'
    ];

    protected $table = 'user_vehicle';

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'default_vehicle' => 'boolean',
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
        'default_vehicle' => false,
    ];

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
     * Scope for vehicles by user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for default vehicles
     */
    public function scopeDefaultVehicle($query)
    {
        return $query->where('default_vehicle', true);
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
     * Set as default vehicle and update other vehicles of the same user
     */
    public function setAsDefault()
    {
        // First, remove default status from other vehicles of the same user
        UserVehicle::where('user_id', $this->user_id)
                  ->where('id', '!=', $this->id)
                  ->update(['default_vehicle' => false]);

        // Then set this vehicle as default
        $this->update(['default_vehicle' => true]);
    }

    /**
     * Prepare data for sync
     */
    public function toSyncArray()
    {
        return [
            'local_id' => $this->id,
            'server_id' => $this->server_id,
            'user_id' => $this->user_id,
            'brand' => $this->brand,
            'model' => $this->model,
            'vehicle_no' => $this->vehicle_no,
            'default_vehicle' => $this->default_vehicle,
            'vehicle_type_id' => $this->vehicle_type_id,
            'rc' => $this->rc,
            'color' => $this->color,
            'sync_status' => $this->sync_status,
            'is_offline' => $this->is_offline,
            'sync_attempts' => $this->sync_attempts,
            'last_sync_attempt' => $this->last_sync_attempt,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }

    /**
     * Update from sync data
     */
    public function updateFromSyncArray(array $data)
    {
        $updateData = [
            'server_id' => $data['server_id'] ?? $this->server_id,
            'user_id' => $data['user_id'] ?? $this->user_id,
            'brand' => $data['brand'] ?? $this->brand,
            'model' => $data['model'] ?? $this->model,
            'vehicle_no' => $data['vehicle_no'] ?? $this->vehicle_no,
            'vehicle_type_id' => $data['vehicle_type_id'] ?? $this->vehicle_type_id,
            'rc' => $data['rc'] ?? $this->rc,
            'color' => $data['color'] ?? $this->color,
            'sync_status' => self::SYNC_COMPLETED,
            'is_offline' => false,
            'updated_at' => now()
        ];

        // Handle default vehicle carefully to avoid conflicts
        if (isset($data['default_vehicle']) && $data['default_vehicle']) {
            $updateData['default_vehicle'] = true;
        }

        $this->update($updateData);

        // If this vehicle is set as default, update other vehicles
        if (isset($data['default_vehicle']) && $data['default_vehicle']) {
            UserVehicle::where('user_id', $this->user_id)
                      ->where('id', '!=', $this->id)
                      ->update(['default_vehicle' => false]);
        }
    }

    /**
     * Create or update from sync data
     */
    public static function createOrUpdateFromSync(array $data)
    {
        // Try to find by server_id first
        if (isset($data['server_id'])) {
            $vehicle = static::where('server_id', $data['server_id'])->first();
        }

        // If not found by server_id, try by local_id
        if (!isset($vehicle) && isset($data['local_id'])) {
            $vehicle = static::find($data['local_id']);
        }

        // If still not found, try by unique combination
        if (!isset($vehicle) && isset($data['user_id']) && isset($data['vehicle_no'])) {
            $vehicle = static::where('user_id', $data['user_id'])
                           ->where('vehicle_no', $data['vehicle_no'])
                           ->first();
        }

        if (isset($vehicle)) {
            // Update existing vehicle
            $vehicle->updateFromSyncArray($data);
        } else {
            // Create new vehicle
            $vehicleData = [
                'user_id' => $data['user_id'],
                'brand' => $data['brand'],
                'model' => $data['model'],
                'vehicle_no' => $data['vehicle_no'],
                'vehicle_type_id' => $data['vehicle_type_id'],
                'rc' => $data['rc'] ?? null,
                'color' => $data['color'] ?? null,
                'default_vehicle' => $data['default_vehicle'] ?? false,
                'server_id' => $data['server_id'] ?? null,
                'sync_status' => self::SYNC_COMPLETED,
                'is_offline' => false
            ];

            $vehicle = static::create($vehicleData);

            // If this is set as default, update other vehicles
            if ($vehicle->default_vehicle) {
                $vehicle->setAsDefault();
            }
        }

        return $vehicle;
    }

    /**
     * Get formatted vehicle name
     */
    public function getVehicleNameAttribute()
    {
        return $this->brand . ' ' . $this->model . ' (' . $this->vehicle_no . ')';
    }

    /**
     * Check if vehicle is valid for booking
     */
    public function isValidForBooking()
    {
        return $this->sync_status === self::SYNC_COMPLETED && 
               !empty($this->brand) && 
               !empty($this->model) && 
               !empty($this->vehicle_no);
    }

    // Original relationships remain the same
    public function User()
    {
        return $this->belongsTo('App\AppUsers', 'user_id', 'id');
    }

    public function VehicleType()
    {
        return $this->belongsTo('App\VehicleType','vehicle_type_id','id');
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

        // Handle default vehicle logic
        static::updated(function ($model) {
            if ($model->isDirty('default_vehicle') && $model->default_vehicle) {
                // Remove default status from other vehicles of the same user
                static::where('user_id', $model->user_id)
                      ->where('id', '!=', $model->id)
                      ->update(['default_vehicle' => false]);
            }

            // Log sync status changes
            if ($model->isDirty('sync_status')) {
                \Log::info('UserVehicle sync status changed', [
                    'id' => $model->id,
                    'vehicle_no' => $model->vehicle_no,
                    'from' => $model->getOriginal('sync_status'),
                    'to' => $model->sync_status,
                    'server_id' => $model->server_id
                ]);
            }
        });

        // Handle default vehicle on creation
        static::created(function ($model) {
            if ($model->default_vehicle) {
                // Remove default status from other vehicles of the same user
                static::where('user_id', $model->user_id)
                      ->where('id', '!=', $model->id)
                      ->update(['default_vehicle' => false]);
            }
        });
    }
}