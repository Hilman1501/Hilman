<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Drop foreign keys yang mungkin ada dengan cara yang aman
        $foreignKeys = [
            'tickets_created_by_foreign',
            'tickets_assigned_to_foreign',
            'tickets_answer_by_foreign',
            'tickets_user_id_foreign',
        ];
        
        foreach ($foreignKeys as $foreignKey) {
            // Gunakan raw SQL dengan IF EXISTS untuk PostgreSQL
            try {
                DB::statement("ALTER TABLE tickets DROP CONSTRAINT IF EXISTS {$foreignKey}");
                \Log::info("Dropped constraint: {$foreignKey}");
            } catch (\Exception $e) {
                \Log::info("Constraint {$foreignKey} does not exist or already dropped: " . $e->getMessage());
            }
        }
        
        // Pastikan index ada untuk performa
        Schema::table('tickets', function (Blueprint $table) {
            // Cek dan tambahkan index jika belum ada
            if (!$this->hasIndex('tickets', 'tickets_created_by_index')) {
                $table->index('created_by');
            }
            
            if (!$this->hasIndex('tickets', 'tickets_assigned_to_index')) {
                $table->index('assigned_to');
            }
            
            if (!$this->hasIndex('tickets', 'tickets_answer_by_index')) {
                $table->index('answer_by');
            }
        });
    }

    public function down()
    {
        // Tidak perlu menambahkan kembali foreign keys
    }
    
    /**
     * Check if index exists
     */
    private function hasIndex($table, $indexName)
    {
        $indexes = DB::select("
            SELECT indexname 
            FROM pg_indexes 
            WHERE tablename = ? AND indexname = ?
        ", [$table, $indexName]);
        
        return count($indexes) > 0;
    }
};