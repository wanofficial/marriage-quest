<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-4">

        <div
            class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500"
        >
            <x-icons.calendar class="w-8 h-8"/>
        </div>

        <div>

            <h1 class="text-3xl font-bold">
                Calendar
            </h1>

            <p class="text-slate-500">
                Organize your wedding journey
            </p>

        </div>

    </div>

    {{-- Calendar --}}
    <x-ui.card>

        <div class="flex items-center justify-between mb-6">

            <button class="p-2 rounded-xl hover:bg-slate-100">

                <x-icons.chevron-left class="w-5 h-5"/>

            </button>

            <h2 class="font-bold text-lg">
                August 2026
            </h2>

            <button class="p-2 rounded-xl hover:bg-slate-100">

                <x-icons.chevron-right class="w-5 h-5"/>

            </button>

        </div>

        <div class="grid grid-cols-7 gap-2 text-center">

            @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day)

                <div class="font-semibold text-slate-400 py-2">
                    {{ $day }}
                </div>

            @endforeach

            @for($i=1;$i<=31;$i++)

                <button
                    class="
                    aspect-square
                    rounded-xl
                    hover:bg-blue-50
                    transition
                    "
                >

                    {{ $i }}

                </button>

            @endfor

        </div>

    </x-ui.card>

    {{-- Today's Schedule --}}
    <x-ui.card>

        <h2 class="font-semibold text-lg mb-5">
            Today's Schedule
        </h2>

        <div class="space-y-4">

            <div class="flex justify-between">

                <div>

                    <p class="font-medium">
                        Meeting Wedding Organizer
                    </p>

                    <p class="text-sm text-slate-500">
                        Discuss wedding concept
                    </p>

                </div>

                <span class="text-blue-500">
                    09:00
                </span>

            </div>

            <div class="flex justify-between">

                <div>

                    <p class="font-medium">
                        Survey Venue
                    </p>

                    <p class="text-sm text-slate-500">
                        Visit candidate venue
                    </p>

                </div>

                <span class="text-blue-500">
                    14:00
                </span>

            </div>

            <div class="flex justify-between">

                <div>

                    <p class="font-medium">
                        Weekly Saving
                    </p>

                    <p class="text-sm text-slate-500">
                        Deposit wedding savings
                    </p>

                </div>

                <span class="text-blue-500">
                    19:00
                </span>

            </div>

        </div>

    </x-ui.card>

</div>
