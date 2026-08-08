<form method="POST" action="{{ route('logout') }}">
    @csrf

    <button
        type="submit"
        class="
        w-full
        flex
        items-center
        gap-3
        px-4
        py-3
        rounded-2xl
        text-slate-600
        hover:bg-rose-50
        hover:text-rose-500
        transition
        "
    >

        <x-icons.logout
            class="w-6 h-6"
        />

        <span>
            Logout
        </span>

    </button>

</form>
