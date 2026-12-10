<?php

namespace App\Http\Middleware;

use App\Models\Shope;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckShop
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        
        $shop=Shope::find($request->id);
         if(!$shop ||$shop->isOpen==0)
            return response()->json([
        ])
      ;
        return $next($request);
    }
}
