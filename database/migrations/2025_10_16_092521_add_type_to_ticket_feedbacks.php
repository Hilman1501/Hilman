<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ticket_feedbacks', function (Blueprint $table) {
            // Cek apakah kolom 'type' sudah ada sebelum menambah
            if (!Schema::hasColumn('ticket_feedbacks', 'type')) {
                $table->string('type', 20)->default('feedback')->after('feedback'); // 'feedback' atau 'reply'
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_feedbacks', function (Blueprint $table) {
            if (Schema::hasColumn('ticket_feedbacks', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};