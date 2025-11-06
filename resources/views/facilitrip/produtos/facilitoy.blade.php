@extends('layouts.facilitrip')
@section('assets')

@endsection
@section('content')

<body>
    <div id="tudo" style=" overflow-x: hidden;">

        <main>
            <section id="bread-crumb">
                <div class="container mt-sm-4">
                    <nav style="--bs-breadcrumb-divider: '>'; color: #02719E;" aria-label="breadcrumb">
                        <ol class="breadcrumb p-sm-1">
                            <li class="breadcrumb-item"><a href="#">São Paulo</a></li>
                            <li class="breadcrumb-item" aria-current="page"><a href="#">Viajar com bebê</a></li>
                            <li class="breadcrumb-item" aria-current="page"><a href="#">Carrinhos de bebê</a></li>
                            <li class="breadcrumb-item" aria-current="page"><a href="#">Marca X</a></li>
                        </ol>
                    </nav>
                </div>
            </section>

            <section id="card-produto">
                <div class="container">
                    <div class="row mx-0 mt-sm-5">
                        <div class="col-sm-6 col-12">
                            <div class="slick-produto">
                                <div class="item">
                                    <img src="/assets/img/galeria-1.webp" alt="">
                                </div>
                                <div class="item">
                                    <img src="/assets/img/galeria-2.webp" alt="">
                                </div>
                                <div class="item">
                                    <img src="/assets/img/galeria-3.webp" alt="">
                                </div>
                                <div class="item">
                                    <img src="/assets/img/galeria-4.webp" alt="">
                                </div>
                            </div>
                            <div class="slider-nav mt-sm-5">
                                <div class="item">
                                    <img src="/assets/img/mini-1.webp" alt="">
                                </div>
                                <div class="item">
                                    <img src="/assets/img/mini-2.webp" alt="">
                                </div>
                                <div class="item">
                                    <img src="/assets/img/mini-3.webp" alt="">
                                </div>
                                <div class="item">
                                    <img src="/assets/img/mini-4.webp" alt="">
                                </div>

                            </div>
                        </div>


                        <div class="col-sm-6 col-12">
                            <div class="row">
                                <div class="col-12">
                                    <div class="nome-produto">
                                        <span>Mamaroo 4.0 Cinza</span>
                                        <img src="/assets/img/estrelas.png" alt="">
                                    </div>

                                    <div class="texto-periodo">Escolha o Período</div>

                                    <div class="periodo mt-sm-2 ms-sm-2">
                                        <div class="row mx-0 text-center">
                                            <div class="col-sm-3 col-12 border-end">
                                                <p class="title pt-sm-2">Até 1 semana</p>
                                                <p>R$143,20</p>
                                            </div>
                                            <div class="col-sm-3 col-12 border-end">
                                                <p class="title pt-sm-2">Até 2 semanas</p>
                                                <p>R$179,00</p>
                                            </div>
                                            <div class="col-sm-3 col-12 border-end active">
                                                <p class="title pt-sm-2">Até 3 semanas</p>
                                                <p>R$296,00</p>
                                            </div>
                                            <div class="col-sm-3 col-12">
                                                <p class="title pt-sm-2">Até 4 semanas</p>
                                                <p>R$507,00</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row d-flex justify-content-end align-items-center">
                                        
                                        <div class="col-sm-2">
                                            <div class="title-diarias">
                                                28 dias
                                            </div>
                                        </div>
                                    
                                        <div class="col-sm-auto">
                                            <div class="valor-aluguel-total">
                                                R$250,00
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mx-0">

                                        <div class="col-12">
                                            <span>Quando você quer <br> receber o produto?</span>
                                        </div>
                                        
                                        <div class="col-sm-3 text-center">
                            
                                            <div class="box-data mt-sm-2">
                                                <div class="semana">Sexta-feira</div>
                                                <div class="data">05</div>
                                                <hr>
                                                <div class="mes">Abril</div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-9 mt-sm-5">
                                            <div class="box-frete">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="title">Consulte o frete</div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-9">
                                                        <input type="number" name="" id="placeholder-text" placeholder="Digite seu CEP" class="input-custom">
                                                     </div>
                                                    <div class="col-sm-auto btn-consultar">
                                                        <a href="">Consultar</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-sm-4 d-flex align-items-center">
                                        <div class="col-12 btn-alugar">
                                            <a href="#">Adicionar ao carrinho</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="sugestao-compra">

                <div class="card-title">
                    <span>Frequentemente alugados juntos</span>
                </div>

                <div class="container">
                    <div class="col-12">
                        <div class="row mt-sm-5 d-flex align-items-center">
                            <div class="col-sm-3 col-12">
                                <div class="card-sugestao">
                                    <div class="">
                                        <img src="../assets/img/item-1.png" alt="">
                                    </div>

                                    <div class="descricao-produto">
                                        <p>CARRINHO DE BEBÊ</p>
                                        <p>R$123,00</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-auto">
                                <img src="/assets/img/+.png" alt="">
                            </div>


                            <div class="col-sm-3 col-12">
                                <div class="card-sugestao">
                                    <div class="img-card">
                                        <img src="../assets/img/item-1.png" alt="">
                                    </div>

                                    <div class="descricao-produto">
                                        <p>CARRINHO DE BEBÊ</p>
                                        <p>R$123,00</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-auto">
                                <img src="/assets/img/=.png" alt="">
                            </div>

                            <div class="col-sm-3 col-12 text-center">
                                <span>Valor total R$350,00</span>
                                <div class="btn-alugar-todos">
                                    <a href="#">Alugar todos</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="informacoes-produto">

                <div class="card-title">
                    <div class="container">
                        Informações sobre o produto
                    </div>
                </div>

                <div class="sub-title">
                    <div class="container">
                        Detalhes técnicos
                    </div>
                </div>

                <div class="container mt-sm-4">

                    <div class="row">
                        <div class="col-12">
                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Número do modelo</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>2074607</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Certificação</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>PORTARIA 264 - NÚMERO DO REGISTRO 011122/2022</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Público-alvo por gênero</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>Unissexo</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Peso mínimo recomendado</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>4 Libras</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Peso máximo recomendado</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>120 Libras</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Tipo de material</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>Liga de aço</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Composição</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>Plástico, Poliéster, Metal</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Número de posições</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>10</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Tipo de alimentação ou adaptador</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>Não aplicável</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>A bateria ou a pilha</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>Não</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Orientação</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>Virado para a frente</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Peso máximo quando voltado para trás</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>36 Quilogramas</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Peso máximo quando voltado para frente</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>54 Quilogramas</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Portátil</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>Sim</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Cor</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>Fairmont</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Fabricante</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>Planeta - Importação e Distribuição de Brinquedos Ltda</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Número do modelo</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>2014607</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Dimensão</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>53,34 x 48,26 , 62,23 cm; 9,98 quilogramas</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>ASIN</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>BO7J37RTPG</span>
                                </div>
                            </div>

                            <div class="row linha">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>EAN</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>0047406159116</span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6 descricao-tabela">
                                    <span>Marca</span>
                                </div>
                                <div class="col-sm-6">
                                    <span>Graco</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="row d-flex justify-content-center">
                <div class="col-sm-11" style="border-bottom: 1px solid #000; padding: 25px;">
                    <!-- <hr> -->
                </div>
            </div>

            <section id="avaliacoes-clientes">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="row p-sm-4">
                                <div class="col-sm-5 col-12">
                                    <div class="card-grafico">
                                        <div class="card-title">
                                            <span>Avaliações de clientes</span>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6 p-sm-3 ps-sm-5">
                                                <img src="/assets/img/Star 1.png" alt="">
                                                <img src="/assets/img/Star 1.png" alt="">
                                                <img src="/assets/img/Star 1.png" alt="">
                                                <img src="/assets/img/Star 1.png" alt="">
                                                <img src="/assets/img/Star 1.png" alt="">

                                                <p>1000 avalições globais</p>
                                            </div>
                                            <div class="col-sm-6 p-sm-3">
                                                <p>4,9 de 5</p>
                                            </div>
                                        </div>

                                        <div class="container">
                                            <div class="row d-flex align-items-center">
                                                <div class="col-sm-3 pe-sm-0 ps-sm-4">
                                                    <p>5 estrelas</p>
                                                    <p>4 estrelas</p>
                                                    <p>3 estrelas</p>
                                                    <p>2 estrelas</p>
                                                    <p>1 estrela</p>
                                                </div>

                                                <div class="col-sm-8 col-12">
                                                    <div class="bar-chart">
                                                        <div class="bar" style="--percent: 90%;"></div>
                                                        <div class="bar" style="--percent: 7%;"></div>
                                                        <div class="bar" style="--percent: 2%;"></div>
                                                        <div class="bar" style="--percent: 1%;"></div>
                                                        <div class="bar" style="--percent: 0%;"></div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-auto col-12 pe-sm-0 p-sm-0">
                                                    <p>90%</p>
                                                    <p>7%</p>
                                                    <p>2%</p>
                                                    <p>1%</p>
                                                    <p>0%</p>
                                                </div>
                                            </div>

                                            <div class="container">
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-7 col-12">
                                    <div class="row d-flex align-items-end">
                                        <div class="col-sm-8">
                                            <div class="card-perguntas-frequentes">
                                                <span>Perguntas Frequentes</span>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="avaliacoes-anteriores">
                                                <a href="#">Avaliações Anteriores </a><i
                                                    class="fas fa-greater-than"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <br>
                                        <p>Faça uma pergunta: </p>
                                    </div>
                                    <div class="single-input">
                                        <textarea name="message" id="placeholder-text" class="col-12 form-input"
                                            rows="6"></textarea>
                                    </div>

                                    <div class="row d-flex justify-content-end">
                                        <div class="col-sm-5">
                                            <div class="btn-enviar mt-sm-3">
                                                <a href="#">Enviar</a>
                                            </div>
                                        </div>
                                    </div>

                                    <br>

                                    <div class="col-12">
                                        <div class="card-perguntas">
                                            <span>Pergunta 1</span>
                                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt dolorum
                                                laborum adipisci et, fugiat aspernatur esse tempore non accusantium.
                                                Nobis nihil aspernatur illo reprehenderit quidem dolorum, numquam sequi
                                                consequatur minus.
                                            </p>

                                            <span>Pergunta 2</span>
                                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt dolorum
                                                laborum adipisci et, fugiat aspernatur esse tempore non accusantium.
                                                Nobis nihil aspernatur illo reprehenderit quidem dolorum, numquam sequi
                                                consequatur minus.
                                            </p>

                                            <span>Pergunta 3</span>
                                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt dolorum
                                                laborum adipisci et, fugiat aspernatur esse tempore non accusantium.
                                                Nobis nihil aspernatur illo reprehenderit quidem dolorum, numquam sequi
                                                consequatur minus.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <div class="clearfix"></div>
        </main>
    </div>

    <!-- JavaScript -->
    <script src="https://kit.fontawesome.com/40b7169917.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
        crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.7.1/slick.js"></script> -->
    <script src="/assets/js/app.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <script>

        // $('.slick-produto').slick({
        //     dots: true,
        //     arrows: false,
        //     infinite: true,
        //     slidesToShow: 1,
        //     slidesToScroll: 1
        // });

        $('.slick-produto').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
            fade: true,
            asNavFor: '.slider-nav'
        });
        $('.slider-nav').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            asNavFor: '.slick-produto',
            dots: false,
            centerMode: true,
            focusOnSelect: true
        });

    </script>

</body>

@endsection
