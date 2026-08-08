<div class="max-w-xl mx-auto mt-10">


<div class="
bg-white
rounded-3xl
shadow-xl
p-8
">


<div class="text-center">


<div class="
w-16
h-16
rounded-3xl
bg-rose-50
text-rose-500
flex
items-center
justify-center
mx-auto
">

<x-icons.heart class="w-8 h-8"/>

</div>


<h1 class="
text-3xl
font-bold
text-slate-800
mt-5
">
Marriage Journey
</h1>


<p class="
text-slate-500
mt-2
">
Create or join your wedding journey
</p>


</div>



<div class="
grid
grid-cols-2
gap-3
mt-8
">


<button
wire:click="$set('mode','create')"
class="
flex
items-center
justify-center
gap-2
rounded-2xl
py-3
font-semibold
transition
{{ $mode=='create'
? 'bg-emerald-500 text-white shadow-lg'
:'bg-slate-100 text-slate-600'
}}
"
>

<x-icons.rocket class="w-5 h-5"/>

Create

</button>



<button
wire:click="$set('mode','join')"
class="
flex
items-center
justify-center
gap-2
rounded-2xl
py-3
font-semibold
transition
{{ $mode=='join'
? 'bg-blue-500 text-white shadow-lg'
:'bg-slate-100 text-slate-600'
}}
"
>

<x-icons.link class="w-5 h-5"/>

Join

</button>


</div>





@if($mode=='create')


<div class="mt-6">


<label>
Wedding Target
</label>


<div class="relative mt-2">

<div class="
absolute
left-4
top-1/2
-translate-y-1/2
text-emerald-500
">

<x-icons.target class="w-5 h-5"/>

</div>


<input

wire:model="targetAmount"

type="number"

placeholder="100000000"

class="
w-full
rounded-2xl
border
pl-12
px-4
py-3
focus:ring-4
focus:ring-emerald-500/10
"

/>

</div>



<label class="mt-4 block">
Wedding Date
</label>


<input
wire:model="weddingDate"
type="date"
class="
w-full
rounded-xl
border
px-4
py-3
mt-2
"
/>



<button
wire:click="createCouple"
class="
mt-6
w-full
rounded-2xl
bg-gradient-to-r
from-emerald-500
to-emerald-600
text-white
py-4
font-bold
flex
items-center
justify-center
gap-2
shadow-lg
hover:-translate-y-1
transition
"
>

<x-icons.rocket class="w-5 h-5"/>

Create Journey

</button>


</div>


@else


<div class="mt-6">


<label>
Invite Code
</label>


<input
wire:model="inviteCode"
placeholder="Z06AM2GD"
class="
w-full
rounded-xl
border
px-4
py-3
mt-2
uppercase
"
/>



<button
wire:click="joinCouple"
class="
mt-6
w-full
rounded-xl
bg-blue-500
text-white
py-3
font-bold
"
>
Join Journey <x-icons.heart class="w-5 h-5"/>
</button>


</div>


@endif



</div>


</div>
