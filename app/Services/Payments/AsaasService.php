<?php

namespace App\Services\Payments;

use App\Models\DadosClientes;
use App\Models\Pedidos;
use Illuminate\Support\Facades\Log;

class AsaasService
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('ASAAS_API_URL');
    }

    private function getHeaders($apiKey)
    {

        return [
            'Content-Type: application/json',
            'access_token: ' . $apiKey,
            'User-Agent: Facilitoy/1.0',
        ];
    }

    private function sendRequest(string $endpoint, string $method, array $data = [], $apiKey = null)
    {
        
        $url = "$this->apiUrl$endpoint";
        $ch = curl_init();

        $headers =  $this->getHeaders($apiKey);

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        if (!empty($data)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        Log::info('Inicio da requisição CURL', ['url' => $url, 'method' => $method, 'headers' => $headers, 'data' => $data]);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return ['error' => true, 'message' => $error];
        }
        Log::info('Resposta da requisição CURL', ['response' => $response]);

        return json_decode($response, true);
    }

    public function createCustomer(array $data, $apiKey = null)
    {
        return $this->sendRequest('/customers', 'POST', $data, $apiKey);
    }

    public function createPayment(array $data, $apiKey = null)
    {
        return $this->sendRequest('/payments', 'POST', $data, $apiKey);
    }

    public function start($data, $apiKey)
    {
        $pedido = Pedidos::find($data['idPedido']);
        $cliente = $pedido->cliente;
        $dadosCliente = $cliente->dados;
    
        if ($data['tipoPagamento'] == 'pix') {
            $cep = $cliente->enderecos->first()->cep ?? $pedido->franquia->cep;
        } else {
            $cep = $data['payments'][0]['credit_card']['card']['billing_address']['zip_code'];
        }
    
        $cleanPhoneNumber = preg_replace('/[^\d]/', '', $dadosCliente->celular);
    
        $customerData = [
            'name' => $cliente->name,
            'cpfCnpj' => preg_replace('/[\.\-]/', '', $dadosCliente->cpf),
            'email' => $cliente->email,
            'phone' => $cleanPhoneNumber,
            'mobilePhone' => $cleanPhoneNumber,
            'postalCode' => $cep,
            'notificationDisabled' => true,
        ];
    
        $customer = $this->createCustomer($customerData, $apiKey);
    
        DadosClientes::where('id_user', $cliente->id)->update(['id_gateway' => $customer['id']]);
    
        Log::info('Novo cliente criado!', ['Cliente' => $customer]);


        if (isset($customer['id'])) {
            $paymentData = [
                'customer' => $dadosCliente->id_gateway ?? $customer['id'],
                'billingType' => $data['tipoPagamento'] === 'pix' ? 'PIX' : 'CREDIT_CARD', 
                'value' => intval(str_replace([',', '.'], '', $data['items'][0]['amount'])),
                'dueDate' => date('Y-m-d'),
                'description' => 'Pagamento - ' . $data['items'][0]['code'],
            ];
            if ($data['tipoPagamento'] == 'pix') {
                $paymentData['pix'] = [
                    'description' => 'Pagamento PIX - ' . $data['items'][0]['code'],
                ];
            } else {
                $paymentData["creditCard"] = [
                    "holderName" => $data['payments'][0]['credit_card']['card']['holder_name'],
                    "number" => $data['payments'][0]['credit_card']['card']['number'],
                    "expiryMonth" => intval($data['payments'][0]['credit_card']['card']['exp_month']),
                    "expiryYear" => intval($data['payments'][0]['credit_card']['card']['exp_year']),
                    "ccv" => $data['payments'][0]['credit_card']['card']['cvv']
                ];

                $paymentData["creditCardHolderInfo"] = [
                    "name" => $cliente->name,
                    "email" => $cliente->email,
                    "cpfCnpj" => $dadosCliente->cpf,
                    "postalCode" => $dadosCliente->cep,
                    "addressNumber" => $dadosCliente->numero,
                    "phone" => $dadosCliente->celular
                ];
            }
            $response = $this->createPayment($paymentData, $apiKey);
            if (@$response['billingType'] == 'PIX') { 
                $chargeDetails = $this->sendRequest("/payments/{$response['id']}/pixQrCode", 'GET', [], $apiKey);
                if (isset($chargeDetails)) {
                    $response['chargeDetails'] = $chargeDetails;   
                }

            }

            return $response;
        }

        return null;
    }
}
