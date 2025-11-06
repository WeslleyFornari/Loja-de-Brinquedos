<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Facilitoy</title>

    <link rel="apple-touch-icon" sizes="57x57" href="{{asset('assets/img/favicon/apple-icon-57x57.png')}}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{asset('assets/img/favicon/apple-icon-60x60.png')}}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{asset('assets/img/favicon/apple-icon-72x72.png')}}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/img/favicon/apple-icon-76x76.png')}}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{asset('assets/img/favicon/apple-icon-114x114.png')}}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{asset('assets/img/favicon/apple-icon-120x120.png')}}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{asset('assets/img/favicon/apple-icon-144x144.png')}}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{asset('assets/img/favicon/apple-icon-152x152.png')}}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('assets/img/favicon/apple-icon-180x180.png')}}">
    <link rel="icon" type="image/png" sizes="192x192"  href="{{asset('assets/img/favicon/android-icon-192x192.png')}}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('assets/img/favicon/favicon-32x32.png')}}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{asset('assets/img/favicon/favicon-96x96.png')}}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assets/img/favicon/favicon-16x16.png')}}">
    <link rel="manifest" href="{{asset('assets/img/favicon/manifest.json')}}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{asset('assets/img/favicon/ms-icon-144x144.png')}}">
    <meta name="theme-color" content="#00d1da">


    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.7.1/slick.css">
    <link href="{{asset('vendors/fontawesome-free-6.6.0-web/css/all.min.css')}}" rel="stylesheet" />
    <link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.7.1/slick.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.7.1/slick-theme.css">
    <link rel="stylesheet" href="{{ asset('build/assets/app-345c819c.css') }}">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    @vite(['resources/scss_site/app.scss'])
    <style>
        @media (max-width: 767px) {
            footer{
                position: relative;
            }
            }
    </style>
    @yield('assets')
</head>

<body>
    <div id="tudo">

        <header>
            <div class="menu-azul">
                <div class="container ">
                <div class="localizacao">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalFranquia">
                            <img src="{{ url('assets/img/icons/map.svg') }}" alt="">
                            <input type="hidden" name="localizacao" value="{{localizacao()}}">
                            <span class="text">BRINQUEDOS DISPONÍVEIS PARA</span>
                            <span class="localizacao-atual text-center">{{localizacao()->cidade ?? ''}}, {{localizacao()->estado ?? ''}}</span>
                        </a>
                    </div>
                <a href="https://facilitoyfranquia.com.br" target="_blank" class="seja_franqueado">SEJA UM FRANQUEADO</a>
                </div>
            </div>
            @include('include._header-desktop')
            @include('include._header-mobile')
            <nav id="menu">
                    <ul>
                    <li><a href="{{route('index')}}">HOME</a></li>
                        <li><a href="#">BRINQUEDOS <i class="fas fa-angle-down"></i></a>
                            <ul class="submenu">
                                @foreach($idades as $ki => $vi)
                                @if(!is_null($vi)) 
                                <li><a href="{{route('site.produtos.index',['idades'=>$vi])}}">{{ $vi}}</a></li>
                                @endif
                                @endforeach
                               
                            </ul>
                        </li>
                        <li><a href="{{route('site.produtos.index')}}">PRODUTOS</a></li>
                        <li><a href="{{route('index')}}#quem-somos">QUEM SOMOS</a></li>
                        <li><a href="{{route('index')}}#duvidas-frquentes">DÚVIDAS FREQUENTES</a></li>
                        <li><a href="{{route('index')}}#razoes">PORQUE ALUGAR</a></li>
                    </ul>
            </nav>
        </header>        

        <main>
            @yield('content')
        </main>

        <footer id="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg col-12 text-center text-sm-start">
                        <img src="{{ asset('assets/img/logo-branca.webp') }}" class="facilitoy">
                        <div class="redes-sociais">
                            <div class="row text-center text-sm-start justify-content-center justify-content-sm-start">
                                <div class="col-12">
                                    <h4>Nos encontre nas redes sociais</h4>
                                </div>
                                @php
                                    if(localizacao() && localizacao()->franquia?->youtube){
                                        $youtube = '@' .localizacao()->franquia?->youtube;
                                    }
                                    else{
                                        $youtube = '@facilitoy';
                                    }
                                @endphp 
                                <div class="col-auto"><a href="https://www.facebook.com/{{localizacao()->franquia?->facebook ?? 'facilitoy'}}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></div>
                                <div class="col-auto"><a href="https://www.instagram.com/{{localizacao()->franquia?->instagram ?? 'facilitoy'}}" target="_blank"><i class="fa-brands fa-instagram"></i></a></div>                               
                                <div class="col-auto"><a href="https://www.youtube.com/{{$youtube}}" target="_blank"><i class="fa-brands fa-youtube"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-12 my-3 my-sm-0">
                        <div class="d-flex justify-content-evenly">
                        <img src="{{ asset('assets/img/eu-reciclo-trans.png') }}" class="reciclo">
                        <img src="{{ asset('assets/img/shark-tank.png') }}" class="shark">
                        </div>
                    </div>
                    <div class="col-lg col-12">
                        <div class="card unidade">
                            <div class="card-body">
                                <h4>{{localizacao()->franquia?->nome_franquia}}</h4>
                                <div><i class="fa-brands fa-whatsapp"></i>{{localizacao()->franquia?->celular}}</div>
                                <div><i class="fa-solid fa-location-dot"></i> {!!localizacao()->franquia?->enderecoCompleto()!!}</div>
                               
                            </div>
                        </div>
                    </div>
                </div>
                
            
                <div class="border-top col-12 mt-3">

                    <ul class="menu-footer">
                        <li><a href="{{ route('site.termos_condicoes.termos_uso') }}">Termos de
                                Uso e Privacidade</a></li>
                        <!-- <li><a href="{{ route('site.termos_condicoes.privacidade') }}">Política de
                                Privacidade</a></li>
                        <li><a href="{{ route('site.termos_condicoes.reembolso') }}">Política de
                                Reembolso</a></li>
                        <li><a href="{{ route('site.termos_condicoes.devolucao') }}">Política de
                                Devolução</a></li> -->
                    </ul>
                </div>
            </div>
            <div class="direitos">
                <div class="container">
                    <p>© Copyright {{date('Y')}} Facilitoy - Todos os direitos reservados - CNPJ 26.369.719/0001-98<br>
                        <small>Se alguma foto de sua autoria estiver em nosso site e você desejar sua remoção ou registrar sua autoria, por favor envie um email para contato@facilitoy.com.br que prontamente lhe atenderemos
                        </small>
                    </p>

                </div>
            </div>
        </footer>
    </div>
    <!-- <div class="modal fade" id="modalLocalizacao" tabindex="-1" aria-labelledby="modalLocalizacao" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content card-localizacao">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Em qual região você vai alugar? <br>
                        <div class="modal-sub-title">Mostraremos apenas os produtos disponíveis para a área selecionada abaixo.</div>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row mx-0">
                            <div class="col">
                                <form action="{{route('localizacao.store')}}" id="formLocalizacao">
                                @csrf
                                    <div class="col-sm-8 col-12">
                                        <label for="">CEP</label>
                                        <input type="text" class="form-control cepMask" value="{{@localizacao()->cep}}"  name="cep" id="cep_loc">
                                    </div>  
                                    <input type="hidden" class="form-control" name="bairro" value="{{@localizacao()->bairro}}" id="bairro_loc">
                                    <input type="hidden" class="form-control" name="cidade" value="{{@localizacao()->cidade}}" id="cidade_loc">
                                    <input type="hidden" class="form-control" name="estado" value="{{@localizacao()->estado}}" id="estado_loc">
                                    <div class="d-flex justify-content-center col-12 mt-4">
                                        <button type="submit" class="btn-salvar">Confirmar Localização</button>
                                    </div>
                                </form>
                            </div>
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
    </div> -->
                    
    <!-- <div class="modal fade" id="modalUnidades" tabindex="-1" aria-labelledby="modalLocalizacao" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content card-localizacao">
                <div class="modal-header">
                   
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row">
                            <div class="col text-center">
                            <h3>Poxa, infelizmente ainda não atendemos a sua região =( <br>
                          
                            </h3>
                            <p>  Conheça abaixo todas as regiões onde já atuamos, e faça agora sua reserva</p>
                            </div>
                        </div>
                        <form action="{{route('localizacao.storeUnidade')}}" id="formSelecaoUnidade">
                        @csrf
                            <div class="row mx-0 mt-2">
                                <select name="cidade" class="form-select" id="cidade">
                                    <option value="">Selecione Cidade</option>
                                    @foreach($regioesAtendidas as $k => $group)
                                    <optgroup label="{{$k}}">
                                        @foreach($group as $key => $val)
                                        <option value="{{$val->cidade}}">{{$val->cidade}}</option>
                                        @endforeach
                                    </optgroup>
                                    @endforeach
                                </select> 
                            </div>
                            <div class="row mt-3">
                                <div class="" id="bairros"></div>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <button type="submit" class="btn-salvar" disabled id="btn-regiao">Confirmar Região</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

 <!-- Modal LOGIN -->
 <div class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true"
     id="modal-login">

     <div class="modal-dialog modal-dialog-centered modal-md">
         <div class="modal-content">
         <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Faça seu login!
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
             <div class="modal-body" id="conteudo-login">

                 <!-- Formulario -->

                 <form action="{{ route('site.auth.storeLogin') }}" id="formLoginFavorito" method="POST"
                    class="d-flex flex-column align-items-center">
                     @csrf
                     <div id="errorContainer" style="color: red"></div>
                     <div class="col-sm-10 col-12 mb-3">
                         <label for="login">Email</label>
                         <input type="text" class="form-control" name="email" id="exampleFormControlInput1">
                     </div>

                     <div class="col-sm-10 col-12 mb-3">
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
                         <a href="{{ route('site.auth.criar') }}">Não tem Login? <span>Clique aqui e
                                 faça seu cadastro agora!</span></a>
                     </div>
                 </form>

             </div>

         </div>
     </div>
 </div>


    <x-franquia :franquias="$franquias" :setFranquia="$setFranquia" />
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>    
<script src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
<script src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js" integrity="sha512-pHVGpX7F/27yZ0ISY+VVjyULApbDlD0/X0rgGbTqCE7WFW5MezNTWG/dnhtbBuICzsd0WQPgpE4REBLv+UqChw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script><!-- Custom Javascript -->
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/pt.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.1.3/axios.min.js" integrity="sha512-0qU9M9jfqPw6FKkPafM3gy2CBAvUWnYVOfNPDYKVuRTel1PrciTj+a9P3loJB+j0QmN2Y0JYQmkBBS8W+mbezg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/underscore@1.13.6/underscore-umd-min.js"></script>
<script src="https://code.jquery.com/ui/1.11.3/jquery-ui.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBPg5kCJsqs60bO9SMhMyTQg4zGgANJpR4"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBPg5kCJsqs60bO9SMhMyTQg4zGgANJpR4&libraries=places"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>

    // $("body").on('change', '#cidade', function (e) {
    //     e.preventDefault();
    //     var cidade = $(this).val();

    //     console.log(cidade);

    //     var url = '{{ route("bairros", ["cidade" => ":cidade"]) }}';
    //     url = url.replace(':cidade', cidade);
    //     $.get(url, function (data) {
    //         $('#bairros').html(data);
    //     });
    // });
    $("body").on('change', '#cidade', function (e) {
        e.preventDefault();
        var cidade = $(this).find(':selected').data('cidade');
        var estado = $(this).find(':selected').data('estado');

        console.log(cidade, estado)

        $('#cidadeInput').val(cidade);
        $('#estadoInput').val(estado);
    });
    $("body").on('change', '#bairro', function (e) {
        e.preventDefault();
        $('#btn-regiao').prop('disabled', false);
    });


    // $(".flatPicker").flatpickr({
            
    //     altInput: true,
    //     altFormat: "d/m/Y",
    //     dateFormat: "Y-m-d",
    //     locale: "pt",
    //     minDate: "today",
    //     "disable": [
    //         function(date) {
    //             // return true to disable
    //             return (date.getDay() === 0);

    //         }
    //     ],
        
    // })

// var periodos = <?php echo json_encode(agenda_dias_bloqueados()); ?>;
// var diasdasemanaBloqueados = '{{agenda_dias_semana()}}'.split(',').map(function(day) {
//     return parseInt(day.trim(), 10);
// });
// if(periodos){
//     var disableDates = periodos.map(function (periodo) {
//         var fromDate = new Date(periodo.from);
//         var toDate = new Date(periodo.to);
//         return { 
//             from: fromDate,
//             to: toDate
//         };
//     });

//     $(".flatPicker").flatpickr({
//         altInput: true,
//         altFormat: "d/m/Y", 
//         dateFormat: "Y-m-d",
//         locale: "pt",       
//         minDate: "today",   
//         disable: [
//             function(date) {
//                 for (var i = 0; i < disableDates.length; i++) {
//                     if (date >= disableDates[i].from && date <= disableDates[i].to) {
//                         return true; 
//                     }
//                 }
//                 return false; 
//             },
//             function (date) {
//                 return diasdasemanaBloqueados.includes(date.getDay()); 
//             }
//         ],
//     });
// }
// else{
//     $(".flatPicker").flatpickr({
            
//         altInput: true,
//         altFormat: "d/m/Y",
//         dateFormat: "Y-m-d",
//         locale: "pt",
//         minDate: "today",
//         "disable": [
//             function(date) {
//                 return (date.getDay() === 0);

//             }
//         ],
        
//     })
// }

var periodos = <?php echo json_encode(agenda_dias_bloqueados()); ?>;
var diasdasemanaBloqueados = '{{agenda_dias_semana()}}'.split(',').map(function(day) {
    return parseInt(day.trim(), 10);
});

var disableDates = [];
if (periodos) { 
    disableDates = periodos.map(function (periodo) {
        var fromDate = new Date(periodo.from);
        var toDate = new Date(periodo.to);
        return { from: fromDate, to: toDate };
    });
}

$(".flatPicker").flatpickr({
    altInput: true,
    altFormat: "d/m/Y", 
    dateFormat: "Y-m-d",
    locale: "pt",       
    minDate: "today",   
    disable: [
        function(date) {
            for (var i = 0; i < disableDates.length; i++) {
                if (date > disableDates[i].from && date < disableDates[i].to) { 
                    return true; 
                }
            }
            return diasdasemanaBloqueados.includes(date.getDay());
        }
    ],
});

      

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
        $('.numberMask').mask('###0', {reverse: true});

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

    function buscaCep(cep,target = null) {
        $("input[name='endereco']").val('')
        $("input[name='bairro']").val('')
        $("input[name='cidade']").val('')
        $("input[name='estado']").val('')
    $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function (dados) {
        console.log(dados);
        if(dados.erro == 'true'){
            $(target).closest('div').find('span').html('CEP não encontrado').addClass('text-danger');
        }else{
            $(target).closest('div').find('span').html('')
        }
        $("input[name='endereco']").val(dados.logradouro)
        $("input[name='bairro']").val(dados.bairro)
        $("input[name='cidade']").val(dados.localidade)
        $("input[name='estado']").val(dados.uf)

    });
    }
   
</script>
<script>
function loading(form){
    if($(form).find('.loading').length == 0){
        $(form).find('button').after('<div class="loading" style="position: absolute;top: 100%;"><i class="fa-solid fa-circle-notch fa-spin"></i> aguarde...</div>' );
    }
}
  const timerLoading = 2000;
  document.addEventListener("DOMContentLoaded", function() {
    // const mapContainer = document.getElementById("mapContainer");

    let map;
    let marker;
    let geocoder;


    const googleMapsApiKey = "AIzaSyBPg5kCJsqs60bO9SMhMyTQg4zGgANJpR4";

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

          const apiKey = "AIzaSyBPg5kCJsqs60bO9SMhMyTQg4zGgANJpR4";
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

        submitLocalizacao();
        
    }
    async function submitLocalizacao() {
            $("span.error").remove();
            var serializedData = $("#formLocalizacao").serialize(); // Renomeado para evitar conflito com 'data'
            loading('#formLocalizacao')
            

            try {
                const response = await fetch($("#formLocalizacao").attr('action'), {
                    method: "POST",
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: serializedData
                });
                $(".loading").remove()
                if (!response.ok) {
                    const errorData = await response.json(); // Renomeado para evitar conflito
                    if (response.status === 422) {
                        console.log(errorData.error);
                        if (errorData.error === 'regiao') {
                            $("#modalLocalizacao").modal('hide');
                            $("#modalUnidades").modal('show');
                            $("#modalFranquia").modal('hide');
                        } else if (errorData.error === 'cep') {
                            var el = $("#cep_loc");
                            el.after($('<span class="error" style="color: red;">' + errorData.msg + '</span>'));
                        }
                    }
                    return;
                }

                const responseData = await response.json(); // Renomeado para evitar conflito
                console.log(responseData);
                $(".localizacao-atual").html(responseData.bairro + " - " + responseData.cidade);
                $('#searchInput2').val(responseData.bairro + "," + responseData.cidade);
                $("input[name='local_id']").val(responseData.id);
                $(".localizacao-atual").innerHTML = responseData.bairro + " - " + responseData.cidade;
                $("input[name='localizacao']").val(responseData.bairro);
                $(".pop-up").removeClass('active');
                document.querySelectorAll('.disabled').forEach(function(element) {
                    element.classList.remove('disabled');
                });
                $("#modalLocalizacao").modal('hide');
               
               
                window.location.href = responseData.url;

            } catch (error) {
                console.error('Erro na requisição:', error);
            }
        }


    $("#formLocalizacao").on('submit',function(e){
        e.preventDefault()
        submitLocalizacao();
        // $("#modalLocalizacao").modal('hide')
    })
    $("#formSelecaoUnidade").on('submit',function(e){
        e.preventDefault()
        $.ajax({

            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),

            success: function (data) {
                console.log(data);
                // $("#modalUnidades").modal('hide')
                $("#modalLocalizacao").modal('hide')
              
                window.location.href = data.url;
                localizacao()
            },
            error: function (err) {
                console.log(err);
                if (err.status == 422) { 
                        console.log(err.responseJSON);
                   
                    }
            }
            })
    });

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
      if(data.cidade != null){
        $(".localizacao-atual").html(data.cidade + " , " + data.estado);
        $(".localizacao-atual").innerHTML = data.cidade + " , " +  data.estado;
        $('input[name="local"]').val(data.cidade + "," + data.estado);
        $("input[name='local_id']").val(data.id);
        $("input[name='localizacao']").val(data.cidade);
        $(".pop-up").removeClass('active');

        document.querySelectorAll('.disabled').forEach(function(element) {
            element.classList.remove('disabled');
        });
      }
    })
  }
  localizacao()

  $("body").on('click','.btnLogado',function(e){
    e.preventDefault();
    $(this).siblings('dl').toggleClass('active')
    $(this).toggleClass('active')
})
$("body").on('keypress','input[name="busca"]',function(e){
  $(this).closest('form').addClass('form-active');
    if($(this).val().length >= 2){
        submitBusca()
    };
});
$("body").on('click','.resultado-busca .close',function(e){
    e.preventDefault()
  
    $(".resultado-busca.active").removeClass('active');
    
});
$("body").on('submit','.formBusca',function(e){
  e.preventDefault();
  $(this).addClass('form-active');
    if($(this).find('input[name="busca"]').val().length >= 2){
        submitBusca()
    };
});

function submitBusca(){
    $('.resultado-busca').removeClass('active')
    var data = $(".formBusca.form-active").serialize();

        $.ajax({

        type: "POST",
        url: $(".formBusca.form-active").attr('action'),
        data: data,

        success: function (data) {
            console.log(data);
        
            $('.resultado-busca').html(data);
            $('.resultado-busca').addClass('active')
        },
        error: function (err) {
                
            }
        })
}
$('#nav-icon2').click(function(){

var target = $(this).data('alvo');
if(!$(this).hasClass("open")){
       
        /*$("#banner").css({"margin-top":"100px"});	*/
        $(target).animate({
            left: '0',
        },500,function(){
            $("#nav-icon2").toggleClass('abrir');	
         
        })	
}else{
    //$("header").toggleClass('fix');	
    //$("#banner").css({"margin-top":"0px"});
    $(target).animate({
            left: '-100%',
        },500,function(){
            $("#nav-icon2").toggleClass('abrir');	
        })
}
if ($(window).width() <= 768) {
    $("body").toggleClass('overflow-hidden');
}

$(this).toggleClass('open');
});

$("body").on('click','#menu a',function(e){
    e.preventDefault();
    if($(this).siblings('ul').hasClass('submenu')){
        $(this).siblings('ul').toggleClass('active');
        return false;
    }
    window.location.href = $(this).attr('href');
    $('#nav-icon2').click()
})


$("body").on('click', '.favoritos', function (e) {
    e.preventDefault(); // Evita o comportamento padrão do link
    let icon = $(this).find('i');
    let click = $(this);
    let id = click.data('id');
    let isAuthenticated = {{ Auth::check() ? 'true' : 'false' }};
    
    // Verifica se o usuário está autenticado
    if (isAuthenticated) {
        // Alterna a classe 'active'
        click.toggleClass('active');

        // Verifica se está ativo para adicionar ou remover
       
            // Adiciona aos favoritos
            $.ajax({
                url: '{{ route("favoritos.store") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                success: function(response) {
                    icon.removeClass('fas fa-heart').addClass('fas fa-heart active');
                    if(listaFavoritos()){
                        listaFavoritos()
                    }
                },
                error: function(xhr) {
                    console.error('Erro ao adicionar favorito:', xhr);
                    click.removeClass('active');
                }
            });
     
    } else {
        $('#modal-login').modal('show'); // Mostra modal de login se não autenticado
    } 
});

// Login SITE
$('#formLoginFavorito').submit(function (e) {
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
                    window.location.href = '{{ route("site.index") }}';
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
@yield('scripts')
@stack('scripts')
</body>

</html>