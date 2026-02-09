<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UmurMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        // rule : 
        // yang bisa melewati hanya yang berusia 18+

        $umur = $request->session()->get('age');

        if ($umur > 18) {
            return $next($request);

        }

        return redirect()->route('halaman-umur')->with('fail', 'Kamu belum cukup umur');

    }
}
