<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosRefund extends Model
{
    use HasFactory;

    protected $fillable = [
        'pos_transaction_id',
        'refund_amount',
        'refund_reason',
        'refund_status',
        'refund_reference',
        'refunded_at',
        'chargeback_status',
        'chargeback_notes',
    ];

    protected $casts = [
        'refunded_at' => 'datetime',
    ];

    // Optional relationship
    public function transaction()
    {
        return $this->belongsTo(PosTransaction::class, 'pos_transaction_id');
    }
}
