<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class EmailNotificationSetting extends Model
{
    use HasFactory;
    
    protected $connection = 'pgsql'; // DB utama (lokal)
    protected $table = 'email_notification_settings';

    protected $fillable = [
        'user_id',
        'receive_ticket_created',
        'receive_ticket_feedback',
        'receive_ticket_approved',
        'is_active',
    ];

    protected $casts = [
        'receive_ticket_created' => 'boolean',
        'receive_ticket_feedback' => 'boolean',
        'receive_ticket_approved' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Boot method untuk handle jika table belum ada
     */
    protected static function boot()
    {
        parent::boot();
        
        // Check if table exists, if not create it
        static::creating(function ($model) {
            if (!Schema::connection('pgsql')->hasTable('email_notification_settings')) {
                \Log::warning('Table email_notification_settings does not exist!');
            }
        });
    }

    /**
     * Relationship dengan User (manual, karena beda database)
     * JANGAN DIGUNAKAN! Gunakan query manual saja
     */
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

    /**
     * Check apakah user harus menerima email untuk tipe tertentu
     */
    public function shouldReceiveEmail($type)
    {
        if (!$this->is_active) {
            return false;
        }

        switch ($type) {
            case 'created':
                return $this->receive_ticket_created;
            case 'feedback':
            case 'reply':
                return $this->receive_ticket_feedback;
            case 'approved':
                return $this->receive_ticket_approved;
            default:
                return false;
        }
    }

    /**
     * Get default settings untuk user baru
     */
    public static function getDefaultSettings()
    {
        return [
            'receive_ticket_created' => true,
            'receive_ticket_feedback' => true,
            'receive_ticket_approved' => true,
            'is_active' => true,
        ];
    }

    /**
     * Create default settings for user
     */
    public static function createDefaultForUser($userId)
    {
        return self::create(array_merge(
            ['user_id' => $userId],
            self::getDefaultSettings()
        ));
    }
}