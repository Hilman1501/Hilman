<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('tickets')) {
            Schema::create('tickets', function (Blueprint $table) {
                $table->id();
                $table->string('ticket_number')->unique();
                
                // ✅ GUNAKAN unsignedBigInteger TANPA foreign key
                // Karena users ada di database 'shared', bukan database default
                $table->unsignedBigInteger('created_by');
                $table->index('created_by'); // Index untuk performa
                
                $table->string('customer_name');
                $table->string('item_name')->nullable();
                $table->string('no_do')->nullable();
                $table->enum('priority', ['LOW', 'MEDIUM', 'HIGH'])->default('MEDIUM');
                
                $table->foreignId('complain_group_id')->constrained()->onDelete('cascade');
                $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
                
                $table->text('issue')->nullable();
                $table->enum('status', ['Open', 'Assigned', 'Close'])->default('Open');
                $table->string('pic')->nullable();
                $table->date('time_to_answer')->nullable();
                
                // ✅ assigned_to juga tanpa foreign key
                $table->unsignedBigInteger('assigned_to')->nullable();
                $table->index('assigned_to'); // Index untuk performa
                
                $table->timestamp('assigned_at')->nullable();
                $table->timestamp('answered_at')->nullable();
                $table->timestamp('closed_at')->nullable();
                
                // Kolom tambahan untuk time tracking
                $table->timestamp('first_feedback_at')->nullable();
                $table->timestamp('last_feedback_at')->nullable();
                $table->integer('time_to_answer_minutes')->nullable();
                $table->unsignedBigInteger('answer_by')->nullable();
                $table->index('answer_by');
                $table->text('answer_text')->nullable();
                $table->text('revision_text')->nullable();
                $table->timestamp('revised_at')->nullable();
                
                $table->timestamps();
            });
        } else {
            // Jika tabel sudah ada, perbaiki struktur
            Schema::table('tickets', function (Blueprint $table) {
                // Drop foreign keys jika ada
                try {
                    $table->dropForeign(['created_by']);
                } catch (\Exception $e) {
                    // Foreign key mungkin tidak ada
                }
                
                try {
                    $table->dropForeign(['assigned_to']);
                } catch (\Exception $e) {
                    // Foreign key mungkin tidak ada
                }
                
                try {
                    $table->dropForeign(['answer_by']);
                } catch (\Exception $e) {
                    // Foreign key mungkin tidak ada
                }
                
                // Rename user_id jika ada
                if (Schema::hasColumn('tickets', 'user_id') && !Schema::hasColumn('tickets', 'created_by')) {
                    $table->renameColumn('user_id', 'created_by');
                }
                
                // Tambahkan index jika belum ada
                if (!$this->hasIndex('tickets', 'tickets_created_by_index')) {
                    $table->index('created_by');
                }
                
                if (!$this->hasIndex('tickets', 'tickets_assigned_to_index')) {
                    $table->index('assigned_to');
                }
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('tickets');
    }
    
    /**
     * Check if index exists
     */
    private function hasIndex($table, $indexName)
    {
        $conn = Schema::getConnection();
        $dbSchemaManager = $conn->getDoctrineSchemaManager();
        $indexes = $dbSchemaManager->listTableIndexes($table);
        return array_key_exists($indexName, $indexes);
    }
};