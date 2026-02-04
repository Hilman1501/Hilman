<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Drop foreign key untuk ncr_closed_by karena User ada di database 'shared'
     * sedangkan Ticket ada di database 'pgsql' (lokal).
     * PostgreSQL tidak support cross-database foreign key.
     */
    public function up(): void
    {
        // Drop foreign key constraint untuk ncr_closed_by jika ada
        try {
            DB::statement('ALTER TABLE tickets DROP CONSTRAINT IF EXISTS tickets_ncr_closed_by_foreign');
            echo "✓ Foreign key constraint dropped successfully\n";
        } catch (\Exception $e) {
            echo "⚠ Could not drop foreign key: " . $e->getMessage() . "\n";
        }
        
        // Add index for performance (tanpa foreign key constraint)
        try {
            DB::statement('CREATE INDEX IF NOT EXISTS tickets_ncr_closed_by_index ON tickets(ncr_closed_by)');
            echo "✓ Index created successfully\n";
        } catch (\Exception $e) {
            echo "⚠ Could not create index: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop index
        try {
            DB::statement('DROP INDEX IF EXISTS tickets_ncr_closed_by_index');
            echo "✓ Index dropped successfully\n";
        } catch (\Exception $e) {
            echo "⚠ Could not drop index: " . $e->getMessage() . "\n";
        }
        
        // NOTE: Kita tidak restore foreign key karena memang tidak bisa
        // cross-database reference
    }
};