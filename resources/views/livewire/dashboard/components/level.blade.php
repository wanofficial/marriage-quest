<x-ui.card>


<div class="
flex
items-center
justify-between
">


<div>

<p class="text-sm text-slate-500">
Current Level
</p>


<h2 class="
text-4xl
font-bold
mt-2
">

⭐ {{ $level ?? 1 }}

</h2>


<p class="
text-slate-500
">

{{ $xp ?? 0 }} XP

</p>


</div>



<x-icons.star
class="
w-10
h-10
text-yellow-500
"
/>


</div>


</x-ui.card>
