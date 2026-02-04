<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailySo extends Model
{
    use HasFactory;

    // Gunakan koneksi database fg_order
    protected $connection = 'fg_order_db';
    
    // Nama tabel
    protected $table = 'daily_so';
    
    // Jika tidak menggunakan timestamps
    public $timestamps = false;

    protected $fillable = [
        'sales_order_no',
        'account_name',
        'product',
    ];

    /**
     * Relasi ke Shipment
     */
    public function shipments()
    {
        return $this->hasMany(Shipment::class, 'sales_order_no', 'sales_order_no');
    }
}