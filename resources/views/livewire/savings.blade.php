@php

    $goal = $couple?->goals?->first();

    $transactions = $couple?->transactions ?? [];


    $current = $goal?->current_amount ?? 0;

    $target = $goal?->target_amount ?? 0;


    $progress = $target > 0
        ? min(round(($current / $target) * 100),100)
        : 0;


    $remaining = max(
        $target - $current,
        0
    );

@endphp


<div
    class="relative"
    wire:keydown.escape="closeModal"
>


{{-- SUCCESS MESSAGE --}}
@if(session()->has('success'))

<div
class="
mb-5
rounded-2xl
bg-emerald-50
border
border-emerald-100
text-emerald-600
p-4
flex
items-center
gap-3
"
>

<div
class="
w-8
h-8
rounded-full
bg-emerald-500
text-white
flex
items-center
justify-center
"
>
✓
</div>


<div>

<p class="font-semibold">
{{ session('success') }}
</p>

<p class="text-sm">
Your wedding fund is growing <x-icons.rocket class="w-5 h-5"/>
</p>

</div>


</div>

@endif



{{-- ERROR MESSAGE --}}
@if(session()->has('error'))

<div
class="
mb-5
rounded-2xl
bg-red-50
border
border-red-100
text-red-600
p-4
"
>

{{ session('error') }}

</div>

@endif



{{-- CONTENT --}}
<div class="space-y-8">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="flex items-center gap-4">

        <div
            class="
                w-14
                h-14
                rounded-2xl
                bg-emerald-50
                text-emerald-500
                flex
                items-center
                justify-center
                shrink-0
            "
        >
            <x-icons.wallet class="w-8 h-8" />
        </div>

        <div>

            <h1
                class="
                    text-3xl
                    font-bold
                    text-slate-800
                "
            >
                Savings Journey
            </h1>

            <p class="text-slate-500 mt-1 flex items-center gap-1">
                Building your dream wedding step by step
                <x-icons.heart class="w-5 h-5 text-rose-500" />
            </p>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- HERO SAVINGS CARD --}}
    {{-- ========================================================= --}}

<div
    class="
        group
        relative
        overflow-hidden
        rounded-3xl
        bg-gradient-to-br
        from-emerald-500
        to-emerald-600
        p-6
        text-white
        shadow-xl
        transition-all
        duration-500
        hover:-translate-y-1
        hover:shadow-2xl
        hover:shadow-emerald-500/20
    "
>

    {{-- ===================================================== --}}
    {{-- DECORATIVE BACKGROUND --}}
    {{-- ===================================================== --}}

    <div
        class="
            pointer-events-none
            absolute
            -right-20
            -top-20
            h-64
            w-64
            rounded-full
            bg-white/10
            blur-3xl
            transition-all
            duration-700
            group-hover:scale-125
            group-hover:bg-white/15
        "
    ></div>


    <div
        class="
            pointer-events-none
            absolute
            -bottom-24
            -left-20
            h-56
            w-56
            rounded-full
            bg-emerald-300/10
            blur-3xl
            transition-all
            duration-700
            group-hover:scale-125
        "
    ></div>


    {{-- ===================================================== --}}
    {{-- HERO HEADER --}}
    {{-- ===================================================== --}}

    <div
        class="
            relative
            flex
            items-start
            justify-between
            gap-4
        "
    >

        <div>

            <p
                class="
                    text-sm
                    text-emerald-100
                    transition-transform
                    duration-300
                    group-hover:translate-x-1
                "
            >
                Wedding Fund
            </p>


            {{-- AMOUNT --}}

            <h2
                class="
                    mt-2
                    text-4xl
                    font-bold
                    tracking-tight
                    transition-all
                    duration-300
                    group-hover:translate-x-1
                "
            >
                Rp {{ number_format($current, 0, ',', '.') }}
            </h2>


            <p
                class="
                    mt-2
                    flex
                    items-center
                    gap-1
                    text-sm
                    text-emerald-100
                "
            >

                <span>
                    Your dream wedding journey
                </span>

                <x-icons.heart
                    class="
                        h-4
                        w-4
                        text-white
                        transition-all
                        duration-300
                        group-hover:scale-125
                        group-hover:text-rose-200
                    "
                />

            </p>

        </div>

{{-- ================================================= --}}
{{-- PROGRESS BADGE --}}
{{-- ================================================= --}}

<div
    class="
        relative
        shrink-0
        overflow-hidden
        rounded-full
        bg-white/20
        px-4
        py-2
        font-bold
        backdrop-blur
        shadow-lg
        shadow-emerald-900/10
        transition-all
        duration-300
        group-hover:scale-110
    "
>

    {{-- SOFT GLOW --}}

    <div
        class="
            absolute
            inset-0
            rounded-full
            bg-white/10
            animate-pulse
        "
    ></div>


    {{-- SHINE --}}

    <div
        class="
            absolute
            inset-y-0
            -left-12
            w-8
            rotate-12
            bg-white/40
            blur-sm
            animate-[shine_2.5s_ease-in-out_infinite]
        "
    ></div>


    {{-- CONTENT --}}

    <span
        class="
            relative
            z-10
            inline-flex
            items-center
            gap-1
        "
    >

        <span
            class="
                text-white/80
                text-xs
            "
        >
            Progress
        </span>

        <span
            class="
                text-white
                text-base
            "
        >
            {{ $progress }}%
        </span>

    </span>

</div>

    </div>


    {{-- ===================================================== --}}
    {{-- PROGRESS --}}
    {{-- ===================================================== --}}

    <div class="relative mt-10">


        {{-- ================================================= --}}
        {{-- COUPLE RUNNER --}}
        {{-- ================================================= --}}

        <div class="relative h-14">

            <div
                class="
                    absolute
                    bottom-0
                    -translate-x-1/2
                    transition-all
                    duration-1000
                    ease-out
                "
                style="left: {{ min($progress, 100) }}%;"
            >

                <div
                    class="
                        relative
                        h-12
                        w-16
                        select-none
                        transition-transform
                        duration-300
                        group-hover:scale-110
                    "
                >

                    <x-icons.couple-runner
                        class="h-full w-full"
                    />


                    {{-- SMALL GLOW --}}

                    <div
                        class="
                            pointer-events-none
                            absolute
                            -bottom-1
                            left-1/2
                            h-2
                            w-10
                            -translate-x-1/2
                            rounded-full
                            bg-white/30
                            blur-md
                        "
                    ></div>

                </div>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- PROGRESS HEADER --}}
        {{-- ================================================= --}}

        <div
            class="
                mb-2
                flex
                items-center
                justify-between
                text-sm
                text-emerald-100
            "
        >

            <span class="font-medium">
                Progress
            </span>

            <span class="font-semibold">
                Rp {{ number_format($target, 0, ',', '.') }}
            </span>

        </div>


        {{-- ================================================= --}}
        {{-- PROGRESS BAR --}}
        {{-- ================================================= --}}

        <div
            class="
                relative
                h-4
                overflow-hidden
                rounded-full
                bg-white/20
                shadow-inner
            "
        >

            {{-- PROGRESS --}}

            <div
                class="
                    relative
                    h-full
                    rounded-full
                    bg-white
                    transition-all
                    duration-1000
                    ease-out
                "
                style="width: {{ min($progress, 100) }}%;"
            >

                {{-- PROGRESS SHINE --}}

                <div
                    class="
                        absolute
                        inset-y-0
                        -left-16
                        w-16
                        skew-x-[-20deg]
                        bg-emerald-100/60
                        blur-sm
                        transition-all
                        duration-1000
                        group-hover:left-[120%]
                    "
                ></div>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- PROGRESS INFO --}}
        {{-- ================================================= --}}

        <div
            class="
                mt-2
                flex
                items-center
                justify-between
                text-xs
                text-emerald-100
            "
        >

            <span>
                Rp {{ number_format($current, 0, ',', '.') }}
            </span>

            <span
                class="
                    font-bold
                    transition-transform
                    duration-300
                    group-hover:scale-110
                "
            >
                {{ $progress }}%
            </span>

        </div>

    </div>


    {{-- ===================================================== --}}
    {{-- REMAINING --}}
    {{-- ===================================================== --}}

    <div
        class="
            relative
            mt-6
            flex
            items-center
            justify-between
            border-t
            border-white/10
            pt-5
            text-sm
            text-emerald-100
        "
    >

        <span
            class="
                transition-transform
                duration-300
                group-hover:translate-x-1
            "
        >
            Remaining
        </span>


        <span
            class="
                font-bold
                text-white
                transition-all
                duration-300
                group-hover:scale-105
            "
        >
            Rp {{ number_format($remaining, 0, ',', '.') }}
        </span>

    </div>

</div>


    {{-- ========================================================= --}}
    {{-- ACTION BUTTONS --}}
    {{-- ========================================================= --}}

    <div
        class="
            grid
            grid-cols-1
            md:grid-cols-2
            gap-5
        "
    >

        {{-- ADD SAVING --}}

        <button
            wire:click="openModal"
            class="
                group
                relative
                overflow-hidden
                rounded-3xl
                bg-gradient-to-br
                from-emerald-500
                to-emerald-600
                p-5
                text-white
                shadow-lg
                shadow-emerald-500/30
                transition-all
                duration-300
                hover:-translate-y-1
                hover:shadow-xl
            "
        >

            {{-- DECORATION --}}

            <div
                class="
                    absolute
                    right-0
                    top-0
                    w-24
                    h-24
                    rounded-full
                    bg-white/10
                    translate-x-8
                    -translate-y-8
                "
            ></div>


            <div
                class="
                    relative
                    flex
                    items-center
                    justify-between
                    gap-4
                "
            >

                <div class="flex items-center gap-4">

                    {{-- ICON --}}

                    <div
                        class="
                            relative
                            w-14
                            h-14
                            rounded-2xl
                            bg-white/20
                            backdrop-blur
                            flex
                            items-center
                            justify-center
                            group-hover:scale-110
                            transition
                            shrink-0
                        "
                    >

                        <x-icons.wallet-plus class="w-7 h-7" />

                        <div
                            class="
                                absolute
                                -right-1
                                -bottom-1
                                w-5
                                h-5
                                rounded-full
                                bg-white
                                text-emerald-600
                                text-xs
                                font-bold
                                flex
                                items-center
                                justify-center
                            "
                        >
                            +
                        </div>

                    </div>


                    {{-- TEXT --}}

                    <div class="text-left">

                        <p class="font-bold text-lg">
                            Add Saving
                        </p>

                        <p class="text-sm text-emerald-100 mt-1">
                            Grow your wedding fund
                        </p>

                    </div>

                </div>


                {{-- ARROW --}}

                <div
                    class="
                        w-9
                        h-9
                        rounded-xl
                        bg-white/20
                        flex
                        items-center
                        justify-center
                        group-hover:translate-x-1
                        transition
                        shrink-0
                    "
                >

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="2"
                        stroke="currentColor"
                        class="w-5 h-5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"
                        />
                    </svg>

                </div>

            </div>

        </button>


        {{-- SET TARGET --}}

        <button
            wire:click="openTargetModal"
            class="
                group
                relative
                overflow-hidden
                rounded-3xl
                bg-white
                border
                border-blue-100
                p-5
                text-blue-600
                shadow-sm
                transition-all
                duration-300
                hover:-translate-y-1
                hover:bg-blue-50
                hover:shadow-lg
            "
        >

            {{-- DECORATION --}}

            <div
                class="
                    absolute
                    right-0
                    top-0
                    w-24
                    h-24
                    rounded-full
                    bg-blue-100/50
                    blur-2xl
                "
            ></div>


            <div
                class="
                    relative
                    flex
                    items-center
                    gap-4
                "
            >

                {{-- ICON --}}

                <div
                    class="
                        w-14
                        h-14
                        rounded-2xl
                        bg-blue-100
                        flex
                        items-center
                        justify-center
                        group-hover:scale-110
                        transition-transform
                        duration-300
                        shrink-0
                    "
                >

                    <x-icons.target class="w-7 h-7" />

                </div>


                {{-- TEXT --}}

                <div class="text-left">

                    <p class="font-bold text-lg text-blue-600">
                        Set Target
                    </p>

                    <p class="text-xs text-blue-400 mt-1">
                        Plan your dream wedding
                    </p>

                </div>

            </div>

        </button>

    </div>


    {{-- ========================================================= --}}
    {{-- ANALYTICS --}}
    {{-- ========================================================= --}}
<div
    class="
        grid
        grid-cols-1
        sm:grid-cols-2
        xl:grid-cols-5
        gap-5
    "
>

    {{-- TOTAL SAVED --}}
    <x-ui.card>

        <div
            class="
                group
                relative
                overflow-hidden
                transition-all
                duration-300
                hover:-translate-y-1
                hover:shadow-xl
            "
        >

            {{-- Decorative --}}
            <div
                class="
                    absolute
                    -right-8
                    -top-8
                    w-24
                    h-24
                    rounded-full
                    bg-emerald-100/50
                    transition-transform
                    duration-500
                    group-hover:scale-150
                "
            ></div>

            <div class="relative flex justify-between items-start">

                <div>

                    <p class="text-sm text-slate-500">
                        Total Saved
                    </p>

                    <h3 class="text-2xl font-bold mt-3 text-slate-800">
                        Rp {{ number_format($totalSavings ?? $current, 0, ',', '.') }}
                    </h3>

                    <p class="text-xs text-emerald-500 mt-2 font-medium">
                        Your wedding fund
                    </p>

                </div>

                <div
                    class="
                        w-11
                        h-11
                        rounded-2xl
                        bg-emerald-50
                        text-emerald-500
                        flex
                        items-center
                        justify-center
                        transition-all
                        duration-300
                        group-hover:scale-110
                        group-hover:rotate-6
                    "
                >
                    <x-icons.wallet class="w-6 h-6" />
                </div>

            </div>

        </div>

    </x-ui.card>


    {{-- THIS MONTH --}}
    <x-ui.card>

        <div
            class="
                group
                relative
                overflow-hidden
                transition-all
                duration-300
                hover:-translate-y-1
                hover:shadow-xl
            "
        >

            <div
                class="
                    absolute
                    -right-8
                    -top-8
                    w-24
                    h-24
                    rounded-full
                    bg-blue-100/50
                    transition-transform
                    duration-500
                    group-hover:scale-150
                "
            ></div>

            <div class="relative flex justify-between items-start">

                <div>

                    <p class="text-sm text-slate-500">
                        This Month
                    </p>

                    <h3 class="text-2xl font-bold mt-3 text-slate-800">
                        Rp {{ number_format($thisMonthSaving ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="text-xs text-blue-500 mt-2 font-medium">
                        Monthly progress
                    </p>

                </div>

                <div
                    class="
                        w-11
                        h-11
                        rounded-2xl
                        bg-blue-50
                        text-blue-500
                        flex
                        items-center
                        justify-center
                        transition-all
                        duration-300
                        group-hover:scale-110
                        group-hover:-rotate-6
                    "
                >
                    <x-icons.chart class="w-6 h-6" />
                </div>

            </div>

        </div>

    </x-ui.card>


    {{-- WEDDING TARGET --}}
    <x-ui.card>

        <div
            class="
                group
                relative
                overflow-hidden
                transition-all
                duration-300
                hover:-translate-y-1
                hover:shadow-xl
            "
        >

            <div
                class="
                    absolute
                    -right-8
                    -top-8
                    w-24
                    h-24
                    rounded-full
                    bg-violet-100/50
                    transition-transform
                    duration-500
                    group-hover:scale-150
                "
            ></div>

            <div class="relative flex justify-between items-start">

                <div>

                    <p class="text-sm text-slate-500">
                        Wedding Target
                    </p>

                    <h3 class="text-xl font-bold mt-3 text-slate-800">
                        Rp {{ number_format($target, 0, ',', '.') }}
                    </h3>

<p class="text-xs text-violet-500 mt-2 font-medium">
    {{ $progress }}% completed
</p>

@if ($weddingDate)

    <div
        class="
            mt-3
            flex
            items-center
            gap-2
            text-xs
            text-slate-500
        "
    >

        <x-icons.calendar
            class="
                w-4
                h-4
                text-violet-500
            "
        />

        <span>
            {{ \Carbon\Carbon::parse($weddingDate)->format('d M Y') }}
        </span>

    </div>

@endif


                </div>

                <button
                    wire:click="openTargetModal"
                    class="
                        w-11
                        h-11
                        rounded-2xl
                        bg-violet-50
                        text-violet-500
                        flex
                        items-center
                        justify-center
                        transition-all
                        duration-300
                        hover:bg-violet-100
                        group-hover:scale-110
                        group-hover:rotate-6
                    "
                >
                    <x-icons.target class="w-6 h-6" />
                </button>

            </div>

        </div>

    </x-ui.card>


    {{-- SAVING STREAK --}}
    <x-ui.card>

        <div
            class="
                group
                relative
                overflow-hidden
                transition-all
                duration-300
                hover:-translate-y-1
                hover:shadow-xl
            "
        >

            <div
                class="
                    absolute
                    -right-8
                    -top-8
                    w-24
                    h-24
                    rounded-full
                    bg-orange-100/60
                    transition-transform
                    duration-500
                    group-hover:scale-150
                "
            ></div>

            <div class="relative flex items-start justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Saving Streak
                    </p>

                    <div class="flex items-baseline gap-2 mt-3">

                        <h3
                            class="
                                text-2xl
                                font-bold
                                text-slate-800
                            "
                        >
                            {{ $savingStreak }}
                        </h3>

                        <span class="text-sm font-medium text-slate-500">
                            {{ $savingStreak == 1 ? 'Day' : 'Days' }}
                        </span>

                    </div>

                    @if ($savingStreak > 0)

                        <p class="text-xs text-orange-500 mt-2 font-medium">
                            🔥 Keep the streak going!
                        </p>

                    @else

                        <p class="text-xs text-slate-400 mt-2">
                            Start saving today
                        </p>

                    @endif

                </div>

                <div
                    class="
                        w-11
                        h-11
                        rounded-2xl
                        bg-orange-50
                        text-orange-500
                        flex
                        items-center
                        justify-center
                        transition-all
                        duration-300
                        group-hover:scale-110
                        group-hover:-rotate-6
                    "
                >

                    <x-icons.fire class="w-6 h-6" />

                </div>

            </div>

        </div>

    </x-ui.card>


    {{-- XP --}}
    <x-ui.card>

        <div
            class="
                group
                relative
                overflow-hidden
                transition-all
                duration-300
                hover:-translate-y-1
                hover:shadow-xl
            "
        >

            <div
                class="
                    absolute
                    -right-8
                    -top-8
                    w-24
                    h-24
                    rounded-full
                    bg-yellow-100/60
                    transition-transform
                    duration-500
                    group-hover:scale-150
                "
            ></div>

<div class="relative flex items-start justify-between">

    <div>

        <p class="text-sm font-medium text-slate-500">
            XP Earned
        </p>

        <div class="flex items-baseline gap-2 mt-3">

            <h3
                class="
                    text-2xl
                    font-bold
                    text-slate-800
                "
            >
                {{ number_format($xp) }}
            </h3>

            <span class="text-sm font-medium text-slate-500">
                XP
            </span>

        </div>

        <p class="text-xs text-yellow-500 mt-2 font-medium">
            ⭐ Keep completing your savings!
        </p>

    </div>

    <div
        class="
            w-11
            h-11
            rounded-2xl
            bg-yellow-50
            text-yellow-500
            flex
            items-center
            justify-center
            transition-all
            duration-300
            group-hover:scale-110
            group-hover:rotate-6
        "
    >

        <x-icons.star class="w-6 h-6" />

    </div>

</div>

        </div>

    </x-ui.card>

</div>


    {{-- ========================================================= --}}
    {{-- TRANSACTION HISTORY --}}
    {{-- ========================================================= --}}

    <x-ui.card>

        <div class="flex justify-between items-center">

            <div>

                <h2 class="font-bold text-lg text-slate-800">
                    Transaction History
                </h2>

                <p class="text-sm text-slate-500">
                    Your saving activities
                </p>

            </div>

        </div>


        <div class="mt-6 space-y-4">

            @forelse($transactions as $transaction)

                <div
                    class="
                        flex
                        flex-col
                        sm:flex-row
                        sm:items-center
                        sm:justify-between
                        gap-4
                        bg-slate-50
                        rounded-2xl
                        p-4
                    "
                >

                    {{-- USER INFO --}}

                    <div class="flex items-center gap-3">

                        <div
                            class="
                                w-11
                                h-11
                                rounded-full
                                bg-emerald-50
                                text-emerald-600
                                flex
                                items-center
                                justify-center
                                font-bold
                                shrink-0
                            "
                        >
                            {{ strtoupper(substr($transaction->user?->name ?? 'U', 0, 1)) }}
                        </div>


                        <div>

                            <p class="font-semibold text-slate-800">
                                {{ $transaction->note ?? 'Saving' }}
                            </p>

                            <div
                                class="
                                    flex
                                    flex-wrap
                                    items-center
                                    gap-2
                                    text-sm
                                    text-slate-500
                                "
                            >

                                <span>
                                    {{ $transaction->user?->name ?? 'Unknown' }}
                                </span>

                                <span class="hidden sm:inline">
                                    •
                                </span>

                                <span>
                                    {{ $transaction->transaction_date?->format('d M Y') }}
                                </span>

                            </div>

                        </div>

                    </div>


                    {{-- RIGHT SIDE --}}

                    <div
                        class="
                            flex
                            items-center
                            justify-between
                            sm:justify-end
                            gap-4
                        "
                    >

                        {{-- AMOUNT --}}

                        <div class="text-right">

                            <p
                                class="
                                    font-bold
                                    text-emerald-500
                                    text-sm
                                    sm:text-base
                                "
                            >
                                + Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </p>

                            <p class="text-xs text-slate-400">
                                Saving
                            </p>

                        </div>


                        {{-- ACTION --}}

                        <div class="flex gap-2">

                            <button
                                wire:click="editSaving({{ $transaction->id }})"
                                class="
                                    w-9
                                    h-9
                                    rounded-xl
                                    bg-blue-50
                                    text-blue-500
                                    flex
                                    items-center
                                    justify-center
                                    hover:bg-blue-100
                                    transition
                                "
                            >

                                <x-icons.edit class="w-5 h-5" />

                            </button>


                            <button
                                wire:click="openDeleteModal({{ $transaction->id }})"
                                class="
                                    w-9
                                    h-9
                                    rounded-xl
                                    bg-red-50
                                    text-red-500
                                    flex
                                    items-center
                                    justify-center
                                    hover:bg-red-100
                                    transition
                                "
                            >

                                <x-icons.trash class="w-5 h-5" />

                            </button>

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-10">

                    <x-icons.wallet
                        class="
                            w-12
                            h-12
                            mx-auto
                            mb-3
                            text-slate-300
                        "
                    />

                    <p class="text-slate-500">
                        Start your wedding journey 💍
                    </p>

                    <p class="text-xs text-slate-400 mt-1">
                        Add your first saving to begin.
                    </p>

                </div>

            @endforelse

        </div>

    </x-ui.card>

</div>





{{-- ================= MODAL Add savings ================= --}}

@if($showModal)

<div
class="
fixed
inset-0
z-[99999]
flex
items-center
justify-center
px-4
"
>


{{-- BACKDROP --}}
<div
class="
absolute
inset-0
bg-black/60
backdrop-blur-sm
"
wire:click="closeModal"
>
</div>





{{-- MODAL BOX --}}
<div
class="
relative
z-10
w-full
max-w-md
max-h-[90vh]
rounded-3xl
bg-white
shadow-2xl
overflow-hidden
flex
flex-col
"
>



{{-- HEADER --}}
<div
class="
flex
items-center
justify-between

px-6
pt-6
pb-4

border-b
border-slate-100

shrink-0
"
>


<div
class="
flex
items-center
gap-3
"
>


<div
class="
w-12
h-12
rounded-2xl
bg-emerald-50
text-emerald-500
flex
items-center
justify-center
"
>

<x-icons.wallet-plus
class="w-6 h-6"
/>

</div>


<div>

<h2
class="
text-xl
font-bold
text-slate-800
"
>

Add Saving

</h2>


<p
class="
text-sm
text-slate-500
"
>

Grow your wedding fund 💍

</p>


</div>


</div>




<button
wire:click="closeModal"
type="button"
class="
w-10
h-10
rounded-full
bg-slate-100
hover:bg-slate-200
transition
"
>

✕

</button>


</div>





{{-- CONTENT SCROLL --}}
<div
class="
flex-1
min-h-0
overflow-y-auto

px-6
py-5

space-y-5
"
>


{{-- AMOUNT --}}

<div>

<label
class="
text-sm
font-semibold
text-slate-600
"
>
Amount
</label>


<div class="relative mt-2">


<span
class="
absolute
left-4
top-1/2
-translate-y-1/2
text-slate-400
font-semibold
"
>
Rp
</span>


<input

wire:model="amount"

type="number"

placeholder="500000"

class="
w-full
rounded-2xl
border
border-slate-200

pl-12
pr-4
py-3

outline-none

focus:ring-4
focus:ring-emerald-500/10

focus:border-emerald-500
"

/>


</div>


@error('amount')

<p class="text-sm text-red-500 mt-2">
{{ $message }}
</p>

@enderror


</div>







{{-- NOTE --}}

<div>

<label
class="
text-sm
font-semibold
text-slate-600
"
>
Note
</label>


<textarea

wire:model="note"

placeholder="Example: Bonus Project, Salary, Side Job"

class="
mt-2

w-full

h-28

rounded-2xl

border
border-slate-200

px-4
py-3

resize-none

outline-none

focus:ring-4
focus:ring-emerald-500/10

focus:border-emerald-500
"

></textarea>



@error('note')

<p class="text-sm text-red-500 mt-2">
{{ $message }}
</p>

@enderror


</div>






{{-- PROOF IMAGE --}}

<div>

<label
class="
text-sm
font-semibold
text-slate-700
"
>
Saving Proof
</label>



<div
class="
mt-3
relative

rounded-3xl

border-2
border-dashed
border-slate-200

bg-slate-50

p-5

text-center

hover:border-emerald-400

transition
"
>


<input

type="file"

wire:model="proofImage"

accept="image/*"

class="
absolute
inset-0

w-full
h-full

opacity-0

cursor-pointer
"

/>



<div
class="
flex
flex-col
items-center
gap-3
"
>


<div
class="
w-14
h-14

rounded-2xl

bg-emerald-100

text-emerald-500

flex
items-center
justify-center
"
>

<x-icons.upload
class="w-7 h-7"
/>

</div>



<p
class="
font-semibold
text-slate-700
"
>
Upload proof image
</p>


<p
class="
text-sm
text-slate-400
"
>
PNG, JPG up to 5MB
</p>


</div>


</div>





@if($proofImage)

<div
class="
mt-5
rounded-3xl

border
border-slate-200

p-4
"
>


<div
class="
flex
justify-between
mb-3
"
>


<div>

<p class="font-semibold text-slate-700">
Preview
</p>

<p class="text-xs text-slate-400">
{{ $proofImage->getClientOriginalName() }}
</p>

</div>



<button

type="button"

wire:click="$set('proofImage',null)"

class="text-red-500 text-sm"

>
Remove
</button>


</div>




<img

src="{{ $proofImage->temporaryUrl() }}"

class="
w-full
h-56
rounded-2xl
object-cover
"

/>


</div>

@endif



<x-input-error
:messages="$errors->get('proofImage')"
/>


</div>



</div>






{{-- FOOTER --}}

<div
class="
px-6
py-4

border-t
border-slate-100

shrink-0
"
>



<button
    wire:click="saveSaving"
    wire:loading.attr="disabled"
    wire:target="saveSaving"
    type="button"
    class="
        group
        relative
        w-full
        overflow-hidden
        rounded-2xl
        bg-gradient-to-r
        from-emerald-500
        to-emerald-600
        px-5
        py-3.5
        text-white
        font-semibold
        shadow-lg
        shadow-emerald-500/20
        transition-all
        duration-300
        hover:from-emerald-600
        hover:to-emerald-700
        hover:shadow-xl
        hover:shadow-emerald-500/30
        active:scale-[0.98]
        disabled:cursor-not-allowed
        disabled:opacity-60
        disabled:hover:shadow-lg
    "
>

    {{-- SHINE EFFECT --}}
    <span
        class="
            absolute
            inset-0
            -translate-x-full
            bg-gradient-to-r
            from-transparent
            via-white/20
            to-transparent
            transition-transform
            duration-700
            group-hover:translate-x-full
        "
    ></span>


    {{-- NORMAL STATE --}}
    <span
        wire:loading.remove
        wire:target="saveSaving"
        class="
            relative
            flex
            items-center
            justify-center
            gap-2
        "
    >

        <x-icons.wallet-plus
            class="
                w-5
                h-5
                transition-transform
                duration-300
                group-hover:scale-110
            "
        />

        <span>
            Save Saving
        </span>

    </span>


    {{-- LOADING STATE --}}
    <span
        wire:loading
        wire:target="saveSaving"
        class="
            relative
            flex
            items-center
            justify-center
            gap-2
        "
    >

        <svg
            class="
                w-5
                h-5
                animate-spin
            "
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
        >

            <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
            ></circle>

            <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
            ></path>

        </svg>

        <span>
            Saving...
        </span>

    </span>

</button>



</div>




</div>


</div>


@endif

{{-- RESET MODAL --}}

@if($showResetModal)

<div
class="
fixed
inset-0
z-[99999]
flex
items-center
justify-center
px-4
"
>


{{-- BACKDROP --}}
<div
class="
absolute
inset-0
bg-black/60
backdrop-blur-sm
"
wire:click="closeResetModal"
>
</div>





{{-- MODAL --}}
<div
class="
relative
z-10
w-full
max-w-md
rounded-3xl
bg-white
p-6
shadow-2xl
"
>





{{-- ICON --}}

<div
class="
mx-auto
w-16
h-16
rounded-3xl
bg-red-50
text-red-500
flex
items-center
justify-center
"
>

<x-icons.refresh
class="w-8 h-8"
/>

</div>







{{-- TITLE --}}

<h2
class="
mt-6
text-xl
font-bold
text-center
text-slate-800
"
>

Reset Wedding Fund?

</h2>




<p
class="
mt-3
text-center
text-sm
text-slate-500
leading-relaxed
"
>

All saving data will be permanently deleted.
Your wedding fund progress will return to

<span
class="
font-semibold
text-red-500
"
>

Rp 0

</span>

.

</p>








{{-- WARNING BOX --}}

<div
class="
mt-5
rounded-2xl
bg-red-50
border
border-red-100
p-4
"
>


<div
class="
flex
gap-3
"
>


<div
class="
text-red-500
text-xl
"
>

<x-icons.info class="w-5 h-5"/>

</div>



<div>


<p
class="
text-sm
font-semibold
text-red-600
"
>

Warning

</p>


<p
class="
text-xs
text-red-500
mt-1
"
>

Transaction history and saving records cannot be recovered.

</p>



</div>



</div>


</div>








{{-- ACTION BUTTON --}}

<div
class="
grid
grid-cols-2
gap-3
mt-6
"
>



<button

wire:click="closeResetModal"

class="
rounded-2xl
bg-slate-100
py-3
font-semibold
text-slate-600
hover:bg-slate-200
transition
"

>

Cancel

</button>







<button

wire:click="resetSavings"

wire:loading.attr="disabled"

class="
rounded-2xl
bg-red-500
hover:bg-red-600
py-3
font-semibold
text-white
transition
disabled:opacity-50
"

>


<span wire:loading.remove>

Reset Fund

</span>



<span wire:loading>

Resetting...

</span>



</button>




</div>





</div>


</div>


@endif

{{-- TARGET MODAL --}}

@if($showTargetModal)

<div
class="
fixed
inset-0
z-[99999]
flex
items-center
justify-center
px-4
"
>


{{-- BACKDROP --}}
<div
class="
absolute
inset-0
bg-black/50
backdrop-blur-sm
"
wire:click="closeTargetModal"
>
</div>




{{-- MODAL BOX --}}
<div
class="
relative
w-full
max-w-md
rounded-3xl
bg-white
p-6
shadow-2xl
"
>



{{-- HEADER --}}

<div
class="
flex
justify-between
items-start
mb-6
"
>


<div
class="
flex
items-center
gap-3
"
>


<div
class="
w-12
h-12
rounded-2xl
bg-blue-50
text-blue-500
flex
items-center
justify-center
"
>

<x-icons.target
class="w-6 h-6"
/>

</div>



<div>


<h2
class="
text-xl
font-bold
text-slate-800
"
>

Wedding Target

</h2>


<p
class="
text-sm
text-slate-500
"
>

Plan your dream wedding fund

</p>


</div>


</div>




<button

wire:click="closeTargetModal"

class="
w-10
h-10
rounded-full
bg-slate-100
text-slate-500
hover:bg-slate-200
transition
"

>

✕

</button>


</div>





{{-- INPUT --}}

<label
class="
text-sm
font-semibold
text-slate-600
"
>

Target Amount

</label>



<div
class="
relative
mt-2
"
>


<span
class="
absolute
left-4
top-3.5
text-slate-400
font-semibold
"
>

Rp

</span>



<input

wire:model="targetAmount"

type="number"

placeholder="Rp.1000.000    "

class="
w-full
rounded-2xl
border-slate-200
pl-12
px-4
py-3
text-slate-800
font-semibold
focus:border-blue-500
focus:ring-4
focus:ring-blue-500/10
transition
"

/>


</div>





@error('targetAmount')

<div
class="
mt-3
rounded-xl
bg-red-50
text-red-500
text-sm
px-4
py-3
"
>

{{ $message }}

</div>

@enderror





{{-- INFO CARD --}}

<div
class="
mt-5
rounded-2xl
bg-blue-50
p-4
"
>


<div
class="
flex
gap-3
"
>


<div
class="
text-blue-500
"
>

<x-icons.info
class="w-5 h-5"
/>

</div>



<p
class="
text-sm
text-blue-600
"
>

Set your wedding saving goal.
You can update this target anytime.

</p>


</div>


</div>






{{-- BUTTON --}}

<button
    wire:click="saveTarget"
    wire:loading.attr="disabled"
    class="
        group
        relative
        mt-4
        w-full
        overflow-hidden
        rounded-2xl
        bg-gradient-to-br
        from-blue-500
        to-blue-600
        p-3.5
        text-white
        shadow-md
        shadow-blue-500/20
        transition-all
        duration-300
        hover:-translate-y-0.5
        hover:shadow-lg
        disabled:cursor-not-allowed
        disabled:opacity-70
    "
>


    {{-- DECORATIVE CIRCLE --}}
    <div
        class="
            absolute
            right-0
            top-0
            h-20
            w-20
            translate-x-8
            -translate-y-8
            rounded-full
            bg-white/10
        "
    ></div>


    {{-- CONTENT --}}
    <div
        class="
            relative
            flex
            items-center
            justify-between
            gap-3
        "
    >

        {{-- LEFT --}}
        <div class="flex items-center gap-3">

            {{-- ICON --}}
            <div
                class="
                    relative
                    flex
                    h-11
                    w-11
                    shrink-0
                    items-center
                    justify-center
                    rounded-xl
                    bg-white/20
                    backdrop-blur
                    transition
                    duration-300
                    group-hover:scale-105
                "
            >

                <x-icons.target class="h-6 w-6" />

                {{-- SMALL TARGET --}}
                <div
                    class="
                        absolute
                        -bottom-1
                        -right-1
                        flex
                        h-4
                        w-4
                        items-center
                        justify-center
                        rounded-full
                        bg-white
                        text-[9px]
                        font-bold
                        text-blue-600
                    "
                >
                    ✓
                </div>

            </div>


            {{-- TEXT --}}
            <div class="text-left">

                {{-- NORMAL --}}
                <span
                    wire:loading.remove
                    wire:target="saveTarget"
                >
                    <p class="text-base font-bold leading-tight">
                        Save Target
                    </p>

                    <p class="mt-0.5 text-xs text-blue-100">
                        Set your wedding goal
                    </p>
                </span>


                {{-- LOADING --}}
                <span
                    wire:loading
                    wire:target="saveTarget"
                >
                    <p class="text-base font-bold leading-tight">
                        Saving...
                    </p>

                    <p class="mt-0.5 text-xs text-blue-100">
                        Updating your target
                    </p>
                </span>

            </div>

        </div>


        {{-- ARROW --}}
        <div
            class="
                flex
                h-9
                w-9
                shrink-0
                items-center
                justify-center
                rounded-xl
                bg-white/20
                transition
                duration-300
                group-hover:translate-x-1
            "
        >

            {{-- NORMAL ARROW --}}
            <svg
                wire:loading.remove
                wire:target="saveTarget"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke="currentColor"
                class="h-4 w-4"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"
                />
            </svg>


            {{-- LOADING SPINNER --}}
            <svg
                wire:loading
                wire:target="saveTarget"
                class="h-4 w-4 animate-spin"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
            >
                <circle
                    class="opacity-25"
                    cx="12"
                    cy="12"
                    r="9"
                    stroke="currentColor"
                    stroke-width="3"
                />

                <path
                    class="opacity-90"
                    fill="currentColor"
                    d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"
                />
            </svg>

        </div>

    </div>

</button>





</div>



</div>


@endif

{{-- EDIT SAVING MODAL --}}

@if($showEditModal)

<div
    wire:key="edit-saving-modal"
    class="
    fixed
    inset-0
    z-[99999]
    flex
    items-center
    justify-center
    px-4
    "
>


{{-- BACKDROP --}}
<div
    class="
    absolute
    inset-0
    bg-black/60
    backdrop-blur-sm
    "
    wire:click="closeEditModal"
>
</div>




{{-- CONTENT --}}
<div
    class="
    relative
    z-10
    w-full
    max-w-md
    max-h-[90vh]
    rounded-3xl
    bg-white
    shadow-2xl
    overflow-hidden
    flex
    flex-col
    "
>





{{-- HEADER --}}
<div
    class="
    flex
    justify-between
    items-center
    px-6
    pt-6
    pb-4
    border-b
    border-slate-100
    shrink-0
    "
>


<div
    class="
    flex
    items-center
    gap-3
    "
>


<div
    class="
    w-12
    h-12
    rounded-2xl
    bg-blue-50
    text-blue-500
    flex
    items-center
    justify-center
    "
>

<x-icons.edit class="w-6 h-6"/>

</div>



<div>

<h2
class="
text-xl
font-bold
text-slate-800
"
>
Edit Saving
</h2>


<p
class="
text-sm
text-slate-500
"
>
Update your saving record
</p>


</div>


</div>




<button

type="button"

wire:click="closeEditModal"

class="
w-10
h-10
rounded-full
bg-slate-100
text-slate-500
hover:bg-slate-200
transition
"

>

✕

</button>


</div>








{{-- CONTENT SCROLL --}}
<div
class="
flex-1
min-h-0
overflow-y-auto
px-6
py-5
space-y-5
"
>





{{-- AMOUNT --}}

<div>

<label
class="
text-sm
font-semibold
text-slate-600
"
>
Saving Amount
</label>


<input

type="number"

wire:model.defer="editAmount"

placeholder="Example Rp.500.000"

class="
mt-2
w-full
rounded-2xl
border
border-slate-200
px-4
py-3
outline-none
focus:ring-4
focus:ring-blue-500/10
focus:border-blue-500
"

>



@error('editAmount')

<p
class="
text-sm
text-red-500
mt-2
"
>

{{ $message }}

</p>

@enderror


</div>









{{-- NOTE --}}

<div>

<label
class="
text-sm
font-semibold
text-slate-600
"
>
Note
</label>



<textarea

wire:model.defer="editNote"

placeholder="Example: Bonus project, Salary, Gift..."

class="
mt-2
w-full
rounded-2xl
border
border-slate-200
px-4
py-3
h-28
resize-none
outline-none
focus:ring-4
focus:ring-blue-500/10
focus:border-blue-500
"

></textarea>




@error('editNote')

<p
class="
text-sm
text-red-500
mt-2
"
>

{{ $message }}

</p>

@enderror


</div>









{{-- PROOF IMAGE --}}
<div class="mt-6">


<label
class="
text-sm
font-semibold
text-slate-700
"
>
Saving Proof
</label>




<div
class="
mt-3
relative
rounded-3xl
border-2
border-dashed
border-slate-200
bg-slate-50
p-5
text-center
hover:border-blue-400
hover:bg-blue-50/30
transition
"
>


<input

type="file"

wire:model="editProofImage"

accept="image/*"

class="
absolute
inset-0
w-full
h-full
opacity-0
cursor-pointer
"

/>



<div
class="
flex
flex-col
items-center
gap-3
"
>


<div
class="
w-14
h-14
rounded-2xl
bg-blue-100
text-blue-500
flex
items-center
justify-center
"
>

<x-icons.upload class="w-7 h-7"/>

</div>




<div>

<p
class="
font-semibold
text-slate-700
"
>
Upload new proof
</p>


<p
class="
text-sm
text-slate-400
mt-1
"
>
PNG, JPG up to 5MB
</p>


</div>


</div>


</div>


{{-- CURRENT IMAGE --}}
@if($oldProofImage && !$editProofImage)

<div
class="
mt-5
rounded-3xl
border
border-slate-200
bg-white
p-4
"
>


<div
class="
flex
items-center
justify-between
mb-3
"
>


<div>

<p
class="
text-sm
font-semibold
text-slate-700
"
>
Current Proof
</p>


<p
class="
text-xs
text-slate-400
"
>
Existing saving receipt
</p>


</div>


</div>




<img

src="{{ asset('storage/'.$oldProofImage) }}"

class="
w-full
h-56
rounded-2xl
object-cover
border
border-slate-100
"

/>


</div>

@endif







{{-- NEW IMAGE PREVIEW --}}
@if($editProofImage)

<div
class="
mt-5
rounded-3xl
border
border-blue-100
bg-blue-50/30
p-4
"
>


<div
class="
flex
items-center
justify-between
mb-3
"
>


<div>

<p
class="
text-sm
font-semibold
text-slate-700
"
>
New Preview
</p>


<p
class="
text-xs
text-slate-400
"
>
{{ $editProofImage->getClientOriginalName() }}
</p>


</div>




<button

type="button"

wire:click="$set('editProofImage', null)"

class="
text-sm
text-red-500
hover:text-red-600
"

>

Remove

</button>



</div>





<img

src="{{ $editProofImage->temporaryUrl() }}"

class="
w-full
h-56
rounded-2xl
object-cover
border
border-blue-100
"

/>



</div>

@endif






<x-input-error

:messages="$errors->get('editProofImage')"

class="mt-2"

/>



</div>









{{-- FOOTER --}}
<div
class="
px-6
py-4
border-t
border-slate-100
bg-white
shrink-0
"
>

<button
    type="button"
    wire:click="updateSaving"
    wire:loading.attr="disabled"
    wire:target="updateSaving"
    class="
        w-full
        flex
        items-center
        justify-center
        gap-2
        rounded-2xl
        bg-blue-500
        hover:bg-blue-600
        disabled:bg-blue-300
        disabled:cursor-not-allowed
        text-white
        py-3
        font-semibold
        shadow-sm
        hover:shadow-md
        active:scale-[0.98]
        transition-all
        duration-200
        focus:outline-none
        focus:ring-4
        focus:ring-blue-500/20
    "
>

    {{-- UPDATE --}}
    <span
        wire:loading.remove
        wire:target="updateSaving"
        class="flex items-center justify-center gap-2"
    >
        {{-- Pencil Icon --}}
        <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="2"
            stroke="currentColor"
            class="w-5 h-5"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M16.862 4.487a2.25 2.25 0 113.182 3.182L8.25 19.463 4 20l.537-4.25L16.862 4.487z"
            />
        </svg>

        <span>Update Saving</span>
    </span>


    {{-- LOADING --}}
    <span
        wire:loading
        wire:target="updateSaving"
        class="flex items-center justify-center gap-2"
    >
        {{-- Spinner --}}
        <svg
            class="w-5 h-5 animate-spin"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
        >
            <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
            ></circle>

            <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
            ></path>
        </svg>

        <span>Updating...</span>
    </span>

</button>




</div>






</div>

</div>


</div>


@endif



{{-- DELETE SAVING CONFIRMATION MODAL --}}

@if($showDeleteModal)

<div
class="
fixed
inset-0
z-[99999]
flex
items-center
justify-center
px-4
"
>


{{-- BACKDROP --}}
<div
class="
absolute
inset-0
bg-black/60
backdrop-blur-sm
"
wire:click="closeDeleteModal"
>
</div>





{{-- CONTENT --}}
<div
class="
relative
z-10
w-full
max-w-md
rounded-3xl
bg-white
p-6
shadow-2xl
"
>


{{-- ICON --}}

<div
class="
w-16
h-16
mx-auto
rounded-2xl
bg-red-50
text-red-500
flex
items-center
justify-center
"
>

<x-icons.trash
class="w-8 h-8"
/>

</div>





{{-- TITLE --}}

<h2
class="
text-xl
font-bold
text-center
text-slate-800
mt-5
"
>

Delete Saving?

</h2>



<p
class="
text-center
text-sm
text-slate-500
mt-3
leading-relaxed
"
>

This saving history will be permanently deleted.
Your wedding fund balance will also be adjusted.

</p>





{{-- WARNING BOX --}}

<div
class="
mt-5
rounded-2xl
bg-red-50
border
border-red-100
p-4
"
>

<div
class="
flex
gap-3
items-start
"
>

<div
class="
text-red-500
mt-0.5
"
>
<x-icons.info class="w-5 h-5"/>
</div>


<p
class="
text-sm
text-red-600
"
>

This action cannot be undone.

</p>


</div>

</div>





{{-- BUTTON --}}

<div
class="
grid
grid-cols-2
gap-3
mt-6
"
>



<button

wire:click="closeDeleteModal"

class="
rounded-xl
bg-slate-100
text-slate-600
py-3
font-semibold
hover:bg-slate-200
transition
"

>

Cancel

</button>






<button

wire:click="deleteSaving"

wire:loading.attr="disabled"

class="
rounded-xl
bg-red-500
text-white
py-3
font-semibold
hover:bg-red-600
transition
"

>


<span wire:loading.remove>

Delete

</span>


<span wire:loading>

Deleting...

</span>


</button>



</div>



</div>


</div>


@endif

</div>
