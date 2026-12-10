<?php

namespace App\Http\Middleware;

use App\Models\Shope;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use function Symfony\Component\Clock\now;

class ChakeTime
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {  $closeTime='15:00:00';
        $currentTime=now()->format('H:i:s');
        if ($currentTime>=$closeTime){
            return response()->json([
               ' success'=>'fulse',
                'message'=>'order time has expird'
            ]);
        }
        return $next($request);
       
    }
}
