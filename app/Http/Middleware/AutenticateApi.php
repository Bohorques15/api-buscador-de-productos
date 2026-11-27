<?php

namespace App\Http\Middleware;

use Auth;
use Closure;

use Session;
use Illuminate\Http\Response;
use App\Traits\AppResponseTrait;

class AutenticateApi
{
    use AppResponseTrait;


    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure                 $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::guard('api')->check()) {
            Auth::shouldUse('api');
        } else {
            return $this->sendErrorMessage('Unauthorized', Response::HTTP_UNAUTHORIZED);
        }
        return $next($request);
    } //end handle()
} //end class
