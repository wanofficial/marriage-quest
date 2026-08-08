
<div class="max-w-5xl mx-auto space-y-6">

    {{-- ========================================================= --}}
    {{-- HERO --}}
    {{-- ========================================================= --}}

    <div
        class="
            relative
            overflow-hidden
            rounded-3xl
            bg-gradient-to-br
            from-rose-500
            via-pink-500
            to-fuchsia-500
            p-6
            sm:p-8
            text-white
            shadow-xl
        "
    >

        {{-- DECORATION --}}
        <div
            class="
                pointer-events-none
                absolute
                -right-16
                -top-20
                h-56
                w-56
                rounded-full
                bg-white/10
                blur-3xl
            "
        ></div>

        <div
            class="
                pointer-events-none
                absolute
                -bottom-20
                -left-16
                h-48
                w-48
                rounded-full
                bg-rose-300/20
                blur-3xl
            "
        ></div>


        {{-- CONTENT --}}
        <div
            class="
                relative
                flex
                flex-col
                sm:flex-row
                sm:items-center
                sm:justify-between
                gap-6
            "
        >

            <div class="flex items-center gap-4">

                {{-- ICON --}}
                <div
                    class="
                        flex
                        h-16
                        w-16
                        shrink-0
                        items-center
                        justify-center
                        rounded-3xl
                        bg-white/20
                        backdrop-blur-sm
                        ring-1
                        ring-white/20
                    "
                >
                    <x-icons.heart class="h-8 w-8" />
                </div>


                {{-- TEXT --}}
                <div>

                    <p
                        class="
                            text-sm
                            font-medium
                            text-rose-100
                        "
                    >
                        Your Love Story
                    </p>

                    <h1
                        class="
                            mt-1
                            text-3xl
                            sm:text-4xl
                            font-bold
                            tracking-tight
                        "
                    >
                        Wedding Journey
                    </h1>

                    <p
                        class="
                            mt-2
                            text-sm
                            sm:text-base
                            text-rose-100
                        "
                    >
                        Your journey to forever starts here ❤️
                    </p>

                </div>

            </div>


            {{-- STATUS --}}
            <div
                class="
                    inline-flex
                    w-fit
                    items-center
                    gap-2
                    rounded-full
                    bg-white/15
                    px-4
                    py-2
                    text-sm
                    font-semibold
                    backdrop-blur-sm
                    ring-1
                    ring-white/20
                "
            >

                <span
                    class="
                        h-2
                        w-2
                        rounded-full
                        bg-emerald-300
                    "
                ></span>

                Journey Active

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- COUPLE --}}
    {{-- ========================================================= --}}

    <div
        class="
            overflow-hidden
            rounded-3xl
            border
            border-slate-100
            bg-white
            p-6
            shadow-sm
        "
    >

        <div
            class="
                flex
                flex-col
                sm:flex-row
                sm:items-center
                sm:justify-between
                gap-5
            "
        >

            {{-- COUPLE INFO --}}
            <div>

                <p
                    class="
                        text-sm
                        font-medium
                        text-slate-400
                    "
                >
                    Couple
                </p>

                <h2
                    class="
                        mt-2
                        text-2xl
                        font-bold
                        text-slate-800
                    "
                >
                    {{ $couple->owner->name }}

                    <span class="mx-1 text-rose-400">
                        ❤️
                    </span>

                    {{ $couple->partner?->name ?? 'Waiting Partner' }}
                </h2>

                <p
                    class="
                        mt-2
                        text-sm
                        text-slate-500
                    "
                >
                    Build your wedding dream together, one step at a time.
                </p>

            </div>


            {{-- COUPLE ICON --}}
            <div
                class="
                    flex
                    h-14
                    w-14
                    shrink-0
                    items-center
                    justify-center
                    rounded-2xl
                    bg-rose-50
                    text-rose-500
                "
            >
                <x-icons.heart class="h-7 w-7" />
            </div>

        </div>


        {{-- INVITE CODE --}}
        <div
            class="
                mt-6
                rounded-2xl
                border
                border-dashed
                border-rose-200
                bg-rose-50/70
                p-4
            "
        >

            <div
                class="
                    flex
                    flex-col
                    sm:flex-row
                    sm:items-center
                    sm:justify-between
                    gap-3
                "
            >

                <div>

                    <p
                        class="
                            text-xs
                            font-semibold
                            uppercase
                            tracking-wider
                            text-rose-400
                        "
                    >
                        Invite Code
                    </p>

                    <p
                        class="
                            mt-1
                            text-sm
                            text-slate-500
                        "
                    >
                        Share this code with your partner.
                    </p>

                </div>


                <div
                    class="
                        rounded-xl
                        bg-white
                        px-5
                        py-3
                        text-center
                        font-bold
                        tracking-[0.25em]
                        text-rose-500
                        shadow-sm
                    "
                >
                    {{ $couple->invite_code }}
                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- MEMBERS --}}
    {{-- ========================================================= --}}

    <div
        class="
            rounded-3xl
            border
            border-slate-100
            bg-white
            p-6
            shadow-sm
        "
    >

        <div
            class="
                flex
                items-center
                justify-between
            "
        >

            <div>

                <h2
                    class="
                        text-lg
                        font-bold
                        text-slate-800
                    "
                >
                    Members
                </h2>

                <p
                    class="
                        mt-1
                        text-sm
                        text-slate-500
                    "
                >
                    The people building this journey together.
                </p>

            </div>


            <div
                class="
                    flex
                    h-10
                    w-10
                    items-center
                    justify-center
                    rounded-xl
                    bg-blue-50
                    text-blue-500
                "
            >
                <span class="text-sm font-bold">
                    {{ $couple->members->count() }}
                </span>
            </div>

        </div>


        <div
            class="
                mt-5
                grid
                grid-cols-1
                sm:grid-cols-2
                gap-3
            "
        >

            @foreach($couple->members as $member)

                <div
                    class="
                        group
                        flex
                        items-center
                        justify-between
                        rounded-2xl
                        border
                        border-slate-100
                        bg-slate-50
                        p-4
                        transition-all
                        duration-300
                        hover:-translate-y-0.5
                        hover:border-rose-100
                        hover:bg-rose-50/40
                    "
                >

                    <div class="flex items-center gap-3">

                        {{-- AVATAR --}}
                        <div
                            class="
                                flex
                                h-11
                                w-11
                                shrink-0
                                items-center
                                justify-center
                                rounded-full
                                bg-gradient-to-br
                                from-rose-400
                                to-pink-500
                                text-sm
                                font-bold
                                text-white
                                shadow-sm
                            "
                        >
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>


                        {{-- INFO --}}
                        <div>

                            <p
                                class="
                                    font-semibold
                                    text-slate-800
                                "
                            >
                                {{ $member->name }}
                            </p>

                            <p
                                class="
                                    mt-0.5
                                    text-xs
                                    text-slate-500
                                "
                            >
                                {{ ucfirst($member->pivot->role) }}
                            </p>

                        </div>

                    </div>


                    {{-- STATUS --}}
                    <span
                        class="
                            rounded-full
                            bg-emerald-50
                            px-3
                            py-1
                            text-xs
                            font-semibold
                            text-emerald-600
                        "
                    >
                        Active
                    </span>

                </div>

            @endforeach

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- WEDDING FUND --}}
    {{-- ========================================================= --}}

    @php

        $goal = $couple->goals->first();

        $current = $goal?->current_amount ?? 0;

        $target = $goal?->target_amount ?? 0;

        $progress = $target > 0
            ? min(
                round(($current / $target) * 100),
                100
            )
            : 0;

        $remaining = max(
            $target - $current,
            0
        );

    @endphp


    <div
        class="
            relative
            overflow-hidden
            rounded-3xl
            bg-gradient-to-br
            from-emerald-500
            to-teal-600
            p-6
            sm:p-7
            text-white
            shadow-xl
            shadow-emerald-500/20
        "
    >

        {{-- DECORATION --}}
        <div
            class="
                pointer-events-none
                absolute
                -right-16
                -top-16
                h-48
                w-48
                rounded-full
                bg-white/10
                blur-3xl
            "
        ></div>


        <div
            class="
                relative
                flex
                flex-col
                sm:flex-row
                sm:items-start
                sm:justify-between
                gap-5
            "
        >

            {{-- TITLE --}}
            <div>

                <div class="flex items-center gap-2">

                    <div
                        class="
                            flex
                            h-10
                            w-10
                            items-center
                            justify-center
                            rounded-xl
                            bg-white/15
                        "
                    >
                        <x-icons.wallet class="h-5 w-5" />
                    </div>

                    <div>

                        <p
                            class="
                                text-xs
                                font-medium
                                uppercase
                                tracking-wider
                                text-emerald-100
                            "
                        >
                            Shared Goal
                        </p>

                        <h2
                            class="
                                text-xl
                                font-bold
                            "
                        >
                            Wedding Fund
                        </h2>

                    </div>

                </div>

            </div>


            {{-- PERCENTAGE --}}
            <div
                class="
                    w-fit
                    rounded-2xl
                    bg-white/15
                    px-4
                    py-2
                    backdrop-blur-sm
                "
            >

                <p
                    class="
                        text-xs
                        text-emerald-100
                    "
                >
                    Progress
                </p>

                <p class="text-xl font-bold">
                    {{ $progress }}%
                </p>

            </div>

        </div>


        {{-- CURRENT AMOUNT --}}
        <div class="relative mt-7">

            <p
                class="
                    text-sm
                    text-emerald-100
                "
            >
                Saved Together
            </p>

            <p
                class="
                    mt-1
                    text-3xl
                    sm:text-4xl
                    font-bold
                    tracking-tight
                "
            >
                Rp {{ number_format($current, 0, ',', '.') }}
            </p>

        </div>


        {{-- PROGRESS --}}
        <div class="relative mt-6">

            <div
                class="
                    h-3
                    overflow-hidden
                    rounded-full
                    bg-white/20
                "
            >

                <div
                    class="
                        h-full
                        rounded-full
                        bg-white
                        transition-all
                        duration-700
                    "
                    style="width: {{ $progress }}%;"
                ></div>

            </div>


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

                <span>
                    Rp {{ number_format($target, 0, ',', '.') }}
                </span>

            </div>

        </div>


        {{-- FOOTER --}}
        <div
            class="
                relative
                mt-6
                flex
                flex-col
                sm:flex-row
                sm:items-center
                sm:justify-between
                gap-3
                border-t
                border-white/10
                pt-5
            "
        >

            <div>

                <p
                    class="
                        text-xs
                        text-emerald-100
                    "
                >
                    Remaining
                </p>

                <p
                    class="
                        mt-1
                        font-bold
                    "
                >
                    Rp {{ number_format($remaining, 0, ',', '.') }}
                </p>

            </div>


            <div
                class="
                    inline-flex
                    items-center
                    gap-2
                    text-sm
                    font-medium
                    text-emerald-100
                "
            >

                <x-icons.heart class="h-4 w-4 text-white" />

                Saving together, growing together

            </div>

        </div>

    </div>

</div>

