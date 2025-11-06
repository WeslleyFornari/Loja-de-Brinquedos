<?php

namespace App\Http\Controllers\Facilitrip;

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
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
    
        $categorias = ProdutoCategoria::whereHas('produtos')->get();
        $banners = Banners::all();
        $bannerPop_up = Banners::where('tipo', 'pop-up')->first();
        $duvidas = DuvidasFrequentes::where('status', 'ativo')->get();
        $depoimentos = Depoimentos::where('status', 'ativo')->get();

        return view('facilitrip.index', compact('categorias', 'banners', 'bannerPop_up', 'duvidas', 'depoimentos'));
        
    }
    public function bairros($cidade = null)
    {
        $bairros = RegiaoAtendida::where('cidade', $cidade)
        ->select('id', 'bairro')
        ->distinct()
        ->get();
        return view('layouts._bairros', compact('bairros'));
        
    }

    public function search(Request $request)
    {
        $id_categoria = $request->input('id_categoria');
        $searchTerm = $request->input('produto');

        if($id_categoria == 'todos'){
            $produtos = Produtos::where('nome', 'LIKE', '%' . $searchTerm . '%')->get();
        }
        else{
            if ($searchTerm != ''){
                $produtos = Produtos::where('id_categoria', $id_categoria)->where('nome', 'LIKE', '%' . $searchTerm . '%')->get();
            }
            else{
                $produtos = Produtos::where('id_categoria', $id_categoria)->get();
            }
        }
        return response()->json($produtos);
    }


}
