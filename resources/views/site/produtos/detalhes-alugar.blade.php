@extends('layouts.site')

@section('assets')
<style>
    .single-input {
        position: relative;
        display: flex;
    }

    .single-input i {
        padding: 5px;
        display: block;
        position: absolute;
        right: 0;
        top: 5px;
    }
</style>
@endsection

@section('content')
<section id="detalhes-produto">
    <div class="container mt-3">
        <div class="row">
            <div class="col-12 col-sm-6">
                <div class="slick-produto">
                    @foreach ($produto->foto as $foto)
                    <div class="item">
                        <img src="{{ asset($foto->imagem->fullpatch()) }}" alt="">
                    </div>
                    @endforeach
                    @if ($produto->videos)
                    @foreach ($produto->videos as $video)
                    <div class="item">
                        <img src="https://img.youtube.com/vi/{{$video->url}}/hqdefault.jpg"></img>
                    </div>
                    @endforeach
                    @endif
                </div>
                <div class="slider-nav mt-3 mb-sm-0 mb-3">
                    @foreach ($produto->foto as $foto)
                    <div class="item">
                        <img src="{{ asset($foto->imagem->fullpatch()) }}" alt="">
                    </div>
                    @endforeach
                    @if ($produto->videos)
                    @foreach ($produto->videos as $video)
                    <div class="item">
                        <img src="https://img.youtube.com/vi/{{$video->url}}/hqdefault.jpg" class="img-produto"></img>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
            <div class="col-12 col-sm-6">
                <h2>{{$produto->nome}}</h2>
                <form action="{{route('site.produtos.storeDetalhesAlugar', $produto->id)}}" method="POST" enctype="multipart/form-data" id="formCarrinho">
                    @csrf

                    <div class="periodo row mt-3">
                        <p>Escolha o período</p>

                        @foreach ($produto->valores_periodos as $valor_periodo)
                        <div class="col-sm-3 col-4">
                            <a href="#">
                                <div class="card-dias {{ periodo_min($produto->id)->id == $valor_periodo->id ? 'active' : '' }}">
                                    <strong>{{ $valor_periodo->periodo->dias }} dias</strong><br>
                                    R$ {{ getMoney($valor_periodo->valor_periodo) }}
                                    <input type="hidden" name="dias" value="{{ $valor_periodo->periodo->dias }}">
                                    <input type="hidden" name="valor" value="{{ $valor_periodo->valor_periodo }}">
                                    
                                    @php
                                        $diaria_anterior = (periodo_min($produto->id)->valor_periodo)/(periodo_min($produto->id)->periodo->dias);
                                        $diaria = ($valor_periodo->valor_periodo)/($valor_periodo->periodo->dias);
                                        $diferenca = $diaria_anterior - $diaria;
                                        $valor = $valor_periodo->periodo->dias * $diferenca;
                                    @endphp

                                    @if($valor_periodo->valor_periodo - periodo_min($produto->id)->valor_periodo != 0)

                                    @if($valor > 0)
                                    <div class="economize">
                                        Economize R$ {{ getMoney($valor) }}
                                    </div>
                                    @endif
                                    @endif
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>

                    <div class="row periodo mt-5">
                        <div class="col-6">
                            <p>Escolha a data de início do aluguel:</p>
                            <span>
                                <div class="single-input">
                                    <input type="date" name="data_entrega" id="data_inicio" class="form-control flatPicker" placeholder="00/00/0000">
                                    <i class="icon-calendar"></i>
                                    <input type="hidden" name="data_devolucao" id="data_devolucao">
                                </div>
                            </span>
                        </div>
                    </div>
                    <div class="row mt-4 align-items-center">
                        <div class="col-sm-3 col-6">
                            <div class="title">Quantidade</div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="card-diarias">
                                <button class="menos" type="button">
                                    <i class="fa-solid fa-minus"></i>
                                </button>
                                <input type="number" id="qtd" value="1" min="1" name="qtd" readonly />
                                <button class="mais" type="button">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <div class="title-diarias text-center" id="estoque"></div>
                        </div>
                    </div>
                    <hr>
                    <div class="row mt-4 align-items-center">
                        <div class="col-sm-3 col-4">
                            <div class="title">Total</div>
                        </div>
                        <div class="col-sm-9 col-8">
                            <input type="hidden" value="" name="valor_total">
                            <input type="hidden" value="" name="valor_unitario">
                            <h5 class="valor-aluguel text-end" id="textvalor">
                                R$
                            </h5>
                        </div>
                    </div>

                    <div class="calcular_frete col-sm-7 col-12 mt-5 d-none">
                        <p>Calcular Frete</p>
                        <div class="row">
                            <div class="col-8">
                                <div class="input-group-icon">
                                    <i class="fa-regular fa-map"></i>
                                    <input type="text" class="input-cep" placeholder="00000-000">
                                </div>
                            </div>
                            <div class="col-4">
                                <button class="botao-calcular">Calcular</button>
                            </div>
                        </div>

                        <div class="card-frete mt-2">
                            <div class="px-5 py-3">
                                <p><strong>
                                        Que pena... Esta unidade não atende sua região.
                                    </strong><br>
                                    Caso deseje, você pode selecionar a opção de retirada gratuita em nossa loja.</p>
                            </div>
                            <hr>
                            <div class="frete">
                                <input type="radio" id="retirar_loja" name="frete" value="retirar_loja">
                                <label for="retirar_loja" class="ps-2">Retirar no local - Grátis</label><br>
                            </div>
                        </div>

                        <div class="botao-calcular mt-2">Frete grátis em compras acima de R$00,00</div>
                    </div>
                    <div class="" id="errorContainer"></div>

                    <div class="row mt-3">
                        <div class="col-sm-6 col-12 mb-3">
                            <button class="botao-alugar" id="send-alugar">Alugar</button>
                        </div>
                        <div class="col-sm-6 col-12 mb-3">
                            <button class="botao-adicionar" id="send-carrinho">Adicionar ao carrinho</button>
                        </div>
                    </div>

                </form>

                <div class="accordion" id="accordionExample">
                    <div class="row">
                        <div class="col-12 mt-4">
                            <div class="accordion-item">
                                <h2 class="accordion-header w-100" id="heading_1">
                                    <button class="accordion-button collapsed detalhes" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse_1" aria-expanded="true" aria-controls="collapse_1">
                                        Detalhes
                                    </button>
                                </h2>

                                <div id="collapse_1" class="accordion-collapse collapse " aria-labelledby="heading_1"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <div class="sub-title mb-3 mt-3 mb-sm-0 mt-sm-0">
                                            Características do Produto
                                        </div>
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-12">
                                                    @foreach ($produto->caracteristica as $caracteristica)
                                                    <div class="row linha">
                                                        <div class="col-sm-6 col-12 descricao-tabela">
                                                            <span>{{$caracteristica->titulo}}</span>
                                                        </div>
                                                        <div class="col-sm-6 col-12">
                                                            <span>{{$caracteristica->descricao}}</span>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <div class="sub-title mb-3 mt-3">
                                            Detalhes
                                        </div>
                                        <div class="container">
                                            <div class="row p-1">
                                                <div class="col-sm-3 col-12">
                                                    <span>Categoria</span>
                                                </div>
                                                <div class="col-sm col-12">
                                                    <p class="mb-0">{{$produto->categoria?->nome}}</p>
                                                </div>
                                            </div>
                                            <div class="row p-1">
                                                <div class="col-sm-3 col-12">
                                                    <span>Marca</span>
                                                </div>
                                                <div class="col-sm col-12">
                                                    <p class="mb-0">{{$produto->marca}}</p>
                                                </div>
                                            </div>
                                            <div class="row p-1">
                                                <div class="col-sm-3 col-12">
                                                    <span>Idade Recomendada</span>
                                                </div>
                                                <div class="col-sm col-12">
                                                    <p class="mb-0">{{$produto->idade}}</p>
                                                </div>
                                            </div>
                                            <div class="row p-1 pb-0">
                                                <div class="col-sm-3 col-12">
                                                    <span>Peso Máximo em KG</span>
                                                </div>
                                                <div class="col-sm col-12">
                                                    <p class="mb-0">{{$produto->peso_maximo}}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="sub-title mb-3 mt-3">
                                            Descrição
                                        </div>

                                        <div class="container">
                                            {!!$produto->descricao!!}
                                        </div>
                                        @if ($produto->orientacoes)
                                        <div class="sub-title mb-3 mt-3">
                                            Orientações ao Cliente
                                        </div>
                                        <div class="container">
                                            {!!$produto->orientacoes!!}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    valores();
    $('.slick-produto').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: true,
        asNavFor: '.slider-nav'
    });

    $('.slider-nav').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        asNavFor: '.slick-produto',
        dots: false,
        centerMode: false,
        focusOnSelect: true,
        variableWidth: true
    });

    $("body").on('change', '#data_inicio', function(e) {
        data();
        var data_inicio = $('#data_inicio').val();
        var data_termino = $('#data_devolucao').val();
        filtrarDetalhes(data_termino, data_inicio);

    });

    // $("body").on('change', '#modalidade', function (e) {
    //     valores();
    // });

    function data() {
        var data_inicio = $('#data_inicio').val();
        if (data_inicio) {
            var data_inicio_obj = new Date(data_inicio);
            data_inicio_obj.setDate(data_inicio_obj.getDate() + dias());
            var nova_data_termino = data_inicio_obj.toISOString().split('T')[0];
            $('#data_devolucao').val(nova_data_termino);
        }
    }

    function dias() {
        const activeCard = document.querySelector('.card-dias.active');
        if (activeCard) {
            const dias = parseInt(activeCard.querySelector('input[name="dias"]').value, 10);
            console.log('Quantidade de dias:', dias);
            return dias;
        }
        return 0;
    }

    function valores() {
        var data_inicio = $('#data_inicio').val();
        var data_termino = $('#data_devolucao').val();
        filtrarDetalhes(data_termino, data_inicio);
        // var modalidade = $('#modalidade').val();
        var valor = 0;
        var qtd = parseFloat(document.getElementById('qtd').value) || 1;

        // if (modalidade === 'comprar') {
        //     valor = parseFloat('{{$produto->valor_base_diaria}}');
        // } else {
        //     const activeCard = document.querySelector('.card-dias.active');
        //     if (activeCard) {
        //         valor = parseFloat(activeCard.querySelector('input[name="valor"]').value);
        //     }
        // }
        const activeCard = document.querySelector('.card-dias.active');
        if (activeCard) {
            valor = parseFloat(activeCard.querySelector('input[name="valor"]').value);
        }

        var valor_total = valor * qtd;
        var valorTot = document.querySelector('#textvalor');
        if (valorTot) {
            valorTot.innerHTML = `R$ ${getMoney(valor_total)}`;
        }

        $('input[name="valor_total"]').val(valor_total);
        $('input[name="valor_unitario"]').val(valor);
    }

    $("body").on('click', '.card-dias', function(e) {
        e.preventDefault();
        $(".card-dias").removeClass("active");
        $(this).addClass("active");
        var data_inicio = $('#data_inicio').val();
        if (data_inicio) {
            data();
        }
        valores();
        var data_inicio = $('#data_inicio').val();
        var data_termino = $('#data_devolucao').val();
        filtrarDetalhes(data_termino, data_inicio);
    });

    var qtdInput = document.getElementById('qtd');
    if (qtdInput) {
        document.querySelector('.menos').addEventListener('click', function() {
            qtdInput.stepDown();
            valores();
        });

        document.querySelector('.mais').addEventListener('click', function() {
            qtdInput.stepUp();
            valores();
        });
    }

    $("body").on('click', '#send-alugar', function(e) {
        e.preventDefault();
        var errorContainer = $('#errorContainer');

        $.ajax({
            type: "POST",
            url: "{{route('site.produtos.storeDetalhesAlugar', $produto->id)}}",
            data: $("#formCarrinho").serialize(),
            success: function(data) {
                swal({
                    text: "Adicionado ao Carrinho!",
                    icon: "success",
                }).then(function() {
                    window.location.href = '{{route("site.carrinhos.index")}}';
                });
            },
            error: function(err) {
                console.log(err);

                if (err.status == 422) {
                    if (err.responseJSON.error === 'entrega') {
                        errorContainer.after($('<span class="error" style="color: red;">' + err.responseJSON.msg +
                            '</span> <br>'));
                    } else {
                        $.each(err.responseJSON.errors, function(i, error) {
                            errorContainer.after($('<span class="error" style="color: red;">' + error[0] +
                                '</span> <br>'));
                        });
                    }
                }
            }
        });
    });
    $("body").on('click', '#send-carrinho', function(e) {
        e.preventDefault();
        var errorContainer = $('#errorContainer');

        $.ajax({
            type: "POST",
            url: "{{route('site.produtos.storeDetalhesAlugar', $produto->id)}}",
            data: $("#formCarrinho").serialize(),
            success: function(data) {
                swal({
                    text: "Adicionado ao Carrinho!",
                    icon: "success",
                }).then(function() {
                    location.reload();
                });
            },
            error: function(err) {
                console.log(err);

                if (err.status == 422) {
                    if (err.responseJSON.error === 'entrega') {
                        errorContainer.after($('<span class="error" style="color: red;">' + err.responseJSON.msg +
                            '</span> <br>'));
                    } else {
                        $.each(err.responseJSON.errors, function(i, error) {
                            // var el = $(document).find('[name="' + i + '"]');
                            errorContainer.after($('<span class="error" style="color: red;">' + error[0] +
                                '</span> <br>'));
                        });
                    }
                }
            }
        });
    });

    function filtrarDetalhes(data_termino, data_inicio) {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        var produto = '{{$produto->id}}';
        $.ajax({
            type: "POST",
            url: "{{ route('site.produtos.filtrarDetalhesAlugar') }}",
            data: {
                id: produto,
                data_inicio: data_inicio,
                data_termino: data_termino,
                _token: csrfToken
            },
            success: function(response) {
                var btn_comprar = document.querySelector('#send-alugar');
                var send_carrinho = document.querySelector('#send-carrinho');
                var estoque = document.querySelector('#estoque');

                if (response != 0) {
                    if (response == '1') {
                        estoque.innerHTML = `
                            * Apenas ${response} unidade disponível
                        `;
                    } else {
                        estoque.innerHTML = `
                            * Apenas ${response} unidades disponíveis
                        `;
                    }

                    btn_comprar.innerHTML = `Alugar`;
                    btn_comprar.disabled = false;
                    send_carrinho.disabled = false;
                    btn_comprar.style.background = '#b91c1c';
                    send_carrinho.style.background = '#12bcc6';
                    $("#qtd").attr('max', response);
                } else {
                    estoque.innerHTML = `
                        Produto indisponível para locação nesta data
                    `;
                    btn_comprar.innerHTML = `Indisponível`;
                    btn_comprar.disabled = true;
                    send_carrinho.disabled = true;
                    btn_comprar.style.background = '#c3c3c3';
                    send_carrinho.style.background = '#c3c3c3';
                }

            },
            error: function(xhr, status, error) {
                console.error('AJAX Error: ' + error);
            }
        });
    }
</script>

@endsection