<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tentukan koneksi database yang akan digunakan
     */
    protected $connection = 'pgsql';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan menggunakan koneksi pgsql (lokal)
        Schema::connection('pgsql')->create('email_notification_settings', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->comment('User ID from shared database'); 
            $table->boolean('receive_ticket_created')->default(true)->comment('Receive notification when new ticket created');
            $table->boolean('receive_ticket_feedback')->default(true)->comment('Receive notification when feedback added');
            $table->boolean('receive_ticket_approved')->default(true)->comment('Receive notification when ticket approved');
            $table->boolean('is_active')->default(true)->comment('Master switch for all notifications');
            $table->timestamps();
            
            // Index untuk performance query by user_id
            $table->index('user_id');
            
            // CATATAN PENTING:
            // Tidak menggunakan foreign key constraint karena table users 
            // ada di database berbeda (shared DB)
        });
        
        echo "Table email_notification_settings created successfully!\n";
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('pgsql')->dropIfExists('email_notification_settings');
        echo "Table email_notification_settings dropped!\n";
    }
};