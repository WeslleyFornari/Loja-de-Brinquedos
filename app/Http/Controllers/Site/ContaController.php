<?php

namespace App\Http\Controllers\Site;
use App\Models\Cupons;
use App\Models\Enderecos;
use App\Models\EntregaPedido;
use App\Models\EntregaProduto;
use App\Models\FormaPagamento;
use App\Models\ItensPedidos;
use App\Models\Pedidos;
use App\Models\Avaliacoes;
use App\Models\Carrinhos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class ContaController extends Controller
{
    public function pedidos()
    {
    
        return view('site.conta.meus-pedidos');
        
    }

    public function protocolos()
    {
    
        return view('site.conta.protocolos-atendimento');
        
    }


    public function resumo()
    {

        $pedidos = Pedidos::where('id_cliente', Auth::user()->id)->whereHas('franquia', function ($q) {
            $q->where('tipo_franqueado', 'toy');
        })->orderBy('created_at', 'desc')
        ->get();
    
        return view('site.conta.resumo-pedidos', compact('pedidos'));
        
    }
    public function configuracoes()
    {
    
        return view('site.conta.configuracoes');
        
    }
    public function avaliacoes()
    {
        $pedidos = Pedidos::where('id_cliente', Auth::user()->id)->where('id_status', 7)->get();

        $avaliacoes = avaliacoes::where('id_cliente', Auth::user()->id)->get();
    
        return view('site.conta.avaliacoes', compact('pedidos', 'avaliacoes'));
        
    }

    public function storeAvaliacoes(Request $request)
    {
        $data = $request->except('_token');

        $request->validate([
            'star' => 'required',
        ]);

        $pedido = Pedidos::find($data['id']);

        $itens = ItensPedidos::where('id_pedido', $pedido->id)->get();



        foreach ($itens as $item){
            Avaliacoes::create([
                'id_pedido' => $pedido->id,
                'id_produto' => $item->id_produto,
                'id_cliente' => Auth::user()->id,
                'id_franqueado' => localizacao()->franquia_id,
                'classificacao' => $data['star'] ?? null,
                'descricao' => $data['descricao'] ?? null,
            ]);
        }

        $pedido->update(['id_status' => 8]);
        
        return response()->json(['status' => 'ok']);
    }    
}
