<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomAuth
{
   /**
    * Handle an incoming request.
    *
    * @param  Closure(Request): (Response)  $next
    */
   public function handle($request, Closure $next)
   {
      if (!$request->session()->has('username')) {
         return redirect('/login')->with('error', 'Login diperlukan untuk mengakses halaman ini.');
      }
      return $next($request);
   }
}
