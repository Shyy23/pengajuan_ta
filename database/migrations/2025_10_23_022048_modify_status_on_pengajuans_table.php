<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Cara aman: hapus kolom lama, lalu buat ulang dengan enum baru
        Schema::table('pengajuans', function (Blueprint $table) {
            if (Schema::hasColumn('pengajuans', 'status')) {
                $table->dropColumn('status');
            }
        });

        Schema::table('pengajuans', function (Blueprint $table) {
            $table->enum('status', [
                'diajukan',
                'revisi',
                'proses',
                'disetujui',
                'ditandatangani',
                'selesai'
            ])->default('diajukan');
        });
    }

    public function down()
    {
        Schema::table('pengajuans', function (Blueprint $table) {
            if (Schema::hasColumn('pengajuans', 'status')) {
                $table->dropColumn('status');
            }

            $table->string('status')->default('diajukan');
        });
    }
};
