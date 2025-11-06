<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Dominios
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost(); // Pega o domínio atual

            if ($host === 'dominio1.com') {
                config(['app.layout' => 'layout1', 'app.domain' => 'dominio1']);
            } elseif ($host === 'dominio2.com') {
                config(['app.layout' => 'layout2', 'app.domain' => 'dominio2']);
            }

            return $next($request);
    }
}
