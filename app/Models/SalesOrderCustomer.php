<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderCustomer extends Model
{
    use HasFactory;

    protected $fillable = [
        'so_number',
        'customer_name',
        'item_name',
    ];

    /**
     * Relasi ke delivery orders (1 SO bisa punya banyak DO)
     */
    public function deliveryOrders()
    {
        return $this->hasMany(SalesOrderDeliveryOrder::class, 'so_number', 'so_number');
    }
}