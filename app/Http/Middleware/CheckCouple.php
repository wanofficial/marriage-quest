<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CheckCouple
{

    public function handle(
        Request $request,
        Closure $next
    )
    {

        $user = Auth::user();



        /*
        |--------------------------------------------------------------------------
        | CHECK USER HAS WEDDING JOURNEY
        |--------------------------------------------------------------------------
        */

        if(

            $user

            &&

            !$user->hasJourney()

            &&

            !$request->routeIs('couple.setup')

        )
        {

            return redirect()
                ->route('couple.setup');

        }




        return $next($request);

    }

}
