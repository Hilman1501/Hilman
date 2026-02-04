<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderDeliveryOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'so_number',
        'no_do',
    ];

    /**
     * Relasi ke customer
     */
    public function customer()
    {
        return $this->belongsTo(SalesOrderCustomer::class, 'so_number', 'so_number');
    }
}