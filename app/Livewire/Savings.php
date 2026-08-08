<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;



class Savings extends Component
{

    use WithFileUploads;

    public $showModal = false;

    public $showTargetModal = false;

    public $targetAmount;

    public $amount;

    public $note;

    public $couple;

    public $totalSavings;
    public $monthlySavings;
    public $averageSaving;
    public $transactionCount;
    public $thisMonthSaving;
    public $showDeleteModal = false;
    public $deleteTransactionId;

    public $showEditModal = false;

    public $proofImage;

    public $editTransactionId;

    public $editAmount;

    public $editNote;

    public $editProofImage;

    public $oldProofImage;

    public $weddingDate;

    public $savingStreak = 0;

    public $showResetModal = false;

    public $current = 0;

    public $target = 0;

    public $progress = 0;

    public $remaining = 0;

    public $xp = 0;






    public function mount()
    {


        $this->loadCouple();

    }



private function loadCouple()
{
    $user = Auth::user()->fresh();

    // XP TERBARU
    $this->xp = (int) ($user->xp ?? 0);

    $this->couple = $user
        ->couples()
        ->with([
            'goals',
            'transactions.user'
        ])
        ->first();

    $transactions = $this->couple?->transactions ?? collect();

/*
|--------------------------------------------------------------------------
| SAVING STREAK
|--------------------------------------------------------------------------
*/

$savingDates = $transactions
    ->pluck('transaction_date')
    ->filter()
    ->map(fn ($date) => \Carbon\Carbon::parse($date)->toDateString())
    ->unique()
    ->sortDesc()
    ->values();

$streak = 0;
$checkDate = now()->startOfDay();

foreach ($savingDates as $date) {

    $savingDate = \Carbon\Carbon::parse($date)->startOfDay();

    if ($savingDate->equalTo($checkDate)) {

        $streak++;

        $checkDate->subDay();

    } elseif ($savingDate->lt($checkDate)) {

        break;
    }
}

$this->savingStreak = $streak;
    /*
    |--------------------------------------------------------------------------
    | SAVING DATA
    |--------------------------------------------------------------------------
    */


    $this->totalSavings = $transactions->sum('amount');



    $this->thisMonthSaving = $transactions
        ->whereBetween(
            'transaction_date',
            [
                now()->startOfMonth(),
                now()->endOfMonth()
            ]
        )
        ->sum('amount');



    $this->averageSaving = $transactions->count()
        ? round($transactions->avg('amount'))
        : 0;



    $this->transactionCount = $transactions->count();




    /*
    |--------------------------------------------------------------------------
    | GOAL DATA
    |--------------------------------------------------------------------------
    */


    $goal = $this->couple?->goals?->first();



    $this->current = $goal?->current_amount ?? 0;


    $this->target = $goal?->target_amount ?? 0;



    $this->progress = $this->target > 0

        ? min(
            round(
                ($this->current / $this->target) * 100
            ),
            100
        )

        : 0;



    $this->remaining = max(
        $this->target - $this->current,
        0
    );


}
// edit transaction saving
public function editSaving($id)
{

    $transaction = $this->couple
        ->transactions()
        ->where('id', $id)
        ->firstOrFail();



   $this->editTransactionId = $transaction->id;

    $this->editAmount = $transaction->amount;

    $this->editNote = $transaction->note;


    // image lama
    $this->oldProofImage = $transaction->proof_image;


    // reset upload baru
    $this->editProofImage = null;


    $this->showEditModal = true;

}




public function updateSaving()
{
    $this->validate([
        'editAmount' => 'required|numeric|min:1000',
        'editNote' => 'nullable|string|max:255',
        'editProofImage' => 'nullable|image|max:5120',
    ]);

    $transaction = $this->couple
        ->transactions()
        ->where('id', $this->editTransactionId)
        ->firstOrFail();

    $goal = $this->couple
        ->goals()
        ->first();

    /*
    |--------------------------------------------------------------------------
    | SIMPAN NOMINAL LAMA
    |--------------------------------------------------------------------------
    */

    $oldAmount = $transaction->amount;


    /*
    |--------------------------------------------------------------------------
    | UPDATE PROOF IMAGE
    |--------------------------------------------------------------------------
    */

    $imagePath = $transaction->proof_image;

    if ($this->editProofImage) {

        // Hapus gambar lama jika ada
        if ($transaction->proof_image) {

            $oldImage = storage_path(
                'app/public/' . $transaction->proof_image
            );

            if (file_exists($oldImage)) {
                unlink($oldImage);
            }

        }


        // Simpan gambar baru
        $imagePath = $this->editProofImage->store(
            'savings',
            'public'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE TRANSACTION
    |--------------------------------------------------------------------------
    */

    $transaction->update([

        'amount' => $this->editAmount,

        'note' => $this->editNote,

        'proof_image' => $imagePath,

    ]);


    /*
    |--------------------------------------------------------------------------
    | UPDATE CURRENT AMOUNT
    |--------------------------------------------------------------------------
    */

    if ($goal) {

        $difference = $this->editAmount - $oldAmount;

        $goal->increment(
            'current_amount',
            $difference
        );

    }


    /*
    |--------------------------------------------------------------------------
    | REFRESH DATA
    |--------------------------------------------------------------------------
    */

    $this->loadCouple();


    /*
    |--------------------------------------------------------------------------
    | RESET EDIT FORM
    |--------------------------------------------------------------------------
    */

    $this->reset([
        'editAmount',
        'editNote',
        'editProofImage',
        'oldProofImage',
        'editTransactionId',
    ]);


    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL
    |--------------------------------------------------------------------------
    */

    $this->showEditModal = false;


    /*
    |--------------------------------------------------------------------------
    | SUCCESS MESSAGE
    |--------------------------------------------------------------------------
    */

    session()->flash(
        'success',
        'Saving updated successfully '
    );
}
// delete saving
public function openDeleteModal($id)
{
    $this->deleteTransactionId = $id;
    $this->showDeleteModal = true;
}


public function closeDeleteModal()
{
    $this->showDeleteModal = false;
    $this->deleteTransactionId = null;
}

public function closeEditModal()
{

    $this->showEditModal=false;

}



// public function openResetModal()
// {
//     $this->showResetModal = true;
// }


// public function closeResetModal()
// {
//     $this->showResetModal = false;
// }



// // reset savings


// public function resetSavings()
// {
//     /*
//     |--------------------------------------------------------------------------
//     | GET COUPLE
//     |--------------------------------------------------------------------------
//     */

//     $couple = Auth::user()
//         ->couples()
//         ->first();


//     if (!$couple) {

//         session()->flash(
//             'error',
//             'Wedding profile not found'
//         );

//         return;
//     }


//     /*
//     |--------------------------------------------------------------------------
//     | RESET ALL TRANSACTIONS
//     |--------------------------------------------------------------------------
//     */

//     $couple
//         ->transactions()
//         ->delete();


//     /*
//     |--------------------------------------------------------------------------
//     | RESET WEDDING GOAL
//     |--------------------------------------------------------------------------
//     */

//     $goal = $couple
//         ->goals()
//         ->first();


//     if ($goal) {

//         $goal->update([
//             'current_amount' => 0,
//         ]);
//     }


//     /*
//     |--------------------------------------------------------------------------
//     | RESET XP
//     |--------------------------------------------------------------------------
//     */

//     Auth::user()->update([
//         'xp' => 0,
//     ]);


//     /*
//     |--------------------------------------------------------------------------
//     | REFRESH DATA
//     |--------------------------------------------------------------------------
//     */

//     $this->loadCouple();


//     /*
//     |--------------------------------------------------------------------------
//     | CLOSE MODAL
//     |--------------------------------------------------------------------------
//     */

//     $this->showResetModal = false;


//     /*
//     |--------------------------------------------------------------------------
//     | SUCCESS MESSAGE
//     |--------------------------------------------------------------------------
//     */

//     session()->flash(
//         'success',
//         'Wedding journey has been reset'
//     );
// }





public function openModal()
{
    $this->reset([
        'amount',
        'note',
        'proofImage',
    ]);

    $this->resetValidation();

    $this->showModal = true;
}



public function closeModal()
{
    $this->reset([
        'amount',
        'note',
        'proofImage',
    ]);

    $this->resetValidation();

    $this->showModal = false;
}





public function openTargetModal()
{

    $goal = $this->couple
        ?->goals()
        ->first();



    $this->targetAmount = $goal
        ? $goal->target_amount
        : null;



    $this->showTargetModal = true;

}



public function closeTargetModal()
{
    $this->showTargetModal = false;
}



public function saveTarget()
{

    $this->validate([

        'targetAmount' => 'required|numeric|min:1000000',

    ]);



    $couple = Auth::user()
        ->couples()
        ->first();



    if(!$couple)
    {

        session()->flash(
            'error',
            'Couple profile not found.'
        );


        return;

    }




    $goal = $couple
        ->goals()
        ->first();




    if($goal)
    {

        $goal->update([

            'target_amount'=>$this->targetAmount

        ]);

    }
    else
    {

       $couple
->goals()
->create([

'title'=>'Wedding Fund',

'target_amount'=>$this->targetAmount,

'current_amount'=>0,

'status'=>'active'

]);

    }




    $this->loadCouple();



    $this->reset([
        'targetAmount'
    ]);



    $this->showTargetModal = false;



    session()->flash(
        'success',
        'Wedding target updated 🎯'
    );

}



// SAVE SAVING
public function saveSaving()
{
    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    $this->validate([
        'amount' => 'required|numeric|min:1000',
        'note' => 'nullable|string|max:255',
        'proofImage' => 'nullable|image|max:5120',
    ]);


    /*
    |--------------------------------------------------------------------------
    | GET COUPLE
    |--------------------------------------------------------------------------
    */

    $couple = Auth::user()
        ->couples()
        ->first();


    if (!$couple) {

        session()->flash(
            'error',
            'Wedding couple profile not found.'
        );

        return;
    }


    /*
    |--------------------------------------------------------------------------
    | XP REWARD
    |--------------------------------------------------------------------------
    */

    $xpEarned = 20;


    /*
    |--------------------------------------------------------------------------
    | PROOF IMAGE
    |--------------------------------------------------------------------------
    */

    $imagePath = null;


    if ($this->proofImage) {

        $imagePath = $this->proofImage->store(
            'savings',
            'public'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE TRANSACTION
    |--------------------------------------------------------------------------
    */

    $couple->transactions()->create([

        'user_id' => Auth::id(),

        'type' => 'deposit',

        'amount' => $this->amount,

        'xp_earned' => $xpEarned,

        'category' => 'Wedding Fund',

        'note' => $this->note,

        'proof_image' => $imagePath,

        'transaction_date' => now(),

    ]);


    /*
    |--------------------------------------------------------------------------
    | UPDATE WEDDING GOAL
    |--------------------------------------------------------------------------
    */

    $goal = $couple
        ->goals()
        ->first();


    if ($goal) {

        $goal->increment(
            'current_amount',
            $this->amount
        );
    }


/*
|--------------------------------------------------------------------------
| ADD XP
|--------------------------------------------------------------------------
*/

$user = Auth::user();

$user->increment(
    'xp',
    $xpEarned
);

$user->refresh();

/*
|--------------------------------------------------------------------------
| UPDATE NAVBAR XP
|--------------------------------------------------------------------------
*/

$this->dispatch('xp-updated');


    /*
    |--------------------------------------------------------------------------
    | RESET FORM
    |--------------------------------------------------------------------------
    */

    $this->reset([
        'amount',
        'note',
        'proofImage',
    ]);

    $this->resetValidation();


    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL
    |--------------------------------------------------------------------------
    */

    $this->showModal = false;


    /*
    |--------------------------------------------------------------------------
    | REFRESH DATA
    |--------------------------------------------------------------------------
    */

    $this->loadCouple();


    /*
    |--------------------------------------------------------------------------
    | SUCCESS MESSAGE
    |--------------------------------------------------------------------------
    */

    session()->flash(
        'success',
        "Saving added successfully 🎉 +{$xpEarned} XP"
    );
}

// delete saving history

public function deleteSaving()
{
    if (!$this->deleteTransactionId) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | FIND TRANSACTION
    |--------------------------------------------------------------------------
    */

    $transaction = $this->couple
        ->transactions()
        ->where('id', $this->deleteTransactionId)
        ->firstOrFail();

    /*
    |--------------------------------------------------------------------------
    | GET XP FROM TRANSACTION
    |--------------------------------------------------------------------------
    */

    $xpEarned = (int) ($transaction->xp_earned ?? 0);

    /*
    |--------------------------------------------------------------------------
    | GET USER WHO MADE TRANSACTION
    |--------------------------------------------------------------------------
    */

    $user = \App\Models\User::find($transaction->user_id);

    /*
    |--------------------------------------------------------------------------
    | GET GOAL
    |--------------------------------------------------------------------------
    */

    $goal = $this->couple
        ->goals()
        ->first();

    /*
    |--------------------------------------------------------------------------
    | REDUCE WEDDING FUND
    |--------------------------------------------------------------------------
    */

    if ($goal) {
        $goal->current_amount = max(
            (float) $goal->current_amount -
            (float) $transaction->amount,
            0
        );

        $goal->save();
    }

    /*
    |--------------------------------------------------------------------------
    | REDUCE XP
    |--------------------------------------------------------------------------
    */

    if ($user && $xpEarned > 0) {

        $user->xp = max(
            (int) $user->xp - $xpEarned,
            0
        );

        $user->save();
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE TRANSACTION
    |--------------------------------------------------------------------------
    */

    $transaction->delete();

    /*
    |--------------------------------------------------------------------------
    | RESET DELETE STATE
    |--------------------------------------------------------------------------
    */

    $this->deleteTransactionId = null;
    $this->showDeleteModal = false;

    /*
    |--------------------------------------------------------------------------
    | REFRESH EVERYTHING
    |--------------------------------------------------------------------------
    */

    $this->loadCouple();

    /*
    |--------------------------------------------------------------------------
    | FORCE XP FROM DATABASE
    |--------------------------------------------------------------------------
    */

    $freshUser = Auth::user()->fresh();

    $this->xp = (int) ($freshUser->xp ?? 0);

    /*
    |--------------------------------------------------------------------------
    | UPDATE NAVBAR
    |--------------------------------------------------------------------------
    */

    $this->dispatch('xp-updated');

    /*
    |--------------------------------------------------------------------------
    | SUCCESS MESSAGE
    |--------------------------------------------------------------------------
    */

    session()->flash(
        'success',
        "Saving deleted successfully -{$xpEarned} XP"
    );
}
    public function render()
    {

         return view('livewire.savings',[
        'transactions'=>$this->couple?->transactions ?? collect()
    ]);

    }


}
