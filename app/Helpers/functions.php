<?php

use App\Models\Configuracoes;
use App\Models\Igreja;
use App\Models\Localizacao;
use App\Models\Carrinhos;
use App\Models\ItensPedidos;
use App\Models\PeriodosValores;
use App\Models\Permissoes;
use App\Models\Estoque;
use App\Models\Agenda;
use App\Models\RegiaoAtendida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

function empresa()
{
    return Auth::user()->empresa;
}


function getMoney($value, $moeda = null)
{
    if ($value === null) {
        return '0,00';
    }
    if ($moeda !== null) {
        return $moeda . " " . number_format($value, 2, ',', '.');
    } else {
        return @number_format($value, 2, ',', '.');
    }
}
if (!function_exists('saveMoney')) {
    function saveMoney($value)
    {

        if ($value === null) {
            return 0.00;
        }
        $money = str_replace(".", "", $value);
        $money = str_replace(",", ".", $money);
        return $money;
    }
}

function localizacao(){
    
       
    $sessionId = Session::getId();

    $localizacao = Localizacao::updateOrCreate([
         'session_id'=> $sessionId,
     ]);

   return  $localizacao;
}

function carrinho_localizacao(){
    $sessionId = Session::getId();

    $carrinhos = Carrinhos::where('session_id', $sessionId)->where('tipo', 'toy')->get();

    if ($carrinhos){
        return $carrinhos->count();
    }
    else{
        return null;
    }
}
function permissoes(){
    $permissoes = Permissoes::where('id_user', Auth::user()->id)->get();

    return $permissoes;
}
function periodo_min($id_produto) {

    $periodo_min = PeriodosValores::where('id_produto', $id_produto)
    ->join('periodos', 'periodos_valores.id_periodo', '=', 'periodos.id')
    ->orderBy('periodos.dias', 'asc')->first();
    if(!$periodo_min){
        $periodo_min = '00.00';
    }
    return $periodo_min;
}
function valor_periodo_min($id_produto) {

    $periodo_min = PeriodosValores::where('id_produto', $id_produto)
    ->join('periodos', 'periodos_valores.id_periodo', '=', 'periodos.id')
    ->orderBy('periodos.dias', 'asc')->first();
    if(!$periodo_min){
        return '00.00';
    }
    return $periodo_min->valor_periodo;
}
function periodo_dias($data_inicio, $data_termino) {
    $inicio = new DateTime($data_inicio);
    $termino = new DateTime($data_termino);
    $intervalo = $inicio->diff($termino);

    return $intervalo->days;
}


function FirstName($name){
    $nome = explode(' ', trim($name));
    return $nome[0];
}

function itens($id)
{
    $itens = ItensPedidos::where('id_pedido', $id)->get();
    $itensFiltrados = [];
    $idItensAnteriores = [];
    $data_entrega_anterior = null;
    $data_devolucao_anterior = null;

    foreach ($itens as $item) {
        $id_item = $item->id_produto;

        if ($item->tipo_locacao == 'aluguel'){
            if (!in_array($id_item, $idItensAnteriores)) {
                if (isset($item->entrega->data_entrega) && $item->entrega->data_entrega != $data_entrega_anterior && $item->entrega->data_devolucao != $data_devolucao_anterior) {
                    $itensFiltrados[] = $item;
                    $idItensAnteriores[] = $id_item;
                    $data_entrega_anterior = $item->entrega->data_entrega;
                }
            }
        }
        else{
            $itensFiltrados[] = $item;
        }
    }

    return $itensFiltrados;
}
function itens_compras($id)
{
    $itens = ItensPedidos::where('id_pedido', $id)->where('tipo_locacao', 'venda')->get();
    return $itens;
}

function qtdItens($id, $id_produto, $data_entrega, $data_devolucao)
{
    $itens = ItensPedidos::where('id_pedido', $id)->get();
    $qtd = 0;

    foreach ($itens as $item) {
        if($item->id_produto == $id_produto){
            if ($item->entrega->data_entrega == $data_entrega && $item->entrega->data_devolucao == $data_devolucao) {
                $qtd = $qtd + 1;
            }
        }
    }

    return $qtd;
}

if (!function_exists('customAsset')) {
    /**
     * Gera uma URL para o recurso com uma URL base personalizada.
     *
     * @param string $path Caminho para o arquivo.
     * @param string|null $baseUrl URL base personalizada.
     * @return string
     */
    function customAsset($path, $baseUrl = null)
    {
        $baseUrl = $baseUrl ?: config('app.custom_asset_url', env('CUSTOM_ASSET_URL', url('/')));
        return $baseUrl . '/' . ltrim($path, '/');
    }
}


function estados() {
    return [
        'AC' => 'Acre',
        'AL' => 'Alagoas',
        'AP' => 'Amapá',
        'AM' => 'Amazonas',
        'BA' => 'Bahia',
        'CE' => 'Ceará',
        'DF' => 'Distrito Federal',
        'ES' => 'Espírito Santo',
        'GO' => 'Goiás',
        'MA' => 'Maranhão',
        'MT' => 'Mato Grosso',
        'MS' => 'Mato Grosso do Sul',
        'MG' => 'Minas Gerais',
        'PA' => 'Pará',
        'PB' => 'Paraíba',
        'PR' => 'Paraná',
        'PE' => 'Pernambuco',
        'PI' => 'Piauí',
        'RJ' => 'Rio de Janeiro',
        'RN' => 'Rio Grande do Norte',
        'RS' => 'Rio Grande do Sul',
        'RO' => 'Rondônia',
        'RR' => 'Roraima',
        'SC' => 'Santa Catarina',
        'SP' => 'São Paulo',
        'SE' => 'Sergipe',
        'TO' => 'Tocantins',
    ];
}

function carrinho(){
    $sessionId = Session::getId();

    $carrinhos = Carrinhos::where('session_id', $sessionId)->where('tipo', 'toy')->get();

    if ($carrinhos){
        return $carrinhos;
    }
    else{
        return null;
    }
}
if (!function_exists('agenda_dias_bloqueados')) {
    function agenda_dias_bloqueados()
    {
        $franquia = localizacao()->franquia_id;

        $agenda = Agenda::where('id_franquia', $franquia)->first();
        $intervalos = explode(', ', $agenda->dias_bloqueados ?? ''); // Garantir que dias_bloqueados não seja nulo

        if($agenda && $agenda->dias_bloqueados){
            return array_map(function ($intervalo) {
                // Quebra os intervalos no formato '2024-12-13 ate 2024-12-26'
                [$from, $to] = explode(' ate ', $intervalo);
                return [
                    'from' => trim($from),
                    'to'   => trim($to)
                ];
            }, $intervalos);
        }
        else{
            return null;
        }
    }
}
if (!function_exists('agenda_dias_semana')) {
    function agenda_dias_semana()
    {
        $franquia = localizacao()->franquia_id;
        $agenda = Agenda::where('id_franquia', $franquia)->first();
    
        return ($agenda && $agenda->dias_semanas) ? $agenda->dias_semanas : '';
    }
}



function todosProdutos($produtos){
    $localizacao = localizacao();
    $produtosaluguel = $produtos->filter(function ($produto) use ($localizacao) {
        return $produto->modalidade === 'alugar' && Estoque::where('id_produto', $produto->id)
            ->where('tipo_locacao','!=', 'venda')
            ->where('status', 'Disponível')
            ->where('id_franqueado', $localizacao->franquia_id)
            ->exists();
    });

    $produtosvenda = $produtos->filter(function ($produto) use ($localizacao) {
        return $produto->modalidade === 'vender' && Estoque::where('id_produto', $produto->id)
            ->where('tipo_locacao','!=', 'aluguel')
            ->where('status', 'Disponível')
            ->where('id_franqueado', $localizacao->franquia_id)
            ->exists();
    });
    $produtosaluguelvenda = $produtos->filter(function ($produto) use ($localizacao) {
        return $produto->modalidade === 'alugar_vender' && Estoque::where('id_produto', $produto->id)
            ->where('status', 'Disponível')
            ->where('id_franqueado', $localizacao->franquia_id)
            ->exists();
    });
            
    $produtosComModalidades = collect();
    foreach ($produtosaluguelvenda as $produto) {
        $produtoDisponivelAluguel = Estoque::where('status', 'Disponível')
            ->where('id_franqueado', $localizacao->franquia_id)
            ->where('id_produto', $produto->id)
            ->where('tipo_locacao','!=', 'venda')
            ->count();
        
    
        $produtoDisponivelVenda = Estoque::where('status', 'Disponível')
            ->where('id_franqueado', $localizacao->franquia_id)
            ->where('id_produto', $produto->id)
            ->where('tipo_locacao','!=', 'aluguel')
            ->count();
       
    
        if ($produtoDisponivelAluguel > 0 && $produtoDisponivelVenda > 0) {
            $produto->modalidade = 'alugar_vender';
        } elseif ($produtoDisponivelAluguel > 0) {
            $produto->modalidade = 'alugar';
        } elseif ($produtoDisponivelVenda > 0) {
            $produto->modalidade = 'vender';
        }

        $produtosComModalidades->push($produto);
    }
    

    $todosProdutos = collect();
    $todosProdutos = $todosProdutos->merge($produtosaluguel->values());
    $todosProdutos = $todosProdutos->merge($produtosvenda->values());
    $todosProdutos = $todosProdutos->merge($produtosComModalidades->values());

    return $todosProdutos;
}
// function todosProdutos($produtos){
//     $localizacao = localizacao();
//     $produtosaluguel = $produtos->filter(function ($produto) use ($localizacao) {
//         return $produto->modalidade === 'alugar' && Estoque::where('id_produto', $produto->id)
//             ->where('tipo_locacao', 'aluguel')
//             ->where('status', 'Disponível')
//             ->where('id_franqueado', $localizacao->franquia_id)
//             ->exists();
//     });

//     $produtosvenda = $produtos->filter(function ($produto) use ($localizacao) {
//         return $produto->modalidade === 'vender' && Estoque::where('id_produto', $produto->id)
//             ->where('tipo_locacao', 'venda')
//             ->where('status', 'Disponível')
//             ->where('id_franqueado', $localizacao->franquia_id)
//             ->exists();
//     });

//     $produtosaluguelvenda = $produtos->filter(function ($produto) {
//         return $produto->modalidade === 'alugar_vender';
//     });

//     $produtosComModalidades = collect();
    
//     foreach ($produtosaluguelvenda as $produto) {
//         $produtosComModalidades->push($produto);
    
//         if ($produto->modalidade == 'alugar_vender') {
//             $produtoDisponivelAluguel = Estoque::where('status', 'Disponível')
//                 ->where('id_franqueado', $localizacao->franquia_id)
//                 ->where('id_produto', $produto->id)
//                 ->where('tipo_locacao', 'aluguel')
//                 ->count();
    
//             if ($produtoDisponivelAluguel) {
//                 $produtoAlugar = $produto->replicate();
//                 $produtoAlugar->id = $produto->id;
//                 $produtoAlugar->modalidade = 'alugar';
//                 $produtosComModalidades->push($produtoAlugar);
//             }
    
//             $produtoDisponivelVenda = Estoque::where('status', 'Disponível')
//                 ->where('id_franqueado', $localizacao->franquia_id)
//                 ->where('id_produto', $produto->id)
//                 ->where('tipo_locacao', 'venda')
//                 ->count();
    
//             if ($produtoDisponivelVenda) {
//                 $produtoVender = $produto->replicate();
//                 $produtoVender->id = $produto->id; 
//                 $produtoVender->modalidade = 'vender';
//                 $produtosComModalidades->push($produtoVender);
//             }
//         }
//     }

//     $produtosComModalidades = $produtosComModalidades->filter(function ($produto) {
//         return $produto->modalidade != 'alugar_vender';
//     });

//     $todosProdutos = collect();
//     $todosProdutos = $todosProdutos->merge($produtosaluguel->values());
//     $todosProdutos = $todosProdutos->merge($produtosvenda->values());
//     $todosProdutos = $todosProdutos->merge($produtosComModalidades->values());

//     return $todosProdutos;
// }
