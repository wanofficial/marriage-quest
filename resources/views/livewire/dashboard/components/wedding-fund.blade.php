<x-ui.card>


<div class="flex justify-between items-start">


<div>

<p class="text-sm text-slate-500">
Wedding Fund
</p>


<h2 class="
text-3xl
font-bold
mt-2
">

Rp {{ number_format($amount ?? 0) }}

</h2>


<p class="
text-sm
text-slate-500
mt-1
">

Target
Rp {{ number_format($target ?? 0) }}

</p>


</div>



<x-icons.wallet
class="
w-10
h-10
text-rose-500
"
/>


</div>



<div class="mt-6">

<x-ui.progress-bar
:value="$progress"
/>

</div>


</x-ui.card>
