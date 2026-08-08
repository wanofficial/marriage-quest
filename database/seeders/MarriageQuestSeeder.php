<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Couple;
use App\Models\Goal;
use App\Models\Transaction;
use App\Models\Quest;
use App\Models\Achievement;
use App\Models\WeddingProfile;
use Illuminate\Support\Facades\Hash;

class MarriageQuestSeeder extends Seeder
{
    public function run(): void
    {


        /*
        |--------------------------------------------------------------------------
        | USER
        |--------------------------------------------------------------------------
        */

        $user = User::create([

            'name' => 'Ridwan',

            'email' => 'ridwan@test.com',

            'password' => Hash::make('password'),

            'level' => 5,

            'xp' => 2500,

            'streak' => 12,

        ]);





        /*
        |--------------------------------------------------------------------------
        | COUPLE
        |--------------------------------------------------------------------------
        */

        $couple = Couple::create([


            'owner_id' => $user->id,


            'partner_id' => null,


            'name' => 'Ridwan & Partner',


            'invite_code' => 'LOVE2026',


            'wedding_date' => '2027-07-15',


            'target_budget' => 100000000,


            'description' => 'Perjalanan menuju hari pernikahan',


            'status' => 'pending',


        ]);






        /*
        |--------------------------------------------------------------------------
        | GOAL
        |--------------------------------------------------------------------------
        */

        Goal::create([


            'couple_id' => $couple->id,


            'title' => 'Wedding Fund',


            'target_amount' => 100000000,


            'current_amount' => 25000000,


            'deadline' => '2027-07-01',


            'status' => 'active',


        ]);






        /*
        |--------------------------------------------------------------------------
        | TRANSACTION
        |--------------------------------------------------------------------------
        */

        Transaction::create([


            'couple_id' => $couple->id,


            'user_id' => $user->id,


            'amount' => 500000,


            'note' => 'Setoran awal',


            'transaction_date' => now(),


        ]);







        /*
        |--------------------------------------------------------------------------
        | QUEST
        |--------------------------------------------------------------------------
        */

        Quest::create([


            'title' => 'Menabung Hari Ini',


            'description' => 'Tambahkan tabungan hari ini',


            'type' => 'daily',


            'xp_reward' => 100,


            'is_active' => true,


        ]);


        WeddingProfile::create([

    'couple_id'=>$couple->id,

    'title'=>'Ridwan & Partner',

    'wedding_date'=>'2027-07-15',

    'description'=>'Perjalanan menuju hari pernikahan',

]);







        /*
        |--------------------------------------------------------------------------
        | ACHIEVEMENT
        |--------------------------------------------------------------------------
        */

        Achievement::create([


            'name' => 'First Deposit',


            'icon' => '🏆',


            'description' => 'Berhasil melakukan deposit pertama',


            'required_xp' => 100,


        ]);



    }
}
