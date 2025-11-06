@extends('layouts.site')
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
                <li class="breadcrumb-item"><a href="">Home</a></li>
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

<form id="filtrar-produtos" method="POST" action="{{ route('site.produtos.filtrar') }}">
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

                <!-- <form id="filtrar-produtos" method="POST" action="">
                @csrf -->
                    <nav class="title-filtros pt-3">

                        <p>Categorias</p>

                        <ul>
                           @foreach($categorias as $k => $cat)
                            <li>
                                <input type="checkbox"
                                @if(request()->categoria == $cat->slug)
                                checked
                                @endif
                                id="categoria" name="categoria[]" value="{{$cat->slug}}" class="me-2 categoria"/>{{$cat->nome}}
                            </li>     
                           @endforeach
                        </ul>

                        <p>Marcas</p>

                        <ul>
                           @foreach($marcas as $marca)
                           @if($marca)
                           <li>
                                <input type="checkbox" @if(request()->marca == $marca->nome)
                                checked
                                @endif id="marca" name="marca[]" value="{{$marca->id}}" class="me-2 marcas"/>{{$marca->nome}}
                            </li>
                            @endif
                           @endforeach
                        </ul>
                        <p>Idades</p>

                        <ul>
                        @foreach($idades as $ki => $vi)
                        @if(!is_null($vi)) 
                            <li>
                                <input type="checkbox"  @if(request()->idades == $vi)
                                checked
                                @endif id="idade" name="idade[]" value="{{$vi}}" class="me-2 idades"/>{{$vi}}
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

                            <div class="col-sm-3 col-8 mb-sm-0 mb-2">
                                <p>Escolha a data de início:</p>
                                <div class="single-input">
                                    <input type="text" name="data_incio" value="" id="data_inicio" class="form-input flatPicker"
                                        placeholder="00/00/00" >
                                </div>

                                <input type="hidden" id="data_termino" name="data_termino">
                            </div>

                            <div class="col-sm-3 col-8 mb-sm-0 mb-2">
                                <p>Escolha o périodo:</p>
                                <select name="periodo" class="form-select periodo" required id="periodo">
                                    @if (localizacao()->franquia?->periodos->count() != 0)
                                        @foreach (localizacao()->franquia?->periodos as $periodo)
                                            <option value="{{ $periodo->dias }}">{{ $periodo->dias }} dias</option>
                                        @endforeach
                                    @else
                                        <option value="7">7 dias</option>
                                        <option value="14">14 dias</option>
                                        <option value="28">28 dias</option>
                                    @endif
                                    
                                </select>
                            </div>

                            <div class="col-sm-1 col-12 mt-sm-0 mt-2">
                                <div class="btn-pesquisa">
                                    <a id="btn-search"><i class="fa-solid fa-magnifying-glass"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="lista-produtos mt-3">
                        @include('site.produtos._lista')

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
                
                <form action="" id="formStore" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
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
                        <a href="">Não tem Login? <span>Clique aqui e faça seu cadastro agora!</span></a>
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
                    window.location.href = '';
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
    // var data_inicio = $(this).val();
    // var minDate = new Date(data_inicio);
    // minDate.setDate(minDate.getDate() + 1);

    // $("input[name=data_fim]").flatpickr({
    //     altInput: true,
    //     altFormat: "d/m/Y",
    //     dateFormat: "Y-m-d",
    //     locale: "pt",
    //     minDate: minDate,
    //     disable: [
    //         function(date) {
    //             return (date.getDay() === 0);
    //         }
    //     ]
    // });
    
    mudarData();
});

window.onload = function () {
    // filtrar();
    setTimeout(function() {
        $(".loading").css("display", "none");
    }, 1000);

};

$("body").on('change', '.periodo', function (e) { 
    e.preventDefault();
    mudarData();
});
$("body").on('change', '.categoria', function (e) { 
    e.preventDefault();
    filtrar();
});
$("body").on('change', '.marcas', function (e) { 
    e.preventDefault();
    filtrar();
});
$("body").on('change', '.idades', function (e) { 
    e.preventDefault();
    filtrar();
});

function mudarData(){
    var dias = parseInt($('#periodo').val(), 10);

    console.log(dias);

    var data_inicio = $('#data_inicio').val();

    if (data_inicio) {
        var data_inicio_obj = new Date(data_inicio);
        data_inicio_obj.setDate(data_inicio_obj.getDate() + dias);
        var nova_data_termino = data_inicio_obj.toISOString().split('T')[0];
        console.log(nova_data_termino);
        $('#data_termino').val(nova_data_termino);
        
    }
}


</script>

@endsection