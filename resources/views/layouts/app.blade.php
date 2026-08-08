<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Marriage Quest
</title>


@vite([
'resources/css/app.css',
'resources/js/app.js'
])


@livewireStyles

</head>


<body
class="
bg-slate-50
pb-20
lg:pb-0
"
>


<x-layout.sidebar />


<div class="lg:pl-72">


<x-layout.navbar />


<main class="
p-4
lg:p-8
">

{{ $slot }}

<x-ui.toast />

</main>


</div>


@livewireScripts

<x-layout.mobile-nav />


</body>

</html>
