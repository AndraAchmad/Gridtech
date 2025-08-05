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
    Schema::create('documents', function (Blueprint $table) {
        $table->id();
        // Kode yang lebih aman dan eksplisit
$table->unsignedBigInteger('project_id'); 
$table->foreign('project_id')->references('id')->on('products')->onDelete('cascade');
        $table->string('file_name'); // Nama asli file
        $table->string('file_path'); // Path file di server
        $table->unsignedBigInteger('file_size'); // Ukuran file dalam bytes
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
