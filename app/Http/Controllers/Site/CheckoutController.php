<?php

namespace App\Http\Controllers\Site;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\GatewayCreateCustomerRequest;
use App\Http\Requests\GatewayUpdateCustomerRequest;
use App\Http\Requests\PagamentoCartaoRequest;
use App\Models\DadosClientes;
use App\Models\Franquias;
use App\Models\Pedidos;
use App\Models\User;
use App\Services\ManagementAPI;
use App\Services\PagarMeService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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

        if ($customer) {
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
        $pedido = Pedidos::find($idPedido);
        $franquia = Franquias::find($pedido->id_franquia);
        if ($franquia->chave_secreta_inter && $pedido->id_forma_pagamento == 1) {
                $cliente = DadosClientes::where('id_user', $pedido->id_cliente)->first();
                $user = User::find($pedido->id_cliente);

                $cpfCnpj = $cliente->cpf;
                $cpfCnpj = $this->cleanDocumentNumber($cpfCnpj);


                $payload = [
                    "gateway" => "inter", 
                    "franquia_id" => $pedido->id_franquia,
                    "amount" => $pedido->valor_total,
                    "payer_info" => [
                        "cpf_cnpj" => $cpfCnpj,
                        "document_type" => "FISICA",
                        "name" => $user->name,
                    ]
                ];

                $resultado = $this->makeHttpRequest(env('PAYMENT_API_URL'), $payload);
                if ($resultado == null) {
                    return response()->json(['error' => "Não foi possível realizar o pagamento"], 400);
                }


                $pedido->id_transacao = $resultado['pix']['chargeNumber'] ?? null;
                $pedido->gateway_pagamento = 'Inter';
                $pedido->id_status = $pedido->pagamento == 'parcial' ? 11 : 3;
                $pedido->qr_code = $resultado['pix']['qrCodeInfo']['payload'] ?? null;
                $pedido->qr_code_url = $resultado['pix']['qrCodeInfo']['qrCodeBase64'] ?? null;
                $pedido->update();

                return response()->json($pedido);
            }
       else if ($franquia->gateway == 'pagarme') {
            $resultado = $this->managementAPI->startPagamento('POST', $data['tipoPagamento'], $data);
            if (@$resultado['error']) {
                $pagarmeService = new PagarMeService();
                $erros = $pagarmeService->translate($resultado['message']);

                return response()->json(['errors' => $erros], 400);
            }
            if ($pedido->id_forma_pagamento == 2) {
                if ($resultado['charges'][0]['last_transaction']['status'] == 'captured') {
                    $pedido->id_transacao = $resultado['id'];
                    $pedido->gateway_pagamento = 'Pagar.me';
                    $pedido->id_status = $pedido->pagamento == 'parcial' ? 11 : 3;
                    $pedido->update();

                    return response()->json($pedido);
                } else if ($resultado['charges'][0]['last_transaction']['status'] == 'waiting_payment' || $resultado['charges'][0]['last_transaction']['status'] == 'waiting_capture' || $resultado['charges'][0]['last_transaction']['status'] == 'partial_capture') {
                    $pedido->id_transacao = $resultado['id'];
                    $pedido->gateway_pagamento = 'Pagar.me';
                    $pedido->id_status = 2;
                    $pedido->update();
                    return response()->json(['errors' => ['waiting']], 400);
                } else {
                    return response()->json(['errors' => ['Houve um erro ao processar seu pagamento, tente novamente mais tarde.']], 400);
                }
            } else {
                $pedido->id_transacao = $resultado['id'];
                $pedido->gateway_pagamento = 'Pagar.me';
                $pedido->id_status = 2;
                $pedido->qr_code = $resultado['charges'][0]['last_transaction']['qr_code'];
                $pedido->qr_code_url = $resultado['charges'][0]['last_transaction']['qr_code_url'];
                $pedido->update();

                return response()->json($pedido);
            }
        } else if ($franquia->gateway == 'asaas') {
            $resultado = $this->managementAPI->start('Payments', 'Asaas', $data, $franquia->apiKey);
            if (isset($resultado['errors'])) {
                $errorMessages = array_map(function ($error) {
                    return $error['description'];
                }, $resultado['errors']);
                
                return response()->json([
                    'errors' => $errorMessages
                ], 400);
            }
            if($pedido->id_forma_pagamento == 2){
                $pedido->id_transacao = $resultado['id'];
                $pedido->gateway_pagamento = 'Asaas';
                $pedido->id_status = $pedido->pagamento == 'parcial' ? 11 : 3;
                $pedido->update();
            }else{
                $pedido->id_transacao = $resultado['id'];
                $pedido->gateway_pagamento = 'Asaas';
                $pedido->id_status = 2;
                $pedido->qr_code = $resultado['chargeDetails']['payload'];
                $pedido->qr_code_url = $resultado['chargeDetails']['encodedImage'];
                $pedido->update();
            }
            return response()->json($pedido);
        } 
        }

    public function pagamentoPix($id)
    {
        $pedido = Pedidos::find($id);

        if (!$pedido) {
            abort(404);
        }

        return view('site.conta.pagamento-pix', compact('pedido'));
    }

    public function webhookAsaasProcess(Request $request)
    {
        Log::info('Asaas PIX Webhook Received:', $request->all());
    
        $data = $request->all();
    
        if ($data['event'] === 'PAYMENT_RECEIVED' || $data['event'] === 'PAYMENT_CONFIRMED') {
            $paymentId = $data['payment']['id'];
            $status = $data['payment']['status'];
    
            $pedido = Pedidos::where('id_transacao', $paymentId)->first();
    
            if ($pedido) {
                switch ($status) {
                    case 'RECEIVED':
                    case 'CONFIRMED':
                        $pedido->id_status = 3; 
                        break;
                    case 'OVERDUE':
                    case 'REFUNDED':
                        $pedido->id_status = 10;
                        break;
                    default:
                        $pedido->id_status = 2; 
                        break;
                }
    
                $pedido->update();
    
                Log::info('Order status updated:', ['order_id' => $pedido->id, 'new_status' => $pedido->id_status]);
    
                return response()->json(['message' => 'Order status updated successfully'], 200);
            } else {
                Log::error('Order not found for payment ID:', ['payment_id' => $paymentId]);
                return response()->json(['error' => 'Order not found'], 404);
            }
        } else {
            Log::info('Unhandled Asaas PIX event:', ['event' => $data['event']]);
            return response()->json(['message' => 'Event not handled'], 200);
        }
    }

    public function webhookPagarMeProcess(Request $request)
    {
        Log::info('Pagar.me Webhook Received:', $request->all());

        if (!$request->has('type') || !$request->has('data')) {
            Log::error('Dados do webhook do Pagar.me incompletos:', $request->all());
            return response()->json(['error' => 'Dados do webhook incompletos'], 400);
        }

        $eventType = $request->input('type'); 
        $eventData = $request->input('data'); 

        if ($eventType === 'transaction_status_changed') {
            $transactionId = $eventData['id']; 
            $status = $eventData['status']; 

            $pedido = Pedidos::where('id_transacao', $transactionId)->first();

            if (!$pedido) {
                Log::error('Pedido não encontrado para a transação:', ['transaction_id' => $transactionId]);
                return response()->json(['error' => 'Pedido não encontrado'], 404);
            }

            switch ($status) {
                case 'paid': 
                    $pedido->id_status = 3; 
                    break;
                case 'refused': 
                case 'chargedback': 
                    $pedido->id_status = 10; 
                    break;
                default:
                    $pedido->id_status = 2; 
                    break;
            }

            $pedido->update();

            Log::info('Status do pedido atualizado:', [
                'pedido_id' => $pedido->id,
                'novo_status' => $pedido->id_status,
            ]);

            return response()->json(['message' => 'Webhook processado com sucesso'], 200);
        }

        return response()->json(['message' => 'Evento não tratado'], 200);
    }

    public function verificarStatusPedido($token)
    {
        $pedido = Pedidos::where('token', $token)->first();
    
        if (!$pedido) {
            return response()->json(['error' => 'Pedido não encontrado'], 404);
        }
    
        return response()->json([
            'status' => $pedido->id_status,
            'message' => 'Status do pedido retornado com sucesso.'
        ]);
    }

    private function makeHttpRequest($url, $data, $method = 'POST')
    {
        $options = [
            'http' => [
                'header'  => "Content-type: application/json\r\nAccept: application/json\r\n",
                'method'  => $method,
                'content' => json_encode($data)
            ]
        ];

        $context  = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        
        if ($result === FALSE) {
            throw new \Exception("Error making HTTP request to $url");
        }
        
        return json_decode($result, true);
    }
    private function cleanDocumentNumber($document)
    {
        return preg_replace('/[^0-9]/', '', $document);
    }
}
