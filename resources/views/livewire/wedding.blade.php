<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-4">

        <div
            class="w-14 h-14 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-500"
        >
            <x-icons.ring class="w-8 h-8"/>
        </div>

        <div>

            <h1 class="text-3xl font-bold">
                Wedding Journey
            </h1>

            <p class="text-slate-500">
                Plan every milestone together
            </p>

        </div>

    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <x-ui.card>

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-sm text-slate-500">
                        Wedding Budget
                    </p>

                    <h2 class="text-3xl font-bold mt-2">
                        Rp 0
                    </h2>

                </div>

                <x-icons.wallet
                    class="w-8 h-8 text-emerald-500"
                />

            </div>

        </x-ui.card>

        <x-ui.card>

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-sm text-slate-500">
                        Guest Target
                    </p>

                    <h2 class="text-3xl font-bold mt-2">
                        0 Guests
                    </h2>

                </div>

                <x-icons.users
                    class="w-8 h-8 text-blue-500"
                />

            </div>

        </x-ui.card>

    </div>

    {{-- Progress --}}
    <x-ui.card>

        <div class="flex justify-between mb-4">

            <h2 class="font-semibold">
                Wedding Progress
            </h2>

            <span class="text-sm text-slate-500">
                0%
            </span>

        </div>

        <x-ui.progress-bar value="0"/>

    </x-ui.card>

    {{-- Checklist --}}
    <x-ui.card>

        <h2 class="text-lg font-semibold mb-5">
            Wedding Checklist
        </h2>

        <div class="space-y-4">

            <label class="flex items-center justify-between">

                <span>Lamaran</span>

                <input type="checkbox">

            </label>

            <label class="flex items-center justify-between">

                <span>Tentukan Budget</span>

                <input type="checkbox">

            </label>

            <label class="flex items-center justify-between">

                <span>Booking Gedung</span>

                <input type="checkbox">

            </label>

            <label class="flex items-center justify-between">

                <span>Catering</span>

                <input type="checkbox">

            </label>

            <label class="flex items-center justify-between">

                <span>Fotografi</span>

                <input type="checkbox">

            </label>

        </div>

    </x-ui.card>

    {{-- Next Milestone --}}
    <x-ui.card>

        <div class="flex items-center justify-between">

            <div>

                <h2 class="font-semibold">
                    Next Milestone
                </h2>

                <p class="text-slate-500 mt-2">
                    Survey Wedding Venue
                </p>

                <p class="text-sm text-slate-400 mt-1">
                    Belum dijadwalkan
                </p>

            </div>

            <x-icons.calendar
                class="w-8 h-8 text-rose-500"
            />

        </div>

    </x-ui.card>

</div>
