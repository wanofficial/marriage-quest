<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;


new #[Layout('layouts.guest')] class extends Component
{

    public LoginForm $form;


    public function login(): void
    {

        $this->validate();


        $this->form->authenticate();


        Session::regenerate();



        $this->redirectIntended(
            default: route('dashboard', absolute:false),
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
            Welcome Back
        </h2>



        <p
            class="
            mt-2

            text-slate-500
            "
        >
            Continue your wedding journey ❤️
        </p>


    </div>





    {{-- SESSION MESSAGE --}}
    <x-auth-session-status
        class="mt-6"
        :status="session('status')"
    />





    {{-- FORM --}}
    <form
        wire:submit="login"

        class="
        mt-8

        space-y-5
        "
    >



        {{-- EMAIL --}}
        <div>


            <label
                class="
                text-sm
                font-medium
                text-slate-700
                "
            >
                Email
            </label>



            <input

                wire:model="form.email"

                type="email"

                autocomplete="username"

                autofocus


                class="
                mt-2

                w-full

                rounded-2xl

                border
                border-slate-200

                px-4
                py-3

                outline-none

                transition

                focus:border-rose-500

                focus:ring-4

                focus:ring-rose-500/10
                "
            />



            <x-input-error
                :messages="$errors->get('form.email')"

                class="mt-2"
            />


        </div>






        {{-- PASSWORD --}}
        <div
            x-data="{show:false}"
        >


            <label
                class="
                text-sm
                font-medium
                text-slate-700
                "
            >
                Password
            </label>



            <div
                class="
                relative
                mt-2
                "
            >


                <input

                    wire:model="form.password"

                    :type="show ? 'text':'password'"

                    autocomplete="current-password"


                    class="
                    w-full

                    rounded-2xl

                    border
                    border-slate-200

                    px-4
                    py-3

                    pr-12

                    outline-none

                    transition

                    focus:border-rose-500

                    focus:ring-4

                    focus:ring-rose-500/10
                    "
                />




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

                :messages="$errors->get('form.password')"

                class="mt-2"

            />


        </div>








        {{-- REMEMBER --}}
        <label

            class="
            flex

            items-center

            gap-3

            text-sm

            text-slate-600
            "

        >


            <input

                wire:model="form.remember"

                type="checkbox"


                class="
                rounded

                border-slate-300

                text-rose-500

                focus:ring-rose-500
                "
            >



            Remember me


        </label>








        {{-- LOGIN BUTTON --}}
        <button

            type="submit"


            wire:loading.attr="disabled"


            class="
            w-full

            rounded-2xl

            bg-rose-500

            hover:bg-rose-600

            disabled:opacity-50

            text-white

            py-3

            font-semibold

            transition
            "
        >


            <span wire:loading.remove>
                Login
            </span>


            <span wire:loading>
                Loading...
            </span>


        </button>








        {{-- FOOTER --}}
        <div

            class="
            flex

            justify-between

            text-sm

            pt-3
            "

        >



            @if(Route::has('password.request'))


                <a

                    href="{{ route('password.request') }}"

                    wire:navigate

                    class="
                    text-slate-500

                    hover:text-rose-500
                    "
                >

                    Forgot Password?

                </a>


            @endif





            <a

                href="{{ route('register') }}"

                wire:navigate


                class="
                text-rose-500

                font-medium

                hover:text-rose-600
                "

            >

                Create Account

            </a>


        </div>




    </form>



</div>
