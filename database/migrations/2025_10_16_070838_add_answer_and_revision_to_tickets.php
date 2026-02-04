<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Tambah kolom untuk answer dan revisi jika belum ada
            if (!Schema::hasColumn('tickets', 'answer_by')) {
                $table->string('answer_by')->nullable()->comment('Nama orang yang menjawab');
            }
            if (!Schema::hasColumn('tickets', 'answer_text')) {
                $table->longText('answer_text')->nullable()->comment('Isi jawaban');
            }
            if (!Schema::hasColumn('tickets', 'revision_text')) {
                $table->longText('revision_text')->nullable()->comment('Isi revisi');
            }
            if (!Schema::hasColumn('tickets', 'answered_at')) {
                $table->timestamp('answered_at')->nullable();
            }
            if (!Schema::hasColumn('tickets', 'revised_at')) {
                $table->timestamp('revised_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumnIfExists(['answer_by', 'answer_text', 'revision_text', 'answered_at', 'revised_at']);
        });
    }
};