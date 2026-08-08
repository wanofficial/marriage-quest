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
        Schema::create('transactions', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | COUPLE
            |--------------------------------------------------------------------------
            */

            $table->foreignId('couple_id')
                ->constrained()
                ->cascadeOnDelete();


            /*
            |--------------------------------------------------------------------------
            | USER
            |--------------------------------------------------------------------------
            */

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();


            /*
            |--------------------------------------------------------------------------
            | TRANSACTION
            |--------------------------------------------------------------------------
            */

            $table->enum('type', [
                'deposit',
                'withdraw',
            ]);


            $table->decimal(
                'amount',
                12,
                2
            );


            $table->unsignedInteger('xp_earned')
                ->default(0);


            $table->string('category')
                ->nullable();


            $table->text('note')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | PROOF
            |--------------------------------------------------------------------------
            */

            $table->string('proof_image')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | DATE
            |--------------------------------------------------------------------------
            */

            $table->date('transaction_date');


            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
