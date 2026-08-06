<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('foto_ktp')->nullable()->after('photo');
            $table->string('selfie_ktp')->nullable()->after('foto_ktp');
            $table->date('tanggal_lahir')->nullable()->after('selfie_ktp');
            $table->enum('status_verifikasi', ['pending', 'disetujui', 'ditolak'])->default('pending')->after('tanggal_lahir');
            $table->text('verifikasi_catatan')->nullable()->after('status_verifikasi');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'foto_ktp',
                'selfie_ktp',
                'tanggal_lahir',
                'status_verifikasi',
                'verifikasi_catatan',
            ]);
        });
    }
};
