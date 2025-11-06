<?php

namespace App\Http\Controllers\Site;
use App\Models\Cupons;
use App\Models\Enderecos;
use App\Models\EntregaPedido;
use App\Models\EntregaProduto;
use App\Models\Estoque;
use App\Models\FormaPagamento;
use App\Models\Franquias;
use App\Models\ItensPedidos;
use App\Models\CEPBloqueados;
use App\Models\Localizacao;
use App\Models\Pedidos;
use App\Models\Carrinhos;
use App\Models\RegiaoAtendida;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Mail\Compra;
use App\Mail\Pedido;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class PagamentoController extends Controller
{

    public function dados($token = null)
    {
        $sessionId = Session::getId();
        $pedido = Pedidos::where('token', $token)->first();

        if($pedido->id_cliente){
            $cliente = $pedido->cliente;
        }
        else{
            $cliente = null;
        }
        $valido = true;
    
        if (Auth::check()) {
            if ($cliente && Auth::user()->id !== $cliente->id) {
                return view('site.pagamento.sem_acesso');
            }
            if ($cliente && Auth::user()->id == $cliente->id) {
                $cliente = (object)[
                    'name' => $cliente->name,
                    'email' => $cliente->email,
                    'cpf' => $cliente->dados?->cpf,
                    'data_nascimento' => $cliente->dados?->data_nascimento,
                    'celular' => $cliente->dados?->celular,
                    'telefone' => $cliente->dados?->telefone,
                    'password' => $cliente->password,
                ];
            }
        } else {
            if ($cliente) {
                $valido = false;
                $dataNascimento = $cliente->dados?->data_nascimento
                    ? Carbon::parse($cliente->dados->data_nascimento)->format('d/m/Y')
                    : null;
    
                $cliente = (object)[
                    'name' => $this->mascararString($cliente->name, ' ', ' '),
                    'email' => $this->mascararString($cliente->email, '@', '.'),
                    'cpf' => $this->mascararString($cliente->dados?->cpf, '.', '-'),
                    'data_nascimento' => $this->mascararString($dataNascimento, '/', ' '),
                    'celular' => $this->mascararString($cliente->dados?->celular, '(', ')'),
                    'telefone' => $this->mascararString($cliente->dados?->telefone, '(', ')'),
                    'password' => str_repeat('*', strlen($cliente->password ?? '')),
                ];
            }
        }
    
        $franquia = Franquias::find($pedido->id_franquia);
        
        $localizacao = Localizacao::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'franquia_id' => $franquia->id,
                'cidade' => $franquia->cidade,
                'estado' => $franquia->estado,
            ]
        );
    
        if (!$localizacao->cidade) {
            $localizacao->update([
                'franquia_id' => $franquia->id,
                'cidade' => $franquia->cidade,
                'estado' => $franquia->estado,
            ]);
        }
    
        return view('site.pagamento.dados', compact('pedido', 'cliente', 'valido'));
    }

    public function mascararString($string, $carac_1, $carac_2)
    {
        $cont = false;
        if($string){
            $stringMascarado = '';
            foreach (str_split($string) as $char) {
                if ($char === $carac_1 || $char === $carac_2) {
                    $stringMascarado .= $char;
                    $cont = true;
                } else {
                    if ($cont){
                        $stringMascarado .= '*';
                    }
                    else{
                        $stringMascarado .= $char;
                    }
                    
                }
            }
        }
        else{
            $stringMascarado = null;
        }
        return $stringMascarado;
    }

    public function forma_pagamento($token = null)
    {

        $pedido = Pedidos::where('token', $token)->first();
        if(Auth::check()){
            if (Auth::user()->id != $pedido->id_cliente){
                return view('site.pagamento.sem_acesso');
            }
        }
        else{
            return redirect(route('site.pagamento.dados', $pedido->token));
        }
        return view('site.pagamento.forma_pagamento', compact('pedido'));
        
    }
    public function entrega($token = null)
    {
        $pedido = Pedidos::where('token', $token)->first();
        if(Auth::check()){
            if (Auth::user()->id != $pedido->id_cliente){
                return view('site.pagamento.sem_acesso');
            }
        }
        else{
            return redirect(route('site.pagamento.dados', $pedido->token));
        }
        return view('site.pagamento.entrega', compact('pedido'));
    }
    public function cartao($token = null)
    {
        $pedido = Pedidos::where('token', $token)->first();
        if(Auth::check()){
            if (Auth::user()->id != $pedido->id_cliente){
                return view('site.pagamento.sem_acesso');
            }
        }
        else{
            return redirect(route('site.pagamento.dados', $pedido->token));
        }

        if($pedido->tipo_frete != 'retirar_loja'){
            $endereco_selecionado = Enderecos::where('id', $pedido->id_endereco_entrega)->first();
        }
        else{
            $endereco_selecionado = Enderecos::where('id_user', Auth::user()->id)->first();
        }

        return view('site.pagamento.cartao', compact('pedido', 'endereco_selecionado'));
    }
    public function pix($token = null)
    {
        $pedido = Pedidos::where('token', $token)->first();
        if(Auth::check()){
            if (Auth::user()->id != $pedido->id_cliente){
                return view('site.pagamento.sem_acesso');
            }
        }
        else{
            return redirect(route('site.pagamento.dados', $pedido->token));
        }
        return view('site.pagamento.pix', compact('pedido'));
    }


    public function resumo($token = null)
    {
        $pedido = Pedidos::where('token', $token)->first();
        if(Auth::check()){
            if (Auth::user()->id != $pedido->id_cliente){
                return view('site.pagamento.sem_acesso');
            }
        }
        else{
            return redirect(route('site.pagamento.dados', $pedido->token));
        }
        return view('site.pagamento.resumo', compact('pedido'));
    }


    public function endereco($token = null)
    {
        $pedido = Pedidos::where('token', $token)->first();
        if(Auth::check()){
            if (Auth::user()->id != $pedido->id_cliente){
                return view('site.pagamento.sem_acesso');
            }
        }
        else{
            return redirect(route('site.pagamento.dados', $pedido->token));
        }
        $sessionId = Session::getId();
        $endereco_temporario = Enderecos::where('id', $pedido->id_endereco_entrega)->where('tipo', 'temporario')->first();
        return view('site.pagamento.endereco', compact('pedido', 'endereco_temporario'));
    }
    public function mudarFrete($id = null, $tipo = null)
    {
        $pedido = Pedidos::where('id', $id)->first();

        if($pedido->id_endereco_entrega || $pedido->id_retirada){
            $endereco_entrega = $pedido->endereco_entrega;
            $endereco_devolucao = $pedido->endereco_devolucao;
            $franquia = localizacao()->franquia_id;

            $cep_bloqueado_entrega = CEPBloqueados::where('id_franquia', $franquia)->where('cep', $endereco_entrega->cep)->first();
            $cep_bloqueado_devolucao = CEPBloqueados::where('id_franquia', $franquia)->where('cep', $endereco_devolucao->cep)->first();

            if(!$cep_bloqueado_entrega){
                $regiao_entrega = entrega_carrinho($endereco_entrega);
            }
            if(!$cep_bloqueado_devolucao){
                $regiao_devolucao = entrega_carrinho($endereco_devolucao);
            }

            if ($regiao_entrega && $regiao_devolucao){
                if ($tipo == 'expresso'){
                    $valor_frete = $regiao_entrega->valor_entrega_expresso + $regiao_devolucao->valor_entrega_expresso;
                }
                else if($tipo == 'economico'){
                    $valor_frete = $regiao_entrega->valor_entrega_economico + $regiao_devolucao->valor_entrega_economico;
                }
                else if($tipo == 'retirar_loja'){
                    $valor_frete = 0;
                    $pedido->update(['id_retirada' => $pedido->id_franquia]);
                }
            }

            $valor_total = $pedido->valor_total_produtos + $valor_frete;
            $valor_liquido = $pedido->valor_total_produtos + $valor_frete - $pedido->valor_desconto;

            $pedido->update([
                'valor_frete' => $valor_frete,
                'valor_total' => $valor_total,
                'tipo_frete' => $tipo,
                'valor_liquido' => $valor_liquido,
            ]);
        }

        else{
            $valor_frete = '-';
            $pedido->update([
                'valor_frete' => null,
                'tipo_frete' => $tipo,
            ]);
        }
        return response()->json([$valor_frete]);
    }

    public function storeDados($id = null, Request $request)
    {
        $data = $request->except('_token');
        $pedido = Pedidos::find($id);

        $pedido->update([
            'nome_receber' => $data['nome_receber'],
            'telefone_receber' => $data['nome_receber'],
            'id_cliente' => Auth::user()->id,
        ]);
    }

    public function storeEntrega($id, Request $request)
    {
        $data = $request->except('_token');
        $pedido = Pedidos::find($id);

        $entregas = $request->input('entrega');
    
        $valor_liquido = $pedido->valor_total_produtos + $data['valor_frete'] - $data['valor_desconto'];

        $pedido->update([
            'valor_liquido' => $pedido->pagamento == 'parcial' ? $pedido->valor_liquido : $valor_liquido,
            'valor_desconto' => $data['valor_desconto']
        ]);

        if($request->input('tipo_frete')){
            if($request->input('tipo_frete') == 'expresso'){
                if ($entregas){
                    $itens = ItensPedidos::where('id_pedido', $pedido->id)->get();
                    foreach($itens as $item){
                        $entrega = EntregaPedido::find($item->entrega->id);
                        if($item->tipo_locacao == 'aluguel'){
                            $identificador = str_replace('-', '', $item->entrega->data_entrega . $item->entrega->data_devolucao);
                            if($entregas['horario_entrega'][$identificador] != null){
                                $horarioEntrega = $entregas['horario_entrega'][$identificador];
                                $horarioDevolucao = $entregas['horario_devolucao'][$identificador];
                                $horario_entrega = explode('-', $horarioEntrega); 
                                $horario_devolucao = explode('-', $horarioDevolucao); 
                                $inicio_entrega = $horario_entrega[0] . ':00:00';
                                $fim_entrega = $horario_entrega[1] . ':00:00';
                                $inicio_devolucao = $horario_devolucao[0] . ':00:00';
                                $fim_devolucao = $horario_devolucao[1] . ':00:00';
                            }
                            else{
                                return response()->json(['error' => 'horario', 'msg' => 'Precisa selecionar um horário de retirada e devolução'], 422);
                            }
                        }
                        else{
                            
                            $identificador = $item->produto->slug . "_venda";

                            if($entregas['data_entrega'][$identificador] == null){
                                return response()->json(['error' => 'horario', 'msg' => 'Precisa selecionar uma data de retirada'], 422);
                            }
                            
                            if($entregas['horario_entrega'][$identificador] != null){
                                $data_entrega = $entregas['data_entrega'][$identificador];
                                $horarioEntrega = $entregas['horario_entrega'][$identificador];
                                $horario_entrega = explode('-', $horarioEntrega); 
                                $inicio_entrega = $horario_entrega[0] . ':00:00';
                                $fim_entrega = $horario_entrega[1] . ':00:00';
                                $inicio_devolucao = null;
                                $fim_devolucao = null;
    
                                $entrega->update(['data_entrega' => $data_entrega]);
                            }
                            else{
                                return response()->json(['error' => 'horario', 'msg' => 'Precisa selecionar um horário de retirada e devolução'], 422);
                            }
                        }
                        $entrega->update([
                            'hora_entrega_de' => $inicio_entrega,
                            'hora_entrega_ate' => $fim_entrega,
                            'hora_devolucao_de' => $inicio_devolucao,
                            'hora_devolucao_ate' => $fim_devolucao
                        ]);
                    }
                }
                else {
                    return response()->json(['error' => 'horario', 'msg' => 'Precisa selecionar um horário de retirada e devolução'], 422);
                }
            }
            else if ($request->input('tipo_frete') == 'economico'){
                $itens = ItensPedidos::where('id_pedido', $pedido->id)->get();
                foreach($itens as $item){
                    if($item->tipo_locacao == 'venda'){
                        $identificador = $item->produto->slug . "_venda";
                        if($entregas['data_entrega_economico'][$identificador] != null){
                            $entrega = EntregaPedido::find($item->entrega->id);
                            if($item->tipo_locacao == 'venda'){
                                $data_entrega = $entregas['data_entrega_economico'][$identificador];
                            
                                $entrega->update(['data_entrega' => $data_entrega]);
                            }
                        }
                        else{
                            return response()->json(['error' => 'horario', 'msg' => 'Precisa selecionar uma data de retirada'], 422);
                        }
                    }
                }
            }
        }
        else {
            return response()->json(['error' => 'frete', 'msg' => 'Precisa selecionar um tipo de frete'], 422);
        }
        return response()->json(['status' => 'ok']);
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
                'numero' => 'required|numeric',
                'cidade' => 'required',
                'estado' => 'required',
                'pais' => 'required'
            ]);
            $cep = $data['cep'];
            $response = Http::withoutVerifying()->get("https://viacep.com.br/ws/{$cep}/json/");

            if ($response->failed() || isset($response['erro'])) {
                return response()->json(['error' => 'cep', 'msg' => 'CEP não encontrado ou inválido.'], 422);
            }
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

        $valor_frete = 0;

        if (entrega_carrinho($endereco)){

            $regiao_entrega = entrega_carrinho($pedido->endereco_entrega);
        
            $regiao_devolucao = entrega_carrinho($pedido->endereco_devolucao);

            if ($pedido->tipo_frete) {
                $frete = $pedido->tipo_frete;
                if ($frete == 'economico'){
                    $valor_frete = $regiao_entrega->valor_entrega_economico + $regiao_devolucao->valor_entrega_economico;
                }
                else if ($frete == 'expresso'){
                    $valor_frete = $regiao_entrega->valor_entrega_expresso + $regiao_devolucao->valor_entrega_expresso;
                }
                else if ($frete == 'retirar_loja'){
                    $valor_frete = 00.00;
                    $pedido->update(['id_retirada' => $pedido->id_franquia]);
                }
                $valor_total = $pedido->valor_total_produtos + $valor_frete;

                $pedido->update([
                    'valor_frete' => $valor_frete,
                    'valor_total' => $valor_total,
                ]);

                
            }
        } 

        $enderecoView = View::make('site.pagamento.endereco.entrega', compact('pedido'))->render();
        $outraView = View::make('site.pagamento.endereco.devolucao', compact('pedido'))->render();
        
        return response()->json([
            'enderecoView' => $enderecoView,
            'outraView' => $outraView,
            'valor_frete' => $valor_frete
        ]);
    }
    public function storeEnderecoCartao($id = null, $idEndereco = null, Request $request)
    {
        $pedido = Pedidos::find($id);
        
        if (!$idEndereco){
            $data = $request->except('_token');

            $request->validate([
                'apelido' => 'required|string|max:255',
                'cep' => 'required',
                'endereco' => 'required',
                'bairro' => 'required',
                'numero' => 'required|numeric',
                'cidade' => 'required',
                'estado' => 'required',
                'pais' => 'required'
            ]);
            $cep = $data['cep'];
            $response = Http::withoutVerifying()->get("https://viacep.com.br/ws/{$cep}/json/");

            if ($response->failed() || isset($response['erro'])) {
                return response()->json(['error' => 'cep', 'msg' => 'CEP não encontrado ou inválido.'], 422);
            }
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

        $endereco_selecionado = $endereco;

        $enderecoView = View::make('site.pagamento.endereco.todos', compact('pedido', 'endereco_selecionado'))->render();
        
        return response()->json([
            'enderecoView' => $enderecoView,
            'endereco' => $endereco
        ]);
    }
    public function storeEnderecoPagamento($id, Request $request)
    {
        $pedido = Pedidos::find($id);
        $data = $request->except('_token');

        if($pedido->tipo_frete != 'retirar_loja'){
            if(!$pedido->id_endereco_entrega && !$pedido->id_retirada){
                return response()->json(['error' => 'endereco', 'msg' => 'Precisa de um Endereço de Entrega e Devolução'], 422);
            }
            $endereco_entrega = $data['id_endereco_entrega'];

            if ($request->filled('mesmo_endereco')) {
                $endereco_devolucao = $endereco_entrega;
            }
            else{
                $endereco_devolucao = $data['id_endereco_devolucao'];
            }
            $valor_frete = $data['valor_frete'];
            $valor_total = $pedido->valor_total_produtos + $valor_frete;

            $pedido->update([
                'valor_frete' => $valor_frete,
                'valor_total' => $valor_total,
                'id_endereco_entrega' => $endereco_entrega,
                'id_endereco_devolucao' => $endereco_devolucao,
            ]);
        }
        else{
            $valor_frete = 00.00;
            $valor_total = $pedido->valor_total_produtos + $valor_frete;

            $pedido->update([
                'valor_frete' => $valor_frete,
                'valor_total' => $valor_total,
                'id_retirada' => $pedido->id_franquia
            ]);
        }

        $valor_liquido = $pedido->valor_total_produtos + $data['valor_frete'] - $data['valor_desconto'];
        $pedido->update([
            'valor_liquido' => $pedido->pagamento == 'parcial' ? $pedido->valor_liquido : $valor_liquido,
            'valor_desconto' => $data['valor_desconto']
        ]);

        return response()->json(['status' => 'ok']);
    }
    public function updateEndereco($id, $idEndereco, Request $request)
    {
        $pedido = Pedidos::find($id);
        $endereco = Enderecos::find($idEndereco);
        $data = $request->except('_token');

        $tipo = $data['tipo'];

        $request->validate([
            'apelido' => 'required|string|max:255',
            'cep' => 'required',
            'endereco' => 'required',
            'bairro' => 'required',
            'numero' => 'required|numeric',
            'cidade' => 'required',
            'estado' => 'required',
            'pais' => 'required'
        ]);
        $cep = $data['cep'];
        $response = Http::withoutVerifying()->get("https://viacep.com.br/ws/{$cep}/json/");

        if ($response->failed() || isset($response['erro'])) {
            return response()->json(['error' => 'cep', 'msg' => 'CEP não encontrado ou inválido.'], 422);
        }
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
            'tipo' => 'fixo',
        ]);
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

        $valor_frete = 0;

        if (entrega_carrinho($endereco)){

            $regiao_entrega = entrega_carrinho($pedido->endereco_entrega);
        
            $regiao_devolucao = entrega_carrinho($pedido->endereco_devolucao);

            if ($pedido->tipo_frete) {
                $frete = $pedido->tipo_frete;
                if ($frete == 'economico'){
                    $valor_frete = $regiao_entrega->valor_entrega_economico + $regiao_devolucao->valor_entrega_economico;
                }
                else if ($frete == 'expresso'){
                    $valor_frete = $regiao_entrega->valor_entrega_expresso + $regiao_devolucao->valor_entrega_expresso;
                }
                else if ($frete == 'retirar_loja'){
                    $valor_frete = 00.00;
                    $pedido->update(['id_retirada' => $pedido->id_franquia]);
                }
                $valor_total = $pedido->valor_total_produtos + $valor_frete;

                $pedido->update([
                    'valor_frete' => $valor_frete,
                    'valor_total' => $valor_total,
                ]);
            }
        } 

        $enderecoView = View::make('site.pagamento.endereco.entrega', compact('pedido'))->render();
        $outraView = View::make('site.pagamento.endereco.devolucao', compact('pedido'))->render();
        
        return response()->json([
            'enderecoView' => $enderecoView,
            'outraView' => $outraView,
            'valor_frete' => $valor_frete
        ]);
    }    

    public function storeFormaPagamento($id, Request $request)
    {
        $pedido = Pedidos::find($id);
        if ($request->filled('forma_pagamento')) {
            $forma_pagamento = $request->input('forma_pagamento');

            $pedido->update([
                'id_forma_pagamento' => $forma_pagamento,
            ]);
        }
        else{
            return response()->json(['error' => 'forma_pagamento', 'msg' => 'Precisa selecionar uma forma de pagamento'], 422);
        }
        return response()->json(['status' => 'ok']);
    }


    public function mudarFormaPagamento($id = null, $idFormaPagamento = null)
    {
        
        $pedido = Pedidos::find($id);
        $pedido->update(['id_forma_pagamento' => $idFormaPagamento]);
        

        return response()->json(['status' => 'ok']);
    }
    // public function mudarFrete($id = null, $frete = null)
    // {
        
    //     $pedido = Pedidos::find($id);

    //     if ($frete != 'retirar_loja'){
    //         if ($pedido->id_endereco_entrega){
    //             $endereco_entrega = Enderecos::where('id', $pedido->id_endereco_entrega)->first();
    //             $entrega = RegiaoAtendida::where('bairro', $endereco_entrega->bairro)->first();
    //         }
    //         else{
    //             $entrega = null;
    //         }
    //         if($pedido->id_endereco_devolucao){
    //             $endereco_devolucao = Enderecos::where('id', $pedido->id_endereco_devolucao)->first();
    //             $devolucao = RegiaoAtendida::where('bairro', $endereco_devolucao->bairro)->first();
    //         }
    //         else{
    //             $devolucao = null;
    //         }

    //         if($frete == 'economico'){
    //             if ($entrega){
    //                 $valor = $entrega->valor_entrega_economico + $devolucao->valor_entrega_economico;
    //             }
    //             else{
    //                 $valor = 00.00;
    //             }
    //         }
    //         else if ($frete == 'expresso'){
    //             if ($entrega){
    //                 $valor = $entrega->valor_entrega_expresso + $devolucao->valor_entrega_expresso;
    //             }
    //             else{
    //                 $valor = 00.00;
    //             }
    //         }
    //     }
    //     else{
    //         $valor = '00.00';
    //     }

    //     $valor_total = $pedido->valor_total_produtos + $valor;
    //     $pedido->update(['tipo_frete' => $frete, 'valor_frete' => $valor, 'valor_total' => $valor_total]);
        

    //     return response()->json($valor);
    // }

    public function buscarCupom(Request $request)
    {
        $data = $request->except('_token');
        $codigoCupom = strtoupper($data['cupom'] ?? '');

        if (empty($codigoCupom)) {
            return response()->json(['error' => 'O código do cupom é obrigatório'], 400);
        }

        $cupom = Cupons::where('codigo', $codigoCupom)
            ->where('tipo_franqueado', 'toy')
            ->first();

        if (!$cupom) {
            $this->desvincularCupomPedido($request->input('pedido'));
            return response()->json(['error' => 'Cupom não encontrado'], 404);
        }

        if ($cupom->status === 'inativo') {
            return response()->json(['error' => 'Este cupom não está mais ativo'], 404);
        }

        if (!$request->filled('pedido')) {
            if ($cupom->cuponsUsos() <= 0) {
                return response()->json(['error' => 'Este cupom já atingiu o limite de usos'], 404);
            }

            if (!$this->validarValorMinimo($cupom, $data)) {
                return response()->json(['error' => 'Não atingiu o valor mínimo para usar esse cupom'], 404);
            }
        } else {
            $pedido = Pedidos::find($request->input('pedido'));

            if (!$pedido) {
                return response()->json(['error' => 'Pedido não encontrado'], 404);
            }

            if (!$this->validarValorMinimo($cupom, $data)) {
                return response()->json(['error' => 'Não atingiu o valor mínimo para usar esse cupom'], 404);
            }

            $valorLiquido = $pedido->valor_total_produtos + $pedido->valor_frete - $data['valor_desconto'];

            $pedido->update([
                'valor_liquido' => $pedido->pagamento == 'parcial' ? $$pedido->valorLiquido : $valorLiquido,
                'valor_desconto' => $data['valor_desconto'] ?? 0,
                'id_cupom' => $cupom->id,
            ]);
        }

        // return response()->json(['success' => 'Cupom validado com sucesso'], 200);
        return response()->json($cupom);
    }

    private function desvincularCupomPedido($pedidoId)
    {
        if ($pedidoId) {
            $pedido = Pedidos::find($pedidoId);

            if ($pedido) {
                $pedido->update(['id_cupom' => null]);
            }
        }
    }

    private function validarValorMinimo($cupom, $data)
    {
        if ($cupom->valor_minimo) {
            if ($cupom->modalidade === 'frete' && ($data['valor_frete'] ?? 0) < $cupom->valor_minimo) {
                return false;
            }

            if ($cupom->modalidade === 'produtos' && ($data['valor_total_produto'] ?? 0) < $cupom->valor_minimo) {
                return false;
            }
        }

        return true;
    }


    // public function finalizar(Request $request)
    // {
    //     $pedidoId = $request->input('id');

    //     $pedido = Pedidos::find($pedidoId);

    //     $valor_liquido = $pedido->valor_total - $request->input('valor_desconto');
    //     $pedido->update([
    //         'nome_receber' => $request->input('nome_receber'),
    //         'telefone_receber' => $request->input('telefone_receber'),
    //         'observacoes' => $request->input('observacao'),
    //         'valor_desconto' => $request->input('valor_desconto'),
    //         'valor_liquido' => $valor_liquido,
    //     ]);

    //     $entregas = $request->input('entrega');
    //     if ($entregas && $pedido->tipo_frete != 'economico'){
    //         if(!empty($entregas['horario_entrega']) && !empty($entregas['horario_devolucao'])){
    //             foreach ($entregas['id_entrega'] as $index => $entregaId) {
    //                 $entrega = EntregaPedido::find($entregaId);
    //                 if ($request->input('cont') != 1){
    //                     $horarioEntrega = $entregas['horario_entrega'][$index];
    //                     $horarioDevolucao = $entregas['horario_devolucao'][$index];
    //                     $horario_entrega = explode('-', $horarioEntrega); 
    //                     $horario_devolucao = explode('-', $horarioDevolucao); 
    //                     $inicio_entrega = $horario_entrega[0] . ':00:00';
    //                     $fim_entrega = $horario_entrega[1] . ':00:00';
    //                     $inicio_devolucao = $horario_devolucao[0] . ':00:00';
    //                     $fim_devolucao = $horario_devolucao[1] . ':00:00';
    //                     // $entrega->update([
    //                     //     'hora_entrega_de' => $entregas['hora_entrega_de'][$index],
    //                     //     'hora_entrega_ate' => $entregas['hora_entrega_ate'][$index],
    //                     //     'hora_devolucao_de' => $entregas['hora_devolucao_de'][$index],
    //                     //     'hora_devolucao_ate' => $entregas['hora_devolucao_ate'][$index]
    //                     // ]);
    //                     $entrega->update([
    //                         'hora_entrega_de' => $inicio_entrega,
    //                         'hora_entrega_ate' => $fim_entrega,
    //                         'hora_devolucao_de' => $inicio_devolucao,
    //                         'hora_devolucao_ate' => $fim_devolucao
    //                     ]);
    //                 }
    //                 else{
    //                     // $entrega->update([
    //                     //     'hora_entrega_de' => $entregas['hora_entrega_de'][0],
    //                     //     'hora_entrega_ate' => $entregas['hora_entrega_ate'][0],
    //                     //     'hora_devolucao_de' => $entregas['hora_devolucao_de'][0],
    //                     //     'hora_devolucao_ate' => $entregas['hora_devolucao_ate'][0]
    //                     // ]);
    //                     $horarioEntrega = $entregas['horario_entrega'][0];
    //                     $horarioDevolucao = $entregas['horario_devolucao'][0];
    //                     $horario_entrega = explode('-', $horarioEntrega); 
    //                     $horario_devolucao = explode('-', $horarioDevolucao); 
    //                     $inicio_entrega = $horario_entrega[0] . ':00:00';
    //                     $fim_entrega = $horario_entrega[1] . ':00:00';
    //                     $inicio_devolucao = $horario_devolucao[0] . ':00:00';
    //                     $fim_devolucao = $horario_devolucao[1] . ':00:00';
    //                     $entrega->update([
    //                         'hora_entrega_de' => $inicio_entrega,
    //                         'hora_entrega_ate' => $fim_entrega,
    //                         'hora_devolucao_de' => $inicio_devolucao,
    //                         'hora_devolucao_ate' => $fim_devolucao
    //                     ]);
    //                 }
    //             }
    //         }
    //         else {
    //             return response()->json(['error' => 'horario', 'msg' => 'Precisa selecionar um horário de retirada e devolução'], 422);
    //         }
    //     }
        
    //     $carrinhos = Carrinhos::where('id_cliente', Auth::user()->id)->get();

    //     if($carrinhos->count() != 0){
    //         foreach ($carrinhos as $carrinho) {
    //             $carrinho->delete();
    //         }
    //     }

    //     if($pedido->id_forma_pagamento == '2'){
    //         Mail::send('emails.confirmar_pagamento', ['pedido' => $pedido], function ($m) use ($pedido) {
    //             $m->from('send@dvelopers.com.br', 'Facilitrip')
    //               ->to($pedido->cliente->email, $pedido->cliente->name)
    //               ->subject('Confirmação de Pagamento');
    //         });
    //     }
         

    //     return response()->json([
    //         'status' => 'ok', 
    //         'url' => $pedido->id_forma_pagamento == 2 ? route('site.conta.resumo') : route('site.pagamento.pagamentoPix', [$pedido->id])
    //     ]);
    // }
    public function finalizar($id = null)
    {
        $pedido = Pedidos::find($id);
        $franqueado = $pedido->franquia->email;

        if (!$pedido) {
            return response()->json(['error' => 'Pedido não encontrado'], 404);
        }

        $carrinhos = Carrinhos::where('id_cliente', Auth::id())->where('tipo', 'toy')->get();
        if ($carrinhos->isNotEmpty()) {
            foreach ($carrinhos as $carrinho) {
                $carrinho->delete();
            }
        }
        try {

            if ($pedido->id_forma_pagamento == 2) {
              
                Mail::to(Auth::user()->email)->send(
                    (new Compra())->with([
                        'clienteName' => Auth::user()->name,
                        'pedido' => $pedido
                    ])
                );

                Mail::to($franqueado)->send(
                    (new Pedido())->with([
                        'clienteName' => Auth::user()->name,
                        'pedido' => $pedido
                    ])
                );




            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Houve um problema ao enviar o e-mail: ' . $e->getMessage(),
            ], 500);
        }        
        if ($pedido->tipo_frete == 'retirar_loja') {
            $pedido->update([
                'id_endereco_entrega' => null,
                'id_endereco_devolucao' => null,
                'id_retirada' => $pedido->id_franquia,
            ]);
        }
        $pedido->update([
            'id_status' => 3,
        ]);

        foreach(itens_compras($pedido->id) as $item){
            $estoque = Estoque::find($item->id_item_estoque);

            $estoque->update([
                'status' => 'Indisponível'
            ]);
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
