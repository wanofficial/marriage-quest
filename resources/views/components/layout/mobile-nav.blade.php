<div
class="
fixed
bottom-0
left-0
right-0
z-50
bg-white
border-t
border-slate-200
lg:hidden
shadow-[0_-4px_20px_rgba(0,0,0,0.05)]
"
>

<div
class="
grid
grid-cols-5
h-20
items-center
px-2
"
>

{{-- Dashboard --}}
<a
    href="/dashboard"
    class="
        flex
        flex-col
        items-center
        justify-center
        gap-1
        rounded-2xl
        h-14
        transition
        {{ request()->is('dashboard')
            ? 'bg-rose-50 text-rose-500'
            : 'text-slate-400 hover:text-rose-500 hover:bg-rose-50'
        }}
    "
>

    <x-icons.home
        class="w-6 h-6"
    />

    <span class="text-[11px] font-semibold">
        Home
    </span>

</a>



{{-- Savings --}}
<a
    href="/savings"
    class="
        flex
        flex-col
        items-center
        justify-center
        gap-1
        rounded-2xl
        h-14
        transition
        {{ request()->is('savings')
            ? 'bg-emerald-50 text-emerald-500'
            : 'text-slate-400 hover:text-emerald-500 hover:bg-emerald-50'
        }}
    "
>

    <x-icons.wallet
        class="w-6 h-6"
    />

    <span class="text-[11px] font-semibold">
        Savings
    </span>

</a>



{{-- Quest --}}
<a
    href="/quest"
    class="
        flex
        flex-col
        items-center
        justify-center
        gap-1
        rounded-2xl
        h-14
        transition
        {{ request()->is('quest')
            ? 'bg-yellow-50 text-yellow-500'
            : 'text-slate-400 hover:text-yellow-500 hover:bg-yellow-50'
        }}
    "
>

    <x-icons.trophy
        class="w-6 h-6"
    />

    <span class="text-[11px] font-semibold">
        Quest
    </span>

</a>



{{-- Couple Profile --}}
<a
    href="{{ route('couple.profile') }}"
    class="
        flex
        flex-col
        items-center
        justify-center
        gap-1
        rounded-2xl
        h-14
        transition
        {{ request()->routeIs('couple.profile')
            ? 'bg-violet-50 text-violet-500'
            : 'text-slate-400 hover:text-violet-500 hover:bg-violet-50'
        }}
    "
>

    <x-icons.heart
        class="w-6 h-6"
    />

    <span class="text-[11px] font-semibold">
        Couple
    </span>

</a>



{{-- Wedding --}}
<a
    href="/wedding"
    class="
        flex
        flex-col
        items-center
        justify-center
        gap-1
        rounded-2xl
        h-14
        transition
        {{ request()->is('wedding')
            ? 'bg-rose-50 text-rose-500'
            : 'text-slate-400 hover:text-rose-500 hover:bg-rose-50'
        }}
    "
>

    <x-icons.ring
        class="w-6 h-6"
    />

    <span class="text-[11px] font-semibold">
        Wedding
    </span>

</a>


</div>

</div>
