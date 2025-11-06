@extends('layouts.site')

@section('assets')
<style>
.botao_economico {
    background-color: transparent;
    border: none;
    position: relative;
}

.botao_economico:hover::before {
    content: "Entrega no período das 9h às 18h.";
    position: absolute;
    bottom: 30px;
    left: 0;
    width: 200px;
    height: auto;
    background-color: #fff;
    border-radius: 5px;
    z-index: 1;
    padding: 10px;
    border: 1px solid #ccc;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);

}
.botao_expresso {
    background-color: transparent;
    border: none;
    position: relative;
}

.botao_expresso:hover::before {
    content: "Entrega a cada 2 horas. Ex: 09h às 11h, 11h às 13h, 13h às 15h, 15h às 17h.";
    position: absolute;
    bottom: 30px;
    left: 0;
    width: 200px;
    height: auto;
    background-color: #fff;
    border-radius: 5px;
    z-index: 1;
    padding: 10px;
    border: 1px solid #ccc;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);

}

input[type="date"]::-webkit-calendar-picker-indicator {
    display: none;
    -webkit-appearance: none;
}
</style>
@endsection


@section('content')

<div class="container mt-5" id="cart">
@if ($carrinhos->count() != 0)
<input type="hidden" value="{{$carrinhos->count()}}" name="cont_total">
<div class="row">
    <div class="col-12 col-md-8">
        <form action="{{route('site.carrinhos.storecarrinho')}}" method="POST" enctype="multipart/form-data" id="formCarrinho">
        @csrf
        @php
            $cont = 1;
        @endphp
        @foreach ($carrinhos as $carrinho)
            <input type="hidden" name="tipo[]" id="tipo-{{$cont}}" value="{{$carrinho->modalidade}}">
            @if ($carrinho->modalidade == 'alugar')
            <div class="card mb-3 item-cart"  id="carrinho{{$cont}}">
                <div class="card-body ">
                    <a href="{{route('site.carrinhos.delete', $carrinho->id)}}" class="btnExcluir delete" data-cont="{{$cont}}"><i class="icon-trash-01" ></i></a>
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <img src="{{ $carrinho->produto->fotoprincipal?->imagem->fullpatch() }}" class="thumb-product" alt="">
                        </div>
                        <div class="col">
                            <input type="hidden" name="produtos[]" value="{{$carrinho->produto->id}}" id="produto-{{$cont}}">
                            <h4>{{$carrinho->produto->nome}} (Locação)</h4>
                        </div>
                    </div>
                    <div class="row mt-4 justify-content-between">
                                <div class="col-12 col-md-2 px-md-0 mb-3">
                                    <div class="input-group-custom-sm">
                                        <input type="text" class="flatPicker data_inicio" name="data_entrega[]" id="data_inicio-{{$cont}}" value="{{$carrinho->data_entrega}}" data-cont="{{$cont}}">
                                        <label for="">Data do início</label>
                                        <i class="icon-calendar"></i>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3  mb-4">
                                    <div class="input-group-custom-sm">
                               
                                    <select name="periodo" class="form-select  periodo" required id="periodo-{{$cont}}" data-cont="{{$cont}}">
                                        @foreach ($carrinho->produto->valores_periodos as $valor_periodo)
                                            <option value="{{ $valor_periodo->periodo->id }}" @if(periodo_dias($carrinho->data_entrega, $carrinho->data_devolucao) == $valor_periodo->periodo->dias) selected @endif>{{ $valor_periodo->periodo->dias }} dias</option>
                                        @endforeach
                                    </select>
                                     <label for="">Período</label>
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 px-md-0 ">
                                    <div class="input-group-custom-sm">
                                        <!-- <input type="text" class="flatPicker data_termino" name="data_devolucao[]" id="data_termino-{{$cont}}" value="{{$carrinho->data_devolucao}}" data-cont="{{$cont}}" readonly> -->
                                        <input type="date" name="data_devolucao[]" class="data_termino" name="data_devolucao[]" id="data_termino-{{$cont}}" value="{{$carrinho->data_devolucao}}">
                                        <label for="">Data do devolução</label>
                                        <i class="icon-calendar"></i>
                                    </div>
                                </div>
                                <div class="col-md-2 col-6 mb-3">
                                    <div class="input-group-custom-sm" id="cardQtd-{{$cont}}">
                                        <a href="#" onclick="menos({{$cont}})"><i class="icon-minus-circle"></i></a>
                                        <input type="number" readonly class="numberMask text-center" id="qtd-{{$cont}}" value="{{$carrinho->qtd}}" name="qtd[]">
                                        <a href="#" onclick="mais({{$cont}})"><i class="icon-plus-circle"></i></a>
                                    </div>
                                    <label id="txtQtd-{{$cont}}" class="text-center"></label>
                                </div>
                                <input type="hidden" name="valor_unitario[]" id="valorunitario-{{$cont}}" value="{{$carrinho->valor_unitario}}">
                                <input type="hidden" name="valor_total[]" id="valortotalproduto-{{$cont}}" value="{{$carrinho->valor_total}}">
                            <div class="col-sm-2 col-6 mb-3 text-center" id="textValorProduto-{{$cont}}">
                            <span class="valor">
                                {{getMoney($carrinho->valor_total)}}
                            </span>
                        </div>

                    </div>
                   
                </div>
            </div>
            @else
            <div class="card mb-3 item-cart"  id="carrinho{{$cont}}">
                <div class="card-body ">
                    <a href="{{route('site.carrinhos.delete', $carrinho->id)}}" class="btnExcluir delete" data-cont="{{$cont}}"><i class="icon-trash-01" ></i></a>
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <img src="{{ $carrinho->produto->fotoprincipal?->imagem->fullpatch() }}" class="thumb-product" alt="">
                        </div>
                        <div class="col">
                            <input type="hidden" name="produtos[]" value="{{$carrinho->produto->id}}" id="produto-{{$cont}}">
                            <h4>{{$carrinho->produto->nome}} (Venda)</h4>
                        </div>

                    </div>
                    <div class="row mt-4">
                        <div class="col-6">
                            <input type="hidden" class="" name="data_entrega[]" id="data_inicio-{{$cont}}" value="">
                            <input type="hidden" class="" name="data_devolucao[]" id="data_termino-{{$cont}}" value="">
                        </div>
                        <div class="col-sm-3 col-6 mb-3">
                            <div class="input-group-custom-sm" id="cardQtd-{{$cont}}">
                                <a href="#" onclick="menos({{$cont}})"><i class="icon-minus-circle"></i></a>
                                <input type="number" readonly class="numberMask text-center" id="qtd-{{$cont}}" value="{{$carrinho->qtd}}" name="qtd[]">
                                <a href="#" onclick="mais({{$cont}})"><i class="icon-plus-circle"></i></a>
                            </div>
                            <label id="txtQtd-{{$cont}}" class="text-center"></label>
                        </div>
                        <input type="hidden" name="valor_unitario[]" id="valorunitario-{{$cont}}" value="{{$carrinho->valor_unitario}}">
                        <input type="hidden" name="valor_total[]" id="valortotalproduto-{{$cont}}" value="{{$carrinho->valor_total}}">
                        <div class="col-sm-3 col-6 mb-3 text-center" id="textValorProduto-{{$cont}}">
                            <span class="valor">
                                {{getMoney($carrinho->valor_total)}}
                            </span>
                        </div>
                        <div class="col-12">
                            <small id="promocao-{{$cont}}"></small>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            <input type="hidden" name="item_disponivel[]" id="item_disponivel-{{$cont}}" value="sim">
            @php
                $cont++;
            @endphp
        @endforeach
        <div class="card mb-3" id="card_Cupom">
            <div class="card-header">
                <h5>Cupom</h5>
            </div>
            <div class="card-body">
                <fieldset id="formCupom">
                @csrf
                <input type="hidden" name="valor_frete" value="0">
                <input type="hidden" name="valor_desconto" value="0">
                <input type="hidden" name="pedido">
                <input type="hidden" name="id_cupom">
                <input type="hidden" name="tipo_frete_fixo">
                <input type="hidden" name="valor_total_produto" id="" value="{{$carrinhos->sum('valor_total')}}">
                    <div class="row">
                        <div class="col-sm-4 col-6">
                            <input type="text" class="form-control text-uppercase" name="cupom">
                        </div>
                        <div class="col-sm-4 col-6">
                            <button class="btn btn-primary w-100" id="cupomCalcular">Inserir</button>
                        </div>
                        <div class="col-12" id="cupomview"></div>
                        </div>
                </fieldset>
            </div>
        </div>
        <div class="card mb-3" id="card_frete">
            <div class="card-header">
                <h5>Frete</h5>
            </div>
            <div class="card-body">
               
                <div class="row">
                    <div class="col-sm-4 col-6">
                        <input type="text" class="form-control cepMask" name="cep" id="cep">
                    </div>
                    <div class="col-sm-4 col-6">
                        <button class="btn btn-primary w-100" id="cepCalcular">Calcular</button>
                    </div>
                    <div class="col-12" id="cepview"></div>
                </div>

                @if (localizacao()->franquia->frete_economico == 'sim')
                <div class="row mb-3 mt-3 align-items-center" id="card_economico">
                    <input type="hidden" name="valor_economico" id="">
                    <div class="col d-flex align-items-center gap-2">
                        <div class="custom-checked">
                            <input type="radio" name="tipo_frete" id="" value="economico">
                            <span></span>
                        </div>
                       Frete Econômico
                        <button type="button" class="botao_economico"><i class="icon-info-circle"></i></button>

                    </div>
                    <div class="col-auto text-end">
                        <span class="valor" id="economico">--</span>
                    </div>
                </div>
                @endif
                @if (localizacao()->franquia->frete_expresso == 'sim')
                <div class="row mb-3 align-items-center" id="card_expresso">
                    <input type="hidden" name="valor_expresso" id="">
                    <div class="col d-flex align-items-center gap-2">
                        <div class="custom-checked">
                            <input type="radio" name="tipo_frete" id="" value="expresso">
                            <span></span>
                        </div>
                      Frete Expresso
                        <button type="button" class="botao_expresso"><i class="icon-info-circle"></i></button>
                    </div>
                    <div class="col-auto text-end">
                        <span class="valor" id="expresso">--</span>
                    </div>
                </div>
                @endif
                @if (localizacao()->franquia->retirada_balcao == 'sim')
                <div class="row mb-3 align-items-center">
                    <div class="col d-flex align-items-center gap-2">
                        <div class="custom-checked">
                            <input type="radio" name="tipo_frete" id="" value="retirar_loja">
                            <span></span>
                        </div>
                        Retirada e devolução na unidade
                    </div>
                    <div class="col-auto text-end">
                            Grátis
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4"  id="card_resumo">
        <div class="card mb-3">
            <div class="card-header">
                <h5>Resumo da compra</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col" id="qtdTotal">
                        Produto ({{$carrinhos->sum('qtd')}})
                    </div>
                    <div class="col-auto text-end">
                        <span class="valor" id="textvalorTotal">{{getMoney($carrinhos->sum('valor_total'))}}</span>
                        <div id="valor_produto_desconto"> </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                       Frete
                    </div>
                    <div class="col-auto text-end">
                        <span class="valor" id="valor_frete">--</span>
                        <div id="valor_frete_desconto"> </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                       <strong class="m-0">Total</strong>
                    </div>
                    <div class="col-auto text-end">
                    <strong> <span class="valor" id="textTotal">{{getMoney($carrinhos->sum('valor_total'))}}</span></strong>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col">
                        <button type="submit" class="btn btn-primary btn-lg w-100" disabled id="confirmarCarrinho">Continuar o aluguel</button>
                        <div class="text-center mt-2" id="errorContainer" style="color: red;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </form>
</div>
<div class="card mb-3 item-cart" style="display:none" id="card_sem_produto">
    <div class="card-body ">
        <h3 style="color: #02719e">Não possui produtos no carrinho</h3>
    </div>
</div>
@else
<div class="card mb-3 item-cart">
    <div class="card-body ">
        <h3 style="color: #02719e">Não possui produtos no carrinho</h3>
    </div>
</div>
@endif
</div>
@endsection
@section('scripts')
<script>

qtdmax();
function qtdmax(){
    var car = parseInt($('input[name="cont_total"]').val(), 10);
    var qtdTotal = 0;
    for (var cont = 1; cont <= car; cont++) {
        var produto = $('#produto-' + cont).val();
        if(produto){
            var data_termino = $('#data_termino-' + cont).val();
            var data_inicio = $('#data_inicio-' + cont).val();

            filtrarDetalhes(data_termino, data_inicio, produto, cont);

            updateValor(cont);

            var qtd = $('#qtd-' + cont);

            qtdTotal += parseInt(qtd.val());
        }
    }

    // console.log(qtdTotal);

    if (isNaN(qtdTotal) || qtdTotal == 0) {
        qtdTotal = 0;
        var card_frete = document.getElementById('card_frete');
        var card_resumo = document.getElementById('card_resumo');
        var card_sem_produto = document.getElementById('card_sem_produto');
        card_frete.remove();
        card_resumo.remove();
        card_sem_produto.style.display = "block";
    }

    var qtdTotalTxt = document.querySelector('#qtdTotal');
    qtdTotalTxt.innerHTML = `Produto(${(qtdTotal)})`;
    var CarrinhoContTxt = document.querySelector('#cont_carrinho');
    CarrinhoContTxt.innerHTML = `${(qtdTotal)} Item`;
    // var balaoTxt = document.querySelector('#balao');
    // balaoTxt.innerHTML = `${(qtdTotal)}`;
}
function updateValor(cont) {
    var valor_unitario = $('#valorunitario-' + cont).val();
    var qtd = $('#qtd-' + cont).val();
    var valorTotal = valor_unitario * qtd;
    var valorTot = document.querySelector('#textValorProduto-' + cont);
    valorTot.innerHTML = `<span class="valor">${getMoney(valorTotal)}</span>`;
    $('#valortotalproduto-' + cont).val(valorTotal);
    valortodos();
}

$("body").on('change', '.periodo,.data_inicio', function (e) { 
    e.preventDefault();
    var cont = $(this).data('cont');
    var id = $(this).val();
    var periodo = $('#periodo-' + cont).val();
    var produto = $('#produto-' + cont).val();

    console.log(periodo, produto);

    var url = '{{ route("site.carrinhos.valorPeriodo", ["id" => ":id", "id_produto" => ":id_produto"]) }}';
    url = url.replace(':id', periodo).replace(':id_produto', produto);
    console.log(url);


    $.get(url, function (data) {
        $('#valorunitario-' + cont).val(data.periodo_valor.valor_periodo);
        var dias = parseInt(data.periodo.dias, 10);
        updateValor(cont);
        mudarData(cont, dias);
    });
});

function mais(cont) {
    var qtd = document.getElementById('qtd-' + cont);
    qtd.stepUp();
    updateValor(cont);
    qtdmax();


    var inputcupom = $('input[name="cupom"]').val();
    if(inputcupom){
        cupom();
    }
}

function menos(cont) {
    var qtd = document.getElementById('qtd-' + cont);
    qtd.stepDown();
    updateValor(cont);
    qtdmax();

    var inputcupom = $('input[name="cupom"]').val();
    if(inputcupom){
        cupom();
    }
}

$("body").on('change', '.data_inicio,.periodo', function (e) { 
    e.preventDefault();
    var cont = $(this).data('cont');
    var periodo = $('#periodo-' + cont).val();
    var produto = $('#produto-' + cont).val();

    console.log(periodo, produto);

    var url = '{{ route("site.carrinhos.valorPeriodo", ["id" => ":id", "id_produto" => ":id_produto"]) }}';
    url = url.replace(':id', periodo).replace(':id_produto', produto);
    console.log(url);


    $.get(url, function (data) {
        var dias = parseInt(data.periodo.dias, 10);
        updateValor(cont);
        mudarData(cont, dias);
    });
    qtdmax();
    // mudarData(cont);

//     var inputcupom = $('input[name="cupom"]').val();
//     if(inputcupom){
//         cupom();
//     }
// });
});

function mudarData(cont, dias){

    var data_inicio = $('#data_inicio-' + cont).val();

    console.log(dias, data_inicio);
    if (data_inicio) {
        var data_inicio_obj = new Date(data_inicio);
        data_inicio_obj.setDate(data_inicio_obj.getDate() + dias);
        var nova_data_termino = data_inicio_obj.toISOString().split('T')[0];
        $('#data_termino-' + cont).val(nova_data_termino);
        console.log(dias, nova_data_termino);
        
    }
}


$("body").on('change', 'input[name="tipo_frete"]', function (e) { 
    
    var tipo_frete = $(this).val();

    tipo_freteCalc(tipo_frete);
    $('input[name="tipo_frete_fixo"]').val(tipo_frete);
    valortodos();

    var inputcupom = $('input[name="cupom"]').val();
    if(inputcupom){
        cupom();
    }

});

function tipo_freteCalc(tipo_frete){

    var valor_frete = 0;

    if(tipo_frete == 'economico'){
        valor_frete = parseFloat($('input[name="valor_economico"]').val()) || 0;
    }
    else if (tipo_frete == 'expresso'){
        valor_frete = parseFloat($('input[name="valor_expresso"]').val()) || 0;
    }
    $('input[name="valor_frete"]').val(valor_frete);

    var text_frete = document.querySelector('#valor_frete');
    text_frete.innerHTML = `${getMoney(valor_frete)}`;
}

function valortodos() {
    var valorTot = 0;
    var car = parseInt($('input[name="cont_total"]').val(), 10);
    var valor_frete = parseFloat($('input[name="valor_frete"]').val()) || 0;
    for (var cont = 1; cont <= car; cont++) {
        var produto = $('#produto-' + cont).val();
        if (produto) {
            var valorTotalProduto = parseFloat($('#valortotalproduto-' + cont).val()) || 0;
            if (!isNaN(valorTotalProduto)) {
                valorTot += valorTotalProduto;
            }
        }
    }
    var valorTotal = valorTot + valor_frete;
    console.log('Valor dos produtos:', valorTot, 'Valor do frete:', valor_frete);
    $('input[name="valor_total_produto"]').val(valorTot.toFixed(2));
    var valorTotText = document.querySelector('#textvalorTotal');
    if (valorTotText) {
        valorTotText.innerHTML = `${getMoney(valorTot)}`;
    }

    var valorTotalText = document.querySelector('#textTotal');
    if (valorTotalText) {
        valorTotalText.innerHTML = `${getMoney(valorTotal)}`;

        var CarrinhoValorTxt = document.querySelector('#valor_carrinho');
        CarrinhoValorTxt.innerHTML = `R$ ${getMoney(valorTotal)}`;
    }
}


$("body").on('click', '#cepCalcular', function (e) { 
    e.preventDefault();
    var cep = $("#cep").val();
    console.log(cep);
    var cepview = document.querySelector('#cepview');
    var card_economico = document.querySelector('#card_economico');
    var card_expresso = document.querySelector('#card_expresso');
    var expressoValido = {!! json_encode(localizacao()->franquia->frete_expresso) !!};
    var economicoValido = {!! json_encode(localizacao()->franquia->frete_economico) !!};


    $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function (dados) {

        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        $.ajax({
            type: "POST",
            url: "{{ route('site.carrinhos.endereco') }}",
            data: dados,
            headers: {
            'X-CSRF-TOKEN': csrfToken
            },
            success: function(response) {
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
                   
                if (expressoValido == 'sim'){
                    card_expresso.style.display = "flex";
                    var expresso = document.querySelector('#expresso');
                    $('input[name="valor_expresso"]').val(response.expresso);
                    expresso.innerHTML = `${getMoney(response.expresso)}`;
                }
                if(economicoValido == 'sim'){
                    card_economico.style.display = "flex";
                    var economico = document.querySelector('#economico');
                    economico.innerHTML = `${getMoney(response.economico)}`;
                    $('input[name="valor_economico"]').val(response.economico);
                }
                
            },
            error: function(xhr, status, error) {
                cepview.innerHTML = ``;
                var newDiv = document.createElement("div");
                newDiv.classList.add("col-12", "mt-2", "row");
                newDiv.innerHTML = `
                <p> Poxa, que pena, o cep informado não é atendido por essa unidade =( <br>
                Por favor, escolha outro CEP ou selecione a opção retirada na loja.</p>
                `;

                cepview.appendChild(newDiv);

                if (expressoValido == 'sim'){
                    card_economico.style.display = "none";
                }
                if(economicoValido == 'sim'){
                    card_expresso.style.display = "none";
                }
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
            qtdmax();

            var car = parseInt($('input[name="cont_total"]').val(), 10);
            car = car - 1;
            $('input[name="cont_total"]').val(car)


            var inputcupom = $('input[name="cupom"]').val();
            if(inputcupom){
                cupom();
            }
        },
        error: function(err) {
            var erro = err.responseJSON
            swal("Atenção!", erro.error, "error");
        }
    });
});
$("body").on('click', '#cupomCalcular', function (e) { 
    e.preventDefault();
    cupom();
});

function cupom() {
    $("span.error").remove();
    $("span.success").remove();

    var valor_frete_desconto = document.querySelector('#valor_frete_desconto');
    valor_frete_desconto.innerHTML = ``;
    var valor_produto_desconto = document.querySelector('#valor_produto_desconto');
    valor_produto_desconto.innerHTML = ``;

    $.ajax({
        type: "POST",
        url: "{{route('site.pagamento.buscarCupom')}}",
        data: $("#formCupom").serialize(),
        success: function(data) {
            // $("#formCupom")[0].reset();
            $("#formCupom").append('<span class="success" style="font-size: 12px; color: green">Cupom aplicado com sucesso!</span>');
            valortodos();
            var tipo_frete = $('input[name="tipo_frete_fixo"]').val();
            if(tipo_frete){
                tipo_freteCalc(tipo_frete);
            }
            if (data.modalidade == 'frete'){
                var frete =  parseFloat($('input[name="valor_frete"]').val());

                if (data.tipo == 'porcentagem'){
                    var porc = (data.valor/100) * frete;

                    var desconto_frete = frete - porc;

                    var valor_desconto = porc;
                }
                else if(data.tipo == 'real'){
                    var desconto_frete = frete - data.valor; 

                    var valor_desconto = data.valor;
                }

                if (isNaN(desconto_frete) || desconto_frete < 0) {
                    desconto_frete = 0.00;
                    valor_desconto = parseFloat($('input[name="valor_frete"]').val());
                }

                

                var freteTxt = document.querySelector('#valor_frete');
                freteTxt.innerHTML = ` <s>${getMoney(frete)}</s><br>`;

                var valor_frete_desconto = document.querySelector('#valor_frete_desconto');
                valor_frete_desconto.innerHTML = `${getMoney(desconto_frete)}`;

                $('input[name="valor_frete"]').val(desconto_frete);

            }
            else if (data.modalidade == 'produtos'){
                
                var valor_total_produto =  parseFloat($('input[name="valor_total_produto"]').val());
                if (data.tipo == 'porcentagem'){
                    var porc = (data.valor/100) * valor_total_produto;

                    var desconto = valor_total_produto - porc;

                    var valor_desconto = porc;
                }
                else if(data.tipo == 'real'){
                    var desconto = valor_total_produto - data.valor; 

                    var valor_desconto = data.valor;
                }

                console.log(desconto);

                if (isNaN(desconto) ||  desconto < 0) {
                    desconto = 0.00;
                    valor_desconto = parseFloat($('input[name="valor_total_produto"]').val());
                }

                var valor_total_produtoTxt = document.querySelector('#textvalorTotal');
                var valor_produto_desconto = document.querySelector('#valor_produto_desconto');
                valor_total_produtoTxt.innerHTML = `<s>${getMoney(valor_total_produto)}</s>`;
                valor_produto_desconto.innerHTML = `${getMoney(desconto)}`;

                $('input[name="valor_total_produto"]').val(desconto);

            }
            
            $('input[name="valor_desconto"]').val(valor_desconto);
            $('input[name="cupom"]').val(data.codigo);
            $('input[name="id_cupom"]').val(data.id);

            var valorTot = parseFloat($('input[name="valor_total_produto"]').val());
            var valor_frete = parseFloat($('input[name="valor_frete"]').val());

            valorTotal = valorTot + valor_frete;

            var valorTotalText = document.querySelector('#textTotal');
            valorTotalText.innerHTML = `${getMoney(valorTotal)}`;
        },
        error: function(xhr, status, error) {
            console.log("erro");
            $("span.success").remove();
            var errorMessage = xhr.responseJSON ? xhr.responseJSON.error : 'Erro ao aplicar o cupom';
            $("#formCupom").append('<span class="error" style="font-size: 12px; color: red">' + errorMessage + '</span>');
            valortodos();
        }
    });
}

// function cupom() {
//     $("span.error").remove();
//     $("span.success").remove();

//     var valor_frete_desconto = document.querySelector('#valor_frete_desconto');
//     valor_frete_desconto.innerHTML = ``;
//     var valor_produto_desconto = document.querySelector('#valor_produto_desconto');
//     valor_produto_desconto.innerHTML = ``;

//     $.ajax({
//         type: "POST",
//         url: "{{route('site.pagamento.buscarCupom')}}",
//         data: $("#formCupom").serialize(),
//         success: function(data) {
//             console.log(data);
//             // $("#formCupom")[0].reset();
//             $("#formCupom").append('<span class="success" style="font-size: 12px; color: green">Cupom aplicado com sucesso!</span>');
//             valortodos();
//             var tipo_frete = $('input[name="tipo_frete_fixo"]').val();
//             if(tipo_frete){
//                 tipo_freteCalc(tipo_frete);
//             }
//             if (data.modalidade == 'frete'){
//                 var frete =  parseFloat($('input[name="valor_frete"]').val());

//                 console.log(frete, data.valor);

//                 if (data.tipo == 'porcentagem'){
//                     var porc = (data.valor/100) * frete;

//                     var desconto_frete = frete - porc;

//                     var valor_desconto = porc;
//                 }
//                 else if(data.tipo == 'real'){
//                     console.log(parseFloat($(data.valor).val()));
//                     var desconto_frete = frete - parseFloat($(data.valor).val()); 

//                     var valor_desconto = data.valor;
//                 }

//                 if (isNaN(desconto_frete) || desconto_frete < 0) {
//                     desconto_frete = 0.00;
//                     valor_desconto = parseFloat($('input[name="valor_frete"]').val());
//                 }

                

//                 var freteTxt = document.querySelector('#valor_frete');
//                 freteTxt.innerHTML = ` <s>${getMoney(frete)}</s><br>`;

//                 var valor_frete_desconto = document.querySelector('#valor_frete_desconto');
//                 valor_frete_desconto.innerHTML = `${getMoney(desconto_frete)}`;

//                 $('input[name="valor_frete"]').val(desconto_frete);

//             }
//             else if (data.modalidade == 'produtos'){
                
//                 var valor_total_produto =  parseFloat($('input[name="valor_total_produto"]').val());
//                 if (data.tipo == 'porcentagem'){
//                     var porc = (data.valor/100) * valor_total_produto;

//                     var desconto = valor_total_produto - porc;

//                     var valor_desconto = porc;
//                 }
//                 else if(data.tipo == 'real'){
//                     var desconto = valor_total_produto - data.valor; 

//                     var valor_desconto = data.valor;
//                 }

//                 console.log(desconto);

//                 if (isNaN(desconto) ||  desconto < 0) {
//                     desconto = 0.00;
//                     valor_desconto = parseFloat($('input[name="valor_total_produto"]').val());
//                 }

//                 var valor_total_produtoTxt = document.querySelector('#textvalorTotal');
//                 var valor_produto_desconto = document.querySelector('#valor_produto_desconto');
//                 valor_total_produtoTxt.innerHTML = `<s>${getMoney(valor_total_produto)}</s>`;
//                 valor_produto_desconto.innerHTML = `${getMoney(desconto)}`;

//                 $('input[name="valor_total_produto"]').val(desconto);

//             }
            
//             $('input[name="valor_desconto"]').val(valor_desconto);
//             $('input[name="cupom"]').val(data.codigo);
//             $('input[name="id_cupom"]').val(data.id);

//             var valorTot = parseFloat($('input[name="valor_total_produto"]').val());
//             var valor_frete = parseFloat($('input[name="valor_frete"]').val());

//             valorTotal = valorTot + valor_frete;

//             var valorTotalText = document.querySelector('#textTotal');
//             valorTotalText.innerHTML = `${getMoney(valorTotal)}`;
//         },
//         error: function(xhr, status, error) {
//             $('input[name="valor_desconto"]').val('00.00');
//             $('input[name="id_cupom"]').val('');
//             console.log("erro");
//             $("span.success").remove();
//             var errorMessage = xhr.responseJSON ? xhr.responseJSON.error : 'Erro ao aplicar o cupom';
//             $("#formCupom").append('<span class="error" style="font-size: 12px; color: red">' + errorMessage + '</span>');
//             valortodos();
//         }
//     });  
// }



function filtrarDetalhes(data_termino, data_inicio, produto, cont) {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    var tipo = $('#tipo-' + cont).val();
    $.ajax({
        type: "POST",
        url: "{{ route('site.produtos.filtrarDetalhes') }}",
        data: { id: produto,
        tipo: tipo,
        data_inicio: data_inicio,
        data_termino: data_termino,
        _token: csrfToken },
        success: function(response) {
            var txtQtd = document.querySelector('#txtQtd-' + cont);
            var cardQtd = document.querySelector('#cardQtd-' + cont);
            var qtd = $('#qtd-' + cont);
            if (response != 0){
                cardQtd.style.display = "flex";
                var disponivel = parseInt(response) - parseInt(qtd.val());
                if (disponivel == 1){
                    txtQtd.innerHTML = `
                    + ${disponivel} disponível
                    `;
                }
                else if(disponivel == 0){
                    txtQtd.innerHTML = ``;
                }
                else if (disponivel < 0){
                    qtd.val(response);                    
                }
                else{
                    txtQtd.innerHTML = `
                    + ${disponivel} disponíveis
                    `;
                }
                
                qtd.attr('max',response);
                qtd.attr('min', 1);
                $('#item_disponivel-' + cont).val('sim');
            }
            else{
                cardQtd.style.display = "none";
                txtQtd.innerHTML = `Produto Indisponível`;
                $('#item_disponivel-' + cont).val('nao');
            }
            produtosDisponiveis();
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
function produtosDisponiveis(){
    var car = parseInt($('input[name="cont_total"]').val(), 10);
    var validador = 0;
    for (var cont = 1; cont <= car; cont++) {
        var produto = $('#item_disponivel-' + cont).val();
        console.log(produto);
        if(produto == 'nao'){
            validador = 1;
        }
    }

    if (validador == 0){
        let botao = document.querySelector('#confirmarCarrinho');
        botao.disabled = false;

    }
}
</script>
@endsection