@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
<div class="col-md-12">
        <div class="card">
            <div class="card-body">
              <div class="row mb-4">
                    <div class="col-8 ps-4 my-2">
                        <h4>Lista de Contratos do Cliente {{$cliente->name}}</h4>          
                    </div>
                    <div class="col-4 ps-4 my-2 text-end">
                        <a href="{{route('admin.relatorios.index')}}" class="btn btn-success">Voltar</a>
                    </div>
              </div> 
              @foreach($pedidos as $pedido)

                @php
                    $entregaData = 0;
                    $devolucaoData = 0; 
                @endphp
                @foreach ($pedido->itens as $item)
                    @if ($entregaData < $item->entrega->data_entrega)
                        @php
                            $entregaData = $item->entrega->data_entrega;
                        @endphp
                    @endif
                    @if ($devolucaoData < $item->entrega->data_devolucao)
                        @php
                            $devolucaoData = $item->entrega->data_devolucao;
                        @endphp
                    @endif
                @endforeach

              <table style="width: 100%">
                    <tr>
                        <td colspan="6">
                            <strong>PEDIDO #{{$pedido->numero}} ({{$pedido->status->nome}}) | {{ \Carbon\Carbon::parse($item->entrega->data_entrega)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($item->entrega->data_devolucao)->format('d/m/Y') }}</strong><br>
                            @php
                                $entregaData = 0;
                                $devolucaoData = 0; 
                            @endphp
                            @foreach ($pedido->itens as $item)
                                @if ($entregaData != $item->entrega->data_entrega || $devolucaoData != $item->entrega->data_devolucao)
                                    ENTREGA: {{ \Carbon\Carbon::parse($item->entrega->data_entrega)->format('d/m/Y') }} 
                                    @if($pedido->tipo_frete == 'expresso')
                                        às {{ \Carbon\Carbon::parse($item->entrega->hora_entrega_de)->format('H:i') }} 
                                        até {{ \Carbon\Carbon::parse($item->entrega->hora_entrega_ate)->format('H:i') }}
                                    @endif
                                    | DEVOLUÇÃO: {{ \Carbon\Carbon::parse($item->entrega->data_devolucao)->format('d/m/Y') }} 
                                    @if($pedido->tipo_frete == 'expresso')
                                        às {{ \Carbon\Carbon::parse($item->entrega->hora_entrega_de)->format('H:i') }} 
                                        até {{ \Carbon\Carbon::parse($item->entrega->hora_entrega_ate)->format('H:i') }}
                                    @endif                     
                                @endif
                                @php
                                    $entregaData = $item->entrega->data_entrega;
                                    $devolucaoData = $item->entrega->data_devolucao; 
                                @endphp
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <th>Imagem</th>
                        <th>COD</th>
                        <th>ITEM</th>
                        <th>QTD</th>
                        <th>PREÇO UNIT (R$)</th>
                        <th>TOTAL (R$)</th>
                    </tr>
                    @foreach ($pedido->itens as $item)
                    <tr>
                        <td><img src="image_url" alt="Imagem do Item" width="50" height="50"></td>
                        <td>{{$item->estoque?->codigo ?? 'Nenhum item'}}</td>
                        <td>{{$item->produto->nome}} | {{$item->produto->marca}}</td>
                        <td>{{$item->qtd}}</td>
                        <td>{{getMoney($item->valor_unitario)}}</td>
                        <td>{{getMoney($item->valor_total)}}</td>
                    </tr>
                    @endforeach
                    <tr class="total">
                        <td colspan="5" style="text-align: end; padding-right: 20px"><strong>TOTAL DOS ITENS (sem descontos)</strong></td>
                        <td>{{getMoney($pedido->valor_total)}}</td>
                    </tr>
                    <tr class="total">
                        <td colspan="5" style="text-align: end; padding-right: 20px"><strong>TOTAL DO PEDIDO</strong></td>
                        <td>{{getMoney($pedido->valor_liquido)}}</td>
                    </tr>
                    <br>
                    <tr class="header" style="text-align: end;">
                        <th colspan="6">Total: <span style="color: purple;">R$ {{getMoney($pedidos->sum('valor_liquido'))}}</span></th>
                    </tr>
                </table>
                @endforeach
                <br>
                <table class="resumo" style="width: 100%">
                    <tr class="header">
                        <th colspan="3">RESUMO DE ITENS</th>
                    </tr>
                    <tr>
                        <th>Categoria de Item</th>
                        <th>Qtd Total</th>
                        <th>Valor Total dos Itens</th>
                    </tr>
                    @php
                        // Inicializa os arrays se ainda não estiverem definidos
                        $categorias_qtds = $categorias_qtds ?? [];
                        $categorias_total = $categorias_total ?? [];
                    @endphp

                    @foreach($pedidos as $pedido)
                        @foreach($pedido->itens as $item)
                            @foreach($categorias as $categoria)
                                @if ($item->produto->id_categoria == $categoria->id)
                                    @php
                                        // Verifica se a categoria já existe no array e atualiza a quantidade e o total
                                        if (!isset($categorias_qtds[$categoria->nome])) {
                                            $categorias_qtds[$categoria->nome] = 0;
                                        }
                                        if (!isset($categorias_total[$categoria->nome])) {
                                            $categorias_total[$categoria->nome] = 0;
                                        }

                                        $categorias_qtds[$categoria->nome] += $item->qtd;
                                        $categorias_total[$categoria->nome] += $item->valor_total;
                                    @endphp
                                @endif
                            @endforeach
                        @endforeach
                    @endforeach
                    @foreach($categorias as $categoria)
                        @php
                            $qtd = $categorias_qtds[$categoria->nome] ?? 0;
                            $total = $categorias_total[$categoria->nome] ?? 0;
                        @endphp

                        @if ($qtd != 0)
                        <tr>
                            <td>{{ $categoria->nome }}</td>
                            <td>{{ $qtd }}</td>
                            <td>{{ getMoney($total) }}</td>
                        </tr>
                        @endif
                    @endforeach
                </table>
            </div> 
        </div>
</div>
</div>
@endsection




@section('scripts')

<script>
   $('#Clientes').DataTable();
 
  


</script>

@endsection
