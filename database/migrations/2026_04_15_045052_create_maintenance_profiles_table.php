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
        Schema::create('maintenance_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('level_pengalaman', ['Junior', 'Middle', 'Senior', 'Expert'])->default('Junior');
            $table->enum('status_ketersediaan', ['Tersedia', 'Sibuk', 'Cuti'])->default('Tersedia');
            $table->date('tanggal_bergabung');
            $table->integer('tiket_aktif_saat_ini')->default(0);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_profiles');
    }
};
