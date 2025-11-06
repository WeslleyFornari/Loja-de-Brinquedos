@extends('layouts.facilitrip')
@section('assets')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
<style>
    .img-produto{
        width: 80%;
    }
    .single-input input[type="date"] {
        color: #fff;
    }
    .btn-indisponivel {
        background-color: #D9D9D9;
        border: none;
        border-radius: 30px;
        padding: 10px 55px 10px 55px;
        font-family: "Inter", sans-serif;
        font-weight: 400;
        font-size: 20px;
        color: #000;
        text-transform: uppercase;
    }
    .card-avaliacao{
        background: #b8d7f9;
        padding: 10px;
        border-radius: 10px;
    }
</style>
@endsection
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

    <section id="card-produto">
        <div class="container">
            <div class="row mx-0 mt-sm-5 justify-content-between">
                <div class="col-sm-6 col-12">
                    <div class="nome-produto d-sm-none">
                        <span>{{$produto->nome}}</span>
                        @php
                            if ($produto->avaliacao->count() != 0){
                                $media = $produto->avaliacao->sum('classificacao')/$produto->avaliacao->count();
                            }
                            else{
                                $media = 0;
                            }
                        @endphp
                        <input type="hidden" id="avaliacaoMediaInput" value="{{$media}}">
                        <div id="avaliacaoMedia"></div>
                    </div>
                    <div class="slick-produto">
                        @foreach ($produto->foto as $foto)
                            <div class="item">
                                <img src="{{ asset($foto->imagem->fullpatch()) }}" alt="">
                            </div>
                        @endforeach
                        @if ($produto->videos)
                        @foreach ($produto->videos as $video)
                            <div class="item">
                                <iframe width="100%" height="560" src="https://www.youtube.com/embed/{{$video->url}}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        @endforeach
                        @endif
                    </div>
                    <div class="slider-nav mt-3 mb-sm-0 mb-3">
                        @foreach ($produto->foto as $foto)
                            <div class="item">
                                <img src="{{ asset($foto->imagem->fullpatch()) }}" alt="" class="img-produto">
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
                </div>
                <div class="col-sm-5 col-12">
                    <div class="row">
                        <div class="col-12">
                            <div class="nome-produto d-sm-block d-none">
                                <span>{{$produto->nome}}</span>
                                @php
                                    if ($produto->avaliacao->count() != 0){
                                        $media = $produto->avaliacao->sum('classificacao')/$produto->avaliacao->count();
                                    }
                                    else{
                                        $media = 0;
                                    }
                                @endphp
                                <input type="hidden" id="avaliacaoMediaInput" value="{{$media}}">
                                <div id="avaliacaoMedia"></div>
                            </div>
                            <form action="{{route('facilitrip.produtos.carrinho', $produto->id)}}" method="POST" enctype="multipart/form-data" id="formCarrinho">
                                @csrf

                                <input type="hidden" value="{{$produto->id}}" name="id_produto">
                                
                                <div class="card-produto">
                                    <p class="texto-color">Verifique a disponibilidade dos produtos</p>
                                    <p>no período da sua viagem</p>
                                    <div class="tempo-aluguel mt-sm-3">
                                        <div class="row">
                                            <div class="col-sm-6 col-6">
                                                <p>Data de início:</p>
                                                <span>
                                                    <div class="single-input">
                                                        <input type="date" name="data_entrega" id="data_inicio" class="form-input flatPicker" placeholder="00/00/00" onfocus="(this.type = 'date')" value="{{localizacao()->data_inicio}}">
                                                    </div>
                                                </span>
                                            </div>
                                            <div class="col-sm-6 col-6">
                                                <p>Data de término:</p>
                                                <span>
                                                    <div class="single-input">
                                                        <input type="date" name="data_devolucao" id="data_termino" class="form-input flatPicker" placeholder="00/00/00" onfocus="(this.type = 'date')" value="{{localizacao()->data_fim}}">
                                                    </div>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4 align-items-center">
                                    <div class="col-sm-3 col-6">
                                        <div class="title">Valor Diárias</div>
                                    </div>
                                    <div class="col-sm-9 col-6">
                                        <p id="valorDiario">R$ 00,00</p>
                                    </div>
                                </div>
                                <div class="row mt-4 align-items-center">
                                    <div class="col-sm-3 col-6">
                                        <div class="title">Qtd. Diárias</div>
                                    </div>
                                    <div class="col--sm-9 col-6">
                                        <input type="number" id="number" value="1" name="diarias" class="number-input" disabled/>
                                    </div>
                                </div>
                                <div class="row mt-4 align-items-center">
                                    <div class="col-sm-3 col-4">
                                        <div class="title">Quantidade</div>
                                    </div>
                                    <div class="col-sm-3 col-4">
                                        <div class="card-diarias">
                                            <button class="menos" type="button">
                                                <i class="fal fa-minus"></i>
                                            </button>
                                            <input type="number" id="qtd" value="1" min="1" name="qtd"/>
                                            <button class="mais" type="button">
                                                <i class="fal fa-plus"></i>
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
                                        <input type="hidden" value="{{$produto->valor_base_diaria}}" id="valor">
                                        <div class="valor-aluguel" id="textvalor">
                                            R$ {{ getMoney($produto->valor_base_diaria) }}
                                        </div>
                                        <input type="hidden" name="valor_unitario" value="{{$produto->valor_base_diaria}}" id="valorunitario">
                                    </div>
                                </div>

                                @if($produto->produtos_relacionados->count() > 0 )
                                <div class="row ms-sm-1 mb-3 mb-sm-0 mt-5 pt-sm-4">
                                    <div class="col-12 card-adicionais">
                                        <div class="adicionais">Adicionais</div>

                                        <div class="row">
                                            @foreach ($produto->produtos_relacionados as $prod_relac)
                                            <div class="col-12 mb-sm-3 d-flex">
                                                <input type="checkbox" id="produto">
                                                <label for="produto">{{$prod_relac->nome}}</label>
                                                <div class="balao">
                                                    <img src="{{ asset('assets/img_facilitrip/item-1.png')}}" alt="">
                                                    <div class="info text-center">
                                                        <span>{{$prod_relac->nome}}</span>
                                                        <small>{{$prod_relac->descricao}}</small> <br>
                                                        <small>{{$prod_relac->marca}}</small>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                    
                                        </div>
                                    </div>
                                </div>
                        @endif
                                <div class="" id="errorContainer"></div>

                                <div class="col-12 mt-4" id="alugar">
                                    <button class="btn-alugar w-100" type="submit" disabled>Alugar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
@if ($produto->id_produto_recomendado)
<section id="sugestao-compra">
    <div class="card-title">
        <span>Frequentemente alugados juntos</span>
    </div>
    <form action="{{route('facilitrip.produtos.carrinho', $produto->id)}}" method="POST" enctype="multipart/form-data" id="formCarrinhoRecomendado">
        @csrf
        <div class="container">
            <div class="col-12 sugestao-container mt-4">
                <div class="row d-flex align-items-center">
                    <input type="hidden" name="data_inicio" value="{{localizacao()->data_inicio}}">
                    <input type="hidden" name="data_fim" value="{{localizacao()->data_fim}}">
                    <input type="hidden" value="1" name="qtd"/>
                    <div class="col-sm-3 col-12">
                        <div class="card-sugestao">
                            <img src="{{ asset('uploads/' . $produto->fotoprincipal?->imagem->file) }}" alt="">
                            <div class="descricao-produto mt-2">
                                <p class="title">{{$produto->nome}}</p>
                                <div class="" id="valor_produto"> R$ {{getMoney($produto->valor_base_diaria)}}/diárias</div>
                                <input type="hidden" name="valor_produto"> 
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-1 text-center">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="col-sm-3 col-12">
                        <div class="card-sugestao">
                            <div class="">
                                <img src="{{ asset('uploads/' . $produto->recomendado?->fotoprincipal?->imagem->file) }}" alt="">
                            </div>
                            <div class="descricao-produto mt-2">
                                <input type="hidden" name="recomendado_id" value="{{$produto->recomendado->id}}">
                                <p class="title">{{$produto->recomendado?->nome}}</p>
                                <div class="" id="valor_produto_recomendado">R$ {{getMoney($produto->recomendado?->valor_base_diaria)}}/diárias</div>
                                <input type="hidden" name="valor_produto_recomendado"> 
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-1 text-center">
                        <!-- <img src="{{ asset('assets/img_facilitrip/=.png')}}" alt=""> -->
                        <i class="fas fa-equals icone"></i>
                    </div>

                    <div class="col-sm-4 col-12 text-center">
                        <span id="valor_total_recomendado">
                            Valor total <br>
                            <strong>R$ {{getMoney($produto->valor_base_diaria + $produto->recomendado?->valor_base_diaria)}}</strong>
                        </span>
                        <input type="hidden" name="valor_total_recomendado">
                        <div class="mt-2">
                            <button type="submit" class="btn-alugar-todos">Alugar todos</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>
@endif

    <section id="informacoes-produto">
            <div class="card-title">
                <span>
                    Informações sobre o produto
                </span>
            </div>
        <div class="sub-title mb-2 mt-4 mb-sm-0 mt-sm-0">
            <div class="container">
                Características do Produto 
            </div>
        </div>

        <div class="container mt-sm-4">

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
        
        <div class="container mt-4"></div>

        <div class="sub-title">
            <div class="container">
                Detalhes
            </div>
        </div>

        <div class="container mt-sm-4">
            <div class="row">
                <div class="col-sm-3 col-12">
                    <span>Categoria</span>
                </div>
                <div class="col-sm col-12">
                    <p>{{$produto->categoria->nome}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-3 col-12">
                    <span>Marca</span>
                </div>
                <div class="col-sm col-12">
                    <p>{{$produto->marca}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-3 col-12">
                    <span>Idade Recomendada</span>
                </div>
                <div class="col-sm col-12">
                    <p>{{$produto->idade}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-3 col-12">
                    <span>Peso Máximo em KG</span>
                </div>
                <div class="col-sm col-12">
                    <p>{{$produto->peso_maximo}}</p>
                </div>
            </div>
        </div>
        <div class="container mt-4"></div>

        <div class="sub-title">
            <div class="container">
                Descrição
            </div>
        </div>

        <div class="container mt-sm-4">
            {!!$produto->descricao!!}
        </div>
         @if ($produto->orientacoes)                           
        <div class="sub-title">
            <div class="container">
                Orientações ao Cliente
            </div>
        </div>

        <div class="container mt-sm-4">
            {!!$produto->orientacoes!!}
        </div>
        @endif
    </section>

    <div class="row d-flex justify-content-center">
        <div class="col-sm-11" style="border-bottom: 1px solid #000; padding: 25px;">
            <!-- <hr> -->
        </div>
    </div>

    @php
        $counts = [0, 0, 0, 0, 0];
        $porcs = [0, 0, 0, 0, 0];
        $total = $produto->avaliacao->count();

        if ($total != 0){

            foreach ($produto->avaliacao as $avaliacao) {
                $classificacao = $avaliacao->classificacao;

                if ($classificacao == 1) {
                    $counts[0]++;
                } elseif ($classificacao == 2) {
                    $counts[1]++;
                } elseif ($classificacao == 3) {
                    $counts[2]++;
                } elseif ($classificacao == 4) {
                    $counts[3]++;
                } else {
                    $counts[4]++;
                }
            }
            for ($x = 0; $x < 5; $x++) {
                $porcs[$x] = round(($counts[$x] / $total) * 100);
            }

        }
        
    @endphp


<section id="avaliacoes-clientes">
    <div class="px-5">
        <div class="row p-sm-4">
            <div class="col-sm-5 col-12">
                <div class="card-title">
                    <span>Avaliações de clientes</span>
                </div>
                <div class="card-grafico mt-2">
                    <div class="row mt-sm-0 mt-3">
                        <div class="col-6 p-sm-3 ps-sm-5">
                            <div id="avaliacaoMedia2"></div>
                            <p class="ps-3">{{$total}} avalições globais</p>
                        </div>
                        <div class="col-sm-4 col-6 mt-2 mt-sm-0 ps-5 ps-sm-0 p-sm-4">
                            <p>{{ number_format($media, 1)}} de 5</p>
                        </div>
                    </div>

                    <div class="container">
                        <div class="row d-flex align-items-center">
                            <div class="col-sm-3 col-4 pe-sm-0 ps-sm-4">
                                <p>5 estrelas</p>
                                <p>4 estrelas</p>
                                <p>3 estrelas</p>
                                <p>2 estrelas</p>
                                <p>1 estrela</p>
                            </div>

                            <div class="col-sm-8 col-6">
                                <div class="bar-chart">
                                    <div class="bar" style="--percent: {{$porcs[4]}}%;"></div>
                                    <div class="bar" style="--percent: {{$porcs[3]}}%;"></div>
                                    <div class="bar" style="--percent: {{$porcs[2]}}%;"></div>
                                    <div class="bar" style="--percent: {{$porcs[1]}}%;"></div>
                                    <div class="bar" style="--percent: {{$porcs[0]}}%;"></div>
                                </div>
                            </div>

                            <div class="col-sm-auto col-2 pe-sm-0 p-sm-0">
                                <p>{{$porcs[4]}}%</p>
                                <p>{{$porcs[3]}}%</p>
                                <p>{{$porcs[2]}}%</p>
                                <p>{{$porcs[1]}}%</p>
                                <p>{{$porcs[0]}}%</p>
                            </div>
                        </div>

                        <!-- <div class="container">
                            <div class="row d-flex align-items-center">
                                <div class="col-12">
                                    <select class="form-select" id="selec-grafico"
                                        aria-label="Default select example">
                                        <option selected>Como as avaliações e classificações de
                                            cliente funcionam</option>
                                        <option value="1">One</option>
                                        <option value="2">Two</option>
                                        <option value="3">Three</option>
                                    </select>
                                </div>
                            </div>
                        </div> -->

                        <div class="pb-4">
                            <div class="row justify-content-center">
                            @foreach ($produto->avaliacao as $avaliacao)
                            <div class="col-sm-5 col-11 mt-4 px-2 mx-2 text-center card-avaliacao">
                                <div class="d-flex justify-content-center">
                                    <div class="rating-item">
                                        <input type="hidden" class="ratingInput" value="{{$avaliacao->classificacao}}"> <!-- Exemplo de valor -->
                                        <div class="rateYo"></div>
                                    </div>
                                </div>
                                <p class="text-center">{{$avaliacao->descricao}}</p>

                                <strong class="text-center">{{$avaliacao->cliente?->name}}</strong>
                                <p class="mb-0">{{ \Carbon\Carbon::parse($avaliacao->created_at)->format('d M. Y') }}</p>
                                
                            </div>
                            @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-7 col-12">
                <div class="card-title">
                    <span>Perguntas Frequentes</span>
                </div>
                <div class="col-sm-6 col-12">
                    <br>
                    <p>Faça uma pergunta: </p>
                </div>
                <form action="{{route('perguntas_frequentes.store', $produto->id)}}" id="formStore" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if (Auth::check())
                    <input type="hidden" name="email_pergunta" value="{{Auth::user()->email}}">
                    <input type="hidden" class="form-control" name="nome_pergunta" value="{{Auth::user()->name}}">
                    @endif
                    <div class="single-input">
                        <textarea name="pergunta" id="placeholder-text" class="col-12 form-input"
                        rows="6"></textarea>
                    </div>

                    <div class="row d-flex justify-content-end">
                        <div class="col-sm-5 col-8">
                            <div class="mt-3">
                                <button class="btn-enviar w-100" type="submit">Enviar</button>
                            </div>
                        </div>
                    </div>
                </form>
                <br>
                <div class="col-12">
                    <div class="card-perguntas">
                    @php
                        $contperg = 1;
                    @endphp
                    @foreach ($produto->perguntas as $pergunta)
                        @if ($pergunta->resposta)
                        <span>Pergunta {{$contperg}}</span>
                        <p class="mb-0 pb-0">{{$pergunta->pergunta}}</p>
                        <p class="pt-0" style="color: rgba(0, 0, 0, .55); padding-left: 30px !important;">{{$pergunta->resposta}}
                        </p>
                        @php
                            $contperg++;
                        @endphp
                        @endif
                    @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <meta name="csrf-token" content="{{ csrf_token() }}">

</section>

<div class="modal" tabindex="-1" role="dialog" id="modalPergunta">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{route('perguntas_frequentes.store', $produto->id)}}" id="formStorePergunta" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-body">
        <h5>Dados para entramos em contato</h5>
        <label for="">Nome</label>
        <input type="text" class="form-control" name="nome_pergunta" placeholder="Nome">
        <label for="">Email</label>
        <input type="text" class="form-control" name="email_pergunta" placeholder="Email">
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Salvar</button>
      </div>
      </form>
    </div>
  </div>
</div>

    <div class="clearfix"></div>
@endsection
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>
<script>
    function fillStars(element, rating) {
        element.rateYo({
            rating: rating,
            spacing: "0px",
            numStars: 5,
            minValue: 0,
            maxValue: 5,
            normalFill: '#87BEFF',
            ratedFill: '#02719E',
            readOnly: true,
            starSvg: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" d="M0 0h24v24H0V0z"/><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>'
        });
    }

    $(document).ready(function(){
        $('.rating-item').each(function(){
            var rating = $(this).find('.ratingInput').val();
            var rateYoElement = $(this).find('.rateYo');
            fillStars(rateYoElement, rating);
        });
    });

    var rating = $('#avaliacaoMediaInput').val();

    function StarTotal(rating) {
        $("#avaliacaoMedia").rateYo({
            rating: rating,
            spacing: "10px",
            numStars: 5,
            minValue: 0,
            maxValue: 5,
            normalFill: '#fae197',
            ratedFill: '#ffc107',
            readOnly: true,
            starSvg: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" d="M0 0h24v24H0V0z"/><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>'
        });

        $("#avaliacaoMedia2").rateYo({
            rating: rating,
            spacing: "10px",
            numStars: 5,
            minValue: 0,
            maxValue: 5,
            normalFill: '#fae197',
            ratedFill: '#ffc107',
            readOnly: true,
            starSvg: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" d="M0 0h24v24H0V0z"/><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>'
        });
    }
        
    StarTotal(rating);
</script>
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
</script>
<script>

    $('#formCarrinho').submit(function (e) {
        e.preventDefault();
        var errorContainer = $('#errorContainer');

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                swal({
                    text: "Adicionado ao Carrinho!",
                    icon: "success",
                }).then(function() {
                    window.location.href = '{{ route("facilitrip.carrinho.index") }}';
                });
            },
            error: function (err) {
                console.log(err);

                if (err.status == 422) { // when status code is 422, it's a validation issue
                    console.log(err.responseJSON);
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    // you can loop through the errors object and show it to the user
                    console.warn(err.responseJSON.errors);
                    // display errors on each form field
                    $.each(err.responseJSON.errors, function (i, error) {
                        // var el = $(document).find('[name="' + i + '"]');
                        errorContainer.after($('<span class="error" style="color: red;">' + error[0] +
                            '</span> <br>'));
                    });
                }
            }
        });
    });
    $('#formCarrinhoRecomendado').submit(function (e) {
        e.preventDefault();
        var errorContainer = $('#errorContainer');

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                swal({
                    text: "Adicionado ao Carrinho!",
                    icon: "success",
                }).then(function() {
                    window.location.href = '{{ route("facilitrip.carrinho.index") }}';
                });
            },
            error: function (err) {
                console.log(err);

                if (err.status == 422) { // when status code is 422, it's a validation issue
                    console.log(err.responseJSON);
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    // you can loop through the errors object and show it to the user
                    console.warn(err.responseJSON.errors);
                    // display errors on each form field
                    $.each(err.responseJSON.errors, function (i, error) {
                        // var el = $(document).find('[name="' + i + '"]');
                        errorContainer.after($('<span class="error" style="color: red;">' + error[0] +
                            '</span> <br>'));
                    });
                }
            }
        });
    });

    var valor = $('#valor').val();
    var input = document.getElementById('number');
    var qtd = document.getElementById('qtd');
    var produto = {!! json_encode($produto->id) !!};
    var produto_recomendado = {!! json_encode($produto->id_produto_recomendado) !!};

    function updateValorTotal(produto) {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        $.ajax({
            type: "POST",
            url: "{{ route('facilitrip.produtos.descontos') }}",
            data: { id: produto,
            daysDifference: input.value,
            _token: csrfToken },
            success: function(response) {
                var produto_id = {!! json_encode($produto->id) !!};
                if (produto_id === produto){
                    console.log('Response:  ', response.total);
                    var valorTot = document.querySelector('#textvalor');
                    valorTot.innerHTML = `R$ ${getMoney(response.total)}`;
                    var valorDiario = document.querySelector('#valorDiario');
                    valorDiario.innerHTML = `R$ ${getMoney(response.diario)}`;
                    $('#valorunitario').val(response.total)
                    var valor_produto = document.querySelector('#valor_produto');
                    valor_produto.innerHTML = `R$ ${getMoney(response.total)}`;
                    $('input[name="valor_produto"]').val(response.total);
                }
                else{
                    var valor_produto_recomendado = document.querySelector('#valor_produto_recomendado');
                    valor_produto_recomendado.innerHTML = `R$ ${getMoney(response.total)}`;
                    $('input[name="valor_produto_recomendado"]').val(response.total);
                    calcRecomendado();
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error: ' + error);
            }
        });
    } 
    function filtrarDetalhes(data_termino, data_inicio, produto) {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        $.ajax({
            type: "POST",
            url: "{{ route('facilitrip.produtos.filtrarDetalhes') }}",
            data: { id: produto,
            data_inicio: data_inicio,
            data_termino: data_termino,
            _token: csrfToken },
            success: function(response) {
                var produto_id = {!! json_encode($produto->id) !!};
                if (produto_id === produto){
                    var alugar = document.querySelector('#alugar');
                    var estoque = document.querySelector('#estoque');

                    if (response != 0){
                        alugar.innerHTML = `
                        <button class="btn-alugar w-100" type="submit">Alugar</button>
                        `;
                        estoque.innerHTML = `
                       * Apenas ${response} unidades disponíveis
                        `;

                        $("#qtd").attr('max',response)
                    }
                    else{
                        alugar.innerHTML = `
                        <button class="btn-indisponivel w-100" type="submit" disabled >Indisponivel</button>
                        `;
                    }
                    console.log('Response: ', response);
                }
                else{
                    if (response != 0){
                        console.log('tem no estoque')
                        updateValorTotal(produto_recomendado);
                    }
                    else{
                        $('#sugestao-compra').remove();
                    }
                    
                }
                
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error: ' + error);
            }
        });
    } 
    document.querySelector('.menos').addEventListener('click', function () {
        qtd.stepDown();
    });

    document.querySelector('.mais').addEventListener('click', function () {
        qtd.stepUp();
    });

    function data(){
        var data_inicio = $('#data_inicio').val();
        var data_termino = $('#data_termino').val();

        $('input[name="data_inicio"]').val(data_inicio);
        $('input[name="data_fim"]').val(data_termino);

        if (data_inicio && data_termino) {
            var dataInicioDate = new Date(data_inicio);
            var dataTerminoDate = new Date(data_termino);
            
            var diffTime = dataTerminoDate - dataInicioDate;
            var diffDays = diffTime / (1000 * 60 * 60 * 24);
            console.log('Difference in days: ' + diffDays);

            $('#number').val(diffDays);
            
            updateValorTotal(produto)
        }

        if(data_termino && data_inicio){
            filtrarDetalhes(data_termino, data_inicio, produto);
            filtrarDetalhes(data_termino, data_inicio, produto_recomendado);
        }

        var minDate = new Date(data_inicio);
        minDate.setDate(minDate.getDate() + 1);

        $("#data_termino").flatpickr({
            altInput: true,
            altFormat: "d/m/Y",
            dateFormat: "Y-m-d",
            locale: "pt",
            minDate: minDate,
            "disable": [
                function(date) {
                    return (date.getDay() === 0);
                }
            ]
        });
    }

    $("body").on('change', '#data_inicio', function (e) {
        e.preventDefault();
        data();
    });

    $("body").on('change', '#data_termino', function (e) {
        e.preventDefault();
        data();
    });

    function calcRecomendado() {
        var valor_recomendado =   parseFloat($('input[name="valor_produto_recomendado"]').val());
        var valor_produto =  parseFloat($('input[name="valor_produto"]').val());
        

        var valor_total_recomendado = valor_produto + valor_recomendado;

        console.log("valor produto", valor_produto, "valor produto recomendado", valor_recomendado, "total", valor_total_recomendado);
        var Tex_valor_total_recomendado = document.querySelector('#valor_total_recomendado');
        Tex_valor_total_recomendado.innerHTML = `
        Valor total <br>
            <strong>R$ ${getMoney(valor_total_recomendado)}</strong>
        `;
        $('input[name="valor_total_recomendado"]').val(valor_total_recomendado);
    }

    window.onload = function () {
        data();

        setTimeout(function() {
            $(".loading").css("display", "none");
        }, 2000);

    };

    $("#formStore").submit(function (e) {
    e.preventDefault();
    $("span.error").remove();

    if ('{{!Auth::check()}}') {
        $('#modalPergunta').modal('show');
    } else {
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                swal({
                    title: "Parabéns",
                    text: "Pergunta enviada com sucesso! Por favor, aguarde a resposta.",
                    icon: "success",
                }).then(function () {
                    location.reload();
                });
                $("#formStore")[0].reset();
                $(".disabled").remove();
            },
            error: function (err) {
                console.log(err);

                if (err.status === 422) { // Validação de erro
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="' + i + '"]');
                        el.after($('<span class="error" style="color: red;">' + error[0] + '</span>'));
                    });
                }
            }
        });
    }
});

$("#formStorePergunta").submit(function (e) {
    e.preventDefault();
    $("span.error").remove();

    var otherFormData = $("#formStore").serialize();
    var thisFormData = $(this).serialize();
    var combinedData = thisFormData + "&" + otherFormData;

    $.ajax({
        type: "POST",
        url: $(this).attr('action'),
        data: combinedData,
        success: function (data) {
            swal({
                title: "Parabéns",
                text: "Pergunta enviada com sucesso! Por favor, aguarde a resposta.",
                icon: "success",
            }).then(function () {
                location.reload();
            });
            $("#formStore")[0].reset();
            $(".disabled").remove();
        },
        error: function (err) {
            console.log(err);

            if (err.status === 422) { // Validação de erro
                $('#success_message').fadeIn().html(err.responseJSON.message);
                $.each(err.responseJSON.errors, function (i, error) {
                    var el = $(document).find('[name="' + i + '"]');
                    el.after($('<span class="error" style="color: red;">' + error[0] + '</span>'));
                });
            }
        }
    });
});

</script>

@endsection