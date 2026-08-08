<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('couples', function (Blueprint $table) {

            $table->string('name')
                ->nullable()
                ->after('id');

            $table->date('wedding_date')
                ->nullable()
                ->after('invite_code');

            $table->bigInteger('target_budget')
                ->default(0)
                ->after('wedding_date');

            $table->text('description')
                ->nullable()
                ->after('target_budget');

        });
    }



    public function down(): void
    {
        Schema::table('couples', function (Blueprint $table) {

            $table->dropColumn([
                'name',
                'wedding_date',
                'target_budget',
                'description'
            ]);

        });
    }

};
