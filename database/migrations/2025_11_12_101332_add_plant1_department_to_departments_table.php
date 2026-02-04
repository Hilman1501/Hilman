<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('departments')->updateOrInsert(
            ['code' => 'PLT1'], // UNIQUE KEY
            [
                'name' => 'Plant 1 (Tangerang)',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('departments')
            ->where('code', 'PLT1')
            ->delete();
    }
};