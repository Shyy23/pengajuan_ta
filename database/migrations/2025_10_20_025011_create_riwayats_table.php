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
    Schema::create('riwayats', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pengajuan_id')->constrained('pengajuans')->onDelete('cascade');
        $table->string('status');
        $table->text('keterangan')->nullable();
        $table->string('file_revisi')->nullable();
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
        Schema::dropIfExists('riwayats');
    }
};
