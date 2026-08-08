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
Schema::create('couples', function (Blueprint $table) {

    $table->id();

    // Pemilik Wedding Room
    $table->foreignId('owner_id')
        ->constrained('users')
        ->cascadeOnDelete();

    // Pasangan (kosong sampai menerima undangan)
    $table->foreignId('partner_id')
        ->nullable()
        ->constrained('users')
        ->nullOnDelete();

    // Kode undangan
    $table->string('invite_code')->unique();

    // Status hubungan
    $table->enum('status', [
        'pending',
        'accepted',
        'rejected'
    ])->default('pending');

    $table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('couples');
    }
};
