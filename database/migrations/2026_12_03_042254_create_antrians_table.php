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
        Schema::create('antrians', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('poli_id')
                ->constrained('polis')
                ->restrictOnDelete();

            $table->date('tanggal_antrean');
            $table->unsignedInteger('nomor_antrean');

            $table->string('status')->default('menunggu');

            $table->timestamp('waktu_dipanggil')->nullable();
            $table->timestamp('waktu_selesai')->nullable();

            $table->timestamps();

            $table->unique([
                'poli_id',
                'tanggal_antrean',
                'nomor_antrean',
            ]);

            $table->index([
                'poli_id',
                'tanggal_antrean',
                'status',
            ]);

            $table->index([
                'user_id',
                'tanggal_antrean',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrians');
    }
};
