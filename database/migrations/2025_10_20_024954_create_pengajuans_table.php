<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
{
    Schema::create('pengajuans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->onDelete('cascade');
        $table->string('nama_perusahaan');
        $table->text('alamat_perusahaan');
        $table->enum('status', ['pending', 'approved', 'rejected', 'proses_pimpinan', 'selesai'])->default('pending');
        $table->text('catatan')->nullable();
        $table->string('file_surat')->nullable();
        $table->string('qr_code')->nullable();
        $table->timestamp('tanggal_pengajuan')->useCurrent();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pengajuans');
    }
};
