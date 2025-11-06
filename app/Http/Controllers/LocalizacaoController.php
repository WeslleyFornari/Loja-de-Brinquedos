<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Carrinhos;
use App\Models\Franquias;
use App\Models\Localizacao;
use App\Models\RegiaoAtendida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class LocalizacaoController extends Controller
{
    public function index(){
        $sessionId = Session::getId();

        $localizacao = Localizacao::updateOrCreate([
             'session_id'=> $sessionId,
         ]);
         
       
        return  response()->json($localizacao);
    }

    public function store(Request $request)
    {
        $data = $request->except('_token');
        // $request->validate([
        //     'cep' => 'required',
        // ]);

        $cep = $data['cep'];
        $response = Http::get("https://viacep.com.br/ws/{$cep}/json/");
        $body = $response->json();
        if ($response->failed() || isset($response['erro'])) {
            return response()->json(['error' => 'cep', 'msg' => 'CEP não encontrado ou inválido.'], 422);
        }
       

        $sessionId = Session::getId();
        $bairro = '%' . $body['bairro'] . '%';
        $cidade = '%' . $body['localidade'] . '%';

        $regiaoAtendida = RegiaoAtendida::whereHas('franquia',function($q){
                return $q->where('tipo_franqueado','toy')->where('status', 'ativo');
            })->where('bairro', 'like', $bairro)
            ->where('cidade', 'like', $cidade)
            ->first();

        $localizacao = Localizacao::firstOrCreate(
            ['session_id' => $sessionId],
            ['bairro' => $data['bairro'], 'cidade' => $data['cidade'],'cep'=>$data['cep']]
        );

        if ($regiaoAtendida) {

            if ($localizacao->franquia_id != $regiaoAtendida->id_franqueado) {
                $carrinhos = Carrinhos::where('session_id', $sessionId)->where('tipo', 'toy')->get();
                if ($carrinhos->isNotEmpty()) {
                    $carrinhos->each(function($carrinho) {
                        $carrinho->delete();
                    });
                }
            }

            $data['regiao_atendida'] = 'sim';
            $data['franquia_id'] = $regiaoAtendida->id_franqueado;

            $localizacao->update([
                'bairro' => $regiaoAtendida->bairro,
                'cidade' => $regiaoAtendida->cidade,
                'franquia_id' => $data['franquia_id'],
                'regiao_atendida' => $data['regiao_atendida'],
            ]);
            $franquia = Franquias::find($data['franquia_id']);
            $localizacao['url'] = $franquia->url . '?s='.Session::getId();


        } else {
            $data['regiao_atendida'] = 'nao';
            $data['session_id'] = "-";

            $localizacao->update([
                'regiao_atendida' => $data['regiao_atendida'],
            ]);

            return response()->json(['error' => 'regiao', 'msg' => 'Região não atendida.'], 422);
        }
       
        return response()->json($localizacao);
    }


    public function storePesquisa(Request $request){
        $data = $request->except('_token');
        $sessionId = Session::getId();
        $localizacao = Localizacao::where('session_id', $sessionId)->first();

        if ($request->filled('local_id')) {
            $regiaoAtendida = RegiaoAtendida::find($data['local_id']);
            if ($localizacao && $regiaoAtendida) {
                if ($localizacao->franquia_id != $regiaoAtendida->id_franqueado) {
                    $carrinhos = Carrinhos::where('session_id', $sessionId)->where('tipo', 'toy')->get();
                    if ($carrinhos->isNotEmpty()) {
                        $carrinhos->each(function($carrinho) {
                            $carrinho->delete();
                        });
                    }
                }
                $localizacao->update([
                    'estado' => $regiaoAtendida->estado,
                    'cidade' => $regiaoAtendida->cidade,
                    'franquia_id' => $regiaoAtendida->id_franqueado,
                ]);
            }
        }

        if ($request->filled('data_inicio')) {
            if ($localizacao) {
                $localizacao->update([
                    'data_inicio' => $data['data_inicio'],
                ]);
            }
        }
        if ($request->filled('data_termino')) {
            if ($localizacao) {
                $localizacao->update([
                    'data_fim' => $data['data_termino'],
                ]);
            }
        }

        return response()->json($localizacao);

    }

    public function storeUnidade(Request $request){

        $data = $request->except('_token');
        // $regiao = RegiaoAtendida::find($data['regiao']); 
        $regiao = RegiaoAtendida::find($data['cidade']); 

        $sessionId = Session::getId();
        $localizacao = Localizacao::updateOrCreate([
            'session_id'=> $sessionId,
        ],[
            'franquia_id'=> $data['id_franqueado'],
            'cep' => null,
            'bairro' => null,
            'estado' => $data['estado'],
            'cidade' => $data['cidade'],
            'regiao_atendida'=>'sim',
        ]);

        $franquia = Franquias::find($data['id_franqueado']);


        return response()->json(['url'=>$franquia->url . '?s='.$sessionId, 'localizacao' => $localizacao]);

    }
    public function buscaCidade(Request $request){
        $data = $request->except('_token');
      
        $franquia = Franquias::find(localizacao()->id_franquia);
        $cidades = Franquias::where('status', 'ativo')->where('tipo_franqueado', 'toy')->where('cidade',$data['cidade'])->get();

        // $regiao = RegiaoAtendida::find($data['regiao']); 
    

        $sessionId = Session::getId();
        Localizacao::updateOrCreate([
            'session_id'=> $sessionId,
        ],[
            'franquia_id'=>$data['franquia_id'],
        ]);

        return response()->json(['url'=>$franquia->url . '?s='.Session::getId() ]);

    }
}