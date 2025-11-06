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
                    <table class="table display nowrap" id="Logistica" style="width:100%">
                        <thead class="bg-dark arial14-font text-light text-bold">
                            <tr>
                                <th>Data Movimentação</th>
                                <th>Pedido</th>
                                <th>Cliente</th>
                                <th>Telefone</th>
                                <th>Endereço</th>
                                <th>Itens</th>
                                <th>Tipo de Movimentação</th>
                                <th>frete</th>
                            </tr>
                        </thead>

                        <tbody class="arial12-font-normal">
                            @foreach ($entregas as $entrega)
                            <tr>
                                <td>aaaa</td>
                                <td>aa</td>
                                <td>aaa</td>
                                <td>aaaa</td>
                                <td>aa</td>
                                <td>aaa</td>
                                <td>aaaa</td>
                                <td>a</td>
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
   $('#Logistica').DataTable({
    
       scrollX: true,
       pageLength: 5,
       language: {
            url: src="https://cdn.datatables.net/plug-ins/1.11.3/i18n/pt_br.json"
       }
   });
</script>

@endsection
