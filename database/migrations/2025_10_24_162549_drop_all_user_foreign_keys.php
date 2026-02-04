<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Drop semua foreign keys yang mereferensikan users
        $statements = [
            // Tickets table
            'ALTER TABLE tickets DROP CONSTRAINT IF EXISTS tickets_created_by_foreign',
            'ALTER TABLE tickets DROP CONSTRAINT IF EXISTS tickets_assigned_to_foreign',
            'ALTER TABLE tickets DROP CONSTRAINT IF EXISTS tickets_answer_by_foreign',
            'ALTER TABLE tickets DROP CONSTRAINT IF EXISTS tickets_user_id_foreign',
            
            // Ticket feedbacks table
            'ALTER TABLE ticket_feedbacks DROP CONSTRAINT IF EXISTS ticket_feedbacks_user_id_foreign',
            
            // Ticket attachments table
            'ALTER TABLE ticket_attachments DROP CONSTRAINT IF EXISTS ticket_attachments_uploaded_by_foreign',
            
            // Add indexes for performance
            'CREATE INDEX IF NOT EXISTS tickets_created_by_index ON tickets (created_by)',
            'CREATE INDEX IF NOT EXISTS tickets_assigned_to_index ON tickets (assigned_to)',
            'CREATE INDEX IF NOT EXISTS tickets_answer_by_index ON tickets (answer_by)',
            'CREATE INDEX IF NOT EXISTS ticket_feedbacks_user_id_index ON ticket_feedbacks (user_id)',
            'CREATE INDEX IF NOT EXISTS ticket_attachments_uploaded_by_index ON ticket_attachments (uploaded_by)',
        ];
        
        foreach ($statements as $statement) {
            try {
                DB::statement($statement);
            } catch (\Exception $e) {
                \Log::info("Statement failed (might be OK): " . $e->getMessage());
            }
        }
    }

    public function down()
    {
        // No need to add foreign keys back
    }
};