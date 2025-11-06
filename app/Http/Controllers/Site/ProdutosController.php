<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Models\Produtos;
use App\Models\Carrinhos;
use App\Models\ProdutoCategoria;
use App\Models\RegiaoAtendida;
use App\Models\Estoque;
use App\Models\ItensPedidos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProdutosController extends Controller
{
    public function index(Request $request){
      
        $franquia = localizacao()->franquia_id;

        $categorias = ProdutoCategoria::where('tipo', 'toy')->whereHas('produtos',function($q){
            if(localizacao()){
                return $q->where('id_franquia',localizacao()->franquia_id);
            }
        })->get();

        // $marcas = Produtos::select('marca')
        // ->distinct()
        // ->where('id_franquia',$franquia)
        // ->pluck('marca')
        // ->toArray();

        $localizacao = localizacao();
        $produtos = Produtos::query()->where('tipo','toy')->where('status','ativo')->where('id_franquia',$franquia);
       
        $marcasIds = $produtos->pluck('marca')->unique();
        $marcas = Marca::whereIn('id', $marcasIds)->get();

        if($request->categoria){
            $categoria = ProdutoCategoria::where('slug',$request->categoria)->where('status','ativo')->first();
            $produtos->where('id_categoria',$categoria->id);
        }
        if($request->marca){
            $marca = Marca::where('nome', 'like', $request->marca)->first();
            $produtos->where('marca',$marca->id);
        }
        if($request->idades){
            $produtos->where('idade',$request->idades);
        }

        $produtosFiltrados = $produtos->get();

        
        // $produtosaluguel = $produtos->where('tipo','toy')->where('status','ativo')->where('id_franquia',$franquia)->where('modalidade', 'alugar')
        // ->whereHas('estoque', function($q) use ($localizacao) {
        //     $q->where('tipo_locacao', 'aluguel');
        //     return $q->where('id_franqueado', $localizacao->franquia_id);
        // })->get();

        // $produtosvenda = $produtos->where('tipo','toy')->where('status','ativo')->where('id_franquia',$franquia)->where('modalidade', 'venda')
        //     ->whereHas('estoque', function($q) use ($localizacao) {
        //         $q->where('tipo_locacao', 'venda');
        //         return $q->where('id_franqueado', $localizacao->franquia_id);
        //     })->get();

        // $produtosaluguelvenda = $produtos->where('tipo','toy')->where('status','ativo')->where('id_franquia',$franquia)->where('modalidade', 'alugar_vender')->get();

        $todosProdutos = todosProdutos($produtosFiltrados);

        $page = $request->get('page', 1);
        $perPage = 15;

        $produtos = new LengthAwarePaginator(
            $todosProdutos->forPage($page, $perPage),
            $todosProdutos->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

    
        return view('site.produtos.index',compact('categorias','marcas','produtos'));
    }

    public function filtrar(Request $request)
    {
        $filtros = $request->except('_token');
        
        $categorias = $request->input('categoria', []);
        $marcas = $request->input('marca', []);
        $idades = $request->input('idade', []);
        $localizacao = localizacao();

        $produtos = Produtos::query()->where('tipo','toy')->where('status','ativo')->where('id_franquia',$localizacao->franquia_id);

        // $produtos = Produtos::where('status','ativo')->where('id_franquia', $localizacao->franquia_id);

        // $produtos = Produtos::where('tipo','toy')->where('status','ativo')->where('id_franquia',$localizacao->franquia_id);

        // $produtos->whereHas('estoque',function($q) use ($localizacao){
           
        //     return $q->where('id_franqueado',$localizacao->franquia_id);
        // });

        if (!empty($categorias)) {
            $produtos->whereHas('categoria', function ($query) use ($categorias) {
                $query->whereIn('slug', $categorias);
            });
        }
    
        if (!empty($marcas)) {
            $produtos->whereIn('marca', $marcas);
        }
        if (!empty($idades)) {
            $produtos->whereIn('idade', $idades);
        }

        $produtosFiltrados = $produtos->get();

        $todosProdutos = todosProdutos($produtosFiltrados);

        $availableProducts = [];

        $startDate = Carbon::parse($request->input('data_incio'));
        $endDate = Carbon::parse($request->input('data_termino'));

        foreach ($todosProdutos as $produto) {
            $estoque = 0;
            $itens_indisponiveis = 0;
            if ($produto->modalidade == 'aluguel'){
                $produtoId = $produto->id;
                $estoque = Estoque::where('status', 'Disponível')
                ->where('tipo_locacao','!=', 'venda')
                ->where('id_franqueado', localizacao()->franquia_id)
                ->where('id_produto', $produtoId)
                ->count();

                $startDate = Carbon::parse($request->input('data_incio'));
                $endDate = Carbon::parse($request->input('data_termino'));

                // $itens_indisponiveis = ItensPedidos::where('id_produto', $produtoId)
                // ->where('tipo_locacao', 'aluguel')
                // ->whereHas('entrega', function ($query) use ($startDate, $endDate) {
                //     $query->whereBetween('data_entrega', [$startDate, $endDate])
                //             ->orWhereBetween('data_devolucao', [$startDate, $endDate]);
                // })
                // ->whereHas('pedido', function ($subquery) {
                //     $subquery->where('id_franquia', localizacao()->franquia_id);
                //     $subquery->where('id_status', '>=', 3);
                //     $subquery->where('id_status', '!=', 10);
                // })->count();
                $itens_indisponiveis = $this->verificarDisponibilidade($produtoId, $startDate, $endDate);


            }
            elseif ($produto->modalidade == 'venda'){
                $produtoId = $produto->id;
                $estoque = Estoque::where('status', 'Disponível')
                ->where('tipo_locacao', '!=','aluguel')
                ->where('id_franqueado', localizacao()->franquia_id)
                ->where('id_produto', $produtoId)
                ->count();

                $itens_indisponiveis = ItensPedidos::where('id_produto', $produtoId)
                ->where('tipo_locacao', 'venda')
                ->whereHas('pedido', function ($subquery) {
                    $subquery->where('id_franquia', localizacao()->franquia_id);
                    $subquery->where('id_status', '>=', 3);
                    $subquery->where('id_status', '!=', 10);
                    $subquery->where('id_status', '!=', 7);
                })->count();

                // $itens_indisponiveis = $this->verificarDisponibilidade($produtoId, $startDate, $endDate);

            }
            else{
                $produtoId = $produto->id;

                $produtoDisponivelAluguel = Estoque::where('status', 'Disponível')
                    ->where('id_franqueado', $localizacao->franquia_id)
                    ->where('id_produto', $produtoId)
                    ->where('tipo_locacao','!=', 'venda')
                    ->count();
                
            
                $produtoDisponivelVenda = Estoque::where('status', 'Disponível')
                    ->where('id_franqueado', $localizacao->franquia_id)
                    ->where('id_produto', $produtoId)
                    ->where('tipo_locacao','!=', 'aluguel')
                    ->count();
            
            
                if ($produtoDisponivelAluguel > 0 && $produtoDisponivelVenda > 0) {
                    $produto->modalidade = 'alugar_vender';
                } elseif ($produtoDisponivelAluguel > 0) {
                    $produto->modalidade = 'alugar';
                } elseif ($produtoDisponivelVenda > 0) {
                    $produto->modalidade = 'vender';
                }

                if($produto->modalidade === 'vender'){
                    $estoque = $produtoDisponivelVenda;
                    $itens_indisponiveis = ItensPedidos::where('id_produto', $produtoId)
                    ->where('tipo_locacao', 'venda')
                    ->whereHas('pedido', function ($subquery) {
                        $subquery->where('id_franquia', localizacao()->franquia_id);
                        $subquery->where('id_status', '>=', 3);
                        $subquery->where('id_status', '!=', 10);
                        $subquery->where('id_status', '!=', 7);
                    })->count();
                }
                else{
                    $estoque = $produtoDisponivelAluguel;
                    $startDate = Carbon::parse($request->input('data_incio'));
                    $endDate = Carbon::parse($request->input('data_termino'));

                    $itens_indisponiveis = $this->verificarDisponibilidade($produtoId, $startDate, $endDate);

                }
            }

            if($estoque - $itens_indisponiveis != 0){
                $availableProducts[] = $produto->id . '-' . $produto->modalidade;
            }
           
        }

        $page = $request->get('page', 1);
        $perPage = 15;

        $produtos = new LengthAwarePaginator(
            $todosProdutos->forPage($page, $perPage),
            $todosProdutos->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        $localizacao->data_inicio = $startDate->format('Y-m-d');
        $localizacao->data_fim = $endDate->format('Y-m-d');
        $localizacao->save();

        return view('site.produtos._lista', compact('produtos', 'availableProducts'));
    }
    public function detalhes($slug)
    {
        $produto = Produtos::where('slug', $slug)->first();
        return view('site.produtos.detalhes', compact('produto'));
        
    }
    public function detalhes_alugar($slug)
    {
        $produto = Produtos::where('slug', $slug)->first();
        return view('site.produtos.detalhes-alugar', compact('produto'));
        
    }
    public function detalhes_vender($slug)
    {
        $produto = Produtos::where('slug', $slug)->first();
        return view('site.produtos.detalhes-vender', compact('produto'));
        
    }

    public function carrinho($id, Request $request)
    {
        $data = $request->except('_token');
        $sessionId = Session::getId();
        
        $request->validate([
            'qtd' => 'required|integer|min:1',
            'data_entrega' => 'required|date',
            'data_devolucao' => 'required|date',
        ]);
    
    
        $carrinhoExistente = Carrinhos::where('id_produto', $id)
            ->where('id_franquia', localizacao()->franquia->id)
            ->where('data_entrega', $data['data_entrega'])
            ->where('data_devolucao', $data['data_devolucao'])
            ->where('session_id', $sessionId)
            ->where('tipo', 'toy')
            ->first();
    
        if ($carrinhoExistente) {
            $carrinhoExistente->update([
                'qtd' => $carrinhoExistente->qtd + $data['qtd'],
                'valor_total' => $data['valor_unitario'] * $data['qtd'],
            ]);
        } else {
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
                'modalidade' => $data['modalidade'],
                'tipo' => 'toy',
                'status' => 'ativo',
            ]);
        }
        return response()->json(['status' => 'ok'], 200);
    }
    public function storeDetalhes($id, Request $request)
    {
        $produto = Produtos::find($id);

        $modalidade = $request->input('modalidade');
        $data = $request->except('_token');
        $sessionId = Session::getId();

        if ($modalidade === 'alugar') {
            return redirect()->route('site.produtos.detalhes_alugar', $produto->slug);
        } else {
            $carrinhoExistente = Carrinhos::where('id_produto', $id)
            ->where('id_franquia', localizacao()->franquia->id)
            ->where('session_id', $sessionId)->where('modalidade', $modalidade)
            ->where('tipo', 'toy')
            ->first();
    
            if ($carrinhoExistente) {
                $carrinhoExistente->update([
                    'qtd' => $carrinhoExistente->qtd + $data['qtd'],
                    'valor_total' => $data['valor_unitario'] * $data['qtd'],
                ]);
            } else {
                $valorTotal = $data['valor_unitario'] * $data['qtd'];
                Carrinhos::create([
                    'session_id' => $sessionId,
                    'id_produto' => $id,
                    'id_franquia' => localizacao()->franquia->id,
                    'id_cliente' => Auth::user()->id ?? null,
                    'valor_unitario' => $data['valor_unitario'],
                    'qtd' => $data['qtd'],
                    'valor_total' => $valorTotal,
                    'data_entrega' => null,
                    'data_devolucao' => null,
                    'modalidade' => $data['modalidade'],
                    'tipo' => 'toy',
                    'status' => 'ativo',
                ]);
            }
            // return response()->json(['status' => 'ok'], 200);
            return redirect()->route('site.carrinhos.index');
        }
    }
    public function storeDetalhesAlugar($id, Request $request)
    {
        $data = $request->except('_token');
        $sessionId = Session::getId();
        
        $request->validate([
            'qtd' => 'required|integer|min:1',
        ]);

        if (!$request->filled('data_entrega')) {
            return response()->json(['error' => 'entrega', 'msg' => 'Selecione uma Data de início'], 422);
        }
    
        $carrinhoExistente = Carrinhos::where('id_produto', $id)
            ->where('id_franquia', localizacao()->franquia->id)
            ->where('data_entrega', $data['data_entrega'])
            ->where('data_devolucao', $data['data_devolucao'])
            ->where('session_id', $sessionId)
            ->where('modalidade', 'alugar')
            ->where('tipo', 'toy')
            ->first();
    
        if ($carrinhoExistente) {
            $carrinhoExistente->update([
                'qtd' => $carrinhoExistente->qtd + $data['qtd'],
                'valor_total' => $data['valor_unitario'] * $data['qtd'],
            ]);
        } else {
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
                'modalidade' => 'alugar',
                'tipo' => 'toy',
                'status' => 'ativo',
            ]);
        }
        return response()->json(['status' => 'ok'], 200);
    }

    public function filtrarDetalhesVenda(Request $request){

        $filtros = $request->except('_token');

        $localizacao = localizacao();

        $produtoId = $request->input('id');
        $produtos = Produtos::find($produtoId);

        $estoque = Estoque::where('status', 'Disponível')->where('id_franqueado', localizacao()->franquia_id)
                 ->where('id_produto', $produtoId)
                 ->where('tipo_locacao','!=', 'aluguel')
                 ->count();

        $itens_indisponiveis = ItensPedidos::where('id_produto', $produtoId)
        ->where('tipo_locacao', 'venda')
        ->whereHas('pedido', function ($subquery) {
            $subquery->where('id_franquia', localizacao()->franquia_id);
            $subquery->where('id_status', '>=', 3);
            $subquery->where('id_status', '!=', 10);
            $subquery->where('id_status', '!=', 7);
        })
        ->count();

        if ($estoque - $itens_indisponiveis >= 0){
            $disponibilidade = $estoque - $itens_indisponiveis;
        }
        else{
            $disponibilidade = 0;
        }

       return response()->json($disponibilidade);
    }

    public function filtrarDetalhesAlugar(Request $request){

        $localizacao = localizacao();

        $produtoId = $request->input('id');
        $produtos = Produtos::find($produtoId);

        $startDate = Carbon::parse($request->data_inicio);
        $endDate = Carbon::parse($request->data_termino);

        $estoque = Estoque::where('status', 'Disponível')->where('id_franqueado', localizacao()->franquia_id)
                 ->where('id_produto', $produtoId)
                 ->where('tipo_locacao','!=', 'venda')
                 ->count();

        // $itens_indisponiveis = ItensPedidos::where('id_produto', $produtoId)
        // ->where('tipo_locacao', 'aluguel')
        // ->whereHas('entrega', function ($query) use ($startDate, $endDate) {
        //     $query->whereBetween('data_entrega', [$startDate, $endDate])
        //             ->orWhereBetween('data_devolucao', [$startDate, $endDate]);
        // })
        // ->whereHas('pedido', function ($subquery) {
        //     $subquery->where('id_franquia', localizacao()->franquia_id);
        //     $subquery->where('id_status', '>=', 3);
        //     $subquery->where('id_status', '!=', 10);
        // })
        // ->count();

        $itens_indisponiveis = $this->verificarDisponibilidade($produtoId, $startDate, $endDate);


        if ($estoque - $itens_indisponiveis >= 0){
            $disponibilidade = $estoque - $itens_indisponiveis;
        }
        else{
            $disponibilidade = 0;
        }
        
       $localizacao = localizacao();
       $localizacao->data_inicio = $startDate->format('Y-m-d');
       $localizacao->data_fim = $endDate->format('Y-m-d');
       $localizacao->save();

       return response()->json($disponibilidade);
    }
    public function filtrarDetalhes(Request $request){

        $localizacao = localizacao();

        $tipo = $request->input('tipo');
        $produtoId = $request->input('id');
        $produtos = Produtos::find($produtoId);

        
        if ($tipo == 'alugar'){
            $startDate = Carbon::parse($request->data_inicio);
            $endDate = Carbon::parse($request->data_termino);

            $estoque = Estoque::where('status', 'Disponível')->where('id_franqueado', localizacao()->franquia_id)
                    ->where('id_produto', $produtoId)
                    ->where('tipo_locacao', '!=', 'venda')
                    ->count();

            // $itens_indisponiveis = ItensPedidos::where('id_produto', $produtoId)
            // ->where('tipo_locacao', 'aluguel')
            // ->whereHas('entrega', function ($query) use ($startDate, $endDate) {
            //     $query->whereBetween('data_entrega', [$startDate, $endDate])
            //             ->orWhereBetween('data_devolucao', [$startDate, $endDate]);
            // })
            // ->whereHas('pedido', function ($subquery) {
            //     $subquery->where('id_franquia', localizacao()->franquia_id);
            //     $subquery->where('id_status', '>=', 3);
            //     $subquery->where('id_status', '!=', 10);
            // })
            // ->count();

            $itens_indisponiveis = $this->verificarDisponibilidade($produtoId, $startDate, $endDate);


            if ($estoque - $itens_indisponiveis >= 0){
                $disponibilidade = $estoque - $itens_indisponiveis;
            }
            else{
                $disponibilidade = 0;
            }
        }
        else{
            $estoque = Estoque::where('status', 'Disponível')->where('id_franqueado', localizacao()->franquia_id)
            ->where('id_produto', $produtoId)
            ->where('tipo_locacao','!=', 'aluguel')
            ->count();

            $itens_indisponiveis = ItensPedidos::where('id_produto', $produtoId)
            ->where('tipo_locacao', 'venda')
            ->whereHas('pedido', function ($subquery) {
                $subquery->where('id_franquia', localizacao()->franquia_id);
                $subquery->where('id_status', '>=', 3);
                $subquery->where('id_status', '!=', 10);
                $subquery->where('id_status', '!=', 7);
            })
            ->count();

            if ($estoque - $itens_indisponiveis >= 0){
                $disponibilidade = $estoque - $itens_indisponiveis;
            }
            else{
                $disponibilidade = 0;
            }
        }

       return response()->json($disponibilidade);
    }

    public function buscaProdutos(Request $request){
        $data = $request->except('_token');
        $franquia = localizacao()->franquia_id;
        $produtos = Produtos::query()
            ->where('tipo', 'toy')
            ->where('status', 'ativo')
            ->where('id_franquia', $franquia)
            ->get();

        $produtosFiltrados = todosProdutos($produtos);
        $produtosBusca = $produtosFiltrados->filter(function ($produto) use ($data) {
            return stripos($produto->nome, $data['busca']) !== false;
        });

        return view('include._resultado-busca',compact('produtosBusca'));
    }

    function verificarDisponibilidade($produtoId, $startDate, $endDate)
    {
        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);

        $idsEntregas = ItensPedidos::with(['entrega', 'pedido'])
            ->where('id_produto', $produtoId)
            ->whereHas('entrega', function ($query) use ($startDate) {
                $query->where('data_devolucao', '>=', $startDate->format('Y-m-d'));
            })
            ->whereHas('pedido', function ($subquery) {
                $subquery->where('id_franquia', localizacao()->franquia_id)
                    ->where('id_status', '>=', 3)
                    ->where('id_status', '!=', 10)
                    ->where('id_status', '!=', 7);
            })
            ->pluck('id');

        if ($idsEntregas->isEmpty()) {
            return 0;
        }

        $idsEntregasArray = $idsEntregas->toArray();
        $placeholders = implode(',', array_fill(0, count($idsEntregasArray), '?'));

        $query = "
            WITH cte_ranked AS (
                SELECT 
                    ip.*, 
                    e.data_entrega,
                    e.data_devolucao,
                    p.nome_receber,
                    ROW_NUMBER() OVER (
                        PARTITION BY ip.id_item_estoque 
                        ORDER BY ip.id ASC, ip.created_at ASC
                    ) AS row_num
                FROM itens_pedido ip
                INNER JOIN entrega_pedido e ON ip.id_entrega_pedido = e.id
                INNER JOIN pedidos p ON ip.id_pedido = p.id
                WHERE e.id_itens_pedido IN ($placeholders)
                AND e.data_entrega <= ? 
                AND p.id_franquia = ?
                AND p.id_status >= 3
                AND p.id_status != 10
                AND p.id_status != 7
            )
            SELECT * 
            FROM cte_ranked
            WHERE row_num = 1
        ";

        $params = array_merge($idsEntregasArray, [$endDate->format('Y-m-d'), localizacao()->franquia_id]);

        $result = DB::select($query, $params);

        $itensIndisponiveis = collect($result)->count();

        return
            $itensIndisponiveis;
        }

}
