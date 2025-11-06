<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BaseStatusPedidos;
use App\Models\EntregaPedido;
use App\Models\FormaPagamento;
use App\Models\ProdutoCategoria;
use App\Models\Franquias;
use App\Models\Pedidos;
use App\Models\Produtos;
use App\Models\RegiaoAtendida;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Dhtmlx\Connector\JSONSchedulerConnector;
use Dhtmlx\Connector\JSONOptionsConnector;

class RelatoriosController extends Controller
{
   
    public function index(Request $request)
    {
        if (Auth::user()->role == 'franqueado'){

            $pedidos = Pedidos::where('id_franquia', Auth::user()->id_franquia)->orderBy('created_at', 'asc')->get();

            $clientes = User::where('role', 'user')->get();

            $produtos = Produtos::get();

            $regioes = RegiaoAtendida::where('id_franqueado', Auth::user()->id_franquia)->get();

            $formas_pagamento = FormaPagamento::all();
           
        }
        else{

            $pedidos = Pedidos::orderBy('created_at', 'asc')->get();

            $clientes = User::get();

            $produtos = Produtos::get();

            $regioes = RegiaoAtendida::all();

            $formas_pagamento = FormaPagamento::all();
      
        }
        
        return view('admin.relatorios.menu', compact('pedidos', 'clientes', 'produtos', 'regioes', 'formas_pagamento'));
    }



    public function pedidosSemPagamento(Request $request)
    {
            if (Auth::user()->role == 'franqueado'){

                $pedidos = Pedidos::where('id_franquia', Auth::user()->id_franquia)->where('id_status', '2')->orderBy('created_at', 'asc')->get();
            }
            else{

                $pedidos = Pedidos::where('id_status', '2')->orderBy('created_at', 'asc')->get();
                
            }
            
            return view('admin.relatorios.pedidos.sem_pagamento', compact('pedidos'));
    }

    public function pedidosCliente(Request $request)
    {
        $data = $request->except('_token');

        if (Auth::user()->role == 'franqueado') {
            $pedidos = Pedidos::where('id_franquia', Auth::user()->id_franquia);
        } else {
            $pedidos = Pedidos::query();
        }
        $pedidos->where('id_cliente', $data['cliente']);

        if ($data['pedidos'] !== 'todos') {
            $pedidos->where('id_status', '!=', 9);
        }
        $pedidos = $pedidos->get();

        $cliente = User::find($data['cliente']);
        $categorias = ProdutoCategoria::all();

        return view('admin.relatorios.pedidos.por_cliente', compact('pedidos', 'cliente', 'categorias'));
    }

    public function pedidosFiltro(Request $request)
    {
        $data = $request->except('_token');

        if (Auth::user()->role == 'franqueado') {
            $query = Pedidos::where('id_franquia', Auth::user()->id_franquia);
        } else {
            $query = Pedidos::query();
        }
        if($data['cliente'] != 'todos'){

            $query->where('id_cliente', $data['cliente'])->get();
        }
    
        if($data['produto'] != 'todos'){

            $query->whereHas('itens', function($q) use ($data) {
                $q->where('id_produto', $data['produto']);
            });
        }
        if ($request->has('situacao') && !empty($data['situacao'])) {
            $query->whereDate('id_status', $data['situacao']);
        }
        if ($data['recente'] == 'data_especifica') {
            $startDate = $data['data_inicio'];
            $endDate = $data['data_fim'];

        } elseif  ($data['recente'] == 'por_periodo'){
            $mes = $data['meses'];
            $ano = $data['ano'];
            $startDate = \Carbon\Carbon::create($ano, $mes, 1)->startOfMonth();
            $endDate = \Carbon\Carbon::create($ano, $mes, 1)->endOfMonth();

        } elseif ($request->filled('recente')) {
            $today = \Carbon\Carbon::today();

            if ($data['recente'] == 'hoje') {
                $startDate = $today;
                $endDate = $today;
            } elseif ($data['recente'] == 'esta_semana') {
                $startDate = $today->startOfWeek();
                $endDate = $today->endOfWeek();
            }
        }
               $query->where(function($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                   
                });
              

        $pedidos = $query->orderBy('created_at', 'asc')->get();
        return view('admin.relatorios.pedidos.lista-pedidos', compact('pedidos'));
    }





    public function clientesAll(Request $request)
    {
        $clientes = User::where('role', 'user')->get();
        $base = BaseStatusPedidos::all();
        
        return view('admin.relatorios.clientes.lista-clientes', compact('clientes'));
    }

    public function itemLogistica(Request $request)
    {
        $data = $request->except('_token');

        if (Auth::user()->role == 'franqueado') {
            $query = EntregaPedido::whereHas('pedido', function($q) {
                $q->where('id_franquia', Auth::user()->id_franquia);
            });
        } else {
            $query = EntregaPedido::query();
        }

        if ($request->filled('data_inicio') && $request->filled('data_fim')) {
            $startDate = $data['data_inicio'];
            $endDate = $data['data_fim'];
        } elseif ($request->filled('meses') && $request->filled('ano')) {
            $mes = $data['meses'];
            $ano = $data['ano'];
            $startDate = \Carbon\Carbon::create($ano, $mes, 1)->startOfMonth();
            $endDate = \Carbon\Carbon::create($ano, $mes, 1)->endOfMonth();
        } elseif ($request->filled('recente')) {
            $today = \Carbon\Carbon::today();

            if ($data['recente'] == 'hoje') {
                $startDate = $today;
                $endDate = $today;
            } elseif ($data['recente'] == 'esta_semana') {
                $startDate = $today->startOfWeek();
                $endDate = $today->endOfWeek();
            }
        }

        if ($request->filled('tipo_logistica')) {
            if ($data['tipo_logistica'] == 'frete') {
                $query->whereHas('pedido', function($q) {
                    $q->where('tipo_frete', '!=', 'retirar_loja');
                });
            } elseif ($data['tipo_logistica'] == 'retirar_loja') {
                $query->whereHas('pedido', function($q) {
                    $q->where('tipo_frete', 'retirar_loja');
                });
            }
        }

        if ($request->filled('tipo_movimentacao')) {
            if ($data['tipo_movimentacao'] == 'todos') {
                $query->where(function($q) use ($startDate, $endDate) {
                    $q->whereBetween('data_entrega', [$startDate, $endDate])
                    ->orWhereBetween('data_devolucao', [$startDate, $endDate]);
                });
            } elseif ($data['tipo_movimentacao'] == 'entrega') {
                $query->whereBetween('data_entrega', [$startDate, $endDate]);
            } elseif ($data['tipo_movimentacao'] == 'devolucao') {
                $query->whereBetween('data_devolucao', [$startDate, $endDate]);
            }
        }

        $entregas = $query->get();
        return view('admin.relatorios.logistica.relatorio_item_logistica', compact('entregas'));
    }
    public function Logistica(Request $request)
    {
        $data = $request->except('_token');
        if (Auth::user()->role == 'franqueado') {
            $query = EntregaPedido::whereHas('pedido', function($q) {
                $q->where('id_franquia', Auth::user()->id_franquia);
            });
        } else {
            $query = EntregaPedido::query();
        }

        if ($request->filled('data_inicio') && $request->filled('data_fim')) {
            $startDate = $data['data_inicio'];
            $endDate = $data['data_fim'];
        } elseif ($request->filled('meses') && $request->filled('ano')) {
            $mes = $data['meses'];
            $ano = $data['ano'];
            $startDate = \Carbon\Carbon::create($ano, $mes, 1)->startOfMonth();
            $endDate = \Carbon\Carbon::create($ano, $mes, 1)->endOfMonth();
        } elseif ($request->filled('recente')) {
            $today = \Carbon\Carbon::today();
            if ($data['recente'] == 'hoje') {
                $startDate = $today;
                $endDate = $today;
            } elseif ($data['recente'] == 'essa_semana') {
                $startDate = $today->startOfWeek();
                $endDate = $today->endOfWeek();
            }
        }

        if ($request->filled('tipo_logistica')) {
            if ($data['tipo_logistica'] == 'frete') {
                $query->whereHas('pedido', function($q) {
                    $q->where('tipo_frete', '!=', 'retirar_loja');
                });
            } elseif ($data['tipo_logistica'] == 'retirar_loja') {
                $query->whereHas('pedido', function($q) {
                    $q->where('tipo_frete', 'retirar_loja');
                });
            }
        }

        if ($request->filled('tipo_movimentacao')) {
            if ($data['tipo_movimentacao'] == 'todos') {
                $query->where(function($q) use ($startDate, $endDate) {
                    $q->whereBetween('data_entrega', [$startDate, $endDate])
                    ->orWhereBetween('data_devolucao', [$startDate, $endDate]);
                });
            } elseif ($data['tipo_movimentacao'] == 'entrega') {
                $query->whereBetween('data_entrega', [$startDate, $endDate]);
            } elseif ($data['tipo_movimentacao'] == 'devolucao') {
                $query->whereBetween('data_devolucao', [$startDate, $endDate]);
            }
        }
        if ($request->filled('local')) {
            $regiao = RegiaoAtendida::find($data['local']);
            if ($regiao) {
                $query->whereHas('pedido', function($q) use ($regiao) {
                    $bairro = str_replace('Loteamento ', '', $regiao->bairro);
                    $bairro = '%' . $bairro . '%';
                    $q->whereHas('endereco_entrega', function($r) use ($bairro) {
                        $r->where('bairro', 'like', $bairro);
                    });
                });
            }
        }

        $entregas = $query->get();
        return view('admin.relatorios.logistica.relatorio_logistica', compact('entregas'));
    }
    public function financeiro(Request $request)
    {
        $data = $request->except('_token');
        if (Auth::user()->role == 'franqueado') {
            $query = Pedidos::where('id_franquia', Auth::user()->id_franquia);
        } else {
            $query = Pedidos::query();
        }

        if ($request->filled('data_inicio') && $request->filled('data_fim')) {
            $startDate = $data['data_inicio'];
            $endDate = $data['data_fim'];
        } elseif ($request->filled('meses') && $request->filled('ano')) {
            $mes = $data['meses'];
            $ano = $data['ano'];
            $startDate = \Carbon\Carbon::create($ano, $mes, 1)->startOfMonth();
            $endDate = \Carbon\Carbon::create($ano, $mes, 1)->endOfMonth();
        } elseif ($request->filled('recente')) {
            $today = \Carbon\Carbon::today();
            if ($data['recente'] == 'hoje') {
                $startDate = $today;
                $endDate = $today;
            } elseif ($data['recente'] == 'essa_semana') {
                $startDate = $today->startOfWeek();
                $endDate = $today->endOfWeek();
            }
        }

        $query->whereBetween('created_at', [$startDate, $endDate]);

        

        if ($request->filled('situacao_financeiro')) {
            if ($data['situacao_financeiro'] == 'pendentes') {
                $query->where('id_status', '2'); 
            } elseif ($data['situacao_financeiro'] == 'pagos') {
                $query->where('id_status', '>=', '3'); 
            }
        }
        if ($request->filled('forma_pagamento')) {
            if ($data['forma_pagamento'] != 'todos') {
                $query->where('id_forma_pagamento', $data['forma_pagamento']);
            }
        }
        if ($request->filled('clientes')) {
            if ($data['clientes'] != 'todos') {
                $query->where('id_cliente', $data['clientes']);
            }
        }

        $pedidos = $query->orderBy('created_at', 'asc')->get();
        return view('admin.relatorios.financeiro.relatorios_transacoes_financeiras', compact('pedidos', 'startDate', 'endDate'));
    }
    public function pagamentos(Request $request)
    {
        $data = $request->except('_token');
        if (Auth::user()->role == 'franqueado') {
            $query = Pedidos::where('id_franquia', Auth::user()->id_franquia);
        } else {
            $query = Pedidos::query();
        }
        if ($request->filled('data_inicio') && $request->filled('data_fim')) {
            $startDate = $data['data_inicio'];
            $endDate = $data['data_fim'];
        } elseif ($request->filled('meses') && $request->filled('ano')) {
            $mes = $data['meses'];
            $ano = $data['ano'];
            $startDate = \Carbon\Carbon::create($ano, $mes, 1)->startOfMonth();
            $endDate = \Carbon\Carbon::create($ano, $mes, 1)->endOfMonth();
        } elseif ($request->filled('recente')) {
            $today = \Carbon\Carbon::today();
            if ($data['recente'] == 'hoje') {
                $startDate = $today;
                $endDate = $today;
            } elseif ($data['recente'] == 'essa_semana') {
                $startDate = $today->startOfWeek();
                $endDate = $today->endOfWeek();
            }
        }

        $query->whereBetween('created_at', [$startDate, $endDate]);

        

        if ($request->filled('situacao_financeiro')) {
            if ($data['situacao_financeiro'] == 'pendentes') {
                $query->where('id_status', '2'); 
            } elseif ($data['situacao_financeiro'] == 'pagos') {
                $query->where('id_status', '>=', '3'); 
            }
        }
        if ($request->filled('forma_pagamento')) {
            if ($data['forma_pagamento'] != 'todos') {
                $query->where('id_forma_pagamento', $data['forma_pagamento']);
            }
        }
        if ($request->filled('clientes')) {
            if ($data['clientes'] != 'todos') {
                $query->where('id_cliente', $data['clientes']);
            }
        }

        $pedidos = $query->orderBy('created_at', 'asc')->get();
        $pedidosPendentes = $query->where('id_status','<=', '2')->get();
        $pedidosRealizados = $query->where('id_status','>=', '3')->get();
        return view('admin.relatorios.financeiro.relatorios_pagamentos_pedidos', compact('pedidos', 'startDate', 'endDate', 'pedidosPendentes', 'pedidosRealizados'));
    }

    public function clientes(Request $request)
    {
        $data = $request->except('_token');
        $query = User::where('role', 'user');

        if ($request->filled('palavra')) {
            $palavra = '%' . $data['palavra'] . '%';
            $query->where('name', 'like', $palavra);
        }

        if ($request->filled('pessoa')) {
            if ($data['pessoa'] == 'fisica') {
                $query->where('cnpj', '');
            } elseif ($data['pessoa'] == 'juridico') {
                $query->where('cnpj','!=', '');
            }
        }
        $dados = $request->input('dados', []);
        $clientes = $query->get();
        return view('admin.relatorios.clientes.relatorios_clientes', compact('clientes', 'dados'));
    }
    public function ClientesMaisPedidos(Request $request)
    {
        $data = $request->except('_token');
        if (Auth::user()->role == 'franqueado') {
            $query = Pedidos::where('id_franquia', Auth::user()->id_franquia);
        } else {
            $query = Pedidos::query();
        }
        
        $startDate = null;
        $endDate = null;

        if ($request->filled('meses') && $request->filled('ano')) {
            $ano = $data['ano'];
            if ($data['meses'] == 'todos') {
                $startDate = \Carbon\Carbon::create($ano, 1, 1)->startOfDay();
                $endDate = \Carbon\Carbon::create($ano, 12, 31)->endOfDay();
            } else {
                $mes = $data['meses'];
                $startDate = \Carbon\Carbon::create($ano, $mes, 1)->startOfMonth();
                $endDate = \Carbon\Carbon::create($ano, $mes, 1)->endOfMonth();
            }
        }
        if ($startDate && $endDate) {
            $clientes = $query->select('id_cliente', DB::raw('COUNT(*) as qtd_pedidos'))
                ->groupBy('id_cliente')
                ->orderBy('qtd_pedidos', 'DESC')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();
        }

        return view('admin.relatorios.clientes.relatorios_mais_pedidos', compact('clientes'));
    }
    public function ClientesMaisGastam(Request $request)
    {
        $data = $request->except('_token');
        if (Auth::user()->role == 'franqueado') {
            $query = Pedidos::where('id_franquia', Auth::user()->id_franquia);
        } else {
            $query = Pedidos::query();
        }
        
        $startDate = null;
        $endDate = null;

        if ($request->filled('meses') && $request->filled('ano')) {
            $ano = $data['ano'];
            if ($data['meses'] == 'todos') {
                $startDate = \Carbon\Carbon::create($ano, 1, 1)->startOfDay();
                $endDate = \Carbon\Carbon::create($ano, 12, 31)->endOfDay();
            } else {
                $mes = $data['meses'];
                $startDate = \Carbon\Carbon::create($ano, $mes, 1)->startOfMonth();
                $endDate = \Carbon\Carbon::create($ano, $mes, 1)->endOfMonth();
            }
        }
        if ($startDate && $endDate) {
            $clientes = $query->select('id_cliente', DB::raw('SUM(valor_total) as total_gasto'))
            ->groupBy('id_cliente')
            ->orderBy('total_gasto', 'DESC')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
        }

        return view('admin.relatorios.clientes.relatorios_mais_gastam', compact('clientes'));
    }


    public function data(Request $request, $id = null, $idProduto = null)
    {
        $res = DB::connection()->getPdo();
        $dbtype = "PDO"; 

        $produtos = new JSONOptionsConnector($res, $dbtype);
        $produtos->render_table("produtos","id","id(value),nome(label)");
        $estoques = new JSONOptionsConnector($res, $dbtype);
        
        // $estoques->render_table("estoques","id","id(value),codigo(label),id_produto(type),status(status)");
        if($id == 'todos' && $idProduto == 'todos'){
            $query = "SELECT id as value, codigo AS label, id_produto AS type, status AS status FROM estoques ORDER BY id_produto";
        }
        else if($id == 'todos' && $idProduto != 'todos'){
            $query = "SELECT id as value, codigo AS label, id_produto AS type, status AS status FROM estoques WHERE id_produto = " . $idProduto;
        }
        else if($idProduto == 'todos' && $id != 'todos'){
            $query = "SELECT id as value, codigo AS label, id_produto AS type, status AS status FROM estoques WHERE id_franqueado = " . $id . " ORDER BY id_produto";
        }
        else{
            $query = "SELECT id as value, codigo AS label, id_produto AS type, status AS status FROM estoques WHERE id_franqueado = " . $id . " and id_produto = ". $idProduto;
        }

        $estoques->render_sql($query, "id", "value,label,type,status");
        
        // $estoques->render_sql($query, "value", "label, type, status");

        $pedidos = new JSONOptionsConnector($res, $dbtype);
        $pedidos->render_table("pedidos","id","id(value),numero(label)");

        $scheduler = new JSONSchedulerConnector($res, $dbtype);

        $scheduler->set_options("produto", $produtos);
        $scheduler->set_options("estoque", $estoques);
        $scheduler->set_options("pedido", $pedidos);

        $scheduler->render_table("entrega_pedido","id","data_entrega(start_date),data_devolucao(end_date),status(text),id_pedido(pedido),id_item_estoque(estoque)");
    }
    public function calendario(){
        $selecionarFranquia = Franquias::select()->distinct()->get();
        $selecionarProduto = Produtos::select()->distinct()->get();
        return view ('admin.calendario', compact('selecionarFranquia', 'selecionarProduto'));
    }


}
