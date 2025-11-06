@extends('layouts.app')

@section('assets')
<style>
        .navbar {
            box-shadow: none;
        }

        .situacao {
            width: 20px;
            height: 20px;
            border-radius: 10px;
        }
        

    </style>

<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{asset('css/estilos.css')}}">
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
   
        <div class="card">
            <div class="card-body">

                <div class="row mb-">
                    <div class="col-2 ps-4 my-2">
                        <h4>Relatórios</h4>          
                    </div>
                    <div class="col-10 ps-4">
                        <nav class="navbar navbar-expand-lg navbar-white bg-white">
                          <div class="container-fluid">
                            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                              <ul class="navbar-nav">        
                                <li class="nav-item dropdown mx-3">
                                  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Pedidos
                                  </a>
                                  <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                    <li><buttom class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalPedidos">Relatório de Todos os Pedidos</buttom></li>
                                    <li><buttom class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalClientes">Relatório de Pedidos por Clientes</buttom></li>
                                    <li><a class="dropdown-item" href="{{route('admin.relatorios.pedidosSemPagamento')}}">Relatório de Pedidos Confirmados Sem Pagamentos</a></li>
                                    <!-- <li><a class="dropdown-item" href="#">Sem Programação</a></li> -->
                                  </ul>
                                </li>
                                <li class="nav-item dropdown mx-3">
                                  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink2" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Itens
                                  </a>
                                  <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink2">
                                    <li><a class="dropdown-item" href="#">Curva ABC do Estoque * </a></li>
                                  </ul>
                                </li>
                                <li class="nav-item dropdown mx-3">
                                  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink2" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Clientes
                                  </a>
                                  <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink2">
                                    <li><button class="dropdown-item"  data-bs-toggle="modal" data-bs-target="#modalclientes">Relatório de todos os clientes</button></li>
                                    <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalClientesMaisPedidos">Mais realizam pedidos</button></li>
                                    <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalClientesMaisGastam">Mais gastam em pedidos</button></li>
                                  </ul>
                                </li>
                                <!-- <li class="nav-item dropdown mx-3">
                                  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink2" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Usuarios
                                  </a>
                                  <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink2">
                                    <li><a class="dropdown-item" href="#">Todos</a></li>
                                    <li><a class="dropdown-item" href="#">Por Cliente</a></li>
                                    <li><a class="dropdown-item" href="#">Sem Pagamento</a></li>
                                    <li><a class="dropdown-item" href="#">Sem Programação</a></li>
                                  </ul>
                                </li> -->
                                <li class="nav-item dropdown mx-3">
                                  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink2" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Logística
                                  </a>
                                  <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink2">
                                    <li><buttom class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalItensLogistica">Relátorio de Separação de Itens para Logística</buttom></li>
                                    <li><buttom class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalLogistica">Relatório de Logística </buttom></li>
                                  </ul>
                                </li>
                                <li class="nav-item dropdown mx-3">
                                  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink2" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Financeiro
                                  </a>
                                  <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink2">
                                    <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalfinanceiro">Relatório de Transações Financeiras </button></li>
                                    <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalpagamentos">Relatório de Pagamentos dos Pedidos</button></li>
                                  </ul>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </nav>
                    </div>
                </div>
                <hr>
                <div id="lista-Relatorios" class="mt-4">
                   
                </div> 
            </div> 
        </div>
    </div>
</div>

@include('admin.relatorios.modals')
@endsection


@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {

        $('body').on('change', '.recente', function (e) {

          var nome = $(this).data('nome');
          var tipo = $(this).val();

          if (tipo == 'data_especifica') {
              $('#data_especifica_' + nome).css('opacity', '1');
              $('#data_especifica_' + nome).find(':input').prop('disabled', false);
              $('#por_periodo_' + nome).css('opacity', '0.5');
              $('#por_periodo_' + nome).find(':input').prop('disabled', true);

          } else if(tipo == 'por_periodo') {
              $('#por_periodo_' + nome).css('opacity', '1');
              $('#por_periodo_' + nome).find(':input').prop('disabled', false);
              $('#data_especifica_' + nome).css('opacity', '0.5');
              $('#data_especifica_' + nome).find(':input').prop('disabled', true);
          }else{
              $('#por_periodo_' + nome).css('opacity', '0.5');
              $('#por_periodo_' + nome).find(':input').prop('disabled', true);
              $('#data_especifica_' + nome).css('opacity', '0.5');
              $('#data_especifica_' + nome).find(':input').prop('disabled', true);
          }
        
          // if ($('#data_especifica_1').is(':checked')) {
          //   $('#data_inicio_1, #data_fim_1').prop('disabled', false);
          // } else {
          //   $('#data_inicio_1, #data_fim_1').prop('disabled', true);
          // }

          // if ($('#por_periodo').is(':checked')) {
          //   $('#meses, #ano').prop('disabled', false);
          // } else {
          //   $('#meses, #ano').prop('disabled', true);
          // }

        });
    });
  </script>

<script>
$("body").on('click','.preview-pedido',function() {
       
       event.preventDefault();
       var url = $(this).attr('href');
       console.log(url);

       $.ajax({
           url: url,
           type: "GET",
           success: function(response) {

               $("#conteudo-pedido").html(response);
               $("#modalPedido").modal('show')

           },       
       });
   });


</script>
<script>

    // $("body").on('change', '.recente', function (e) {
    //     e.preventDefault();
    //     var tipo = $(this).val();
    //     if (tipo == 'data_especifica') {
    //         $('#data_periodo').css('opacity', '1');
    //         $('#data_periodo').find(':input').prop('disabled', false);
    //     } else {
    //         $('#data_periodo').css('opacity', '0.5');
    //         $('#data_periodo').find(':input').prop('disabled', true);
    //     }
    // });

</script>

@endsection







  