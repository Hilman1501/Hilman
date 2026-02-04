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
        Schema::table('complain_groups', function (Blueprint $table) {
            $table->string('target_role')->nullable()->after('department_id')
                  ->comment('Target role name: staff_logistik (Packaging), staff_delivery (Delivery) - khusus PPIC & Logistic');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complain_groups', function (Blueprint $table) {
            $table->dropColumn('target_role');
        });
    }
};