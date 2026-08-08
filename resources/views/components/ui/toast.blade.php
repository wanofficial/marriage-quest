<div
    x-data="{
        show:false,
        message:'',
        type:'success',

        listen(){
            window.addEventListener('toast', event => {

                this.message = event.detail.message;

                this.type = event.detail.type ?? 'success';

                this.show = true;


                setTimeout(()=>{
                    this.show=false;
                },3000);

            });
        }
    }"
    x-init="listen()"
    class="
    fixed
    top-6
    right-6
    z-[999]
    "
>


    <div
        x-show="show"

        x-transition:enter="
        transition
        ease-out
        duration-300
        "

        x-transition:enter-start="
        opacity-0
        translate-x-10
        "

        x-transition:enter-end="
        opacity-100
        translate-x-0
        "

        x-transition:leave="
        transition
        ease-in
        duration-200
        "

        x-transition:leave-start="
        opacity-100
        "

        x-transition:leave-end="
        opacity-0
        translate-x-10
        "

        class="
        flex
        items-start
        gap-3

        w-80

        rounded-2xl

        bg-white

        border
        border-slate-200

        shadow-xl

        p-4
        "
    >


        <div
            class="
            w-10
            h-10

            rounded-xl

            bg-rose-100

            flex
            items-center
            justify-center
            "
        >

            <x-icons.heart
                class="w-5 h-5 text-rose-500"
            />

        </div>



        <div>

            <h4
                class="
                font-semibold
                text-slate-800
                "
            >
                Marriage Quest
            </h4>


            <p
                x-text="message"
                class="
                text-sm
                text-slate-500
                mt-1
                "
            ></p>


        </div>



    </div>


</div>
