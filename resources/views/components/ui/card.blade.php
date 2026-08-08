<div
{{ $attributes->merge([
    'class' => '
        bg-white
        rounded-3xl
        border
        border-slate-200
        p-6
        shadow-sm
    '
]) }}
>

{{ $slot }}

</div>
