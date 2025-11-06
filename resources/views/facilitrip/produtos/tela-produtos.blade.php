@extends('layouts.facilitrip')

@section('content')
<div class="loading">
    <div class="loader-dot"></div>
    <div class="loader-dot"></div>
    <div class="loader-dot"></div>
</div>
<section id="bread-crumb">
    <div class="container mt-sm-4">
        <nav  aria-label="breadcrumb">
            @php
                $link = url('/');
            @endphp
            <ol class="breadcrumb p-sm-1">
                <li class="breadcrumb-item"><a href="{{route('facilitrip.index')}}">Home</a></li>
                @foreach(request()->segments() as $segment)
                    @php
                        $link .= "/$segment";
                    @endphp
                    @if ($loop->last)
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ ucfirst($segment) }}
                        </li>
                    @else
                        <li class="breadcrumb-item">
                            <a href="{{ $link }}">{{ ucfirst($segment) }}</a>
                        </li>
                    @endif
                @endforeach
            </ol>
        </nav>
    </div>
</section>

<input type="hidden" id="slug" value="{{$slug}}">

<form id="filtrar-produtos" method="POST" action="{{ route('facilitrip.produtos.filtrar', $slug) }}">
@csrf
<!-- Produtos -->
    <section id="produtos" class="mt-3">
  
        <div class="container">
            <div class="row">

        <!-- Aside FIltrar -->
                <div class="col-sm-3 col-12 p-4 p-sm-0 d-sm-block d-none">
                    <div class="title">
                        Filtrar
                    </div>

                <form id="filtrar-produtos" method="POST" action="{{ route('facilitrip.produtos.filtrar') }}">
                @csrf
                    <nav class="title-filtros pt-3">

                        <p>Categorias</p>

                        <ul>
                           @foreach($categorias as $k => $cat)
                            <li>
                                <input type="checkbox" id="categoria" name="categoria[]" value="{{$cat->nome}}" class="me-2"/>{{$cat->nome}}
                            </li>     
                           @endforeach
                        </ul>

                        <p>Marcas</p>

                        <ul>
                           @foreach($marcas as $marca)
                           @if($marca)
                           <li>
                                <input type="checkbox" id="marca" name="marca[]" value="{{$marca}}" class="me-2"/>{{$marca}}
                            </li>
                            @endif
                           @endforeach
                        </ul>

                    </nav>
              

                </div>

    <!-- Lista de Produtos -->
                <div class="col-sm-9 col-12">
                    <div id="data-aluguel">
                        <div class="row mx-0 d-flex justify-content-center align-items-center">
                            <div class="col-sm-5 col-12 mb-2 mb-sm-0">
                                <p class="texto-color">Verifique a disponibilidade dos produtos</p>
                                <p>no período da sua viagem</p>
                            </div>

                            <div class="col-sm-2 col-8 mb-sm-0 mb-2">
                                <div class="single-input">
                                    <input type="text" name="data_incio" value="" id="placeholder-text" class="form-input flatPicker"
                                        placeholder="00/00/00">
                                </div>
                            </div>

                            <div class="col-sm-2 col-12">
                                <div class="ate">
                                    até
                                </div>
                            </div>

                            <div class="col-sm-2 col-8 mb-sm-0 mb-2">
                                <div class="single-input">
                                <input type="text" name="data_fim" id="placeholder-text" value="" class="form-input flatPicker"
                                placeholder="00/00/00">
                                </div>
                            </div>

                            <div class="col-sm-1 col-12 mt-sm-0 mt-2">
                                <div class="btn-pesquisa">
                                    <a id="btn-search"><i class="far fa-search"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="lista-produtos mt-3">
                        @include('facilitrip.produtos._lista')

                        {{ $produtos->links() }}
                    </div>
                </div>
            </div>
            
        </div>
      
    </section>
    </form>
    <div class="clearfix"></div>

        <!-- Modal LOGIN -->
        <div class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true" id="modal-login">

        <div class="modal-dialog modal-lg" >
            <div class="modal-content">

                <div class="modal-body" id="conteudo-login">

                <!-- Formulario -->
                
                <form action="{{route('facilitrip.auth.storeLogin')}}" id="formStore" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
                @csrf
                <div id="errorContainer" style="color: red"></div>
                    <div class="col-sm-10 col-12">
                        <label for="login">Email</label>
                        <input type="text" class="form-control"  name="email" id="exampleFormControlInput1">
                    </div>

                    <div class="col-sm-10 col-12">
                        <label for="senha">Senha</label>
                        <input type="password" class="form-control" name="password" id="exampleFormControlInput1">
                    </div>

                    <div class="col-sm-10 col-12 btn-esquici-senha">
                        <a href="#">Esqueci minha senha</a>
                    </div>
                    
                    <div class="mt-sm-4">
                        <button class="btn-login">Entrar</button>
                    </div>

                    <div class="btn-link pt-sm-4">
                        <a href="{{route('facilitrip.auth.criar')}}">Não tem Login? <span>Clique aqui e faça seu cadastro agora!</span></a>
                    </div>
                </form>
                                
                </div>
            
            </div>
        </div>
    </div>

@endsection


@section('scripts')


<script>

// Login SITE
     $('#formStore').submit(function (e) {
        e.preventDefault();
        var errorContainer = $('#errorContainer');

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                swal({
                    title: "Parabéns",
                    text: "Login realizado com sucesso!",
                    icon: "success",
                }).then(function() {
                    window.location.href = '{{ route("facilitrip.index") }}';
                });
            },
            error: function (xhr, status, error) {
                var response = JSON.parse(xhr.responseText);
                if (response.error) {
                    // Atualize o conteúdo do elemento de erro
                    errorContainer.html(response.error);
                } else {
                    errorContainer.html('Ocorreu um erro desconhecido.');
                    
                }
            }
        });
    });
</script>

<script>
function filtrar(){
    var formData = $('#filtrar-produtos').serialize();
    console.log(formData);

    $.ajax({
        url: $('#filtrar-produtos').attr('action'),
        method: 'POST',
        data: formData,

        success: function(response) {
            
            $('.lista-produtos').html(response); 
        },
        error: function(xhr) {
            
            console.error(xhr.responseText);
        }
    });
}
$("body").on('click', '#btn-search', function (e) {
    filtrar();
});

$("body").on('change', 'input[name=data_incio]', function (e) {
    e.preventDefault();
    var data_inicio = $(this).val();
    var minDate = new Date(data_inicio);
    minDate.setDate(minDate.getDate() + 1);

    $("input[name=data_fim]").flatpickr({
        altInput: true,
        altFormat: "d/m/Y",
        dateFormat: "Y-m-d",
        locale: "pt",
        minDate: minDate,
        disable: [
            function(date) {
                return (date.getDay() === 0);
            }
        ]
    });
});

window.onload = function () {
    // filtrar();
    setTimeout(function() {
        $(".loading").css("display", "none");
    }, 1000);

};



</script>

@endsection