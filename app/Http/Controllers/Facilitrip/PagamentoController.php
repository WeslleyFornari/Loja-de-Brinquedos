<?php

namespace App\Http\Controllers\Facilitrip;
use App\Models\Cupons;
use App\Models\Enderecos;
use App\Models\EntregaPedido;
use App\Models\EntregaProduto;
use App\Models\FormaPagamento;
use App\Models\Franquias;
use App\Models\ItensPedidos;
use App\Models\Pedidos;
use App\Models\Carrinhos;
use App\Models\RegiaoAtendida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Mail;

class PagamentoController extends Controller
{

    public function index($id = null)
    {

        $pedido = Pedidos::where('id', $id)->first();
        $formas_pagamentos = FormaPagamento::where('status', 'ativo')->get();
        $sessionId = Session::getId();
        $cidades = RegiaoAtendida::whereHas('franquia', function($query) {
            $query->where('retirada_balcao', 'sim');
        })->select('cidade')->distinct()->pluck('cidade')->toArray();
    
        return view('facilitrip.conta.pagamento', compact('pedido', 'formas_pagamentos'));
        
    }

    public function storeLoginPedido($id = null)
    {
        $pedido = Pedidos::where('id', $id)->first();
        $pedido->update(['id_cliente' => Auth::user()->id]);

        $sessionId = Session::getId();

        $endereco_session = Enderecos::where("session_id", $sessionId)->first();

        if($endereco_session){
            $endereco = Enderecos::where('id_user', Auth::user()->id)->where('cep', $endereco_session->cep)->first();

            if ($endereco){
                $pedido->update(['id_endereco_entrega' => $endereco->id, 'id_entrega_devolucao' => $endereco->id]);
                $endereco_session->delete();
            }
            else{
                $endereco_session->update(['id_user' => auth()->user()->id]);
            }
        }
        return response()->json(['status' => 'ok']);
    }

    public function storeEndereco($id = null, $idEndereco = null, $tipo = null, Request $request)
    {
        
        $pedido = Pedidos::find($id);
        
        if (!$idEndereco){
            $data = $request->except('_token');

            $request->validate([
                'apelido' => 'required|string|max:255',
                'cep' => 'required',
                'endereco' => 'required',
                'bairro' => 'required',
                'numero' => 'required',
                'cidade' => 'required',
                'estado' => 'required',
                'pais' => 'required'
            ]);

            $endereco = Enderecos::create([
                'id_user' => Auth::user()->id,
                'apelido' => $data['apelido'],
                'cep' => $data['cep'],
                'endereco' => $data['endereco'],
                'numero' => $data['numero'],
                'complemento' => $data['complemento'] ?? null,
                'bairro' => $data['bairro'],
                'cidade' => $data['cidade'],
                'estado' => $data['estado'],
                'pais' => 'BR',
                'status' => 'ativo',
            ]);
        }
        else{
            $endereco = Enderecos::find($idEndereco);
        }

        if ($tipo == 'entrega'){
            if (entrega_carrinho($endereco)){
                $pedido->update(['id_endereco_entrega' => $endereco->id]);
            }
        }
        else if ($tipo == 'devolucao'){
            if (entrega_carrinho($endereco)){
                $pedido->update(['id_endereco_devolucao' => $endereco->id]);
            }
        }
        else{
            if (entrega_carrinho($endereco)){
                $pedido->update(['id_endereco_devolucao' => $endereco->id, 'id_endereco_entrega' => $endereco->id]);
            } 
        }

        $enderecoView = View::make('facilitrip.conta._listEndereco', compact('pedido'))->render();
        $outraView = View::make('facilitrip.conta._listEnderecoDevolucao', compact('pedido'))->render();
        
        return response()->json([
            'enderecoView' => $enderecoView,
            'outraView' => $outraView
        ]);
    }
    public function updateEndereco($id, $idEndereco, Request $request)
    {
        $pedido = Pedidos::find($id);
        $endereco = Enderecos::find($idEndereco);
    
        if (!$pedido || !$endereco) {
            return redirect()->back()->withErrors('Pedido ou endereço não encontrado.');
        }
    
        $data = $request->except('_token');
    
        $request->validate([
            'apelido' => 'required|string|max:255',
            'cep' => 'required',
            'endereco' => 'required',
            'bairro' => 'required',
            'numero' => 'required',
            'cidade' => 'required',
            'estado' => 'required',
            'pais' => 'required'
        ]);
    
        $endereco->update([
            'apelido' => $data['apelido'],
            'cep' => $data['cep'],
            'endereco' => $data['endereco'],
            'numero' => $data['numero'],
            'complemento' => $data['complemento'] ?? null,
            'bairro' => $data['bairro'],
            'cidade' => $data['cidade'],
            'estado' => $data['estado'],
            'pais' => 'BR',
            'status' => 'ativo',
        ]);
    
        $pedido->update(['id_endereco_entrega' => $endereco->id, 'id_endereco_devolucao' => $endereco->id]);

        $enderecoView = View::make('facilitrip.conta._listEndereco', compact('pedido'))->render();
        $outraView = View::make('facilitrip.conta._listEnderecoDevolucao', compact('pedido'))->render();
        
        return response()->json([
            'enderecoView' => $enderecoView,
            'outraView' => $outraView
        ]);
    }    

    public function mudarFormaPagamento($id = null, $idFormaPagamento = null)
    {
        
        $pedido = Pedidos::find($id);
        $pedido->update(['id_forma_pagamento' => $idFormaPagamento]);
        

        return response()->json(['status' => 'ok']);
    }
    public function mudarFrete($id = null, $frete = null)
    {
        
        $pedido = Pedidos::find($id);

        if ($frete != 'retirar_loja'){
            $endereco_entrega = Enderecos::where('id', $pedido->id_endereco_entrega)->first();
            $endereco_devolucao = Enderecos::where('id', $pedido->id_endereco_devolucao)->first();

            $entrega = RegiaoAtendida::where('bairro', $endereco_entrega->bairro)->first();
            $devolucao = RegiaoAtendida::where('bairro', $endereco_devolucao->bairro)->first();

            if($frete == 'economico'){
                $valor = $entrega->valor_entrega_economico + $devolucao->valor_entrega_economico;
            }
            else if ($frete == 'expresso'){
                $valor = $entrega->valor_entrega_expresso + $devolucao->valor_entrega_expresso;
            }
        }
        else{
            $valor = '00.00';
        }

        $valor_total = $pedido->valor_total_produtos + $valor;
        $pedido->update(['tipo_frete' => $frete, 'valor_frete' => $valor, 'valor_total' => $valor_total]);
        

        return response()->json($valor);
    }

    public function buscarCupom(Request $request)
    {
        $data = $request->except('_token');
        $pedido = Pedidos::find($data['id']);

        if ($request->filled('cupom')) {
            $cupom = Cupons::where('codigo', $data['cupom'])->first();

            if($cupom){
                $pedido->update(['id_cupom' => $cupom->id]);
                return response()->json($cupom);
            } else {
                return response()->json(['error' => 'Cupom não encontrado'], 404);
            }
        }
        return response()->json(['error' => 'Cupom não informado'], 400);
    }

    public function finalizar(Request $request)
    {
        $pedidoId = $request->input('id');

        $pedido = Pedidos::find($pedidoId);

        $valor_liquido = $pedido->valor_total - $request->input('valor_desconto');
        $pedido->update([
            'nome_receber' => $request->input('nome_receber'),
            'telefone_receber' => $request->input('telefone_receber'),
            'observacoes' => $request->input('observacao'),
            'valor_desconto' => $request->input('valor_desconto'),
            'valor_liquido' => $valor_liquido,
        ]);

        $entregas = $request->input('entrega');

        if ($entregas){

            foreach ($entregas['id_entrega'] as $index => $entregaId) {
                $entrega = EntregaPedido::find($entregaId);
                if ($request->input('cont') != 1){
                $entrega->update([
                    'hora_entrega_de' => $entregas['hora_entrega_de'][$index],
                    'hora_entrega_ate' => $entregas['hora_entrega_ate'][$index],
                    'hora_devolucao_de' => $entregas['hora_devolucao_de'][$index],
                    'hora_devolucao_ate' => $entregas['hora_devolucao_ate'][$index]
                ]);
                }
                else{
                    $entrega->update([
                        'hora_entrega_de' => $entregas['hora_entrega_de'][0],
                        'hora_entrega_ate' => $entregas['hora_entrega_ate'][0],
                        'hora_devolucao_de' => $entregas['hora_devolucao_de'][0],
                        'hora_devolucao_ate' => $entregas['hora_devolucao_ate'][0]
                    ]);
                }
            }
        }

        $carrinhos = Carrinhos::where('id_cliente', Auth::user()->id)->get();

        if($carrinhos->count() != 0){
            $carrinhos->delete();
        }

        if($pedido->id_forma_pagamento == '2'){
            Mail::send('emails.confirmar_pagamento', ['pedido' => $pedido], function ($m) use ($pedido) {
                $m->from('send@dvelopers.com.br', 'Facilitrip')
                  ->to($pedido->cliente->email, $pedido->cliente->name)
                  ->subject('Confirmação de Pagamento')
                  ->cc('dede.ginevro@gmail.com', 'Apve');
            });
        }
         

        return response()->json(['status' => 'ok']);
    }

    public function unidadeRetirada($id = null, $bairro = null){
        $regiao = RegiaoAtendida::find($bairro); 

        $pedido = Pedidos::find($id);

        $pedido->update(['id_retirada' => $regiao->id_franqueado]);

        $franquia = Franquias::find($regiao->id_franqueado);

        return response()->json($franquia);
    }


}
