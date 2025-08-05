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
    Schema::create('workflows', function (Blueprint $table) {
        $table->id();
        // Kode alternatif yang juga benar
$table->unsignedBigInteger('project_id');
$table->foreign('project_id')->references('id')->on('products')->onDelete('cascade'); 
        $table->string('stage_name'); // Nama tahapan, misal: "Produksi Baterai"
        $table->text('description'); // Deskripsi kegiatan
        $table->text('notes')->nullable(); // Catatan jika ada kendala
        $table->enum('status', ['pending', 'done'])->default('pending');
        $table->string('image')->nullable(); // Gambar untuk tahapan ini
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflows');
    }
};
