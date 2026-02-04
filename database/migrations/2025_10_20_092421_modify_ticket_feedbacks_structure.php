<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Ubah kolom feedback jadi nullable dan tambah kolom baru
        Schema::table('ticket_feedbacks', function (Blueprint $table) {
            $table->text('feedback')->nullable()->change(); // Ubah jadi nullable
            $table->json('messages')->nullable()->after('feedback');
            $table->integer('message_count')->default(0)->after('messages');
        });

        // Step 2: Migrate existing data
        $tickets = DB::table('tickets')->pluck('id');
        
        foreach ($tickets as $ticketId) {
            $feedbacks = DB::table('ticket_feedbacks')
                ->where('ticket_id', $ticketId)
                ->orderBy('created_at', 'asc')
                ->get();
            
            if ($feedbacks->isEmpty()) {
                continue;
            }
            
            $messages = [];
            
            foreach ($feedbacks as $feedback) {
                // Get user info
                $user = DB::table('users')->find($feedback->user_id);
                
                if (!empty($feedback->feedback)) {
                    $messages[] = [
                        'id' => 'msg_' . $feedback->id,
                        'message' => $feedback->feedback,
                        'user_id' => $feedback->user_id,
                        'user_name' => $user->name ?? 'Unknown',
                        'user_id_card' => $user->id_card ?? null,
                        'department' => $user->department ?? null,
                        'type' => $feedback->type ?? 'feedback',
                        'is_approved' => $feedback->is_approved ?? false,
                        'created_at' => $feedback->created_at,
                    ];
                }
            }
            
            if (!empty($messages)) {
                // Update first feedback row with all messages
                $firstFeedback = $feedbacks->first();
                
                DB::table('ticket_feedbacks')
                    ->where('id', $firstFeedback->id)
                    ->update([
                        'messages' => json_encode($messages),
                        'message_count' => count($messages),
                        'feedback' => null,
                    ]);
                
                // Delete other feedback rows for this ticket
                DB::table('ticket_feedbacks')
                    ->where('ticket_id', $ticketId)
                    ->where('id', '!=', $firstFeedback->id)
                    ->delete();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_feedbacks', function (Blueprint $table) {
            $table->dropColumn(['messages', 'message_count']);
            $table->text('feedback')->nullable(false)->change();
        });
    }
};