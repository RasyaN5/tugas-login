<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next,string ...$roles): Response
    {
        $user = $request->user();
        if(!$user){
            return redirect()->route('show.login');
        }
        if(in_array($user->role,$roles)){
            return $next($request);
        }

        return match ($user->role) {
            'seller' => redirect()->route('seller.dashboard'),
            'buyer' => redirect()->route('buyer.dashboard'),
            default => abort(403, 'Anda tidak memiliki akses ke halaman ini.'),
        };
    }
}
