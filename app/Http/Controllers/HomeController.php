<?php

namespace App\Http\Controllers;

use App\Models\Produtos;
use App\Models\RegiaoAtendida;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Banners;
use App\Models\Depoimentos;
use App\Models\DuvidasFrequentes;
use App\Models\ProdutoCategoria;

class HomeController extends Controller
{
    public function bairros($cidade = null)
    {
        $bairros = RegiaoAtendida::whereHas('franquia',function($q){
            return $q->where('tipo_franqueado','toy')->where('status', 'ativo');
        })->where('cidade', $cidade)
        ->select('id', 'bairro')
        ->distinct()
        ->get();
        return view('layouts._bairros', compact('bairros'));
        
    }

    public function obterDatasBloqueadas(Request $request)
    {
        $periodos = agenda(); // Chama o helper para obter os períodos
        return response()->json($periodos);
    }


}
