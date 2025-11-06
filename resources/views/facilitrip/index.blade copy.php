@extends('layouts.facilitrip')

@section('content')
    <section id="banner">

        <div class="slick-banner">
            @foreach($banners as $k => $banner)
            <div class="item">
                <img src="{{asset('uploads/' . $banner?->imagem01->file)}}" alt="">
            </div>
            @endforeach
        </div>
    </section>

    <section id="categorias">

        <h1>Os melhores itens para facilitar sua viagem!</h1>

        <div class="container">
            <div class="row mt-sm-5">
                <div class="col-12">

            <!-- Categorias -->
                    <div class="slick-categorias">

                    @foreach($categorias as $k => $cat)
                        <div class="item">
                            <img src="{{asset('uploads/' . $cat->imagem?->file)}}" alt="">

                            <div class="descricao-produto">
                                <p>{{$cat->nome}}</p>
                                <p>{{$cat->descricao}}</p>

                                @php
                                     $menorPreco = $cat->produtos->min('valor_base_diaria');
                                @endphp
                                <p>R${{$menorPreco}}</p>
                            </div>

                            <div class="espaco-btn-alugar">
                                <a class="btn-alugar" href="">Alugar</a>
                            </div>
                        </div>
                    @endforeach
                       
                    </div>

                </div>
            </div>
        </div>

        <div class="espaco-ver-todos mt-sm-5 mb-sm-5">
            <a href="{{route('facilitrip.produtos.lista')}}" class="btn-ver-todos">Ver todos</a>
        </div>
    </section>
    <section id="porque-escolher">

        <div class="title">

            <h2>Porque escolher a</h2>

            <img src="{{ asset('assets/img_facilitrip/logo.png')}}" alt="">

        </div>

        <div class="row mt-sm-5 d-flex justify-content-center align-items-center">
            <div class="col-sm-4 col-12">
                <ul>
                    <li>
                        <div class="icone-lista">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div class="frase">
                            Segurança em primeiro lugar
                            <br>
                            <small>Itens cuidadosamente higienizados</small>
                        </div>
                    </li>
                    <li>
                        <div class="icone-lista">
                            <i class="fas fa-city"></i>
                        </div>
                        <div class="frase">
                            Empresa presente em diversas cidades
                            <br>
                            <small>Somos a maior empresa do país</small>
                        </div>
                    </li>
                    <li>
                        <div class="icone-lista">
                            <i class="fas fa-plane-departure"></i>
                        </div>
                        <div class="frase">
                            Suas férias com mais conforto
                            <br>
                            <small>Somos compactos e ultra leves</small>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="col-sm-3 col-12">
                <img src="{{ asset('assets/img_facilitrip/360.png')}}" alt="">
            </div>

            <div class="col-sm-4 col-12">
                <ul>
                    <li>
                        <div class="icone-lista bege">
                            <i class="fas fa-filter-circle-dollar"></i>
                        </div>
                        <div class="frase bege">
                            Economia para sua viagem
                            <br>
                            <small class="segunda-frase">Alugue e economize até 90% em relação ao preço de
                                compra</small>
                        </div>
                    </li>
                    <li>
                        <div class="icone-lista bege">
                            <i class="fas fa-clock-rotate-left"></i>
                        </div>
                        <div class="frase bege">
                            Praticidade
                            <br>
                            <small class="segunda-frase">Use somente pelo tempo que for realmente
                                precisar</small>
                        </div>
                    </li>
                    <li>
                        <div class="icone-lista bege">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="frase bege">
                            Suporte on-line
                            <br>
                            <small class="segunda-frase">Fale conosco sempre que precisar</small>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section id="depoimentos">

        <h1>Depoimentos</h1>

        <div class="slick-depoimentos">

            <div class="item">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <img src="{{ asset('assets/img_facilitrip/foto1.png')}}" alt="">
                            <div class="depoimento">
                                <img src="{{ asset('assets/img_facilitrip/depoimento1.png')}}" alt="">
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <img src="{{ asset('assets/img_facilitrip/foto2.png')}}" alt="">
                            <div class="depoimento">
                                <img src="{{ asset('assets/img_facilitrip/depoimento2.png')}}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="item">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <img src="{{ asset('assets/img_facilitrip/foto3.png')}}" alt="">
                            <div class="depoimento">
                                <img src="{{ asset('assets/img_facilitrip/depoimento3.png')}}" alt="">
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <img src="{{ asset('assets/img_facilitrip/foto4.png')}}" alt="">
                            <div class="depoimento">
                                <img src="{{ asset('assets/img_facilitrip/depoimento4.png')}}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="duvidas-frequentes">

        <h1>Dúvidas frequentes</h1>

        <div class="container mt-sm-4">
            <div class="accordion" id="accordionExample">

            @foreach($duvidas as $k => $duvida)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            {{$duvida->pergunta}}
                        </button>
                    </h2>

                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            {!! $duvida->resposta !!}
                        </div>
                    </div>
                </div>
            @endforeach

            </div>
        </div>
    </section>

    <div class="clearfix"></div>
@endsection

@section('scripts')

<script>
        $('.slick-banner').slick({
            dots: true,
            arrows: false,
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1
        });

        $('.slick-depoimentos').slick({
            dots: true,
            arrows: false,
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1
        });

        $('.slick-categorias').slick({
            dots: true,
            arrows: true,
            infinite: true,
            slidesToShow: 4,
            slidesToScroll: 1
        });

    </script>

@endsection