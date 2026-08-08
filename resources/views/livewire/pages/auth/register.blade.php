<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';


    public function register(): void
    {
        $validated = $this->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:'.User::class
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                Rules\Password::defaults()
            ],

        ]);


        $validated['password'] = Hash::make(
            $validated['password']
        );


        event(
            new Registered(
                $user = User::create($validated)
            )
        );


        Auth::login($user);


        $this->redirect(
            route('dashboard', absolute:false),
            navigate:true
        );
    }
};

?>


<div>


    {{-- HEADER --}}
    <div class="text-center">


        <div
            class="
            w-16
            h-16
            mx-auto
            rounded-2xl
            bg-rose-500
            flex
            items-center
            justify-center
            text-white
            "
        >

            <x-icons.heart
                class="w-8 h-8"
            />

        </div>



        <h2
            class="
            mt-6
            text-3xl
            font-bold
            text-slate-800
            "
        >
            Create Account
        </h2>



        <p
            class="
            mt-2
            text-slate-500
            "
        >
            Start your wedding journey ❤️
        </p>


    </div>




    {{-- FORM --}}
    <form
        wire:submit="register"
        class="mt-8 space-y-5"
    >



        {{-- NAME --}}
        <div>

            <label class="text-sm font-medium text-slate-700">
                Name
            </label>


            <input
                wire:model="name"

                type="text"

                autocomplete="name"

                class="
                mt-2
                w-full
                rounded-2xl
                border
                border-slate-200
                px-4
                py-3

                outline-none

                focus:border-rose-500

                focus:ring-4

                focus:ring-rose-500/10
                "
            >


            <x-input-error
                :messages="$errors->get('name')"
                class="mt-2"
            />

        </div>




        {{-- EMAIL --}}
        <div>

            <label class="text-sm font-medium text-slate-700">
                Email
            </label>


            <input
                wire:model="email"

                type="email"

                autocomplete="username"

                class="
                mt-2
                w-full
                rounded-2xl
                border
                border-slate-200
                px-4
                py-3

                outline-none

                focus:border-rose-500

                focus:ring-4

                focus:ring-rose-500/10
                "
            >


            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />

        </div>




        {{-- PASSWORD --}}
        <div x-data="{show:false}">


            <label class="text-sm font-medium text-slate-700">
                Password
            </label>



            <div class="relative mt-2">


                <input
                    wire:model="password"

                    :type="show ? 'text':'password'"

                    autocomplete="new-password"

                    class="
                    w-full
                    rounded-2xl
                    border
                    border-slate-200
                    px-4
                    py-3
                    pr-12

                    outline-none

                    focus:border-rose-500

                    focus:ring-4

                    focus:ring-rose-500/10
                    "
                >



                <button
                    type="button"

                    @click="show=!show"

                    class="
                    absolute
                    right-4
                    top-1/2
                    -translate-y-1/2
                    text-slate-400
                    hover:text-rose-500
                    "
                >


                    <x-icons.eye
                        x-show="!show"
                        class="w-5 h-5"
                    />


                    <x-icons.eye-off
                        x-show="show"
                        class="w-5 h-5"
                    />


                </button>


            </div>



            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>





        {{-- CONFIRM PASSWORD --}}
        <div>


            <label class="text-sm font-medium text-slate-700">
                Confirm Password
            </label>



            <input
                wire:model="password_confirmation"

                type="password"

                autocomplete="new-password"

                class="
                mt-2
                w-full
                rounded-2xl
                border
                border-slate-200
                px-4
                py-3

                outline-none

                focus:border-rose-500

                focus:ring-4

                focus:ring-rose-500/10
                "
            >


            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />


        </div>






        {{-- REGISTER BUTTON --}}
        <button
            type="submit"

            class="
            w-full
            rounded-2xl
            bg-rose-500
            hover:bg-rose-600
            text-white
            py-3
            font-semibold
            transition
            "
        >

            Register

        </button>





        {{-- LOGIN LINK --}}
        <div
            class="
            text-center
            text-sm
            pt-2
            "
        >

            <span class="text-slate-500">
                Already have account?
            </span>


            <a
                href="{{ route('login') }}"

                wire:navigate

                class="
                text-rose-500
                font-medium
                hover:text-rose-600
                "
            >

                Login

            </a>


        </div>



    </form>


</div>
