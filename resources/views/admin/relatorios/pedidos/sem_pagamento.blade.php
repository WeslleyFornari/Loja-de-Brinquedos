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
                        <h4>Pedidos Sem Pagamento</h4>          
                    </div>
                    <div class="col-4 ps-4 my-2 text-end">
                        <a href="{{route('admin.relatorios.index')}}" class="btn btn-success">Voltar</a>
                    </div>

              </div> 

              <div class="table-responsive">
                            <table class="table display nowrap" id="Clientes" style="width:100%">

                                <thead class="bg-dark arial14-font text-light text-bold">
                                    <tr class="">
                                        <th scope="col">Pedido</th>
                                        <th scope="col">Cliente</th>
                                        <th scope="col">Data do Pedido</th>
                                        <th scope="col">Descontos</th>
                                        <th scope="col">Frete</th>
                                        <th scope="col">Total</th>
                                        
                                    </tr>
                                </thead>

                                <tbody class="arial12-font-normal">
                                @foreach($pedidos as $k => $ped)
                                    <tr>   
                                        <td> <a href="{{route('admin.pedidos.preview', $ped->id)}}" target="_blank">{{ $ped->numero }}</a></td>
                                        <td>{{$ped->cliente->name}}</td>
                                        <td>  {{$ped->created_at->format('d/m/Y H:i') ?? ''}}</td>
                                        <td>  {{$ped->valor_desconto ?? ''}}</td>
                                        <td>  {{$ped->valor_frete ?? ''}}</td>
                                        <td>   R$ {{getMoney($ped->valor_total) ?? ''}}</td>
                                    </tr>
                                @endforeach
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Total</td>
                                        <td>{{ $pedidos->sum('valor_total') }}</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Total Frete</td>
                                        <td>{{ $pedidos->sum('valor_frete') }}</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Total Descontos</td>
                                        <td>{{ $pedidos->sum('valor_desconto') }}</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Total Líquido</td>
                                        <td>{{ $pedidos->sum('valor_liquido') }}</td>
                                    </tr>
                                    
                                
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
   $('#Clientes').DataTable({
    
       scrollX: true,
       language: {
            url: src="https://cdn.datatables.net/plug-ins/1.11.3/i18n/pt_br.json"
       }
   });
</script>
 
  


</script>

@endsection
