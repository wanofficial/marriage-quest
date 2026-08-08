<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">


    <title>
        {{ config('app.name', 'Marriage Quest') }}
    </title>


    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])


    @livewireStyles

</head>


<body class="
    min-h-screen

    bg-gradient-to-br
    from-rose-50
    via-white
    to-pink-100

    antialiased
">


<div
    class="
    min-h-screen

    flex
    items-center
    justify-center

    p-4
    "
>


    <div
        class="
        w-full

        max-w-md

        bg-white

        rounded-3xl

        shadow-xl

        border
        border-slate-100

        p-6
        sm:p-8
        "
    >


        {{ $slot }}


    </div>


</div>



@livewireScripts

</body>


</html>
