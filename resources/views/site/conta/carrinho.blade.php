@extends('layouts.site')

@section('content')
            <section class="topo">
                <div class="container">
                    <p>Carrinho</p>
                </div>
            </section>
            @if ($carrinhos->count() != 0)
                <form action="{{route('site.carrinho.storecarrinho')}}" method="POST" enctype="multipart/form-data" id="formCarrinho">
                    @csrf
                <div class="container">
                    <div id="errorContainer" style="color: red; margin-top: 2rem;"></div>
                    @php
                        $cont = 1;
                    @endphp
                    @foreach ($carrinhos as $carrinho)
                    <div class="row" id="carrinho{{$cont}}">
                        <div class="col-11">
                            <div class="row descricao-1">
                                <div class="col-sm-4 col-12 d-flex justify-content-center">
                                    <div class="row">
                                        <div class="col-4">
                                            <img src="{{ asset('uploads/' . $carrinho->produto->fotoprincipal?->imagem->file) }}" alt="">
                                        </div>
                                        <div class="align-content-center col-8 d-flex flex-wrap">
                                            <div class="nome-produto">
                                                <input type="hidden" name="produtos[]" value="{{$carrinho->produto->id}}" id="produto-{{$cont}}">
                                                {{$carrinho->produto->nome}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-3 card-periodo mt-sm-0 mt-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <div>De</div>
                                            <span>
                                                <div class="single-input">
                                                    <input type="date" class="form-input data_inicio flatPicker" name="data_entrega[]" id="data_inicio-{{$cont}}"
                                                        value="{{$carrinho->data_entrega}}" onfocus="(this.type = 'date')" data-cont="{{$cont}}">
                                                </div>
                                            </span>
                                        </div>
                                        <div class="col-6">
                                            <div>Até</div>
                                            <span>
                                                <div class="single-input">
                                                    <input type="date" class="form-input flatPicker data_termino" name="data_devolucao[]" id="data_termino-{{$cont}}"
                                                        value="{{$carrinho->data_devolucao}}" data-cont="{{$cont}}">
                                                </div>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="valor_unitario[]" id="valorunitario-{{$cont}}" value="{{$carrinho->valor_unitario}}">
                                <div class="col-sm-2 col-6 card-periodo-preco mt-sm-0 mt-2" id="textvalorUni-{{$cont}}">
                                    R$ {{getMoney($carrinho->valor_unitario)}}
                                </div>
                                <input type="hidden" id="valor-{{$cont}}" value="{{$carrinho->valor_total}}">
                                <div class="col-sm-1 col-6 mt-sm-0 mt-2">
                                    <div class="quantidades justify-content-center">
                                        <button class="menos" type="button" onclick="menos({{$cont}})">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" id="qtd-{{$cont}}" value="{{$carrinho->qtd}}" name="qtd[]"/>
                                        <button class="mais" type="button" onclick="mais({{$cont}})">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <!-- <div class="col-sm-2">
                                    <p>Frete</p>
                                    <div class="valor-frete">R${{getMoney($carrinho->valor_total)}}</div>
                                </div> -->
                                <input type="hidden" name="valor_total[]" id="valortotal-{{$cont}}" value="{{$carrinho->valor_total}}">
                                <div class="col-sm-2 col-12 text-end  mt-sm-0 mt-2" id="textvalor-{{$cont}}">
                                    <span class="total text-end">R$ {{getMoney($carrinho->valor_total)}}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-1 px-0">
                            <div class="row h-100 descricao-1 px-0">
                                <a href="{{route('site.carrinho.delete', $carrinho->id)}}" class="total delete" data-cont="{{$cont}}"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                    </div>

                    <hr>
                    @php
                        $cont++;
                    @endphp
                    
                    @endforeach

                    <div class="col-12 mb-sm-0 mb-2">
                        <div class="col-11" style="width: 95%;">
                            <div class="row descricao-1" style="align-items: flex-end; padding: 0px 30px">
                                <div class="col-sm-10 col-6 text-end pe-2">
                                    <span style="color: #87BEEF">Subtotal(sem frete)</span>
                                </div>
                                <div class="col-sm-2 col-6">
                                    <span class="total" id="textvalorTotal">R${{getMoney($carrinhos->sum('valor_total'))}}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="row">
                        <div class="col-12">
                            <div class="row descricao-1">
                                <div class="col-sm-2 col-12">
                                    <img src="/assets/img/item-2.png" alt="">
                                </div>
                                <div class="col-sm-2 col-12">
                                    <div class="nome-produto mb-sm-0 mb-2">
                                        Berço <br> Moisés
                                    </div>
                                </div>
                                <div class="col-sm-2 col-12 card-periodo">
                                    <div>De</div>
                                    <span>
                                        <div class="single-input">
                                            <input type="number" name="date" id="placeholder-text" class="form-input"
                                                placeholder="00/00/00" onfocus="(this.type = 'date')">
                                        </div>
                                    </span>
                                </div>
                                <div class="col-sm-2 col-12 card-periodo">
                                    <div>Até</div>
                                    <span>
                                        <div class="single-input">
                                            <input type="number" name="date" id="placeholder-text" class="form-input"
                                                placeholder="00/00/00" onfocus="(this.type = 'date')">
                                        </div>
                                    </span>
                                </div>
                                <div class="col-sm-2 col-12 mt-sm-0 mt-4">
                                    <p>Frete</p>
                                    <div class="valor-frete">R$100,00</div>
                                </div>
                                <div class="col-sm-2 col-12 mt-sm-0 mt-4">
                                    <p>Total</p>
                                    <span class="total">R$150,00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr> -->
                    
                    <section class="cep-cupom mt-sm-4">
                        <div class="container">
                            <div class="row d-flex justify-content-center">
                                <div class="col-sm-6 col-12">
                                    <label for="">CEP</label>
                                    <div class="d-flex">
                                        <input type="text" name="cep" id="cep" class="w-50 cepMask" style="border-radius: 10px 0px 0px 10px;  margin-right: 0;">
                                        <button class="w-50 btn-alugar" style="border-radius: 0px 10px 10px 0px;  margin-left: 0;" id="cepCalcular" type="button">Calcular</button>
                                    </div>
                                    <div class="" id="cepview"></div>
                                </div>
                            </div>
                        </div>
                        <div class="tipo-frete mb-sm-0 mb-4 mt-3" style="display: none" id="frete">
                            <div class="container ">

                                <div class="col-12">
                                    <div class="title mb-4 mb-sm-0 text-center">Tipo de Frete</div>
                                </div>
                                <div class="row justify-content-center">
                                    
                                    @if (localizacao()->franquia->frete_economico == 'sim')
                                    <div class="col-sm-2 col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="tipo_frete"
                                                id="flexRadioDefault1" value="economico">
                                            <label class="form-check-label" for="flexRadioDefault1">
                                                <div class="tipo">Econômico</div>
                                                <small>Das 09h às 18h.</small>
                                                <div class="" id="economico"></div>
                                            </label>
                                        </div>
                                    </div>
                                    @endif
                                    @if (localizacao()->franquia->frete_expresso == 'sim')
                                    <div class="col-sm-2 col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="tipo_frete"
                                                id="flexRadioDefault2" value="expresso">
                                            <label class="form-check-label" for="flexRadioDefault2">
                                                <div class="tipo">Expresso</div>
                                                <small>Retiradas a cada 2 horas. Ex: 09h às 11h, 11h às 13h,
 13h às 15h, 15h às 17h.</small>
                                                <div class="" id="expresso"></div>
                                            </label>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-sm-2 col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="tipo_frete"
                                                id="flexRadioDefault2" value="retirar_loja">
                                            <label class="form-check-label" for="flexRadioDefault2">
                                                <div class="tipo">Retire e devolva na unidade</div>
                                                <small>Agendar Previamente</small>
                                                <div class="">R$ 00,00</div>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            

                        </div>
                    </section>
                </div>

                <section class="cep-cupom mt-sm-4 mt-3">
                    <div class="container">
                            <div class="col-12">
                                <div class="row justify-content-center">
                                    <!-- <div class="col-sm-8 col-12">
                                        <label for="">CEP</label>
                                        <input type="text" name="" id="">
                                    </div> -->
                                    <!-- <div class="col-sm-4 col-12">
                                        <label for="">Cupom</label>
                                        <input type="text" name="" id="">
                                    </div> -->
                                    <div class="col-sm-3 col-12">
                                        <button type="submit" class="btn-alugar w-100">Alugar</button>
                                    </div>
                                </div>
                            </div>
                    </div>
                </section>
                </form>
            @else
            <div class="container">
                <section class="cep-cupom mt-sm-4">
                    <div class="container">
                            <div class="col-12">
                                <div class="row justify-content-end">
                                    <h3 style="color: #02719e">Não possui produtos no carrinho</h3>
                                </div>
                            </div>
                    </div>
                </section>
            </div>
            @endif

            <!-- <section class="sugestao mt-sm-5">
                <div class="container">
                    <div class="row">
                        <div class="col-12 card-sugestao">
                            <div class="adicionais">
                                <p>Adicionar <strong>Mochila Personalizada</strong> FaciliTrip por <strong>R$ 100,00?</strong></p>
                            </div>
                            <div class="row d-flex align-items-center text-center">
                                <div class="col-sm-4 col-12">
                                    <img src="/assets/img/+.png" alt="">
                                </div>
                                <div class="col-sm-4 col-12">
                                    <div class="card">
                                        <img src="/assets/img/mochila.png" alt="">
                                        <div class="info text-center">
                                            <span>Mochila Personalizada Facilitrip</span> <br>
                                            <small>R$100,00</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4 col-12">
                                    <a href="#">Adicionar ao carrinho</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> -->

            <div class="clearfix"></div>
      @endsection
@section('scripts')
<script>
qtdmax();
function updateValor(diffDays, cont) {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');

    var produto = $('#produto-' + cont).val();
    $.ajax({
        type: "POST",
        url: "{{ route('site.produtos.descontos') }}",
        data: { id: produto,
        daysDifference: diffDays,
        _token: csrfToken },
        success: function(response) {
            console.log('Response: ', response.total);
            $('#valorunitario-' + cont).val(response.total)
            var valor_unitario = response.total;

            var qtd = document.getElementById('qtd-' + cont);
            // var valorunitario = valor_unitario * diffDays;
            var valorTotal = valor_unitario * qtd.value;
            var valorTot = document.querySelector('#textvalor-' + cont);
            valorTot.innerHTML = `<span class="valor">R$ ${getMoney(valorTotal)}</span>`;
            var valorUni = document.querySelector('#textvalorUni-' + cont);
            valorUni.innerHTML = `<span style="color: #87BEEF">R$ ${getMoney(valor_unitario)}</span>`;
            $('#valorunitario-' + cont).val(valor_unitario)
            $('#valortotal-' + cont).val(valorTotal)
            valortodos();
            var promocao = document.querySelector('#promocao-' + cont);
            promocao.innerHTML = `${(mensagemProximo)}`;

        },
        error: function(xhr, status, error) {
            console.error('AJAX Error: ' + error);
        }
    });
}

function mais(cont) {
    var qtd = document.getElementById('qtd-' + cont);
    qtd.stepUp();
    updateValor(qtd_dias(cont), cont);
}

function menos(cont) {
    var qtd = document.getElementById('qtd-' + cont);
    qtd.stepDown();
    updateValor(qtd_dias(cont), cont);
}

function qtd_dias(cont) {
    var data_termino = document.getElementById('data_termino-' + cont).value;
    var data_inicio = document.getElementById('data_inicio-' + cont).value;
    var diffDays = 0;

    if (data_inicio && data_termino) {
        var dataInicioDate = new Date(data_inicio);
        var dataTerminoDate = new Date(data_termino);

        var diffTime = dataTerminoDate - dataInicioDate;
        diffDays = diffTime / (1000 * 60 * 60 * 24);
    }
    return diffDays;
}

$("body").on('change', '.data_inicio', function (e) { 
    e.preventDefault();
    var cont = $(this).data('cont');
    updateValor(qtd_dias(cont), cont);
});

$("body").on('change', '.data_termino', function (e) { 
    e.preventDefault();
    var cont = $(this).data('cont'); 
    updateValor(qtd_dias(cont), cont);
});

function valortodos() {
    var valorTot = 0;
    var car = {!! json_encode($carrinhos->count()) !!};

    for (var cont = 0; cont <= car; cont++) {
        var valorTotal = parseFloat($('#valortotal-' + cont).val());
        if (!isNaN(valorTotal)) {
            valorTot += valorTotal;
            console.log(valorTotal);
        }
    }

    console.log(valorTot);
    var valorTotText = document.querySelector('#textvalorTotal');
    valorTotText.innerHTML = `R$ ${getMoney(valorTot)}`;
}

$("body").on('click', '#cepCalcular', function (e) { 
    e.preventDefault();
    console.log("aaaa");
    var cep = $("#cep").val();
    console.log(cep);
    var cepview = document.querySelector('#cepview');
    var frete = document.querySelector('#frete');

    $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function (dados) {

        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        $.ajax({
            type: "POST",
            url: "{{ route('site.carrinho.endereco') }}",
            data: dados,
            headers: {
            'X-CSRF-TOKEN': csrfToken
            },
            success: function(response) {
                var cepview = document.querySelector('#cepview');
                cepview.innerHTML = ``;
                var newDiv = document.createElement("div");
                newDiv.classList.add("col-12", "mt-2", "row");

                newDiv.innerHTML = `
                <p class="mb-0">${dados.logradouro}</p>
                <p class="mb-0">${dados.bairro}, ${dados.localidade} - ${dados.uf}</p>
                <input type="hidden" name="bairro" value="${dados.bairro}">
                <input type="hidden" name="cidade" value="${dados.localidade}">
                <input type="hidden" name="estado" value="${dados.uf}">
                <input type="hidden" name="pais" value="Brasil">
                <input type="hidden" name="endereco" value="${dados.logradouro}">
                    `;

                cepview.appendChild(newDiv);
                frete.style.display = "block";

                var economico = document.querySelector('#economico');
                economico.innerHTML = `R$ ${getMoney(response.economico)}`;
                var expresso = document.querySelector('#expresso');
                expresso.innerHTML = `R$ ${getMoney(response.expresso)}`;

                

            },
            error: function(xhr, status, error) {
                cepview.innerHTML = ``;
                var newDiv = document.createElement("div");
                newDiv.classList.add("col-12", "mt-2", "row");

                newDiv.innerHTML = `
                <p> Poxa, que pena, o cep informado não é atendido por essa unidade =( <br>
                Por favor, escolha outro CEP ou selecione a opção retirada na loja.</p>
                <div class="col-sm-6 col-6">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="tipo_frete"
                            id="flexRadioDefault2" value="retirar_loja">
                        <label class="form-check-label" for="flexRadioDefault2">
                            <div class="tipo">Retire e devolva na unidade</div>
                        </label>
                    </div>
                </div>
                `;

                cepview.appendChild(newDiv);

                frete.style.display = "none";
            }
        });

    });
});
$("body").on('click', '.delete', function (e) { 
    var url = $(this).attr('href');
    e.preventDefault();
    var cont = $(this).data('cont'); 
    var carrinho = document.getElementById('carrinho' + cont);

    $.ajax({
        url: url,
        type: 'GET',
        success: function(data){ 
            carrinho.remove();
            valortodos();
        },
        error: function(err) {
            var erro = err.responseJSON
            swal("Atenção!", erro.error, "error");
        }
    });
});

function qtdmax(){
    var car = {!! json_encode($carrinhos->count()) !!};

    for (var cont = 1; cont <= car; cont++) {
        var produto = $('#produto-' + cont).val();
        var data_termino = $('#data_termino-' + cont).val();
        var data_inicio = $('#data_inicio-' + cont).val();


        console.log(produto, data_termino, data_inicio);

        filtrarDetalhes(data_termino, data_inicio, produto, cont);
    }
}

function filtrarDetalhes(data_termino, data_inicio, produto, cont) {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        type: "POST",
        url: "{{ route('site.produtos.filtrarDetalhes') }}",
        data: { id: produto,
        data_inicio: data_inicio,
        data_termino: data_termino,
        _token: csrfToken },
        success: function(response) {
            if (response != 0){
                var qtd = $('#qtd-' + cont);

                qtd.attr('max', response);
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error: ' + error);
        }
    });
} 

$("#formCarrinho").submit(function (e) {
    e.preventDefault();
    var errorContainer = $('#errorContainer');
    $.ajax({

        type: "POST",
        url: $(this).attr('action'),
        data: $(this).serialize(),

        success: function (data) {
            console.log('data:', data)
            window.location.href = data.url;
        },
        error: function (err) {
            if(err.responseJSON.error === 'vazio') {
                errorContainer.html(err.responseJSON.msg);
            }
        }
    })
})

</script>
@endsection