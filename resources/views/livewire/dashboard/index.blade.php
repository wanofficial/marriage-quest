<div>

    {{-- HEADER --}}
    <div class="mb-8">

        <h1 class="text-3xl font-bold">
            ❤️ {{ $couple->name ?? 'Marriage Quest' }}
        </h1>

        <p class="mt-1 text-slate-500">
            Your wedding journey dashboard
        </p>

    </div>


    {{-- INVITE CODE --}}
    @if($couple)

        <x-ui.card class="mb-6">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Wedding Invite Code
                    </p>

                    <div class="mt-2 flex items-center gap-3">

                        <span class="text-2xl font-bold tracking-[0.3em]">
                            {{ $couple->invite_code }}
                        </span>

                        <button

    x-data

    @click="
        navigator.clipboard.writeText('{{ $couple->invite_code }}');

        window.dispatchEvent(
            new CustomEvent(
                'toast',
                {
                    detail:{
                        message:'Invite code copied successfully ❤️'
                    }
                }
            )
        );
    "

    class="
    rounded-xl
    bg-rose-500
    p-2
    text-white
    hover:bg-rose-600
    transition
    "

>


<x-icons.copy class="w-5 h-5"/>


</button>

                    </div>

                </div>

                <div class="text-right">

                    <span
                        class="
                            inline-flex
                            rounded-full
                            px-3
                            py-1
                            text-sm
                            font-medium

                            {{ $couple->status == 'accepted'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-yellow-100 text-yellow-700'
                            }}
                        "
                    >
                        {{ ucfirst($couple->status) }}
                    </span>

                </div>

            </div>

        </x-ui.card>

    @endif



    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        @include(
            'livewire.dashboard.components.wedding-fund',
            [
                'amount' => $amount,
                'target' => $target,
                'progress' => $progress
            ]
        )

        @include(
            'livewire.dashboard.components.level',
            [
                'level' => $level,
                'xp' => $xp
            ]
        )

    </div>



    <div class="mt-6">

        <x-ui.card>

            <h2 class="text-lg font-bold">
                🎯 Today's Quest
            </h2>

            <div class="mt-4 text-slate-500">
                No quest completed yet.
            </div>

        </x-ui.card>

    </div>



    <div class="mt-6">

        <x-ui.card>

            <h2 class="text-lg font-bold">
                Activity
            </h2>

            <div class="mt-4 text-slate-500">
                No activity.
            </div>

        </x-ui.card>

    </div>

</div>
