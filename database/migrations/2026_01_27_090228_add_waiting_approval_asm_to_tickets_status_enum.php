<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Ubah ENUM ke STRING
            $table->string('status', 50)
                  ->default('Open')
                  ->change();
        });
    }

    public function down()
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Balikin ke ENUM (kalau rollback)
            $table->enum('status', ['Open', 'Assigned', 'Close'])
                  ->default('Open')
                  ->change();
        });
    }
};