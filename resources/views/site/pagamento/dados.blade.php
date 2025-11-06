@extends('layouts.site')

@section('assets')
@endsection


@section('content')

<div class="container mt-5" id="cart">
@if ($pedido->id_cliente)
<form action="{{route('site.pagamento.storeDados', $pedido->id)}}" id="formDados" method="POST" enctype="multipart/form-data">
    @csrf
@else
<form action="{{route('site.auth.store')}}" id="formCriarConta" method="POST" enctype="multipart/form-data">
    @csrf
@endif

<div class="row align-items-start justify-content-center">

    <div class="col-12 col-lg-8 mb-3">
        <div class="card">

            <div class="card-header">
                <h5>Dados Pessoais</h5>
            </div>

            <div class="card-body">
                @if (!$pedido->id_cliente)
                <div class="row">
                    <div class="col">
                        <a href="#" class="btn btn-primary p-3 px-5 login">Já tenho cadastro</a>
                    </div>
                </div>

                <hr>

                <div class="row">

                    <div class="col-3 d-flex gap-2">
                        <div class="radio-custom">
                            <input type="radio" name="pessoa" id="fisica" value="fisica" checked @if($pedido->id_cliente) disabled @endif>
                            <span></span>
                        </div>
                        <label for="">Pessoa física</label>
                    </div>

                    <div class="col d-flex gap-2">
                        <div class="radio-custom">
                            <input type="radio" name="pessoa" id="juridica" value="juridica" @if($cliente?->dados?->cnpj) checked @endif @if($pedido->id_cliente) disabled @endif>
                            <span></span> 
                        </div>
                        <label for="">Pessoa jurídica</label>
                    </div>
                </div>

                @else

                @if (!$valido)
                <p>Para visualizar os dados faça o <a href="#" class="login" style="color: #02719E; text-decoration: underline;">login</a></p>
                @endif

                <div class="row">
                    <div class="col-12">
                        <label for="">E-mail</label>
                        <input type="email" class="form-control" name="email" value="{{$cliente?->email}}" @if ($pedido->id_cliente) disabled @endif>
                    </div>
                </div>

                @endif

                <div class="row mt-3">
                    <div class="col-12 col-sm-12 col-lg-4">
                        <label for="">Nome completo</label>
                        <input type="text" name="name" class="form-control" value="{{$cliente?->name}}" @if ($pedido->id_cliente) disabled @endif>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4 mt-3 mt-lg-0 cpf">
                        <label for="">CPF</label>
                        <input type="text" name="cpf" id="cpf" class="form-control @if ($valido) cpfMask @endif" value="{{$cliente?->cpf}}" @if ($pedido->id_cliente) disabled @endif>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4 mt-3 mt-lg-0 cnpj" style="display: none">
                        <label for="">CNPJ</label>
                        <input type="text" class="form-control @if ($valido) cnpjMask @endif" name="cnpj">
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4 mt-3 mt-lg-0 data_nascimento">
                        <label for="">Data nascimento</label>
                        <input @if ($valido) type="date" @else type="text" @endif name="data_nascimento" class="form-control @if ($valido) data_nascimento_flatpicker @endif" value="{{$cliente?->data_nascimento}}" @if ($pedido->id_cliente) disabled @endif>
                    </div>
                </div>

                <div class="row mt-3">

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="">Celular</label>
                        <input type="text" name="celular" class="form-control @if ($valido) phoneMask @endif" value="{{$cliente?->celular}}" @if ($pedido->id_cliente) disabled @endif>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="">Telefone</label>
                        <input type="text" name="telefone" class="form-control @if ($valido) phoneMask @endif" value="{{$cliente?->telefone}}" @if ($pedido->id_cliente) disabled @endif>
                    </div>
                </div>

                <div class="row mt-3">

                    <div class="col-12 col-sm-6 col-lg-5">
                        <label for="">Nome de quem receberá o produto*</label>
                        <input type="text" class="form-control" name="nome_receber" value="{{$cliente?->name}}">
                    </div>

                    <div class="col-12 col-sm-6 col-lg-5 mt-3 mt-lg-0">
                        <label for="">Telefone de quem receberá o produto*</label>
                        <input type="text" class="form-control @if ($valido) phoneMask @endif" name="telefone_receber" value="{{$cliente?->telefone ?? $cliente?->celular}}">
                    </div>
                </div>
            </div>
        </div>
        
        @if(!$pedido->id_cliente)

        <div class="card mt-3">
            <div class="card-header">
                <h5>Dados de Acesso</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="">E-mail*</label>
                        <input type="email" class="form-control" name="email" value="">
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="">Confirmar email*</label>
                        <input type="email" class="form-control" name="confirmar_email" value="">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="">Senha*</label>
                        <input type="password" class="form-control" name="password" value="">
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="">Confirmar senha*</label>
                        <input type="password" class="form-control" name="confirmar_senha" value="">
                    </div>
                </div>
            </div>
        </div>
        
        @endif

    </div>

    <div class="col-12 col-lg-4 mb-3" id="card_resumo">
        <input type="hidden" name="valor_frete" value="{{$pedido->valor_frete}}">
        <input type="hidden" name="valor_desconto" value="{{$pedido->valor_desconto}}">
        <input type="hidden" name="id_cupom" value="{{$pedido->id_cupom}}">
        <input type="hidden" name="tipo_frete_fixo" value="{{$pedido->tipo_frete}}">
        <input type="hidden" name="valor_total_produto" id="" value="{{$pedido->valor_total_produtos}}">
        
        <div class="card mb-3">
            <div class="card-header">
        
                <div class="row">
                    <div class="col-6">
                        <h5>Resumo da compra</h5>
                    </div>
                    <div class="col-6 text-end">
                        <h5>Pedido #{{$pedido->numero}} </h5>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col">Produto({{$pedido->itens->sum('qtd')}})</div>
                    <div class="col-auto text-end">
                        @if($pedido->id_cupom && $pedido->cupom?->modalidade == 'produtos')
                        <span class="valor" id="textvalorTotal"><s>{{getMoney($pedido->valor_total_produtos)}}</s></span>
                        <div id="valor_produto_desconto">{{getMoney($pedido->valor_total_produtos - $pedido->valor_desconto)}}</div>
                        @else
                        <span class="valor" id="textvalorTotal">{{getMoney($pedido->valor_total_produtos)}}</span>
                        <div id="valor_produto_desconto"></div>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        Frete
                    </div>

                    <div class="col-auto text-end"></div>

                    <div class="col-auto text-end">
                        @if($pedido->id_cupom && $pedido->cupom?->modalidade == 'frete')
                        <span class="valor" id="valor_frete"><s>{{getMoney($pedido->valor_frete)}}</s></span>
                        <div id="valor_frete_desconto">{{getMoney($pedido->valor_frete - $pedido->valor_desconto)}}</div>
                        @else
                        <span class="valor" id="valor_frete">{{getMoney($pedido->valor_frete)}}</span>
                        <div id="valor_frete_desconto"></div>
                        @endif
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col">
                        <strong class="m-0">Total</strong>
                    </div>

                    <div class="col-auto text-end">
                        <strong><span class="valor" id="textTotal">{{getMoney($pedido->valor_liquido)}}</span></strong>
                        
                    </div>
                    <div class="col-12 text-end">
                        @if($pedido->pagamento == 'parcial')
                                <small>Pagamento parcial</small>
                            @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <div class="row align-items-center justify-content-center justify-content-lg-end mb-3">
        
        <div class="col-12 col-sm-10 col-lg-4">
            @if (!$valido)
                <button type="button" class="btn btn-primary btn-lg w-100 login">Continuar</button>
            @else
                <button type="submit" class="btn btn-primary btn-lg w-100">Continuar</button>
            @endif
        </div>
    </div>
</form>
</div>

<div class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true" id="modal-login">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Acessar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="conteudo-login">
                <!-- Formulario -->
                <form action="{{route('site.auth.storeLogin')}}" id="formStore" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
                    @csrf
                    <div id="errorContainer" style="color: red"></div>
                    <div class="col-sm-10 col-12 mb-3">
                        <label for="login">Email</label>
                        <input type="text" class="form-control" required name="email" id="exampleFormControlInput1">
                    </div>

                    <div class="col-sm-10 col-12 mb-3">
                        <label for="senha">Senha</label>
                        <input type="password" class="form-control" required name="password" id="exampleFormControlInput1">
                    </div>

                    <div class="col-sm-10 col-12 btn-esquici-senha">
                        <a href="{{ route('site.auth.recuperarSenha') }}">Esqueci minha senha</a>
                    </div>

                    <div class="mt-sm-4">
                        <button class="btn-login">Entrar</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $("body").on('change', 'input[name="pessoa"]', function (e) {
        var tipo = $(this).val();
        var cpf = document.querySelector('.cpf');
        var cnpj = document.querySelector('.cnpj');
        var data_nascimento = document.querySelector('.data_nascimento');

        if(tipo == 'fisica'){
            cnpj.style.display = 'none';
            cpf.style.display = 'block';
            data_nascimento.style.display = 'block';
        }
        else{
            cnpj.style.display = 'block';
            cpf.style.display = 'none';
            data_nascimento.style.display = 'none';
        }
    });

    $("#formCriarConta").submit(function (e) {
        e.preventDefault();
        $("span.error").remove();
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                $("#formCriarConta")[0].reset();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "POST",
                    url: '{{route("site.pagamento.storeDados", $pedido->id)}}',
                    data: $("#formCriarConta").serialize(),
                    success: function (data) {
                        window.location.href = '{{ route("site.pagamento.entrega", $pedido->token) }}';
                    },
                    error: function (err) {
                        if (err.status == 422) { 
                            $('#success_message').fadeIn().html(err.responseJSON.message);
                            $.each(err.responseJSON.errors, function (i, error) {
                                var el = $(document).find('[name="' + i + '"]');
                                el.after($('<span class="error" style="color: red;">' + error[0] +'</span>'));
                            });
                        }
                    }
                });
            },
            error: function (err) {
                if (err.status == 422) { 
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="' + i + '"]');
                        el.after($('<span class="error" style="color: red;">' + error[0] +'</span>'));
                    });
                }
            }
        });
    });
    $("#formDados").submit(function (e) {
        e.preventDefault();
        $("span.error").remove();
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                window.location.href = '{{ route("site.pagamento.entrega", $pedido->token) }}';
            },
            error: function (err) {
                if (err.status == 422) { 
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="' + i + '"]');
                        el.after($('<span class="error" style="color: red;">' + error[0] +'</span>'));
                    });
                }
            }
        });
    });

    $('#formStore').submit(function(e) {
        e.preventDefault();
        var errorContainer = $('#errorContainer');
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(data) {
                console.log(data);
                $.ajax({
                    type: 'GET',
                    url: '{{route("site.pagamento.storeLoginPedido", $pedido->id)}}',
                    data: {},
                    success: function(data) {
                        console.log("Segunda requisição executada com sucesso.");
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.error) {
                            errorContainer.html(response.error);
                            
                        } else {
                            errorContainer.html('Ocorreu um erro desconhecido na segunda requisição.');
                        }
                    }
                });
            },
            error: function(xhr, status, error) {
                var response = JSON.parse(xhr.responseText);
                if (response.error) {
                    errorContainer.html(response.error);
                } else {
                    errorContainer.html('Ocorreu um erro desconhecido.');

                }
            }
        });
    });

    $("body").on('click', '.login', function(e) {
        e.preventDefault();
        $('#modal-login').modal('show');
    });
</script>
@endsection