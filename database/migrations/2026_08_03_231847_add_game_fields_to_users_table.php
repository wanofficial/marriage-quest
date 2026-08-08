<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->string('avatar')
                ->nullable()
                ->after('password');

            $table->unsignedInteger('level')
                ->default(1)
                ->after('avatar');

            $table->unsignedInteger('xp')
                ->default(0)
                ->after('level');

            $table->unsignedInteger('streak')
                ->default(0)
                ->after('xp');

        });
    }


    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'avatar',
                'level',
                'xp',
                'streak'
            ]);

        });
    }
};
