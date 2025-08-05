<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Ganti isi fungsi up() dengan ini
   public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->enum('status', ['pending', 'on progress', 'done'])->default('pending');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
