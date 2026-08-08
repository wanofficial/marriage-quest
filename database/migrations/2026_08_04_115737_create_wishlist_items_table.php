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
        Schema::create('wishlist_items', function (Blueprint $table) {

    $table->id();


    $table->foreignId('couple_id')
        ->constrained()
        ->cascadeOnDelete();


    $table->string('name');


    $table->string('category');


    $table->decimal(
        'target_price',
        12,
        2
    )
    ->default(0);


    $table->decimal(
        'saved_amount',
        12,
        2
    )
    ->default(0);


    $table->enum('status', [

        'planning',
        'saving',
        'completed'

    ])
    ->default('planning');


    $table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlist_items');
    }
};
