@extends('layouts.facilitrip')

@section('assets')
<link href='https://fonts.googleapis.com/css?family=Nunito' rel='stylesheet'>
<style>
    .carrinho-move{
        position: relative;
    }
    .carrinho-move img{
        width: 100%;
    }
    .img-360{
        background-color: #000; 
        width: 100px; 
        height:100px;
        border-radius: 50%;
        opacity: 0.7;
        position: absolute;
        top: calc(50% - 50px);
        left: calc(50% - 50px);
    }
    .mobile-image {
        display: none !important;
    }

    /* Mostra a imagem mobile em telas pequenas */
    @media only screen and (max-width: 768px) {
        .desktop-image {
            display: none !important;
        }
        .mobile-image {
            display: block !important;
            width: 100%; /* Ajuste conforme a necessidade */
        }
    }
    
    
</style>
@endsection

@section('content')
<section id="banner">
    <div class="slick-banner">
        @foreach($banners as $k => $banner)
        <div class="item">
            <img class="desktop-image" src="{{ asset('uploads/' . $banner?->imagem01?->file) }}" alt="">
            <img class="mobile-image" src="{{ asset('uploads/' . $banner?->imagem02?->file) }}" alt="">
        </div>
        @endforeach
    </div>
</section>

<section id="categorias">
    <h1 class="container">Os melhores equipamentos para que sua viagem tenha mais
    tranquilidade, conforto e segurança!</h1>
    <div class="px-5">
        <div class="row mt-sm-5">
            <div class="col-12">
                <div class="slick-categorias">
                    @foreach($categorias as $k => $cat)
                    <a class="btn-alugar" href="{{ route('facilitrip.produtos.lista',['slug'=>$cat->slug]) }}">
                        <div class="item">
                            <img src="{{ asset('uploads/' . $cat->imagem?->file) }}" alt="">
                            <div class="descricao-produto">
                                <div class="nome">{{ $cat->nome }}
                                <!-- {{ $cat->descricao }} -->
                                </div>
                                <div class="valores">
                            R$ {{ $cat->produtos->min('valor_base_diaria') }} <small>/diária</small>
                            </div>
                            </div>
                            <!-- <div class="espaco-btn-alugar">
                                <a class="btn-alugar" href="{{ route('facilitrip.produtos.lista',['slug'=>$cat->slug]) }}">Veja mais</a>
                            </div> -->
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="espaco-ver-todos mt-sm-5 mb-sm-5">
        <a href="{{ route('facilitrip.produtos.lista') }}" class="btn-ver-todos">Ver todos</a>
    </div>
</section>

<section id="porque-escolher">
    <div class="title">
        <h2>Porque escolher a</h2>
        <img src="{{ asset('assets/img_facilitrip/logo.svg') }}" alt="">
        <div class="container mt-3">
            <p>Simplificamos suas viagens em família alugando os itens essenciais para seu bebê. Oferecemos produtos de alta qualidade, prontos para uso, entregues diretamente no seu destino. Mais leveza e praticidade para você aproveitar cada momento ao lado de quem você ama</p>
        </div>
    </div>
    <div class="row mt-sm-5 d-flex justify-content-center align-items-center dep">
        <div class="col-sm-4 col-12">
            <ul>
                <li>
                    <div class="icone-lista">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="frase">
                        <p>+ Segurança</p>
                        <small>Itens cuidadosamente higienizados</small>
                    </div>
                </li>
                <li>
                    <div class="icone-lista">
                        <i class="fas fa-city"></i>
                    </div>
                    <div class="frase">
                        <p>Empresa presente em diversas cidades</p>
                        <small>Somos a maior empresa do país</small>
                    </div>
                </li>
                <li>
                    <div class="icone-lista">
                        <i class="fas fa-plane-departure"></i>
                    </div>
                    <div class="frase">
                        <p>Suas férias com mais conforto</p>
                        <small>Somos compactos e ultra leves</small>
                    </div>
                </li>
            </ul>
        </div>
        <div class="col-sm-4 col-12 carrinho-move carrinho">
            <!-- <img src="{{asset('assets/img_facilitrip/360.png') }}" alt=""> -->
            <img src="{{ asset('assets/carrinho_2/1.png') }}" alt="car" style="height: 100%; width: auto;">
            <div class="img-360">
                <img src="https://facilitrip.com.br/wp-content/plugins/happy-elementor-addons/assets/imgs/360_view.svg" alt="">
            </div>
        </div>
        <div class="col-sm-4 col-12">
            <ul>
                <li>
                    <div class="icone-lista bege">
                        <!-- <i class="fas fa-filter-circle-dollar"></i> -->
                        <i class="fas fa-usd-circle"></i>
                    </div>
                    <div class="frase bege">
                        <p>+ Economia para sua viagem</p>
                        <small class="segunda-frase">Alugue e economize até 90% em relação ao preço de compra</small>
                    </div>
                </li>
                <li>
                    <div class="icone-lista bege">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="frase bege">
                        <p>+ Praticidade</p>
                        <small class="segunda-frase">Use somente pelo tempo que for realmente precisar</small>
                    </div>
                </li>
                <li>
                    <div class="icone-lista bege">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="frase bege">
                        <p>Suporte on-line</p>
                        <small class="segunda-frase">Fale conosco sempre que precisar</small>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>
<section id="como_funciona">
    <h1>Como funciona?</h1>
    <div class="container">
        <div class="row mt-5">
            <div class="col-sm-6 col-12">
                <div class="row">
                    <div class="col-2 justify-content-center d-flex">
                        <div class="card-numero">
                            1°
                        </div>
                    </div>
                    <div class="col-10">
                        <p> <strong>Passo:</strong> Escolha o que deseja alugar</p>
                        <p>Explore nossa seleção de itens essenciais para bebês e selecione o que você precisa para sua viagem</p>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-2 justify-content-center d-flex">
                        <div class="card-numero">
                            2°
                        </div>
                    </div>
                    <div class="col-10">
                        <p> <strong>Passo:</strong> Fale agora com nossa equipe e efetue sua reserva</p>
                        <p>Entre em contato com nossa equipe para confirmar a disponibilidade e fazer a reserva de forma rápida e segura.</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-12">
                <div class="row">
                    <div class="col-2 justify-content-center d-flex">
                        <div class="card-numero">
                            3°
                        </div>
                    </div>
                    <div class="col-10">
                        <p> <strong>Passo:</strong> Defina se prefere retirar ou receber</p>
                        <p>Escolha entre retirar os itens em nosso ponto de apoio ou recebê-los diretamente no seu destino</p>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-2 justify-content-center d-flex">
                        <div class="card-numero">
                            4°
                        </div>
                    </div>
                    <div class="col-10">
                        <p> <strong>Passo:</strong> Devolva no final da viagem</p>
                        <p>Após a sua estadia, devolva os itens no local combinado. Nossa equipe estará pronta para auxiliar no que for necessário</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <section id="depoimentos" class="mb-5">

        <h1>Depoimentos</h1>

        <div class="slick-depoimentos mt-5">

        @foreach($depoimentos as $k => $depoimento)
                <div class="item">
                                    {!! $depoimento->texto !!}
                </div>
        @endforeach
            
        </div>
    </section>

    <section id="duvidas-frequentes" class="mt-5 pb-3">

        <h1>Dúvidas frequentes</h1>

        <div class="px-5 mt-sm-4">
            <div class="accordion" id="accordionExample">
                <div class="row">
                    @foreach($duvidas as $k => $duvida)
                    <div class="col-sm-6 col-12 mt-2">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading_{{$k}}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse_{{$k}}" aria-expanded="true" aria-controls="collapse_{{$k}}">
                                    {{$duvida->pergunta}}
                                </button>
                            </h2>

                            <div id="collapse_{{$k}}" class="accordion-collapse collapse " aria-labelledby="heading_{{$k}}"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    {!! $duvida->resposta !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="modal" tabindex="-1" role="dialog" id="pop-up">
        <div class="modal-dialog" role="document" style="max-width: 600px;">
            <div class="modal-content">
                <div class="modal-body position-relative">
                    @if($bannerPop_up)
                    <a href="{{$bannerPop_up->url}}" target="_blank">
                    <img src="{{ asset('uploads/' . $bannerPop_up?->imagem01->file) }}" alt="" style="width: 100%; height: 100%">
                    @endif
                    </a>

                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; top:0; right: 10px; border: none; background: transparent; font-size: 25px">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
@include('layouts._scriptLocalizaocao')
<script>
    
    window.onload = function () {
        bloquear();
        var banner = "{{$bannerPop_up}}"

        if(banner){
            $('#pop-up').modal('show');
        }
	};
    $(document).ready(function(){
        $('.slick-banner').slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000
        });

        $('.slick-categorias').slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 5,
            slidesToScroll: 5,
            arrows: true,
            prevArrow: '<button type="button" class="slick-prev">Previous</button>',
            nextArrow: '<button type="button" class="slick-next">Next</button>',
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 1,
                        infinite: true,
                        dots: true
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        });

        $('.slick-depoimentos').slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 2,
            slidesToScroll: 2,
            autoplay: true,
            autoplaySpeed: 20000,
            arrows: true,
            prevArrow: '<button type="button" class="slick-prev">Previous</button>',
            nextArrow: '<button type="button" class="slick-next">Next</button>',
            responsive: [
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        });
    });
</script>
<script>
    const container = document.querySelector(".carrinho-move");
    const image = container.querySelector("img");

    const cursor = {
        isDragging: false,
        initialPosition: 0,
    };

    let currentImage = 1;

    updateImage = (direction) => {
        if (direction < 0) {
            if (currentImage == 4) {
                currentImage = 1;
            } else {
                currentImage += 1;
            }
        }

        if (direction > 0) {
            if (currentImage == 1) {
                currentImage = 4;
            } else {
                currentImage -= 1;
            }
        }

        image.src = `{{ asset('assets/carrinho_2/${currentImage}.png') }}`;
    };

    container.addEventListener("mousedown", (event) => {
        cursor.isDragging = true;
        cursor.initialPosition = event.clientX;
    });

    container.addEventListener("mouseup", () => {
        cursor.isDragging = false;
    });

    container.addEventListener("mousemove", ({ clientX }) => {
        if (!cursor.isDragging) return;

        const offset = cursor.initialPosition - clientX;

        if (Math.abs(offset) >= 40) {
            updateImage(offset);
            cursor.initialPosition = clientX;
        }
    });

    $("body").on('click', '.carrinho-move', function (e) {
        cursor.isDragging = true;
        cursor.initialPosition = 0; // Ou defina uma posição padrão
        // Simule o evento de movimento do mouse para disparar a atualização de imagem
        container.dispatchEvent(new MouseEvent('mousemove', { clientX: cursor.initialPosition }));
        $('.img-360').css('display', 'none');
    });
</script>
@endsection
