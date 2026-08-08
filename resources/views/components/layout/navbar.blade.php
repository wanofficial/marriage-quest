{{-- ========================================================= --}}
{{-- NAVBAR --}}
{{-- ========================================================= --}}

<div
    class="
        relative
        pt-4
        sm:pt-5
    "
>

    {{-- ===================================================== --}}
    {{-- BACKGROUND DECORATION --}}
    {{-- ===================================================== --}}

    <div
        class="
            absolute
            -right-16
            -top-16
            w-40
            h-40
            rounded-full
            bg-emerald-100/50
            blur-3xl
            pointer-events-none
            z-0
        "
    ></div>

    <div
        class="
            absolute
            -left-16
            -bottom-20
            w-32
            h-32
            rounded-full
            bg-rose-100/30
            blur-3xl
            pointer-events-none
            z-0
        "
    ></div>


    {{-- ===================================================== --}}
    {{-- CONTENT --}}
    {{-- ===================================================== --}}

    <div
        class="
            relative
            z-10
            flex
            items-center
            justify-between
            gap-4
            px-5
            sm:px-6
            lg:px-8
        "
    >

        {{-- ================================================= --}}
        {{-- LEFT USER INFO --}}
        {{-- ================================================= --}}

        <div
            class="
                flex
                items-center
                gap-3
                min-w-0
            "
        >

            {{-- ================================================= --}}
            {{-- AVATAR + ACCOUNT MENU --}}
            {{-- ================================================= --}}

            <div
                x-data="{ open: false }"
                class="
                    relative
                    shrink-0
                "
            >

                {{-- AVATAR --}}

                <button
                    type="button"
                    @click="open = !open"
                    @click.outside="open = false"
                    :aria-expanded="open"
                    class="
                        relative
                        w-11
                        h-11
                        rounded-2xl
                        bg-gradient-to-br
                        from-emerald-400
                        to-emerald-600
                        text-white
                        flex
                        items-center
                        justify-center
                        font-bold
                        shadow-lg
                        shadow-emerald-500/20
                        shrink-0
                        overflow-hidden
                        transition-all
                        duration-300
                        hover:-translate-y-0.5
                        hover:scale-105
                        focus:outline-none
                        focus:ring-4
                        focus:ring-emerald-500/10
                    "
                >

                    <span
                        class="
                            relative
                            z-10
                            text-sm
                        "
                    >
                        {{ strtoupper(substr(auth()->user()->name ?? 'G', 0, 1)) }}
                    </span>

                </button>


                {{-- ================================================= --}}
                {{-- ACCOUNT DROPDOWN --}}
                {{-- ================================================= --}}

                <div
                    x-cloak
                    x-show="open"
                    x-transition
                    class="
                        absolute
                        left-0
                        top-full
                        mt-3
                        w-60
                        rounded-2xl
                        bg-white
                        border
                        border-slate-100
                        shadow-xl
                        shadow-slate-900/10
                        p-2
                        z-[9999]
                    "
                >

                    {{-- USER INFO --}}

                    <div
                        class="
                            px-3
                            py-2.5
                            mb-1
                            border-b
                            border-slate-100
                        "
                    >

                        <p
                            class="
                                text-sm
                                font-bold
                                text-slate-800
                                truncate
                            "
                        >
                            {{ auth()->user()->name ?? 'Guest' }}
                        </p>

                        <p class="text-xs text-slate-400">
                            My Account
                        </p>

                    </div>


                    {{-- LOGOUT --}}

                    <div
                        class="
                            rounded-xl
                            overflow-hidden
                            transition
                            hover:bg-red-50
                        "
                        @click="open = false"
                    >

                        <x-logout-button />

                    </div>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- USER INFO --}}
            {{-- ================================================= --}}

            <div class="min-w-0">

                <p
                    class="
                        font-bold
                        text-slate-800
                        truncate
                        text-sm
                        sm:text-base
                    "
                >
                    {{ auth()->user()->name ?? 'Guest' }}
                </p>

                <p
                    class="
                        text-xs
                        sm:text-sm
                        text-slate-500
                        flex
                        items-center
                        gap-1
                    "
                >

                    <span class="truncate">
                        Build your wedding dream
                    </span>

                    <x-icons.heart
                        class="
                            w-4
                            h-4
                            text-rose-500
                            shrink-0
                        "
                    />

                </p>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- RIGHT ACTION --}}
        {{-- ================================================= --}}

        <div
            class="
                flex
                items-center
                gap-2
                sm:gap-3
                shrink-0
            "
        >

            {{-- XP --}}

            <div
                class="
                    group
                    relative
                    overflow-hidden
                    flex
                    items-center
                    gap-2
                    rounded-2xl
                    bg-yellow-50
                    border
                    border-yellow-100
                    px-3
                    py-2
                    sm:px-4
                    sm:py-2.5
                    shadow-sm
                    transition-all
                    duration-300
                    hover:-translate-y-0.5
                    hover:shadow-md
                "
            >

                {{-- SHINE --}}

                <div
                    class="
                        pointer-events-none
                        absolute
                        inset-y-0
                        -left-10
                        w-6
                        rotate-12
                        bg-white/70
                        blur-sm
                        transition-all
                        duration-700
                        group-hover:left-[120%]
                    "
                ></div>


                {{-- STAR --}}

                <div
                    class="
                        relative
                        w-8
                        h-8
                        rounded-xl
                        bg-yellow-100
                        flex
                        items-center
                        justify-center
                        shrink-0
                        transition-all
                        duration-300
                        group-hover:scale-110
                        group-hover:rotate-6
                    "
                >

                    <x-icons.star
                        class="w-4 h-4 text-yellow-500"
                    />

                </div>


                {{-- DESKTOP XP --}}

                <div class="relative hidden sm:block">

                    <p
                        class="
                            text-[10px]
                            font-semibold
                            tracking-wide
                            text-yellow-500
                            leading-none
                        "
                    >
                        EXPERIENCE
                    </p>

                    <p
                        class="
                            text-sm
                            font-bold
                            text-yellow-700
                            leading-tight
                            mt-0.5
                        "
                    >
                        {{ number_format($xp) }} XP
                    </p>

                </div>


                {{-- MOBILE XP --}}

                <span
                    class="
                        relative
                        text-xs
                        font-bold
                        text-yellow-700
                        sm:hidden
                    "
                >
                    {{ number_format($xp) }} XP
                </span>

            </div>

        </div>

    </div>

</div>
