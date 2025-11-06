<?php

namespace App\Http\Controllers\Site;

use App\Models\Franquias;
use App\Http\Controllers\Controller;

class TermosCondicoesController extends Controller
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
       
        return view('site.termos_condicoes.termos_uso', compact('franquia'));
        
    }
    public function privacidade()
    {
        return view('site.termos_condicoes.privacidade');
        
    }
    public function reembolso()
    {
        return view('site.termos_condicoes.reembolso');
        
    }
    public function devolucao()
    {
        return view('site.termos_condicoes.devolucao');
        
    }

}
