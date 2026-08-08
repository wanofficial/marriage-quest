<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Couple;
use Illuminate\Support\Str;

class CoupleSetup extends Component
{
    public $mode = 'create';

    public $targetAmount;

    public $inviteCode;


    /*
    |--------------------------------------------------------------------------
    | MOUNT
    |--------------------------------------------------------------------------
    */

    public function mount()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | USER SUDAH PUNYA COUPLE
        |--------------------------------------------------------------------------
        */

        if ($user->couples()->exists()) {
            return redirect()->route('dashboard');
        }
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE COUPLE
    |--------------------------------------------------------------------------
    */

    public function createCouple()
    {
        $this->validate([
            'targetAmount' => 'required|numeric|min:1000000',
        ]);

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | CEGAH DUPLICATE COUPLE
        |--------------------------------------------------------------------------
        */

        if ($user->couples()->exists()) {
            session()->flash(
                'error',
                'You already have a wedding journey.'
            );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | GENERATE UNIQUE INVITE CODE
        |--------------------------------------------------------------------------
        */

        do {
            $inviteCode = strtoupper(Str::random(8));
        } while (
            Couple::where('invite_code', $inviteCode)->exists()
        );


        /*
        |--------------------------------------------------------------------------
        | CREATE COUPLE
        |--------------------------------------------------------------------------
        */

        $couple = Couple::create([
            'owner_id' => $user->id,
            'invite_code' => $inviteCode,
        ]);


        /*
        |--------------------------------------------------------------------------
        | ADD OWNER AS MEMBER
        |--------------------------------------------------------------------------
        */

        $couple->members()->attach($user->id, [
            'role' => 'owner',
        ]);


        /*
        |--------------------------------------------------------------------------
        | CREATE WEDDING GOAL
        |--------------------------------------------------------------------------
        */

        $couple->goals()->create([
            'title' => 'Wedding Fund',
            'target_amount' => $this->targetAmount,
            'current_amount' => 0,
            'status' => 'active',
        ]);


        /*
        |--------------------------------------------------------------------------
        | SUCCESS
        |--------------------------------------------------------------------------
        */

        session()->flash(
            'success',
            'Wedding journey created successfully ❤️'
        );


        return redirect()->route('dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | JOIN COUPLE
    |--------------------------------------------------------------------------
    */

    public function joinCouple()
    {
        $this->validate([
            'inviteCode' => 'required|string|max:20',
        ]);


        $user = Auth::user();


        /*
        |--------------------------------------------------------------------------
        | CEGAH USER PUNYA COUPLE GANDA
        |--------------------------------------------------------------------------
        */

        if ($user->couples()->exists()) {
            session()->flash(
                'error',
                'You already have a wedding journey.'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | FIND COUPLE
        |--------------------------------------------------------------------------
        */

        $couple = Couple::where(
            'invite_code',
            strtoupper(trim($this->inviteCode))
        )->first();


        if (!$couple) {
            session()->flash(
                'error',
                'Invalid invite code.'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | CEK SUDAH MEMBER
        |--------------------------------------------------------------------------
        */

        if (
            $couple
                ->members()
                ->where('user_id', $user->id)
                ->exists()
        ) {
            session()->flash(
                'error',
                'You are already a member of this journey.'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | CEK PARTNER SUDAH ADA
        |--------------------------------------------------------------------------
        */

        if ($couple->partner_id) {
            session()->flash(
                'error',
                'This wedding journey already has a partner.'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | SET PARTNER
        |--------------------------------------------------------------------------
        */

        $couple->update([
            'partner_id' => $user->id,
        ]);


        /*
        |--------------------------------------------------------------------------
        | ADD PARTNER AS MEMBER
        |--------------------------------------------------------------------------
        */

        $couple->members()->attach($user->id, [
            'role' => 'partner',
        ]);


        /*
        |--------------------------------------------------------------------------
        | SUCCESS
        |--------------------------------------------------------------------------
        */

        session()->flash(
            'success',
            'You successfully joined the wedding journey ❤️'
        );


        return redirect()->route('dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | RENDER
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        return view('livewire.couple-setup');
    }
}
