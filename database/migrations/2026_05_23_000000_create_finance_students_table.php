<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finance_students', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->unique();
            $table->string('nama');
            $table->string('program_studi');
            $table->json('mata_kuliah')->nullable();
            $table->string('status_akademik');
            $table->unsignedInteger('nilai_ukt');
            $table->string('status_tagihan');
            $table->json('riwayat_pembayaran')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->json('raw_payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_students');
    }
};