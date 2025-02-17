<?php

namespace App\Http\Middleware;

use App\Exceptions\WebException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $role = auth()->user()->role;


            if ($role == 'cashier') {
                return $next($request);
            }


            if ($role != 'admin') {
                throw new WebException('Ops halaman ini hanya bisa diakses oleh admin');
            }
            return $next($request);
        }
        return redirect()->withErrors('Ops , harap login terlebih dahulu');
    }
}
