<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    // Gunakan koneksi database fg_order
    protected $connection = 'fg_order_db';
    
    // Nama tabel
    protected $table = 'shipments';
    
    // Primary key (jika bukan 'id')
    // protected $primaryKey = 'id';
    
    // Jika tidak menggunakan timestamps
    public $timestamps = false;

    protected $fillable = [
        'sales_order_no',
        'no_delivery_order',
    ];

    /**
     * Relasi ke DailySo untuk mendapatkan data customer dan product
     */
    public function dailySo()
    {
        return $this->hasOne(DailySo::class, 'sales_order_no', 'sales_order_no');
    }
}