<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'amount', 'currency', 'payment_mode',
        'customer_name', 'customer_contact', 'notes',
        'merchant_id', 'store_id', 'location', 'terminal_id',
        'operator_name', 'operator_role', 'tokenized_card',
        'upi_id', 'wallet_info', 'authorization_type',
        'transaction_reference', 'authorization_code',
        'settlement_status', 'receipt_data',
        'status', 'payment_time', 'device_ip'
    ];

    protected $casts = [
        'receipt_data' => 'array',
        'payment_time' => 'datetime',
    ];
}
