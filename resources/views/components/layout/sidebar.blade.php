<aside
    class="
        hidden lg:flex
        fixed
        inset-y-0
        left-0
        w-72
        flex-col
        bg-white
        border-r
        border-slate-200
        p-6
    "
>

    {{-- LOGO --}}
    <div>

        <h1 class="
            text-2xl
            font-bold
            text-rose-500
        ">
            ❤️ Marriage Quest
        </h1>

        <p class="
            text-sm
            text-slate-500
        ">
            Wedding Journey
        </p>

    </div>


    {{-- MENU --}}
    <nav class="mt-10 space-y-2 flex-1">


        {{-- DASHBOARD --}}
        <a href="/dashboard"
        class="
        flex
        items-center
        gap-3
        rounded-2xl
        px-4
        py-3
        transition
        {{ request()->is('dashboard')
            ? 'bg-rose-500 text-white shadow-lg shadow-rose-500/20'
            : 'text-slate-600 hover:bg-rose-50 hover:text-rose-500'
        }}
        "
        >

            <x-icons.home
            class="w-6 h-6"
            />

            <span class="font-semibold">
                Dashboard
            </span>

        </a>



        {{-- SAVINGS --}}
        <a href="/savings"
        class="
        flex
        items-center
        gap-3
        rounded-2xl
        px-4
        py-3
        transition
        {{ request()->is('savings')
            ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/20'
            : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-500'
        }}
        "
        >

            <x-icons.wallet
            class="w-6 h-6"
            />

            <span class="font-semibold">
                Savings
            </span>

        </a>




        {{-- QUEST --}}
        <a href="/quest"
        class="
        flex
        items-center
        gap-3
        rounded-2xl
        px-4
        py-3
        transition
        {{ request()->is('quest')
            ? 'bg-yellow-400 text-white shadow-lg shadow-yellow-400/20'
            : 'text-slate-600 hover:bg-yellow-50 hover:text-yellow-500'
        }}
        "
        >

            <x-icons.trophy
            class="w-6 h-6"
            />

            <span class="font-semibold">
                Quest
            </span>

        </a>




        {{-- WEDDING --}}
        <a href="/wedding"
        class="
        flex
        items-center
        gap-3
        rounded-2xl
        px-4
        py-3
        transition
        {{ request()->is('wedding')
            ? 'bg-pink-500 text-white shadow-lg shadow-pink-500/20'
            : 'text-slate-600 hover:bg-pink-50 hover:text-pink-500'
        }}
        "
        >

            <x-icons.ring
            class="w-6 h-6"
            />

            <span class="font-semibold">
                Wedding
            </span>

        </a>

{{-- COUPLE PROFILE --}}
<a
    href="{{ route('couple.profile') }}"
    class="
        flex
        items-center
        gap-3
        rounded-2xl
        px-4
        py-3
        transition
        {{ request()->routeIs('couple.profile')
            ? 'bg-violet-500 text-white shadow-lg shadow-violet-500/20'
            : 'text-slate-600 hover:bg-violet-50 hover:text-violet-500'
        }}
    "
>

    <x-icons.heart class="w-6 h-6"/>

    <span class="font-semibold">
        Couple Profile
    </span>

</a>





        {{-- CALENDAR --}}
        <a href="/calendar"
        class="
        flex
        items-center
        gap-3
        rounded-2xl
        px-4
        py-3
        transition
        {{ request()->is('calendar')
            ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/20'
            : 'text-slate-600 hover:bg-blue-50 hover:text-blue-500'
        }}
        "
        >

            <x-icons.calendar
            class="w-6 h-6"
            />

            <span class="font-semibold">
                Calendar
            </span>

        </a>






    </nav>



    {{-- LOGOUT --}}
    <div class="mt-auto">

        <x-logout-button />

    </div>


</aside>
