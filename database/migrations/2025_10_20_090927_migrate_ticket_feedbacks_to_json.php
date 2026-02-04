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
    // Ambil semua tickets
    $tickets = DB::table('tickets')->get();
    
    foreach ($tickets as $ticket) {
        // Ambil semua feedbacks untuk ticket ini
        $feedbacks = DB::table('ticket_feedbacks')
            ->where('ticket_id', $ticket->id)
            ->orderBy('created_at', 'asc')
            ->get();
        
        $messages = [];
        foreach ($feedbacks as $feedback) {
            $user = DB::table('users')->find($feedback->user_id);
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
        
        // Update ticket dengan messages JSON
        DB::table('tickets')
            ->where('id', $ticket->id)
            ->update(['messages' => json_encode($messages)]);
    }
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('json', function (Blueprint $table) {
            //
        });
    }
};
