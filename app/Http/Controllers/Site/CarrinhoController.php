<?php

namespace App\Http\Controllers\Site;
use App\Models\CEPBloqueados;
use App\Models\Cupons;
use App\Models\Enderecos;
use App\Models\EntregaPedido;
use App\Models\EntregaProduto;
use App\Models\FormaPagamento;
use App\Models\ItensPedidos;
use App\Models\Pedidos;
use App\Models\Estoque;
use App\Models\PeriodosValores;
use App\Models\Periodos;
use App\Models\Carrinhos;
use App\Models\RegiaoAtendida;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class CarrinhoController extends Controller
{
    public function index()
    {

        if (Auth::check() && Auth::user()->role == 'user'){
            $carrinhos = Carrinhos::where('id_cliente', Auth::user()->id)->where('tipo', 'toy')->get();
        }
        else{
            $sessionId = Session::getId();

            $carrinhos = Carrinhos::where('session_id', $sessionId)->where('tipo', 'toy')->get();
        }
    
        return view('site.carrinhos.index', compact('carrinhos'));
        
    }

    public function valorPeriodo($id, $id_produto)
    {
        $periodo_valor = PeriodosValores::where('id_produto', $id_produto)->where('id_periodo', $id)->first();
        $periodo = Periodos::find($id);

        if (!$periodo_valor || !$periodo) {
            return response()->json(['error' => 'Dados não encontrados.'], 404);
        }

        return response()->json([
            'periodo_valor' => $periodo_valor,
            'periodo' => $periodo
        ]);
    }


    public function storecarrinho(Request $request)
    {
        $data = $request->except('_token');

        $prefix = localizacao()->franquia->prefix;

        $randomNumber = mt_rand(1000, 9999);

        $numero = $prefix . '-' . $randomNumber;

        $sessionId = Session::getId();

        $endereco = null;

        if (Auth::check()){
            Enderecos::where('id_user', auth()->user()->id)->where('tipo', 'temporario')->delete();
        }

        if ($request->filled('endereco')) {
            if (Auth::check()){
                $endereco = Enderecos::where('cep', $data['cep'])->where('id_user', Auth::user()->id)->first();
                Enderecos::where('id_user', auth()->user()->id)->where('tipo', 'temporario')->delete();
            }
    
            if (!$endereco){
                $endereco = Enderecos::create([
                    'id_user' => Auth::user()->id ?? null,
                    'session_id' => $sessionId,
                    'cep' => $data['cep'],
                    'endereco' => $data['endereco'],
                    'bairro' => $data['bairro'],
                    'cidade' => $data['cidade'],
                    'estado' => $data['estado'],
                    'pais' => 'BR',
                    'tipo' => 'temporario',
                    'status' => 'ativo',
                ]);
            }
        }

        $valor_frete = 0;

        if ($endereco){

            $entrega = entrega_carrinho($endereco);
        }

        // if ($request->filled('tipo_frete')) {
        //     $frete = $data['tipo_frete'];
        //    if ($frete == 'economico'){
        //         $valor_frete = $entrega->valor_entrega_economico + $entrega->valor_entrega_economico;
        //    }
        //    else if ($frete == 'expresso'){
        //         $valor_frete = $entrega->valor_entrega_expresso + $entrega->valor_entrega_expresso;
        //    }
        //    else if ($frete == 'retirar_loja'){
        //         $valor_frete = 00.00;
        //    }
        // }

        $produtos = $request->input('produtos');
        $qtd = $request->input('qtd');
        $valor_unitario = $request->input('valor_unitario');
        $valor_total = $request->input('valor_total');
        $data_entrega = $request->input('data_entrega');
        $data_devolucao = $request->input('data_devolucao');
        $tipo = $request->input('tipo');
        $item_disponivel = $request->input('item_disponivel');

        $total_produtos = 0;

        $token = Str::uuid()->toString();

        if($produtos){
            $pedido = Pedidos::create([
                'token' => $token,
                'numero' => $numero,
                'id_franquia' => localizacao()->franquia->id,
                'id_cliente' => Auth::user()->id ?? null,
                'id_endereco_entrega' => $endereco->id ?? null,
                'id_endereco_devolucao' => $endereco->id ?? null,
                'id_cupom' => $data['id_cupom'] ?? null,
                'tipo_frete' => $data['tipo_frete'] ?? null,
                'id_status'=> 1,
                'valor_desconto' => $data['valor_desconto'],
                'tipo' => 'automatico',
                'pagamento' => 'total',
            ]);

            foreach ($produtos as $index => $produtosId) {

                if($item_disponivel[$index] == 'nao'){
                    $pedido->delete();
                    return response()->json(['error' => 'vazio', 'msg' => 'Carrinho com Produto Indisponível'], 422);
                }
                
                if($tipo[$index] == 'alugar'){
                    $maxqtd = intval($qtd[$index]);
                    if ($data_entrega[$index] && $data_devolucao[$index]){
                        $startDate = $data_entrega[$index];
                        $endDate = $data_devolucao[$index];
                    }
                    for ($cont = 0; $cont < $maxqtd; $cont++) {
                        $itens_count = ItensPedidos::where('id_pedido', $pedido->id)->count();
                        $EstoqueOcupados = ItensPedidos::where('id_produto', $produtosId)
                        ->whereHas('entrega', function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('data_entrega', [$startDate, $endDate])
                                    ->orWhereBetween('data_devolucao', [$startDate, $endDate]);
                        })
                        ->whereHas('pedido', function ($subquery) use ($pedido) {
                            $subquery->where('id_franquia', $pedido->id_franquia);
                            $subquery->where('id_status', '>=', 3);
                            $subquery->where('id_status', '!=', 10);
                            $subquery->where('id_status', '!=', 7);
                        })
                        ->pluck('id_item_estoque')->filter();
                        
                        if($itens_count == 0){
                            $estoque = Estoque::where('id_produto', $produtosId)
                            ->where('status', 'Disponível')
                            ->where('id_franqueado', $pedido->id_franquia)
                            ->whereNotIn('id', $EstoqueOcupados)
                            ->first();
                        }
                        else{
                            $estoqueUsados = 0;
                            $estoqueUsados = ItensPedidos::where('id_pedido', $pedido->id)->pluck('id_item_estoque');
                            $estoque = Estoque::where('id_produto', $produtosId)
                            ->where('status', 'Disponível')
                            ->where('id_franqueado', $pedido->id_franquia)
                            ->whereNotIn('id', $EstoqueOcupados)
                            ->whereNotIn('id', $estoqueUsados)
                            ->first();
                        }
                        
                        $itens = new ItensPedidos();
                        $itens->id_pedido = $pedido->id;
                        $itens->id_produto = $produtosId;
                        if($estoque){
                            $itens->id_item_estoque = $estoque->id;
                        }
                        $itens->qtd = 1;
                        $itens->valor_unitario = $valor_unitario[$index];
                        $itens->valor_total = $valor_total[$index];
                        $itens->tipo_locacao = 'aluguel';
                        $itens->id_entrega_pedido = null;
                        $itens->save();
            
                        $entrega_pedido = new EntregaPedido();
                        $entrega_pedido->id_pedido = $pedido->id;
                        $entrega_pedido->id_itens_pedido = $itens->id;
                        if($estoque){
                            $entrega_pedido->id_item_estoque = $estoque->id;
                        }
                        $entrega_pedido->data_entrega = $data_entrega[$index];
                        $entrega_pedido->data_devolucao = $data_devolucao[$index];
                        $entrega_pedido->save();
            
                        $itens->update([
                            'id_entrega_pedido' => $entrega_pedido->id
                        ]);
                    }
                }
                else{
                    $maxqtd = intval($qtd[$index]);

                    for ($cont = 0; $cont < $maxqtd; $cont++) {
                        $itens_count = ItensPedidos::where('id_pedido', $pedido->id)->count();
                        $EstoqueOcupados = ItensPedidos::where('id_produto', $produtosId)
                        ->where('tipo_locacao', 'venda')
                        ->whereHas('pedido', function ($subquery) use ($pedido) {
                            $subquery->where('id_franquia', $pedido->id_franquia);
                            $subquery->where('id_status', '>=', 3);
                            $subquery->where('id_status', '!=', 10);
                            $subquery->where('id_status', '!=', 7);
                        })
                        ->pluck('id_item_estoque')->filter();
                        
                        if($itens_count == 0){
                            $estoque = Estoque::where('id_produto', $produtosId)
                            ->where('status', 'Disponível')
                            ->where('id_franqueado', $pedido->id_franquia)
                            ->whereNotIn('id', $EstoqueOcupados)
                            ->first();
                        }
                        else{
                            $estoqueUsados = 0;
                            $estoqueUsados = ItensPedidos::where('id_pedido', $pedido->id)->pluck('id_item_estoque');
                            $estoque = Estoque::where('id_produto', $produtosId)
                            ->where('status', 'Disponível')
                            ->where('id_franqueado', $pedido->id_franquia)
                            ->whereNotIn('id', $EstoqueOcupados)
                            ->whereNotIn('id', $estoqueUsados)
                            ->first();
                        }
                        
                        $itens = new ItensPedidos();
                        $itens->id_pedido = $pedido->id;
                        $itens->id_produto = $produtosId;
                        if($estoque){
                            $itens->id_item_estoque = $estoque->id;
                        }
                        $itens->qtd = 1;
                        $itens->valor_unitario = $valor_unitario[$index];
                        $itens->valor_total = $valor_total[$index];
                        $itens->tipo_locacao = 'venda';
                        $itens->id_entrega_pedido = null;
                        $itens->save();
            
                        $entrega_pedido = new EntregaPedido();
                        $entrega_pedido->id_pedido = $pedido->id;
                        $entrega_pedido->id_itens_pedido = $itens->id;
                        if($estoque){
                            $entrega_pedido->id_item_estoque = $estoque->id;
                        }
                        $entrega_pedido->data_entrega = null;
                        $entrega_pedido->data_devolucao = null;
                        $entrega_pedido->save();
            
                        $itens->update([
                            'id_entrega_pedido' => $entrega_pedido->id
                        ]);
                    }
                }
                
            
                $total_produtos += $valor_total[$index];
            }            
    

            $valor_frete = 00.00;

            if($pedido->tipo_frete){
                if($pedido->tipo_frete == 'economico'){
                    $valor_frete = $data['valor_economico'];
                }
                else if($pedido->tipo_frete == 'expresso'){
                    $valor_frete = $data['valor_expresso'];
                }
                else{
                    $valor_frete = 00.00;
                }
            }

            $valor_total = $total_produtos +  $valor_frete;

            $valor_liquido = $valor_total - $data['valor_desconto'];
    
            $pedido->update([
                'valor_total_produtos' => $total_produtos, 
                'valor_total' => $valor_total,
                'valor_frete' => $valor_frete,
                'valor_liquido' => $valor_liquido,
            ]);    



        }
        else{
            return response()->json(['error' => 'vazio', 'msg' => 'Carrinho Vazio'], 422);
        }

        return response()->json([
            'status' => 'ok', 
            'url' => route('site.pagamento.dados', [$pedido->token])
        ]);
    }
    
    public function endereco(Request $request)
    {
        $data = $request->except('_token');

        $dados = $request->all();
        $franquia = localizacao()->franquia_id;

        $cep_bloqueado = CEPBloqueados::where('id_franquia', $franquia)->where('cep', $dados['cep'])->first();

        if(!$cep_bloqueado){
            $bairro = str_replace('Loteamento ', '', $dados['bairro']);

            $bairro = '%' . $bairro . '%';
            $cidade = '%' . $dados['localidade'] . '%';
            $estado = $dados['uf'];
        
            $regiaoBairro = RegiaoAtendida::where('id_franqueado', $franquia)
			->where('status', 'ativo')
            ->where('bairro', 'like', $bairro)
            ->where('cidade', 'like', $cidade)->where('estado', $estado)->where('tipo', 'bairro')
            ->first();

            if ($regiaoBairro){
                $regiao = $regiaoBairro;
            }
            else{
                $regiao = RegiaoAtendida::where('id_franqueado', $franquia)
                ->where('status', 'ativo')
                ->where('cidade', 'like', $cidade)->where('estado', $estado)->where('tipo', 'cidade')
                ->first();
            }

            if ($regiao){
                $expresso = $regiao->valor_entrega_expresso + $regiao->valor_entrega_expresso;
                $economico = $regiao->valor_entrega_economico + $regiao->valor_entrega_economico;
                return ['expresso' => $expresso, 'economico' => $economico];
            }
            else{
                return response()->json(['error' => 'erro'], 403);
            }
        }
        else{
            return response()->json(['error' => 'erro'], 403);
        }
    }

    public function delete($id)   {

        $carrinho = Carrinhos::find($id);
        $carrinho-> delete();

        return response()->json(['status'=>'ok']);
    }

}
