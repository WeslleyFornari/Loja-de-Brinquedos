<?php

namespace App\Http\Controllers\Facilitrip;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\GatewayCreateCustomerRequest;
use App\Http\Requests\GatewayUpdateCustomerRequest;
use App\Http\Requests\PagamentoCartaoRequest;
use App\Models\DadosClientes;
use App\Models\Pedidos;
use App\Models\User;
use App\Services\ManagementAPI;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    protected $managementAPI;

    public function __construct(ManagementAPI $managementAPI)
    {
        $this->managementAPI = $managementAPI;
    }

    // Metodos de cliente
    public function create(GatewayCreateCustomerRequest $request)
    {
        $data = $request->validated();
        $user = User::where('email', $data['email'])->first();

        $customer = $this->managementAPI->start('POST', 'Customer', $data);

        if($customer){
            $user->dados->update(['id_gateway' => $customer['id']]);
        }
        return response()->json($customer);
    }

    public function update(GatewayUpdateCustomerRequest $request, $id)
    {
        $data = $request->validated();

        $user = User::findOrFail($id);
        $user->update($data['user']);

        if (isset($data['userData'])) {
            $userData = $data['userData'];
            $userData['id_user'] = $id;
            DadosClientes::updateOrCreate(['id_user' => $id], $userData);
        }
        $customer = $this->managementAPI->start('PUT', 'customer', $data, $id);
        return response()->json($user);
    }

    public function delete($id)
    {
        DadosClientes::where('id_user', $id)->delete();
        User::destroy($id);

        $this->managementAPI->start('DELETE', 'Customer', null, $id);
        return response()->json(['message' => 'Customer deleted successfully']);
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        $customer = $this->managementAPI->start('GET', 'Customer', null, $id);
        return response()->json(['user' => $user]);
    }

    //Metodos de pagamento
    public function pagamento(Request $request)
    {
        $data = $request->except('_token');
        $idPedido = $data['idPedido'];
        $resultado = $this->managementAPI->startPagamento('POST', $data['tipoPagamento'], $data);
        $pedido = Pedidos::find($idPedido);
        
        if ($resultado['charges'][0]['payment_method'] == 'credit_card') {
            $pedido->id_transacao = $resultado['id'];
            $pedido->gateway_pagamento = 'Pagar.me';
            $pedido->id_status = 3;
            $pedido->update();
            
            return response()->json($pedido);
        } else {
            $pedido->id_transacao = $resultado['id'];
            $pedido->gateway_pagamento = 'Pagar.me';
            $pedido->id_status = 2;
            $pedido->qr_code = $resultado['charges'][0]['last_transaction']['qr_code'];
            $pedido->qr_code_url = $resultado['charges'][0]['last_transaction']['qr_code_url'];
            $pedido->update();
            
            return response()->json($pedido);
        }
    }

    public function pagamentoPix($id)
    {
        $pedido = Pedidos::find($id);
        
        if (!$pedido) {
            abort(404);
        }
        
        return view('facilitrip.conta.pagamento-pix', compact('pedido'));
    }

    public function webhookProcess(Request $request)
    {
        $data = $request->all();
        $eventType = str_replace('.', '_', $data['type']);
        $resultado = $this->managementAPI->startHook($eventType, $data);
        return response()->json(['data' => $resultado], 200);
    }
}
