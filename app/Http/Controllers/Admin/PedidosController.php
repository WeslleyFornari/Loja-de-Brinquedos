<?php

namespace App\Http\Controllers\Admin;

use App\Models\BaseStatusPedidos;
use App\Models\EntregaPedido;
use App\Models\ItensPedidos;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Estoque;
use App\Models\Franquias;
use App\Models\Pedidos;
use App\Models\Produtos;
use App\Models\RegiaoAtendida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;


class PedidosController extends Controller
{

    public function index(Request $request)
    {
        if (Auth::user()->role == 'franqueado'){
            $dadosPaginados = Pedidos::where('id_franquia', Auth::user()->id_franquia)->paginate(10);
        }
        else{
            $dadosPaginados = Pedidos::paginate(10);
        }

        $base = BaseStatusPedidos::all();
        
        return view('admin.pedidos.index', ['pedidos' => $dadosPaginados , 'base' => $base]);
    }
    
    public function new(){
        $franquias = Franquias::select()->distinct()->get();
        $franquiasRetirada =  Franquias::where('retirada_balcao', 'sim')->select()->distinct()->get();
        $clientes = User::where('role', 'user')->get();
        return view('admin.pedidos.new', compact('franquias', 'franquiasRetirada', 'clientes'));
    }
    public function pesquisarFranquia(Request $request){
        $franquia = $request->input('franquia');
        $bairro = $request->input('bairro');

        if ($bairro){
            $bairro = explode(",", $bairro);
            $bairro = '%' . $bairro[0] . '%';
            $regiao = RegiaoAtendida::where('bairro', 'like', $bairro)->first();
            $franquia = Franquias::find($regiao->id_franqueado);
        }
        else{
            $franquia = Franquias::find($franquia);
        }
        return response()->json($franquia);
    }
    public function produtosDisponivel(Request $request)
    {
        $cont= $request->cont;

        $produtos = Produtos::where('status', 'ativo');
        $produtos->whereHas('estoque', function($q) use ($request) {
            return $q->where('id_franqueado', $request->franquia);
        });

        $produtos = $produtos->get();
        $idProdutosunidade = $produtos->pluck('id')->toArray();
        $startDate = Carbon::parse($request->data_inicio);
        $endDate = Carbon::parse($request->data_termino);
        $availableProducts = Estoque::where('status', 'Disponível')
            ->whereDoesntHave('alugueis', function ($query) use ($startDate, $endDate) {
                $query->where(function ($query) use ($startDate, $endDate) {
                    $query->where('data_entrega', '<=', $endDate)
                        ->where('data_devolucao', '>=', $startDate);
                });
            })
            ->whereIn('id_produto', $idProdutosunidade)
            ->get();
        $availableProducts = array_unique($availableProducts->pluck('id_produto')->toArray());

        
        return view('admin.pedidos._lisProdutos', compact('produtos', 'availableProducts', 'cont'));
    }

    public function store (Request $request){
        $data = $request->except('_token');

        $franquia = Franquias::find($request->input('franquia'));

        $prefix = $franquia->prefix;

        $randomNumber = mt_rand(1000, 9999);

        $numero = $prefix . '-' . $randomNumber;


        $pedido = Pedidos::create([
            'numero' => $numero,
            'id_franquia' => $franquia->id,
            'id_cliente' => $request->input('id_cliente') ?? null,
            'id_status'=> 1,
            'tipo' => 'manual',
        ]);

        $produtos = $request->input('produtos');
        $item = $request->input('item');
        $entrega = $request->input('entrega');

        $total_produtos = 0;

        foreach ($produtos['id_produto'] as $index => $produtosId) {
            $itens = new ItensPedidos();
            $itens->id_pedido = $pedido->id;
            $itens->id_produto = $produtosId;
            $itens->qtd = $item['qtd'][$index];
            $itens->valor_unitario = $item['valor_unitario'][$index];
            $itens->valor_total = $item['valor_total'][$index];
            $itens->id_entrega_pedido = null;
            $itens->save();
            
            $entrega_pedido = new EntregaPedido();
            $entrega_pedido->id_pedido = $pedido->id;
            $entrega_pedido->id_itens_pedido = $itens->id;
            $entrega_pedido->data_entrega = $entrega['data_entrega'][$index];
            $entrega_pedido->data_devolucao = $entrega['data_devolucao'][$index];
            $entrega_pedido->save();

            $itens->update([
                $itens->id_entrega_pedido = $entrega_pedido->id
            ]);

            $total_produtos += $itens->valor_total;
           
        }
        $valor_frete = 0;
        if ($request->filled('tipo_frete')) {
            if($request->input('tipo_frete') == 'economico'){
                $valor_frete = $request->input('valor_economico');

                $pedido->update(['tipo_frete' => 'economico' , 'valor_frete' => $valor_frete]);
            }
            else if ($request->input('tipo_frete') == 'expresso'){
                $valor_frete = $request->input('valor_expresso');
                $pedido->update(['tipo_frete' => 'expresso' , 'valor_frete' => $valor_frete]);
            }
            else if ($request->input('tipo_frete') == 'retirar_loja'){
                $pedido->update(['tipo_frete' => 'retirar_loja' , 'valor_frete' => '00.00', 'id_retirada' => $request->input('id_retirada')]);
            }
        }


        $total = $total_produtos + $valor_frete;

        $pedido->update(['valor_total_produtos' => $total_produtos, 'valor_total' => $total , 'valor_liquido' => $total]);

        return response()->json($pedido);
    }
    
    public function preview (Request $request, $id){
       
        $pedido = Pedidos::find($id);

        $itens = ItensPedidos::where('id_pedido', $pedido->id)->get();

        $data_entrega = null;
        $data_devolucao = null;

        foreach ($itens as $item) {
            if ($item->entrega) {
                if ($data_entrega === null || $item->entrega->data_entrega < $data_entrega) {
                    $data_entrega = $item->entrega->data_entrega ?? '';
                }
                if ($data_devolucao === null || $item->entrega->data_devolucao > $data_devolucao) {
                    $data_devolucao = $item->entrega->data_devolucao ?? '';
                }
            }
        }

        $franquias = Franquias::where('retirada_balcao', 'sim')->get();

        return view('admin.pedidos.mostrar', compact('pedido', 'data_entrega', 'data_devolucao', 'franquias'));
    }

    public function mudarItens($id = null, $idItem = null)
    {
        $item = ItensPedidos::find($idItem);

        $estoque = Estoque::find($id);

        $entrega_pedido = EntregaPedido::where('id_itens_pedido', $item->id)->first();
        
        $item->update(['id_item_estoque' => $estoque->id]);
        $entrega_pedido->update(['id_item_estoque' => $estoque->id]);

        return response()->json($estoque);

    }    
    public function mudarUnidade($id = null, $idFranquia = null)
    {
        $franquia = Franquias::find($idFranquia);

        $pedido = Pedidos::find($id);

        $pedido->update(['id_retirada' => $franquia->id]);

        return response()->json(['status'=>'ok']);

    }    
    public function mudarStatusEntregueDevolvido($id = null, $tipo = null)
    {
        $pedido = Pedidos::find($id);
        return view('admin.pedidos._modal-itens', compact('pedido', 'tipo'));

    }    
    
    public function endereco($id = null, Request $request)
    {
        $data = $request->except('_token');

        $dados = $request->all();
        $franquia = Franquias::find($id);

        $bairro = str_replace('Loteamento ', '', $dados['bairro']);

        $bairro = '%' . $bairro . '%';
        $cidade = '%' . $dados['localidade'] . '%';
    
        $regiao = RegiaoAtendida::where('id_franqueado', $franquia->id)
        ->where('bairro', 'like', $bairro)
        ->where('cidade', 'like', $cidade)->first();

        if ($regiao){
            $expresso = $regiao->valor_entrega_expresso;
            $economico = $regiao->valor_entrega_economico;
            $frete_economico = $franquia->frete_economico;
            $frete_expresso = $franquia->frete_expresso;
            $retirada_balcao = $franquia->retirada_balcao;
            return ['expresso' => $expresso, 'economico' => $economico, 'frete_economico' => $frete_economico, 'frete_expresso' => $frete_expresso, 'retirada_balcao' => $retirada_balcao];
        }
        else{
            return response()->json(['error' => 'erro'], 403);
        }
    }

    public function EntregueDevolvido($id, Request $request){
        $data = $request->except('_token');

        $pedido = Pedidos::find($id);

        // dd($data);
        $entregas = EntregaPedido::where('id_pedido', $id)->get();
        $itens = $request->input('itens');
        $controler = 0;

        foreach ($itens as $item) {
            foreach($entregas as $entrega) {
                if ($item == $entrega->id_itens_pedido) {
                    $entrega->update(['status' => $data['tipo']]);
                    $controler++;
                    break;
                }
            }
        }

        if ($entregas->count() == $controler) {
            if($data['tipo'] == 'entregue'){
                $pedido->update(['id_status' => 6]);
            }else if($data['tipo'] == 'devolvido'){
                $pedido->update(['id_status' => 7]);
            }
        }
        return response()->json(['status'=>'ok']);
    }

    public function mudarStatus($id = null, $idStatus = null){
        $pedido = Pedidos::find($id);
        
        $pedido->update(['id_status' => $idStatus]);

        return response()->json(['status'=>'ok']);
    }

}
