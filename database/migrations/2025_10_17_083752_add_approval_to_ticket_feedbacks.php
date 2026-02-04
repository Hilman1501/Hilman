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
            // Cek apakah kolom sudah ada sebelum menambah
            if (!Schema::hasColumn('ticket_feedbacks', 'is_approved')) {
                $table->boolean('is_approved')->default(false)->after('feedback');
            }
            if (!Schema::hasColumn('ticket_feedbacks', 'approved_by')) {
                $table->unsignedBigInteger('approved_by')->nullable()->after('is_approved');
            }
            if (!Schema::hasColumn('ticket_feedbacks', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_feedbacks', function (Blueprint $table) {
            $table->dropColumn(['is_approved', 'approved_by', 'approved_at']);
        });
    }
};