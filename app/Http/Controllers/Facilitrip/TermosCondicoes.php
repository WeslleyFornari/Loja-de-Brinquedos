<?php

namespace App\Http\Controllers\Facilitrip;

use App\Models\Franquias;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class TermosCondicoes extends Controller
{
    public function termos_uso()
    {
        $id_franquia = localizacao()->franquia?->id;

        if ($id_franquia){
            $franquia = Franquias::find($id_franquia);
        }
        else{
            $franquia = null;
        }
       
        return view('facilitrip.termos_condicoes.termos_uso', compact('franquia'));
        
    }
    public function privacidade()
    {
        return view('facilitrip.termos_condicoes.privacidade');
        
    }
    public function reembolso()
    {
        return view('facilitrip.termos_condicoes.reembolso');
        
    }
    public function devolucao()
    {
        return view('facilitrip.termos_condicoes.devolucao');
        
    }

}
