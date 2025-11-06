@extends('layouts.site')

@section('assets')
<style>
        .option-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .option {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #d1d1d1;
            cursor: pointer;
            transition: background-color 0.3s, border-color 0.3s;
        }
        .option.active {
            background-color: #dc262647;
            border-color: #DC2626;
        }
        .option input {
            margin-right: 10px;
        }
        .price {
            font-size: 1.5em;
            color: #DC2626;
            font-weight: bold;
        }
        .subtitle {
            font-size: 0.8em;
            color: #6c6c6c;
            margin-top: 5px;
        }
        input[type="radio"]:checked {
            accent-color: #DC2626;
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
                @if($produto->modalidade == 'alugar_vender')
                <form action="{{route('site.produtos.storeDetalhes', $produto->id)}}" method="POST" enctype="multipart/form-data" id="formCarrinho">
                    @csrf

                    <div class="option-container mt-5">
                        <label class="option active">
                            <div>
                                <input type="radio" name="modalidade" checked value="comprar" class="modalidade">
                                <span>Comprar usado</span>
                            </div>
                            <div class="price">R$ {{getMoney($produto->valor_base_diaria)}}</div>
                        </label>
                        <label class="option">
                            <div>
                                <input type="radio" name="modalidade" value="alugar" class="modalidade">
                                <span>Alugar</span>
                            </div>
                            <div>
                                <div class="subtitle">a partir de</div>
                                <div class="price">R$ {{getMoney(valor_periodo_min($produto->id))}}</div>
                            </div>
                        </label>
                    </div>
                    <div class="" id="card_comprar">
                        <div class="row mt-4 align-items-center">
                            <div class="col-sm-3 col-6">
                                <div class="title">Quantidade</div>
                            </div>
                            <div class="col-sm-3 col-6">
                                <div class="card-diarias">
                                    <button class="menos" type="button">
                                    <i class="fa-solid fa-minus"></i>
                                    </button>
                                    <input type="number" id="qtd" value="1" min="1" name="qtd"/>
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
                            <div class="col-3">
                                <div class="title">Total</div>
                            </div>
                            <div class="col-9">
                                <input type="hidden" value="" name="valor_total">
                                <input type="hidden" value="" name="valor_unitario">
                                <h5 class="valor-aluguel text-end" id="textvalor">
                                    R$ 
                                </h5>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-12">
                            <button class="botao-adicionar" id="btn_comprar" type="submit">Comprar</button>
                        </div>
                    </div>
                </form>
                @else
                <form action="{{route('site.produtos.storeDetalhes', $produto->id)}}" method="POST" enctype="multipart/form-data" id="formCarrinho">
                    @csrf
                    <input type="hidden" name="modalidade" value="comprar">
                    <div class="" id="card_comprar">
                        <div class="row mt-4 align-items-center">
                            <div class="col-3">
                                <div class="title">Valor Uni.</div>
                            </div>
                            <div class="col-9">
                                <div class="valor-aluguel">
                                    R$ {{getMoney($produto->valor_base_diaria)}}
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-4 align-items-center">
                            <div class="col-sm-3 col-4">
                                <div class="title">Quantidade</div>
                            </div>
                            <div class="col-sm-3 col-4">
                                <div class="card-diarias">
                                    <button class="menos" type="button">
                                    <i class="fa-solid fa-minus"></i>
                                    </button>
                                    <input type="number" id="qtd" value="1" min="1" name="qtd"/>
                                    <button class="mais" type="button">
                                    <i class="fa-solid fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-sm-6 col-4">
                                <div class="title-diarias text-center" id="estoque"></div>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-4 align-items-center">
                            <div class="col-3">
                                <div class="title">Total</div>
                            </div>
                            <div class="col-9">
                                <input type="hidden" value="" name="valor_total">
                                <input type="hidden" value="" name="valor_unitario">
                                <div class="valor-aluguel" id="textvalor">
                                    R$ 
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-12">
                            <button class="botao-adicionar" id="btn_comprar" type="submit">Comprar</button>
                        </div>
                    </div>

                </form>
                @endif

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
                                                    <p class="mb-0">{{$produto->categoria->nome}}</p>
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
    
    valores();
    filtrarDetalhes();
    document.querySelectorAll('.option-container input[type="radio"]').forEach((input) => {
        input.addEventListener('change', function () {
            document.querySelectorAll('.option-container .option').forEach((label) => {
                label.classList.remove('active');
            });
            this.closest('.option').classList.add('active');
        });
    });

    $("body").on('change', '.modalidade', function (e) {
        var modalidade = $(this).val();

        console.log(modalidade);

        if(modalidade == 'alugar'){
            var btncomprar = document.querySelector('#btn_comprar');
            btncomprar.innerHTML = `Alugar`;

            $('#card_comprar').css('display', 'none');

            btncomprar.disabled = false;
            btncomprar.style.background = '#12bcc6';
        }
        else{
            var btncomprar = document.querySelector('#btn_comprar');
            btncomprar.innerHTML = `Comprar`;
            filtrarDetalhes();

            $('#card_comprar').css('display', 'block');

        }
    });

    function valores() {
        valor = parseFloat('{{$produto->valor_base_diaria}}');
        var qtd = parseFloat(document.getElementById('qtd').value) || 1;

        var valor_total = valor * qtd;
        var valorTot = document.querySelector('#textvalor');
        if (valorTot) {
            valorTot.innerHTML = `R$ ${getMoney(valor_total)}`;
        }

        $('input[name="valor_total"]').val(valor_total);
        $('input[name="valor_unitario"]').val(valor);
    }

    var qtdInput = document.getElementById('qtd');
    if (qtdInput) {
        document.querySelector('.menos').addEventListener('click', function () {
            qtdInput.stepDown();
            valores();
        });

        document.querySelector('.mais').addEventListener('click', function () {
            qtdInput.stepUp();
            valores();
        });
    }

    function filtrarDetalhes() {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        var produto = '{{$produto->id}}';

        $.ajax({
            type: "POST",
            url: "{{ route('site.produtos.filtrarDetalhesVenda') }}",
            data: {
                id: produto,
                _token: csrfToken
            },
            success: function(response) {
                var btn_comprar = document.querySelector('#btn_comprar');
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

                    btn_comprar.innerHTML = `Comprar`;
                    btn_comprar.disabled = false;
                    btn_comprar.style.background = '#12bcc6';
                    $("#qtd").attr('max', response);
                } else {
                    estoque.innerHTML = `
                        Produto indisponível para venda no momento
                    `;
                    btn_comprar.innerHTML = `Indisponível`;
                    btn_comprar.disabled = true;
                    btn_comprar.style.background = '#c3c3c3';
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error: ' + error);
            }
        });
    }

</script>

@endsection
