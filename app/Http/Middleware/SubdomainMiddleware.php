<?php

namespace App\Http\Middleware;

use App\Models\Franquias;
use App\Models\Localizacao;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SubdomainMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        
        $subdomain = explode('.', $host);
       
        if(count($subdomain) > 1){

            $franquia = Franquias::where('subdominio',$subdomain[0])->first();
            if($request->input('s')){
                $sessionId = $request->input('s');
            }else{
                $sessionId = Session::getId();
            }
            if($franquia){
                Localizacao::updateOrCreate([
                    'session_id'=> $sessionId,
                ],[
                    'franquia_id'=>$franquia->id,
                    'session_id'=> Session::getId(),
                ]);
                $request = $request->merge(['subdomain' => $subdomain[0]]);
            }else{
                    Localizacao::updateOrCreate([
                        'session_id'=> $sessionId,
                    ]);
            }
            return $next($request);
        }
        return $next($request);
        }
}
