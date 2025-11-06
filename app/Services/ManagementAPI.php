<?php

namespace App\Services;

use App\Models\Pedidos;
use Illuminate\Support\Facades\Log;

class ManagementAPI
{
    protected $pagarMeService;

    public function __construct(PagarMeService $pagarMeService)
    {
        $this->pagarMeService = $pagarMeService;
    }

    public function start(string $baseNamespace, string $gateway, array $data, $apiKey)
    {
        $className = "App\\Services\\$baseNamespace\\" . ucfirst($gateway) . "Service";

        if (!class_exists($className)) {
            throw new \Exception("Service class $className not found.");
        }

        $gatewayService = app($className);

        if (!method_exists($gatewayService, 'start')) {
            throw new \Exception("Method 'start' not defined in $className.");
        }

        Log::info("Starting process for $baseNamespace::$gateway", ['data' => $data]);

        $response = $gatewayService->start($data, $apiKey);
        return $response;
    }

    public function startPagamento(string $requestType, string $entity, array $dadosPagamento)
    {
        $method = strtolower($requestType) . ucfirst($entity);
        
        if (method_exists($this->pagarMeService, $method)) {
            Log::info("Calling method {$method} on PagarMeService", ['data' => $dadosPagamento]);
            $Pagamento =  $this->pagarMeService->$method($dadosPagamento);
            return $Pagamento;
        }
        
    }
    
    public function startHook(string $eventType, array $dadosHook)
    {
        Log::info("Init {$eventType} process on PagarMeService", ['data' => $dadosHook]);
        $process = $this->pagarMeService->hookReturn($eventType, $dadosHook);
        return $process;
    }
}
