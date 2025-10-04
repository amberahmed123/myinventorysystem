<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'division',
        'shipment_type',
        'consignee_name',
        'consignee_phone',
        'destination_city',
        'platform',
        'consignee_address',
        'weight',
        'pieces',
        'product_description',
        'cod_amount',
        'advance_payment',
    ];
}
