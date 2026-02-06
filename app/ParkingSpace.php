<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models\ParkingType;

class ParkingSpace extends Model
{
    // Sync status constants
    const SYNC_PENDING = 'pending';
    const SYNC_COMPLETED = 'completed';
    const SYNC_FAILED = 'failed';

    protected $fillable = [
        'owner_id', 
        'vehicle_types', 
        'title', 
        'imageUri', 
        'description', 
        'facilities', 
        'address', 
        'lat', 
        'lng', 
        'price_par_hour', 
        'phone_number', 
        'available_all_day', 
        'offline_payment', 
        'verified', 
        'status', 
        'close_time', 
        'open_time',
        // Sync fields
        'sync_status',
        'is_offline',
        'sync_attempts',
        'last_sync_attempt',
        'server_id'
    ];

    protected $table = 'parking_space';

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'facilities' => 'array',
        'vehicle_types' => 'array',
        'available_all_day' => 'boolean',
        'offline_payment' => 'boolean',
        'verified' => 'boolean',
        'is_offline' => 'boolean',
        'sync_attempts' => 'integer',
        'price_par_hour' => 'decimal:2',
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
        'available_all_day' => false,
        'offline_payment' => false,
        'verified' => false,
        'status' => 'active',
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
     * Prepare data for sync
     */
    public function toSyncArray()
    {
        return [
            'local_id' => $this->id,
            'server_id' => $this->server_id,
            'owner_id' => $this->owner_id,
            'title' => $this->title,
            'description' => $this->description,
            'address' => $this->address,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'price_par_hour' => $this->price_par_hour,
            'phone_number' => $this->phone_number,
            'vehicle_types' => $this->vehicle_types,
            'facilities' => $this->facilities,
            'available_all_day' => $this->available_all_day,
            'offline_payment' => $this->offline_payment,
            'verified' => $this->verified,
            'status' => $this->status,
            'open_time' => $this->open_time,
            'close_time' => $this->close_time,
            'imageUri' => $this->imageUri,
            'sync_status' => $this->sync_status,
            'is_offline' => $this->is_offline,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }

    /**
     * Update from sync data
     */
    public function updateFromSyncArray(array $data)
    {
        $this->update([
            'server_id' => $data['server_id'] ?? $this->server_id,
            'owner_id' => $data['owner_id'] ?? $this->owner_id,
            'title' => $data['title'] ?? $this->title,
            'description' => $data['description'] ?? $this->description,
            'address' => $data['address'] ?? $this->address,
            'lat' => $data['lat'] ?? $this->lat,
            'lng' => $data['lng'] ?? $this->lng,
            'price_par_hour' => $data['price_par_hour'] ?? $this->price_par_hour,
            'phone_number' => $data['phone_number'] ?? $this->phone_number,
            'vehicle_types' => $data['vehicle_types'] ?? $this->vehicle_types,
            'facilities' => $data['facilities'] ?? $this->facilities,
            'available_all_day' => $data['available_all_day'] ?? $this->available_all_day,
            'offline_payment' => $data['offline_payment'] ?? $this->offline_payment,
            'verified' => $data['verified'] ?? $this->verified,
            'status' => $data['status'] ?? $this->status,
            'open_time' => $data['open_time'] ?? $this->open_time,
            'close_time' => $data['close_time'] ?? $this->close_time,
            'imageUri' => $data['imageUri'] ?? $this->imageUri,
            'sync_status' => self::SYNC_COMPLETED,
            'is_offline' => false,
            'updated_at' => now()
        ]);
    }

    // Original methods remain the same
    public function getFacilitiesDataAttribute()
    {
        return Facilities::whereIn('id', json_decode($this->attributes['facilities']))->get(['id', 'title', 'image']);
    }

    public function getAvgRatingAttribute()
    {
        $revData = Review::where('space_id', $this->attributes['id'])->get();
        $star = $revData->sum('star');
        if ($star > 0) {
            return $star / count($revData);
        }
        return 'N/A';
    }

    public function getVehicleTypeDataAttribute()
    {
        if($this->attributes['vehicle_types'] !== null)
            return VehicleType::where('status', 1)->whereIn('id', explode(',', $this->attributes['vehicle_types']))->get(['id', 'title', 'image']);
        return [];
    }

    public function Images()
    {
        return $this->hasMany('App\ParkingImage', 'space_id', 'id');
    }

    public function Reviews()
    {
        return $this->hasMany('App\Review', 'space_id', 'id');
    }

    public function Zones()
    {
        return $this->hasMany('App\SpaceZone', 'space_id', 'id');
    }

    public function Guards()
    {
        return $this->hasMany('App\ParkingGuard', 'space_id', 'id');
    }

    public function ParkingOwner()
    {
        return $this->belongsTo('App\ParkingOwner', 'owner_id', 'id');
    }

    public function getFacilitiesAttribute()
    {
        return json_decode($this->attributes['facilities']);
    }

    public function setFacilitiesAttribute($value)
    {
        $this->attributes['facilities'] = json_encode($value);
    }

    public function details()
    {
        return $this->hasMany(ParkingSpaceDetail::class, 'parking_space_id');
    }

    public function parkingType()
    {
        return $this->belongsTo(ParkingType::class, 'parking_type_id');
    }

    public function membershipPlans()
    {
        return $this->hasMany(MembershipPlan::class, 'space_id');
    }
    
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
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
                \Log::info('ParkingSpace sync status changed', [
                    'id' => $model->id,
                    'from' => $model->getOriginal('sync_status'),
                    'to' => $model->sync_status,
                    'server_id' => $model->server_id
                ]);
            }
        });
    }
}