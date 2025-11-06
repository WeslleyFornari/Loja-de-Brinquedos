<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Models\ProdutoCategoria;
use App\Models\Produtos;
use App\Models\Banners;
use App\Models\Depoimentos;
use App\Models\DuvidasFrequentes;
use App\Models\ItensPedidos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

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
    public function index(Request $request)
    {
        $sessionId = Session::getId();
  
        // $marcas = scandir(public_path('uploads/marcas'));
        $astrolovers = scandir(public_path('uploads/astrolovers'));
   
        //$categorias = ProdutoCategoria::where('tipo', 'toy')->get();
       
        $categorias = ProdutoCategoria::where('tipo', 'toy')->whereHas('produtos',function($q){
     
            if(localizacao()){
                return $q->where('id_franquia',localizacao()->franquia_id);
            }
        })->get();
       
        $produtos = Produtos::query();
        
        if(localizacao()){
            $produtos->where('id_franquia',localizacao()->franquia_id);
        }
        $produtos = $produtos->where('tipo', 'toy')->get();
        $produtosMaisAlugados = $this->maisAlugados();

        $marcasIds = $produtos->pluck('marca')->unique();
        $marcas = Marca::whereIn('id', $marcasIds)->get();

        $banners = Banners::where('tipo', 'banner')->where('tipo_franqueado','toy')->where('status', 'ativo')->orderBy('ordem', 'asc')->get();
        
        $bannerPop_up = Banners::where('tipo', 'pop-up')->where('status', 'ativo')->first();
        $produtosRecomendados = $this->produtosRecomendados();
        $depoimentos = $this->depoimentos();
        $duvidasFrequentes = $this->duvidasFrequentes();

        return view('site.index',compact('marcas','banners', 'bannerPop_up','astrolovers', 'categorias', 'produtos','produtosMaisAlugados','produtosRecomendados','depoimentos','duvidasFrequentes'));
        
    }

    public function maisAlugados() {
        $maisAlugados = ItensPedidos::select('id_produto', DB::raw('COUNT(*) as total_alugados'))
        ->whereHas('pedido', function ($q) {
            if(localizacao()){
             $q->where('id_franquia', localizacao()->franquia_id);
            }
        })
        ->groupBy('id_produto') // Agrupa pelo id do produto
        ->orderBy('total_alugados', 'desc') // Ordena pelo mais alugado
        ->limit(5)
        ->get()->toArray();
        $produtosMaisAlugados = [];
        $produtos = Produtos::query()
        ->where('tipo', 'toy')
        ->where('status', 'ativo')
        ->where('id_franquia', localizacao()->franquia_id)
        ->get();

        $produtosFiltrados = todosProdutos($produtos)->filter(function ($produto) {
            return $produto->modalidade != 'vender';
        });
        foreach($maisAlugados as $k => $v){
            $id_produto = $v['id_produto'];
            $produto = $produtosFiltrados->firstWhere('id', $id_produto);

            if ($produto) {
                $produtosMaisAlugados[] = $produto;
            }
        }
        return $produtosMaisAlugados;
    }
    public function depoimentos(){
        return Depoimentos::where('status','ativo')->where('tipo_franqueado','toy')->orderBY('id','desc')->get();
    }
    public function duvidasFrequentes(){
        return DuvidasFrequentes::where('status','ativo')->where('tipo_franqueado','toy')->orderBY('pergunta','asc')->get();
    }
    public function produtosRecomendados(){
        $produtos = Produtos::where('tipo', 'toy');
        if(localizacao()){
        // $produtos->where('id_franquia', localizacao()->franquia_id);
            $localizacao = localizacao();
            $produtos = Produtos::query()
            ->where('tipo', 'toy')
            ->where('status', 'ativo')
            ->where('id_franquia', localizacao()->franquia_id)
            ->get();
            $produtosFiltrados = todosProdutos($produtos)->filter(function ($produto) {
                return $produto->modalidade != 'vender';
            });
        }
        
        $produtos = $produtosFiltrados->shuffle()->take(4);
        return  $produtos;
    }
    public function detahes()
    {

        return view('site.detahes');
        
    }

}
