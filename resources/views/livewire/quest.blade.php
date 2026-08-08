<div>

    {{-- HEADER --}}
    <div class="flex items-center gap-3">

        <div
            class="
                flex
                h-11
                w-11
                items-center
                justify-center
                rounded-2xl
                bg-amber-50
                text-amber-500
            "
        >
            <x-icons.trophy class="h-6 w-6" />
        </div>

        <div>
            <h2 class="text-lg font-bold text-slate-800">
                Quests
            </h2>

            <p class="text-xs text-slate-400">
                Complete quests and earn XP
            </p>
        </div>

    </div>


    {{-- DAILY QUEST --}}
    <x-ui.card class="mt-4">

        <div class="flex items-center justify-between">

            <div class="flex items-center gap-3">

                <div
                    class="
                        flex
                        h-11
                        w-11
                        items-center
                        justify-center
                        rounded-2xl
                        bg-blue-50
                        text-blue-500
                    "
                >
                    <x-icons.calendar class="h-6 w-6" />
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Daily Quest
                    </h3>

                    <p class="text-xs text-slate-400">
                        Complete today's challenges
                    </p>
                </div>

            </div>

            <span
                class="
                    rounded-full
                    bg-blue-50
                    px-3
                    py-1
                    text-xs
                    font-bold
                    text-blue-500
                "
            >
                +100 XP
            </span>

        </div>

    </x-ui.card>


    {{-- WEEKLY QUEST --}}
    <x-ui.card class="mt-3">

        <div class="flex items-center justify-between">

            <div class="flex items-center gap-3">

                <div
                    class="
                        flex
                        h-11
                        w-11
                        items-center
                        justify-center
                        rounded-2xl
                        bg-emerald-50
                        text-emerald-500
                    "
                >
                    <x-icons.target class="h-6 w-6" />
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Weekly Quest
                    </h3>

                    <p class="text-xs text-slate-400">
                        Save Rp500.000 this week
                    </p>
                </div>

            </div>

            <span
                class="
                    rounded-full
                    bg-emerald-50
                    px-3
                    py-1
                    text-xs
                    font-bold
                    text-emerald-500
                "
            >
                +500 XP
            </span>

        </div>

    </x-ui.card>


    {{-- COUPLE QUEST --}}
    <x-ui.card class="mt-3">

        <div class="flex items-center justify-between">

            <div class="flex items-center gap-3">

                <div
                    class="
                        flex
                        h-11
                        w-11
                        items-center
                        justify-center
                        rounded-2xl
                        bg-rose-50
                        text-rose-500
                    "
                >
                    <x-icons.heart class="h-6 w-6" />
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Couple Quest
                    </h3>

                    <p class="text-xs text-slate-400">
                        Save and complete goals together
                    </p>
                </div>

            </div>

            <span
                class="
                    rounded-full
                    bg-rose-50
                    px-3
                    py-1
                    text-xs
                    font-bold
                    text-rose-500
                "
            >
                +50 XP
            </span>

        </div>

    </x-ui.card>


    {{-- MILESTONE QUEST --}}
    <x-ui.card class="mt-3">

        <div class="flex items-center justify-between">

            <div class="flex items-center gap-3">

                <div
                    class="
                        flex
                        h-11
                        w-11
                        items-center
                        justify-center
                        rounded-2xl
                        bg-purple-50
                        text-purple-500
                    "
                >
                    <x-icons.trophy class="h-6 w-6" />
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Milestone Quest
                    </h3>

                    <p class="text-xs text-slate-400">
                        Reach your wedding savings milestones
                    </p>
                </div>

            </div>

            <span
                class="
                    rounded-full
                    bg-purple-50
                    px-3
                    py-1
                    text-xs
                    font-bold
                    text-purple-500
                "
            >
                +100 XP
            </span>

        </div>

    </x-ui.card>

</div>
