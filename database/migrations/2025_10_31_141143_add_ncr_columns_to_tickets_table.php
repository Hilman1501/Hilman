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
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('ncr_status')->nullable()->after('status')->comment('NCR status: Open, Close - With NCR, Close - Without NCR');
            $table->string('ncr_file_name')->nullable()->after('ncr_status');
            $table->string('ncr_file_path')->nullable()->after('ncr_file_name');
            $table->text('ncr_notes')->nullable()->after('ncr_file_path');
            $table->timestamp('ncr_closed_at')->nullable()->after('ncr_notes');
            $table->foreignId('ncr_closed_by')->nullable()->after('ncr_closed_at')->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['ncr_closed_by']);
            $table->dropColumn([
                'ncr_status',
                'ncr_file_name',
                'ncr_file_path',
                'ncr_notes',
                'ncr_closed_at',
                'ncr_closed_by'
            ]);
        });
    }
};