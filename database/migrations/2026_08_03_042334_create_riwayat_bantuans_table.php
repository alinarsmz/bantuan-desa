<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('riwayat_bantuans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('warga_id')->constrained()->onDelete('cascade');
        $table->foreignId('program_bantuan_id')->constrained()->onDelete('cascade');
        $table->enum('status', ['Sudah Diterima', 'Belum Diterima'])->default('Belum Diterima');
        $table->date('tanggal_penerimaan')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_bantuans');
    }
};
