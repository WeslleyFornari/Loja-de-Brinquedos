<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Facilitrip</title>

    <link rel="apple-touch-icon" href="{{ asset('assets/img_facilitrip/favicon.ico/apple-touch-icon.png')}}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/img_facilitrip/favicon.ico/android-chrome-512x512.png')}}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/img_facilitrip/favicon.ico/android-chrome-192x192.png')}}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img_facilitrip/favicon.ico/favicon-32x32.png')}}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/img_facilitrip/favicon.ico/favicon-16x16.png')}}">
    <link rel="manifest" href="/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.7.1/slick.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.7.1/slick-theme.css">
    <link href="{{asset('vendors/fontawesome-free-6.6.0-web/css/all.min.css')}}" rel="stylesheet" />
    <link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet'>
    <!-- <link rel="stylesheet" href="{{ asset('build/assets/app-bd25670c.css') }}">  -->
    @vite(['resources/scss_facilitrip/app.scss'])
    <meta name="google-site-verification" content="BL-2PsNR9kjNFVxugQyGDMc8BlvoSJj0_oadUxgjQtU" />
   

    @yield('assets')
</head>

<body>
    <div id="tudo" style=" overflow-x: hidden;">

        <header>
            <div class="linha-inf">
                <div class="container">
                    <div class="row d-flex align-items-center pt-sm-0 pt-2">
                        <div class="col-sm-2 col-5">
                            <a href="{{route('facilitrip.index')}}" class="logo">
                                <img src="{{asset('assets/img_facilitrip/logo.svg')}}" alt="">
                            </a>
                        </div>
                        <div class="col-4 d-sm-block d-none" id="pesquisar">
                            <div class="col-12 px-0 busca d-sm-flex d-none">
                                <select name="" class="form-select" id="id_categoria">
                                    <option value="todos">Todas as categorias</option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{$categoria->id}}">{{$categoria->nome}}</option>
                                    @endforeach
                                </select> 
                                <input type="text" class="form-control" placeholder="Digite sua busca" id="searchInput">
                                <button class="botao"><i class="fal fa-search"></i></button>
                            </div>
                            <div class="col-12 position-relative">
                                <div id="autocomplete"></div>
                            </div>
                        </div>
                        <div class="col-6 row">
                            <div class="col-8 d-sm-block d-none">
                                <nav id="menu">
                                    <ul>
                                        <li><a class="active" href="{{route('facilitrip.index')}}">Início</a></li>
                                        <li><a href="#footer">Fale Conosco</a></li>
                                        <!-- <li><a href="">Quem somos</a></li> -->
                                        <li><a href="#como_funciona">Como Funciona</a></li>
                                    </ul>
                                </nav>
                            </div>
                            <div class="col-12" id="container-menu" style="display: none">
                                <nav id="menu">
                                    <ul>
                                        <li><a class="active" href="{{route('facilitrip.index')}}">Início</a></li>
                                        <li><a href="">Fale Conosco</a></li>
                                        <li><a href="">Quem somos</a></li>
                                        <li><a href="">Como Funciona</a></li>
                                    </ul>
                                </nav>
                            </div>
                            <div class="col-sm-4 col-12 px-0 row">
                                <div class="conta d-flex flex-wrap align-content-center justify-content-between px-0">
                                    <div class="carrinho">
                                        <a href="{{route('facilitrip.carrinho.index')}}"><i class="fal fa-shopping-cart"></i></a>
                                        @if (carrinho_localizacao())
                                            <div class="balao">+{{ carrinho_localizacao() }}</div>
                                        @endif
                                    </div>
                                    @if (Auth::check() && Auth::user()->role == 'user')
                                        <a href="{{route('facilitrip.favoritos.lista')}}"><i class="fal fa-heart"></i></a>
                                    @else
                                        <a href="{{route('facilitrip.auth.login')}}"><i class="fal fa-heart"></i></a>
                                    @endif
                                </div>
                                <div class="minha-conta d-flex flex-wrap px-0">
                                    @if (Auth::check() && Auth::user()->role == 'user')
                                        <div class="dropdown">

                                            <a href="#" class="dropdown-toggle" id="dropdownMenuButton" data-toggle="dropdown"><i class="fal fa-user"></i>{{FirstName(Auth::user()->name)}}</a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item" href="{{route('facilitrip.conta.resumo')}}">Meus Pedidos</a>
                                                <a class="dropdown-item" href="{{route('facilitrip.conta.avaliacoes')}}">Avaliações</a>
                                                <a class="dropdown-item" href="{{route('facilitrip.carrinho.index')}}">Meu Carrinho</a>
                                                <a class="dropdown-item" href="{{route('facilitrip.conta.configuracoes')}}">Meus Dados</a>
                                                <!-- <a class="dropdown-item" href="{{route('facilitrip.conta.protocolos')}}">Protocolos e Atendimentos</a> -->
                                                <hr>
                                                <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                    <button class="dropdown-item" type="submit">Sair</button>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        <a href="{{route('facilitrip.auth.login')}}" class="login text-center">Entre ou Cadastre-se</a>
                                    @endif
                                    <div class="localizacao d-sm-block d-none">
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalLocalizacao">
                                            <i class="fas fa-location-dot"></i> 
                                            <input type="hidden" name="localizacao">
                                            <span class="localizacao-atual text-center"> São Paulo,SP</span> 
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-1 d-sm-none px-0">
                            <div id="nav-icon2" data-alvo="nav#menu">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                        
                        <section class="loclizacao-mobile d-sm-none d-block pb-sm-0 pb-2">
                            <div class="localizacao d-sm-none">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#modalLocalizacao" style="font-size: 14px" class="text-end">
                                    <i class="fas fa-location-dot"></i> 
                                    <input type="hidden" name="localizacao">
                                    <span class="localizacao-atual text-center"> São Paulo,SP</span> 
                                </a>
                            </div>
                            <!-- <div class="row mx-0 card-localizacao align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-location-dot"></i>
                                </div>
                                <div class="col-10 txt-localizacao">
                                   <div>A disponibilidade de retirada ou envio varia de acordo com sua localização.</div> 
                                   <span><strong>Você está em:</strong></span>
                                </div>
                            </div> -->
                        </section>

                        <div class="row mx-0 d-flex justify-content-end">
                            <div class="col-sm-3 col-12">
                                <div class="pop-up @if(!@localizacao()->bairro) active @endif">
                                    <div class="title">
                                        <div>Em qual região você vai alugar?</div>
                                        <div class="sub-title">Nos deixe usar sua localização para mostrar apenas produtos disponíveis na sua área</div>
                                    </div>
                                    <div class="row mt-sm-4 d-flex justify-content-center">
                                        <div class="col-sm-5 col-12 text-center">
                                          
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#modalLocalizacao" class="btn-nao-permitir" >Não permitir</a>
                                            
                                        </div>
                                        <div class="col-sm-5 col-12 text-center">
                                         
                                                <a href="#" class="btn-permitir">Permitir</a>
                                                
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                    </div>
                </div>
            </div>
        </header>        

        <main>
            @yield('content')
        </main>

        <footer id="footer">
            <div class="row">
                <div class="col-sm-2 col-12 logo">
                    <div class="logo-footer">
                        <img src="{{ asset('assets/img_facilitrip/logo-branco.png')}}" alt="">
                    </div>
                </div>
                <div class="col-sm-2 col-12 menu">
                    <h5>Navegue</h5>
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <nav id="menu-footer">
                                <ul>
                                    <li><a href="" class="active">Início</a></li>
                                    <li><a href="#footer">Fale Conosco</a></li>
                                    <!-- <li><a href="#">Quem Somos</a></li> -->
                                    <li><a href="#como_funciona">Como funciona?</a></li>
                                </ul>
                            </nav>
                        </div>
                        <div class="col-sm-6 col-12">
                            <nav id="menu-footer">
                                <ul>
                                    <li><a href="{{route('facilitrip.termos_condicoes.termos_uso')}}">Termos de uso</a></li>
                                    <li><a href="{{route('facilitrip.termos_condicoes.privacidade')}}">Política de Privacidade</a></li>
                                    <li><a href="{{route('facilitrip.termos_condicoes.reembolso')}}">Política de Reembolso</a></li>
                                    <li><a href="{{route('facilitrip.termos_condicoes.devolucao')}}">Política de Devolução</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3 col-12 row justify-content-center">
                    <div class="franqueado mb-3 d-flex justify-content-center">
                        <img src="{{ asset('assets/img_facilitrip/shark-tank.png')}}" alt="">
                    </div>

                    <div class="col-12 mt-sm-3">
                        <a href="{{ route('facilitrip.franquia.formulario') }}" class="btn-franqueado">Seja um franqueado</a>
                    </div>
                </div>
                <div class="col-sm-4 col-12 contato mt-sm-0 mt-3">
                    <p>Cadastre seu e-mail para acompanhar as novidades</p>
                    <div class="row">
                        <div class="col-10">
                            <input type="text" placeholder="Informe seu e-mail" class="input-footer">
                        </div>
                        <div class="col-2 px-0">
                            <button class="botao-footer">Ok</button>
                        </div>
                    </div>
                    <div class="mt-sm-5 mt-3 col-sm-12 col-10">
                        <p class="title"><i class="fal fa-map-marker-alt"></i> Endereço Matriz</p>
                        <p>{{conf('endereco-matriz')}}</p>
                    </div>
                    <div class="row">
                        <a href="https://www.instagram.com/{{conf('instagram')}}/">
                            <p><i class="fab fa-instagram"></i>@ {{conf('instagram')}}</p>
                        </a>
                    </div>
                    <div class="row">
                        <a href="https://web.whatsapp.com/send?phone=55{{ preg_replace('([^0-9])','',conf('whatsapp'))}}">
                            <p><i class="fab fa-whatsapp"></i> {{conf('whatsapp')}}</p>
                        </a>
                    </div>
                    <div class="row">
                        <a href="https://www.tiktok.com/{{conf('tik-tok')}}">
                            <p><i class="fab fa-tiktok"></i> {{conf('tik-tok')}}</p>
                        </a>
                    </div>
                    <div class="row">
                        <a href="https://www.youtube.com/{{conf('youtube')}}">
                            <p><i class="fab fa-youtube"></i> {{conf('youtube')}}</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-12 text-center mt-5">
                <p>© Facilitrip - Todos direitos autorais reservados - 2024</p>
            </div>
        </footer>
    </div>
  
    <!-- Modal -->
    <div class="modal fade" id="modalLocalizacao" tabindex="-1" aria-labelledby="modalLocalizacao" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Em qual região você vai alugar? <br>
                        <div class="modal-sub-title">Mostraremos apenas os produtos disponíveis para a área selecionada abaixo.</div>
                    </h5>
                    
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row mx-0">
                        <form action="{{route('localizacao.store')}}" id="formLocalizacao">
                        @csrf

                            <div class="col-sm-8 col-12">
                                <label for="">CEP</label>
                                <input type="text" class="form-control cepMask" value="{{@localizacao()->cep}}"  name="cep" id="cep_loc">
                            </div>  

                            <div class="d-none">
                                <div class="col-sm-10 col-12">
                                <label for="">Bairro</label>
                                    <input type="text" class="form-control" name="bairro" value="{{@localizacao()->bairro}}" id="bairro_loc">
                                </div>  
                                <div class="col-sm-10 col-12">
                                    <label for="">Cidade</label>
                                    <input type="text" class="form-control" name="cidade" value="{{@localizacao()->cidade}}" id="cidade_loc">
                                </div>  
                                <div class="col-sm-10 col-12">
                                    <label for="">Estado</label>
                                    <input type="text" class="form-control" name="estado" value="{{@localizacao()->estado}}" id="estado_loc">
                                </div>  
                            </div>

                                <div class="d-flex justify-content-center col-12 mt-4">
                                    <button type="submit" class="btn-salvar">Confirmar Localização</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="footer-modal p-sm-4">
                    <hr>
                    <div class="row mx-0">
                        <div class="col-12">
                            <p>Você também pode: </p> 
                        </div>

                        <div class="col-12">
                            <a href="#" class="btn-permitir">Permitir o uso de sua localização <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                    
                    
                    
                </div>
            </div>
        </div>
    </div>
                    
    <div class="modal fade" id="modalUnidades" tabindex="-1" aria-labelledby="modalLocalizacao" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Selecione uma Unidade</h5>
                    
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    
                    <div class="container">
                        <div class="row">
                            <div class="col">
                            <h3>Poxa, infelizmente ainda não atendemos a sua região =( </h3>
                            <div class="modal-sub-title">Conheça abaixo todas as regiões onde já atuamos, e faça agora sua reserva</div>
                            </div>
                        </div>
                        
                        <form action="{{route('localizacao.storeUnidade')}}" id="formSelecaoUnidade">
                        @csrf
                            <!-- <div class="row mx-0">
                                <select name="regiao" class="form-select" id="">
                                    <option value="">selecione</option>
                                    @foreach($regioesAtendidas as $key => $value)
                                            <optgroup label="{{$key}}">
                                            @foreach($value as $k => $v)
                                                <option value="{{$v->id}}">{{$v->bairro}}</option>
                                            @endforeach
                                            </optgroup>
                                    @endforeach
                                </select> 
                            </div> -->
                            <div class="row mx-0 mt-2">
                                <select name="cidade" class="form-select" id="cidade">
                                    <option value="">Selecione Cidade</option>
                                    @foreach($cidades as $cid)
                                        <option value="{{$cid}}">{{$cid}}</option>
                                    @endforeach
                                </select> 
                            </div>
                            <div class="row mt-3">
                                <div class="" id="bairros"></div>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                <button type="submit" class="btn btn-primary" disabled id="btn-regiao">Confirmar Região</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


<!-- JavaScript -->

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
    crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
    crossorigin="anonymous"></script>    

<script src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
<script src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.7.1/slick.js"></script> -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js" integrity="sha512-pHVGpX7F/27yZ0ISY+VVjyULApbDlD0/X0rgGbTqCE7WFW5MezNTWG/dnhtbBuICzsd0WQPgpE4REBLv+UqChw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script><!-- Custom Javascript -->
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script src="/assets/js/app.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/pt.js"></script>

<script>

    $("body").on('change', '#cidade', function (e) {
        e.preventDefault();
        var cidade = $(this).val();

        console.log(cidade);

        var url = '{{ route("facilitrip.bairros", ["cidade" => ":cidade"]) }}';
        url = url.replace(':cidade', cidade);
        $.get(url, function (data) {
            $('#bairros').html(data);
        });
    });
    $("body").on('change', '#bairro', function (e) {
        e.preventDefault();
        $('#btn-regiao').prop('disabled', false);
    });


    $(".flatPicker").flatpickr({
            
        altInput: true,
        altFormat: "d/m/Y",
        dateFormat: "Y-m-d",
        locale: "pt",
        minDate: "today",
        "disable": [
            function(date) {
                // return true to disable
                return (date.getDay() === 0);

            }
        ],
        
    })
    function getMoney(numero) {
        return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(numero).replace('R$', '');
    }

    var SPMaskBehavior = function (val) {
        return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
    };

    var spOptions = {
        onKeyPress: function(val, e, field, options) {
            field.mask(SPMaskBehavior.apply({}, arguments), options);
        }
    };

    $(document).ready(function() {

        $('.phoneMask').mask(SPMaskBehavior, spOptions);
        $('.moneyMask').mask("#.##0,00", {reverse: true});
        $('.cepMask').mask('00000-000');
        $('.cpfMask').mask('000.000.000-00', {reverse: true});
        $('.cnpjMask').mask('00.000.000/0000-00', {reverse: true});
        $('.creditCardMask').mask('0000 0000 0000 0000');
        $('.expirationDateMask').mask('00/00');
        $('.celMask').mask('(00) 00000-0000');

        var dropdownToggle = document.querySelector('.dropdown-toggle');
        var dropdownMenu = document.querySelector('.dropdown-menu');

        if (dropdownToggle) {
            dropdownToggle.addEventListener('click', function() {
                // Toggle the display of the dropdown menu
                if (dropdownMenu.style.display === 'block') {
                    dropdownMenu.style.display = 'none';
                } else {
                    dropdownMenu.style.display = 'block';
                }
            });

            // Close the dropdown if the user clicks outside of it
            window.addEventListener('click', function(event) {
                if (!event.target.matches('.dropdown-toggle')) {
                    if (dropdownMenu.style.display === 'block') {
                        dropdownMenu.style.display = 'none';
                    }
                }
            });
        }
    });

    function buscaCep(cep) {
    $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function (dados) {
        console.log(dados);
        $("input[name='endereco']").val(dados.logradouro)
        $("input[name='bairro']").val(dados.bairro)
        $("input[name='cidade']").val(dados.localidade)
        $("input[name='estado']").val(dados.uf)

    });
    }
    $("buscaCep").change(function () {
        buscaCep($(this).val())
    });

    $("#searchCep").click(function (e) {
        e.preventDefault();
        buscaCep($("#buscaCep").val())
    })
</script>


<script>
    $("body").on('submit','#formulario-contato', function(e) {

        e.preventDefault();

        $.ajax({
            url: $(this).attr('action'),
            type: "POST",
            data: $(this).serialize(),
            
            success: function(response) {
            console.log(response);
            
                    swal({
                            title: "Enviado com sucesso",
                            text: "Em breve entraremos em contato!",
                            icon: "success",
                                }).then(function() {
                
                                    location.reload();  
                                    
                                });
                    },

            error: function(response) {
                    
            },      
        });
    });
    $("body").on('click', '.favoritos', function (e) {
        let icon = $(this).find('i');
        let click = $(this);
        let id = click.data('id');
        let isAuthenticated = {{ Auth::check() ? 'true' : 'false' }};
        $(this).toggleClass('active')
        if (isAuthenticated) {
            if (icon.hasClass('fas')) {
                
                $.ajax({
                    
                    url: '{{ route("facilitrip.favoritos.delete") }}',
                    type: 'GET',
                    data: { _token: '{{ csrf_token() }}',
                            id: id 
                            },

                    success: function(response) {
                        
                        icon.removeClass('fas fa-heart').addClass('fal fa-heart');
                        
                    },
                    error: function(xhr) {
                        console.error('Erro ao remover favorito:', xhr);
                        
                    }
                });
            } else {
                
                $.ajax({
                    
                    url: '{{ route("facilitrip.favoritos.store") }}',
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}',
                            id: id 
                            },

                    success: function(response) {
                        icon.removeClass('fal fa-heart').addClass('fas fa-heart');
                        
                    },
                    error: function(xhr) {
                        console.error('Erro ao adicionar favorito:', xhr);
                        
                    }
                });
            }
        } else {
            
            $('#modal-login').modal('show');
            
            
        } 
    });

</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyATu3LXXWnjLPyTje84fXVoQBafTmf_2oc"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyATu3LXXWnjLPyTje84fXVoQBafTmf_2oc&libraries=places"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.1.3/axios.min.js" integrity="sha512-0qU9M9jfqPw6FKkPafM3gy2CBAvUWnYVOfNPDYKVuRTel1PrciTj+a9P3loJB+j0QmN2Y0JYQmkBBS8W+mbezg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdn.jsdelivr.net/npm/underscore@1.13.6/underscore-umd-min.js"></script>
<script>
var searchInput = document.querySelector('#searchInput');
var autocomplete = document.querySelector('#autocomplete');

// Exibe o autocomplete ao focar no campo de busca
// searchInput.addEventListener('focusin', event => {
//   autocomplete.style.display = 'block';
//   if (autocomplete.textContent.length == 0 || event.target.value.length == 0) {
//     autocomplete.innerHTML = 'Buscando Resultado';
//   }
// });

// Função produtos, que agora recebe o event como parâmetro
async function produtos(event = null) {
  try {
    var id_categoria = $("#id_categoria").val();
    var produto = event ? event.target.value : '';

    // Se não houver valor no campo de busca, exibe uma mensagem padrão
    if (produto.length === 0 && id_categoria == 'todos') {
      autocomplete.style.display = 'block';
      autocomplete.innerHTML = '<div id="notfound">Buscando Resultado</div>';
      return;
    }

    var url = '{{ route("facilitrip.search") }}';

    console.log(id_categoria);

    if (produto.length >= 1 || id_categoria != 'todos') {
      const { data } = await axios.post(url, {
        id_categoria: id_categoria, // Inclui o id_categoria no corpo do POST
        produto: produto            // Inclui o valor digitado pelo usuário no corpo do POST
      });

      if (!data.length) {
        autocomplete.style.display = 'block';
        autocomplete.innerHTML = '<div id="notfound">Produto Não Encontrado</div>';
        return;
      }

      autocomplete.style.display = 'block';
      var booksFound = '';
      booksFound += data.map(book => {
        var url = '{{ route("facilitrip.produtos.detalhes", ["slug" => ":slug"]) }}';
        url = url.replace(':slug', book.slug);
        return `<a href="${url}">${book.nome}</a>`;
      }).join('');
      autocomplete.innerHTML = booksFound;
    }
  } catch (error) {
    console.log(error);
  }
}

// Evento de input no campo de busca
searchInput.addEventListener('input', _.throttle(async event => {
  produtos(event);
}, 500));

// Evento de mudança de categoria
$("body").on('change', '#id_categoria', function() {
  produtos();
});



</script>
<script>

  const timerLoading = 2000;
  document.addEventListener("DOMContentLoaded", function() {
    // const mapContainer = document.getElementById("mapContainer");

    let map;
    let marker;
    let geocoder;


    const googleMapsApiKey = "AIzaSyATu3LXXWnjLPyTje84fXVoQBafTmf_2oc";

    const script = document.createElement("script");
    script.src = `https://maps.googleapis.com/maps/api/js?key=${googleMapsApiKey}&libraries=places`;
    script.defer = true;
    script.async = true;
    script.onload = initAutocomplete;
    document.head.appendChild(script);

    $("body").on('click','.btn-permitir',function(e){
        e.preventDefault();
        navigator.geolocation.getCurrentPosition(position => {
            console.log(position)
            getUserLocation(position.coords.latitude, position.coords.longitude);


        }, error => {
            console.error(error)
        }, {
            timeout: 10000,
            maximumAge: 10000,
            enableHighAccuracy: true
        })
    })
   

    async function getUserLocation(lat, long) {
      console.log('foi', lat, long);
      if ("geolocation" in navigator) {
        const geolocationOptions = {
          enableHighAccuracy: true,
          timeout: 2000,
          maximumAge: 0,
        };

        try {
          /*const position = await new Promise((resolve, reject) => {
              navigator.geolocation.getCurrentPosition(resolve, reject, geolocationOptions);
          });*/

          const latitude = lat;
          const longitude = long;

          const apiKey = "AIzaSyATu3LXXWnjLPyTje84fXVoQBafTmf_2oc";
          //const apiKey = "AIzaSyB6iM1_9gR-PD5r9_o7dNoIOLIwwZruzXU";
          const geolocationUrl = `https://www.googleapis.com/geolocation/v1/geolocate?key=${apiKey}`;

          const geolocationResponse = await fetch(geolocationUrl, {
            method: "POST",
          });
          const geolocationData = await geolocationResponse.json();

          geocoder = new google.maps.Geocoder();
          const latlng = new google.maps.LatLng(latitude, longitude);

          geocoder.geocode({
            location: latlng
          }, async function(results, status) {
            if (status === "OK" && results[0]) {
              const address = results[0].address_components;
              const addressFull = getCEPFromAddress(results);

              console.log("Coordenadas:");
              console.log("Latitude:", latitude.toFixed(6));
              console.log("Longitude:", longitude.toFixed(6));
              console.log("Endereço:", address);
              console.log("CEP:", addressFull.cep);

              // Aguarde 500 milissegundos antes de atualizar os elementos no DOM
            
                updateDOMElements(address);
             

              initMapWithAnimation(latitude, longitude);
            } else {
              console.error("Erro ao obter detalhes de endereço: ", status);
            }
          });
        } catch (error) {
          console.error("Erro ao obter localização: ", error);
        }
      } else {
        alert("Geolocalização não suportada no seu navegador.");
      }
    }

    function initMapWithAnimation(latitude, longitude) {
      const mapOptions = {
        center: {
          lat: latitude,
          lng: longitude
        },
        zoom: 15,
        streetViewControl: false, // Desativa a opção de Street View
        mapTypeControlOptions: {
          mapTypeIds: []
        },
        styles: [{
          featureType: 'poi',
          elementType: 'labels',
          stylers: [{
            visibility: 'off'
          }],
        }, ],
      };

      // Adiciona uma classe para animação CSS
    //   $("#mapContainer").animate({
    //     bottom: 0
    //   });
     //updateDOMElements(latitude, longitude);
    }

    function updateLocation(newLat, newLng) {
      const newLatLng = new google.maps.LatLng(newLat, newLng);
      
      marker.setPosition({
        lat: newLat,
        lng: newLng
      });
      map.setCenter(newLatLng)

      geocoder.geocode({
        location: newLatLng
      }, function(results, status) {
        if (status === "OK" && results[0]) {
          const newAddress = results[0].formatted_address;
          const responseAdress = getCEPFromAddress(results);

          const cep = responseAdress.cep

          updateDOMElements(newLat, newLng, newAddress, responseAdress);
        }
      });
    }

    function updateDOMElements(address) {
      
    
        var cep = address[6].long_name;
        var bairro = address[2].long_name;
        var cidade = address[3].long_name;
        var estado = address[4].long_name;
        document.getElementById('cep_loc').value = cep;
        document.getElementById('bairro_loc').value = bairro;
        document.getElementById('cidade_loc').value = cidade;
        document.getElementById('estado_loc').value = estado;

        submitLocalizacao()
        
    }
    function submitLocalizacao(){
        var data = $("#formLocalizacao").serialize();

        $.ajax({

        type: "POST",
        url: $("#formLocalizacao").attr('action'),
        data: data,

        success: function (data) {
            console.log(data);
            $(".localizacao-atual").html(data.bairro);
            $("input[name='localizacao']").val(data.bairro);
            $(".pop-up").removeClass('active')
            document.querySelectorAll('.disabled').forEach(function(element) {
                element.classList.remove('disabled');
            });
            
        },
        error: function (err) {
            console.log(err);
            if (err.status == 422) { 
                    console.log(err.responseJSON);
                   if(err.responseJSON.error == 'regiao'){
                        $("#modalLocalizacao").modal('hide')
                        $("#modalUnidades").modal('show')
                   }
                }
        }
        })
    }
    $("#formLocalizacao").on('submit',function(e){
        e.preventDefault()
        submitLocalizacao();
        $("#modalLocalizacao").modal('hide')
    })
    $("#formSelecaoUnidade").on('submit',function(e){
        e.preventDefault()
        $.ajax({

            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),

            success: function (data) {
                console.log(data);
                $("#modalUnidades").modal('hide')
                $("#modalLocalizacao").modal('hide')
                localizacao()
                
            },
            error: function (err) {
                console.log(err);
                if (err.status == 422) { 
                        console.log(err.responseJSON);
                   
                    }
            }
            })
    })

    function getCEPFromAddress(results) {
      console.log('func end', results)
      let addressDetails = {
        number: '',
        district: '',
        city: '',
        state: '',
        cep: '',
        street: '',
      };

      for (const component of results[0].address_components) {
        for (const type of component.types) {
          switch (type) {
            case 'street_number':
              addressDetails.number = component.short_name;
              break;
            case 'route':
              addressDetails.street = component.short_name;
              break;
            case 'sublocality':
            case 'neighborhood':
              addressDetails.district = component.short_name;
              break;
            case 'locality':
              addressDetails.city = component.short_name;
              break;
            case 'administrative_area_level_1':
              addressDetails.state = component.short_name;
              break;
            case 'postal_code':
              addressDetails.cep = component.short_name;
              break;
          }
        }
      }

      return addressDetails;
    }


    geocoder = new google.maps.Geocoder();


    function initAutocomplete() {
    const input = document.getElementById("placeholder-procurar");
    const autocomplete = new google.maps.places.Autocomplete(input, {
      types: ["geocode"],
    });

    autocomplete.addListener("place_changed", onPlaceChanged);

    function onPlaceChanged() {
    const place = autocomplete.getPlace();

    if (place.geometry) {
        const latitude = place.geometry.location.lat();
        const longitude = place.geometry.location.lng();

        const address = place.formatted_address;

        // document.getElementById('placeholder-procurar').value = place.name;
        document.getElementById('placeholder-cep').value = place.address_components[6].long_name;
        document.getElementById('numero').value = '';

        updateLocation(latitude, longitude); //Função não reconhecida
        updateDOMElements(latitude, longitude, address, cep);//Função não reconhecida
    } else {
        console.error("Localização não encontrada para o seguinte motivo: ", place);
    }
}
  }

  });

  function localizacao(){
    $.get('{{route("localizacao.index")}}',function(data){
      if(data.bairro != null){
        $(".localizacao-atual").html(data.bairro);
        $("input[name='localizacao']").val(data.bairro);
        $(".pop-up").removeClass('active');

        document.querySelectorAll('.disabled').forEach(function(element) {
            element.classList.remove('disabled');
        });
      }
    })
  }
  localizacao()
  $("body").on('change','#cep_loc',function(data){
    buscaCep($(this).val())
  })
    $('#nav-icon2').click(function(){

            var target = $(this).data('alvo');
            if(!$(this).hasClass("open")){
                    //$("header").toggleClass('fix');
                    /*$("#banner").css({"margin-top":"100px"});	*/
                    $(target).animate({
                        right: '0',
                    },500,function(){
                        $("#nav-icon2").toggleClass('abrir');	
                        $("#container-menu").css('display', 'block');
                    })	
            }else{
                //$("header").toggleClass('fix');	
                //$("#banner").css({"margin-top":"0px"});
                $(target).animate({
                        right: '-100%',
                    },500,function(){
                        $("#nav-icon2").toggleClass('abrir');	
                    })
            }
            $(this).toggleClass('open');
    });
</script>
@yield('scripts')
</body>

</html>
