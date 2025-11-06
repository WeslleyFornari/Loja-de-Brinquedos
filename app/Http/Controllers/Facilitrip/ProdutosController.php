<?php

namespace App\Http\Controllers\Facilitrip;
use App\Models\Avaliacoes;
use App\Models\Carrinhos;
use App\Models\Promocoes;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Estoque;
use App\Models\ProdutoCategoria;
use App\Models\Produtos;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ProdutosController extends Controller
{
    public function lista(Request $request,$slug = null)
    {
        // $categorias = ProdutoCategoria::where('status','ativo')->get();
        // $produtos = Produtos::query();
        $franquia = localizacao()->franquia_id;
        $estoque = Estoque::where('id_franqueado', $franquia)->pluck('id_produto')->toArray();
        $produtos = Produtos::where('status', 'ativo')->whereIn('id', $estoque);

        if($slug){
            $cat = ProdutoCategoria::where('slug',$slug)->first();
            $produtos->where('id_categoria',$cat->id);
        }
        $produtos = $produtos->paginate(9);

        // $marcas = Produtos::select('marca')->distinct()->get();
        // $marcas = $marcas->pluck('marca')->toArray();

        $categorias = ProdutoCategoria::whereIn('id', $produtos->pluck('id_categoria')->unique()->toArray())->get();

        $marcas = Produtos::whereIn('id', $produtos->pluck('id'))->select('marca')->distinct()->pluck('marca')->toArray();

        return view('facilitrip.produtos.tela-produtos', compact('produtos', 'categorias', 'marcas', 'slug'));
        
    }

    public function detalhes($slug)
    {

        $produto = Produtos::where('slug', $slug)->first();

        $avaliacoes = Avaliacoes::where('id_produto', $produto->id)->get();
    
        return view('facilitrip.produtos.detalhes-produto', compact('produto'));
        
    }

    public function filtrar(Request $request, $slug = null)
    {
        $filtros = $request->except('_token');
        $localizacao = localizacao();

        $produtos = Produtos::where('status', 'ativo')
            ->whereHas('estoque', function($q) use ($localizacao) {
                $q->where('id_franqueado', $localizacao->franquia_id);
            });

        if ($slug) {
            $cat = ProdutoCategoria::where('slug', $slug)->first();
            if ($cat) {
                $produtos->where('id_categoria', $cat->id);
            }
        }
        
        $categorias = ProdutoCategoria::whereIn('id', $produtos->pluck('id_categoria')->unique()->filter()->toArray())->get();
        $marcas = $produtos->pluck('marca')->filter()->unique()->toArray();

        if (!empty($categorias)) {
            $produtos->whereHas('categoria', function ($query) use ($categorias) {
                $query->whereIn('nome', $categorias->pluck('nome')->toArray());
            });
        }

        if (!empty($marcas)) {
            $produtos->whereIn('marca', $marcas);
        }

        $produtos = $produtos->get();

        $idProdutosunidade = $produtos->pluck('id')->toArray();
        $startDate = Carbon::parse($request->data_incio);
        $endDate = Carbon::parse($request->data_fim);

        $availableProducts = Estoque::where('status', 'Disponível')
            ->whereDoesntHave('alugueis', function ($query) use ($startDate, $endDate) {
                $query->where(function ($query) use ($startDate, $endDate) {
                    $query->where('data_entrega', '<=', $endDate)
                        ->where('data_devolucao', '>=', $startDate);
                });
            })->whereIn('id_produto', $idProdutosunidade)
            ->pluck('id_produto')
            ->unique()
            ->toArray();

        $localizacao->data_inicio = $startDate->format('Y-m-d');
        $localizacao->data_fim = $endDate->format('Y-m-d');
        $localizacao->save();

        return view('facilitrip.produtos._lista', compact('produtos', 'availableProducts'));
    }

    public function carrinho($id, Request $request)
    {
        $data = $request->except('_token');

        $sessionId = Session::getId();

        if ($request->filled('recomendado_id')) {
            $request->validate([
                'qtd' => 'required|integer|min:1',
                'data_inicio' => 'required|date',
                'data_fim' => 'required|date',
            ]);
            Carrinhos::create([
                'session_id' => $sessionId,
                'id_produto' => $id,
                'id_franquia' => localizacao()->franquia->id,
                'id_cliente' => Auth::user()->id ?? null,
                'valor_unitario' => $data['valor_produto'],
                'qtd' => $data['qtd'],
                'valor_total' => $data['valor_produto'],
                'data_entrega' => $data['data_inicio'],
                'data_devolucao' => $data['data_fim'],
                'status' => 'ativo',
            ]);
            Carrinhos::create([
                'session_id' => $sessionId,
                'id_produto' => $data['recomendado_id'],
                'id_franquia' => localizacao()->franquia->id,
                'id_cliente' => Auth::user()->id ?? null,
                'valor_unitario' => $data['valor_produto_recomendado'],
                'qtd' => $data['qtd'],
                'valor_total' => $data['valor_produto_recomendado'],
                'data_entrega' => $data['data_inicio'],
                'data_devolucao' => $data['data_fim'],
                'status' => 'ativo',
            ]);
        }
        else{
            $request->validate([
                'qtd' => 'required|integer|min:1',
                'data_entrega' => 'required|date',
                'data_devolucao' => 'required|date',
            ]);
            $valorTotal = $data['valor_unitario'] * $data['qtd'];
            Carrinhos::create([
                'session_id' => $sessionId,
                'id_produto' => $id,
                'id_franquia' => localizacao()->franquia->id,
                'id_cliente' => Auth::user()->id ?? null,
                'valor_unitario' => $data['valor_unitario'],
                'qtd' => $data['qtd'],
                'valor_total' => $valorTotal,
                'data_entrega' => $data['data_entrega'],
                'data_devolucao' => $data['data_devolucao'],
                'status' => 'ativo',
            ]);
        }
        return response()->json(['status' => 'ok'], 200);
    }

    public function descontos(Request $request)
    {
        $produtoId = $request->input('id');
        $dias = $request->input('daysDifference');
        $produto = Produtos::findOrFail($produtoId);
        
        $descontos = Promocoes::where('id_produto', $produto->id)->get();
        $promocao = 0;

        foreach ($descontos as $desconto) {
            if (!$desconto->ate){
                $desconto->ate = 1000;
            }
            if ($dias >= $desconto->de && $dias <= $desconto->ate) {
                if ($desconto->tipo == 'porcentagem') {
                    $promocao = ($produto->valor_base_diaria * ($desconto->desconto / 100));
                } elseif ($desconto->tipo == 'real') {
                    $promocao = $desconto->desconto;
                }
            }
        }

        $diario = $produto->valor_base_diaria - $promocao;

        if ($dias <= 3) {
            $total = $diario * 3;
        } else {
            $total = $diario * $dias;
        }

        $valores = [
            'total' => $total,
            'diario' => $diario
        ];

        return response()->json($valores);
    }


    public function filtrarDetalhes(Request $request){

        $filtros = $request->except('_token');

        $localizacao = localizacao();

        $produtoId = $request->input('id');
        $produtos = Produtos::find($produtoId);

        $produtos->whereHas('estoque',function($q) use ($localizacao,$filtros){
           
            return $q->where('id_franqueado',$localizacao->franquia_id);
        });
      
        $startDate = Carbon::parse($request->data_incio);
        $endDate = Carbon::parse($request->data_termino);
       
        $availableProducts = Estoque::where('status', 'Disponível')->whereDoesntHave('alugueis', function ($query) use ($startDate, $endDate) {
            $query->where(function ($query) use ($startDate, $endDate) {
                $query->where('data_entrega', '<=', $endDate)
                      ->where('data_devolucao', '>=', $startDate);
            });
        })->where('id_produto',$produtoId)->get();

        $disponibilidade = $availableProducts->count();
        
       $localizaco = localizacao();
       $localizacao->data_inicio = $startDate->format('Y-m-d');
       $localizacao->data_fim = $endDate->format('Y-m-d');
       $localizacao->save();

       return response()->json($disponibilidade);
    }

    public function facilitoy()
    {

        return view('facilitrip.produtos.facilitoy' );
        
    }
}
