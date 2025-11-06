@extends('layouts.app')

@section('assets')
<style>
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 20px; 
        }

        .dataTables_wrapper .dataTables_paginate {
            margin-top: 20px; 
        }
    </style>
<style>
    .page-link.previous {
        visibility: hidden;
        position: relative;
    } 
    .page-link.last {
        display: none;
    } 
    .page-link.first {
        display: none;
    } 
    .dt-paging-button.page-item.disabled{
        opacity: 0.5;
    } 
    .page-link.previous:hover {
        color: #000 !important;
    } 
    .page-link.previous:before {
        content: "\f053";
        font-family: "Font Awesome 5 Pro";
        font-weight: 900;
        visibility: visible;
        position: absolute;
        width: 100%;
        right: 10px;
        text-align: end;
    } 
    .page-link.next {
        visibility: hidden;
        position: relative;
    } 
    .page-link.next:before {
        content: "\f054";
        font-family: "Font Awesome 5 Pro";
        font-weight: 900;
        visibility: visible;
        position: absolute;
        width: 100%;
        left: 10px;
        text-align: left;
    } 
    .page-link.next:hover {
        color: #000 !important;
    } 
</style>
@endsection


@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">

                <div class="row mb-4">
                    <div class="col-8 ps-4 my-2">
                        <h4>Pedidos</h4>          
                    </div>
                    <div class="col-4 ps-4 my-2 text-end">
                        <a href="{{route('admin.relatorios.index')}}" class="btn btn-success">Voltar</a>
                    </div>
                </div> 
                <div class="table-responsive">
                    <table class="table display nowrap" style="width:100%">
                        <thead class="bg-dark arial14-font text-light text-bold">
                            <tr>
                                <th>Pedido</th>
                                <th>Tipo Logística</th>
                                <th>Data da Devolução</th>
                                <th>Situação</th>
                            </tr>
                        </thead>

                        <tbody class="arial12-font-normal">
                            @foreach ($entregas as $entrega)
                            <tr style="border-bottom: #fff;">
                                <td>{{$entrega->pedido->numero}}<br>{{$entrega->pedido->cliente?->name}}<br>({{$entrega->pedido->status->nome}})</td>
                                <td>
                                    @if ($entrega->pedido->tipo_frete == 'retirar_loja')
                                    Retirar na Loja
                                    <br><strong>Unidade de Retirada e Devolução</strong><br>{{$entrega->pedido->retirada?->nome_franquia}}
                                    @elseif($entrega->pedido->tipo_frete == 'economico')
                                    Frete(Econômico)
                                    <br><strong>Endereço de Entrega</strong><br>CEP: {{$entrega->pedido->endereco_entrega?->cep}}<br>{{$entrega->pedido->endereco_entrega?->endereco}} , {{$entrega->pedido->endereco_entrega?->numero}} - {{$entrega->pedido->endereco_entrega?->cidade}}/{{$entrega->pedido->endereco_entrega?->estado}}
                                    @elseif($entrega->pedido->tipo_frete == 'expresso')
                                    Frete(Expresso)
                                    <br><strong>Endereço de Entrega</strong><br>CEP: {{$entrega->pedido->endereco_entrega?->cep}}<br>{{$entrega->pedido->endereco_entrega?->endereco}} , {{$entrega->pedido->endereco_entrega?->numero}} - {{$entrega->pedido->endereco_entrega?->cidade}}/{{$entrega->pedido->endereco_entrega?->estado}}
                                    @endif
                                </td>
                                <td> 
                                @php
                                    $entregaData = 0;
                                    $devolucaoData = 0; 
                                @endphp

                                @foreach ($entrega->pedido->itens as $item)
                                    @if ($entregaData != $item->entrega->data_entrega || $devolucaoData != $item->entrega->data_devolucao)
                                        Entrega: <br>
                                        {{ \Carbon\Carbon::parse($item->entrega->data_entrega)->format('d/m/Y') }}</strong>
                                        @if ($entrega->pedido->tipo_frete == 'expresso')
                                        <strong>| {{ \Carbon\Carbon::parse($item->entrega->hora_entrega_de)->format('H:i') }} 
                                            às {{ \Carbon\Carbon::parse($item->entrega->hora_entrega_ate)->format('H:i') }} </strong>
                                        @endif
                                        <strong>({{ ucfirst(\Carbon\Carbon::parse($item->entrega->data_entrega)->locale('pt_BR')->isoFormat('dddd')) }})</strong>
                                        <br>
                                        Devolução: <br>
                                        {{ \Carbon\Carbon::parse($item->entrega->data_devolucao)->format('d/m/Y') }}</strong>
                                        @if ($entrega->pedido->tipo_frete == 'expresso')
                                        <strong>| {{ \Carbon\Carbon::parse($item->entrega->hora_devolucao_de)->format('H:i') }} 
                                            às {{ \Carbon\Carbon::parse($item->entrega->hora_devolucao_ate)->format('H:i') }} </strong>
                                        @endif
                                        <strong>({{ ucfirst(\Carbon\Carbon::parse($item->entrega->data_devolucao)->locale('pt_BR')->isoFormat('dddd')) }})</strong>
                                        @php
                                            $entregaData = $item->entrega->data_entrega;
                                            $devolucaoData = $item->entrega->data_devolucao; 
                                        @endphp
                                    @endif
                                @endforeach
                                </td>
                                <td>
                                @php
                                    $entregaData = 0;
                                    $devolucaoData = 0; 
                                @endphp

                                @foreach ($entrega->pedido->itens as $item)
                                    @php
                                        if ($item->entrega->status != 'entregue' && $item->entrega->status != 'devolvido' && $item->entrega->data_entrega < \Carbon\Carbon::now()->toDateString()){
                                            $situacao = 'Entrega';
                                            $statusSituacao = 'Pendente'; 
                                            $cor = 'orange';
                                        }
                                        elseif ($item->entrega->status == 'entregue'){
                                            $situacao = 'Entrega';
                                            $statusSituacao = 'Concluído'; 
                                            $cor = 'green';
                                        }
                                        elseif ($item->entrega->status == 'entregue' && $item->entrega->status != 'devolvido' && $item->entrega->data_devolucao < \Carbon\Carbon::now()->toDateString()){
                                            $situacao = 'Devolução';
                                            $statusSituacao = 'Pendente'; 
                                            $cor = 'orange';
                                        }
                                        elseif ($item->entrega->status == 'devolvido'){
                                            $situacao = 'Devolução';
                                            $statusSituacao = 'Concluído'; 
                                            $cor = 'green';
                                        }
                                    @endphp
                                    @if ($entregaData != $item->entrega->data_entrega || $devolucaoData != $item->entrega->data_devolucao)
                                        {{$situacao}}<br>
                                        <div style="color: {{$cor}}">{{$statusSituacao }}</div>
                                        @php
                                            $entregaData = $item->entrega->data_entrega;
                                            $devolucaoData = $item->entrega->data_devolucao; 
                                        @endphp
                                    @endif
                                @endforeach
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4" style="padding: 0;">
                                    <table style="width: 100%;">
                                        <thead>
                                            <tr style="background-color: #e9ecef;">
                                                <th colspan="3" style="text-align: center; padding: 0.25rem;">LISTA DE ITENS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($entrega->pedido->itens as $item)
                                            <tr>
                                                <td><img src="{{ asset('uploads/' . $item->produto->fotoprincipal?->imagem->file) }}" style="height:60px; width:60px;"></td>
                                                <td>{{$item->produto->nome}} | {{$item->produto->marca}}</td>
                                                <td>{{$item->qtd}}</td>
                                            </tr>
                                        @endforeach
                                            <tr>
                                                <td colspan="2" style="text-align: right; padding-right:10px;">TOTAL DE ITENS</td>
                                                <td>{{$entrega->pedido->itens->sum('qtd')}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table> 
                </div> 
            </div> 
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
</script>

@endsection
