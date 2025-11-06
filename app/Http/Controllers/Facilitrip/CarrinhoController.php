<?php

namespace App\Http\Controllers\Facilitrip;
use App\Models\CEPBloqueados;
use App\Models\Cupons;
use App\Models\Enderecos;
use App\Models\EntregaPedido;
use App\Models\EntregaProduto;
use App\Models\FormaPagamento;
use App\Models\ItensPedidos;
use App\Models\Pedidos;
use App\Models\Carrinhos;
use App\Models\RegiaoAtendida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class CarrinhoController extends Controller
{
    public function index()
    {

        if (Auth::check() && Auth::user()->role == 'user'){
            $carrinhos = Carrinhos::where('id_cliente', Auth::user()->id)->get();
        }
        else{
            $sessionId = Session::getId();

            $carrinhos = Carrinhos::where('session_id', $sessionId)->get();
        }
    
        return view('facilitrip.conta.carrinho', compact('carrinhos'));
        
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
            $entrega = RegiaoAtendida::where('bairro', $endereco->bairro)->first();
        }

        if ($request->filled('tipo_frete')) {
            $frete = $data['tipo_frete'];
           if ($frete == 'economico'){
                $valor_frete = $entrega->valor_entrega_economico + $entrega->valor_entrega_economico;
           }
           else if ($frete == 'expresso'){
                $valor_frete = $entrega->valor_entrega_expresso + $entrega->valor_entrega_expresso;
           }
           else if ($frete == 'retirar_loja'){
                $valor_frete = 00.00;
           }
        }
        $pedido = Pedidos::create([
            'numero' => $numero,
            'id_franquia' => localizacao()->franquia->id,
            'id_cliente' => Auth::user()->id ?? null,
            'id_endereco_entrega' => $endereco->id ?? null,
            'id_endereco_devolucao' => $endereco->id ?? null,
            'tipo_frete' => $data['tipo_frete'] ?? null,
            'valor_frete' => $valor_frete ?? null,
            'id_status'=> 1,
            'tipo' => 'automatico',
        ]);



        $produtos = $request->input('produtos');
        $qtd = $request->input('qtd');
        $valor_unitario = $request->input('valor_unitario');
        $valor_total = $request->input('valor_total');
        $data_entrega = $request->input('data_entrega');
        $data_devolucao = $request->input('data_devolucao');

        $total_produtos = 0;

        foreach ($produtos as $index => $produtosId) {
            $itens = new ItensPedidos();
            $itens->id_pedido = $pedido->id;
            $itens->id_produto = $produtosId;
            $itens->qtd = $qtd[$index];
            $itens->valor_unitario = $valor_unitario[$index];
            $itens->valor_total = $valor_total[$index];
            $itens->id_entrega_pedido = null;
            $itens->save();
            
            $entrega_pedido = new EntregaPedido();
            $entrega_pedido->id_pedido = $pedido->id;
            $entrega_pedido->id_itens_pedido = $itens->id;
            $entrega_pedido->data_entrega = $data_entrega[$index];
            $entrega_pedido->data_devolucao = $data_devolucao[$index];
            $entrega_pedido->save();

            $itens->update([
                $itens->id_entrega_pedido = $entrega_pedido->id
            ]);

            $total_produtos += $itens->valor_total;
           
        }

        $valor_total = $total_produtos + $valor_frete;

        $pedido->update(['valor_total_produtos' => $total_produtos, 'valor_total' => $valor_total]);

        return redirect()->route('facilitrip.pagamento.index', $pedido->id);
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
        
            $regiao = RegiaoAtendida::where('id_franqueado', $franquia)
            ->where('bairro', 'like', $bairro)
            ->where('cidade', 'like', $cidade)->first();

            if ($regiao){
                $expresso = $regiao->valor_entrega_expresso;
                $economico = $regiao->valor_entrega_economico;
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
