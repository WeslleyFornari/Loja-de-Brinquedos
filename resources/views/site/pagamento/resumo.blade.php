@extends('layouts.site')

@section('assets')
@endsection


@section('content')

<div class="container mt-5" id="cart">
    <div class="row">
        <div class="col">
            <h4>Revise e confirme sua compra
            </h4>
        </div>
    </div>
<div class="row mt-3">
    <div class="col-12 col-sm-8">
    <div class="row">
        <div class="col">
            <h6>Detalhes do envio
                @if($pedido->tipo_frete == 'economico')
                    (Frete Econômico)
                @elseif($pedido->tipo_frete == 'expresso')
                    (Frete Expresso)
                @elseif($pedido->tipo_frete == 'retirar_loja')
                    (Retirada na Loja)
                @endif
            </h6>
        </div>
       </div>
       <div class="card mb-3">
            <div class="card-body">
                @if($pedido->tipo_frete != 'retirar_loja')
                    @if($pedido->id_endereco_entrega == $pedido->id_endereco_devolucao)
                    <strong>Entrega/Devolução</strong>
                    <div class="row">
                        <div class="col-auto">
                            <i class="icon-marker-pin-01 fa-2x"></i>
                        </div>
                        <div class="col">
                            <label>{{$pedido->endereco_entrega?->endereco}}, {{$pedido->endereco_entrega?->numero}} - {{$pedido->endereco_entrega?->bairro}}. <br> 
                            {{$pedido->endereco_entrega?->cidade}}/{{$pedido->endereco_entrega?->estado}} - CEP: {{$pedido->endereco_entrega?->cep}}<br>
                            Recebedor: {{$pedido->nome_receber}} - {{$pedido->telefone_receber}}
                            </label>
                        </div>
                        <div class="col text-end">
                            <a href="{{route('site.pagamento.endereco', $pedido->token)}}" class="link-primary text-decoration-underline small">Escolher outro endereço</a>
                        </div>
                    </div>
                    @else
                    <strong>Entrega</strong>
                    <div class="row">
                        <div class="col-auto">
                            <i class="icon-marker-pin-01 fa-2x"></i>
                        </div>
                        <div class="col">
                            <label>{{$pedido->endereco_entrega?->endereco}}, {{$pedido->endereco_entrega?->numero}} - {{$pedido->endereco_entrega?->bairro}}. <br> 
                            {{$pedido->endereco_entrega?->cidade}}/{{$pedido->endereco_entrega?->estado}} - CEP: {{$pedido->endereco_entrega?->cep}}<br>
                            Recebedor: {{$pedido->nome_receber}} - {{$pedido->telefone_receber}}
                            </label>
                        </div>
                        <div class="col text-end">
                            <a href="{{route('site.pagamento.endereco', $pedido->token)}}" class="link-primary text-decoration-underline small">Escolher outro endereço</a>
                        </div>
                    </div>
                    <strong>Devolução</strong>
                    <div class="row">
                        <div class="col-auto">
                            <i class="icon-marker-pin-01 fa-2x"></i>
                        </div>
                        <div class="col">
                            <label>{{$pedido->endereco_devolucao?->endereco}}, {{$pedido->endereco_devolucao?->numero}} - {{$pedido->endereco_devolucao?->bairro}}. <br> 
                            {{$pedido->endereco_devolucao?->cidade}}/{{$pedido->endereco_devolucao?->estado}} - CEP: {{$pedido->endereco_devolucao?->cep}}<br>
                            Recebedor: {{$pedido->nome_receber}} - {{$pedido->telefone_receber}}
                            </label>
                        </div>
                        <div class="col text-end">
                            <a href="{{route('site.pagamento.endereco', $pedido->token)}}" class="link-primary text-decoration-underline small">Escolher outro endereço</a>
                        </div>
                    </div>
                    @endif
                @else
                <div class="row">
                    <div class="col-auto">
                        <i class="icon-marker-pin-01 fa-2x"></i>
                    </div>
                    <div class="col">
                        <label>Unidade: {{$pedido->franquia?->endereco}}, {{$pedido->franquia?->numero}} - {{$pedido->franquia?->bairro}}. <br> 
                        {{$pedido->franquia?->cidade}}/{{$pedido->franquia?->estado}} - CEP: {{$pedido->franquia?->cep}}<br>
                        Recebedor: {{$pedido->nome_receber}} - {{$pedido->telefone_receber}}
                        </label>
                    </div>
                </div>
                @endif
            </div>
       </div>
       <div class="row">
        <div class="col">
            <h6>Detalhes do pagamento</h6>
        </div>
       </div>
       <div class="card mb-3">
            <div class="card-body">
            <div class="row">
                   <div class="col-auto">
                        @if($pedido->id_forma_pagamento == 1)
                            <i class="fa-brands fa-pix"></i>
                        @elseif($pedido->id_forma_pagamento == 2)
                            <i class="icon-credit-card-02 fa-2x"></i>
                        @endif
                   </div>
                   <div class="col">
                        <label id="formapagamento">
                            @if($pedido->id_forma_pagamento == 1)
                                PIX<br>
                            @elseif($pedido->id_forma_pagamento == 2)
                                Cartão de Crédito<br>
                                Você pagará R$ {{getMoney($pedido->valor_liquido)}} em até 
                                @if ($pedido->valor_liquido >= 199.00)
                                3 vezes
                                @else
                                1 vez
                                @endif
                                <br>
                            @endif
                            <b>Nós não reservamos o item até que o pagamento seja aprovado. Não perca tempo!</b>
                    </label>
                   </div>
                   <div class="col-auto text-end">
                        <a href="{{route('site.pagamento.forma_pagamento', $pedido->token)}}" class="link-primary text-decoration-underline small">alterar</a>
                   </div>
                </div>
            </div>
       </div>
       <div class="row">
        <div class="col">
            <h6>Cupom</h6>
        </div>
       </div>
       <div class="card mb-3" id="card_Cupom">
            <div class="card-body">
                <fieldset id="formCupom">
                @csrf
                <input type="hidden" name="pedido" value="{{$pedido->id}}">
                <input type="hidden" name="valor_frete" value="{{$pedido->valor_frete}}">
                <input type="hidden" name="valor_desconto" value="{{$pedido->valor_desconto}}">
                <input type="hidden" name="id_cupom" value="{{$pedido->id_cupom}}">
                <input type="hidden" name="tipo_frete_fixo" value="{{$pedido->tipo_frete}}">
                <input type="hidden" name="valor_total_produto" id="" value="{{$pedido->pagamento == 'parcial' ? $pedido->valor_liquido : $pedido->valor_total_produtos}}">
                <input type="hidden" class="form-control" name="cupom" value="{{$pedido->cupom?->codigo}}">
                        
                    <div class="row">
                        <div class="col-sm-8 col-12 mb-3">
                            <input type="text" class="form-control text-uppercase" name="cupom" value="{{$pedido->cupom?->codigo}}">
                        </div>
                        <div class="col-sm-4 col-12 mb-3">
                            <button class="btn btn-primary w-100" id="cupomCalcular">Inserir</button>
                        </div>
                        <div class="" id="cupomview"></div>
                    </div>
                </fieldset>
            </div>
        </div>
       <input type="hidden" name="valor" id="valor_total_cartao" value="{{$pedido->valor_liquido}}">
       <div class="card mb-3">
          
            <div class="card-body">
                
            <div class="row">
                   <div class="col-auto">
                        <i class="icon-file-02 fa-2x"></i>
                   </div>
                   <div class="col">
                        <div class="text-info">{{$pedido->cliente->name}}</div>
                        CPF {{$pedido->cliente->dados?->cpf}}
                    
                   </div>
                   
                </div>
               
              
               
                
            </div>
       </div>

       <div class="card mb-3 p-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="validationFormCheck" required>
                <label class="form-check-label" for="validationFormCheck">
                    Li e aceito o
                    <a type="button" class="text-decoration-underline" data-bs-toggle="modal" data-bs-target="#privacidade">
                        Termos de Uso e Privacidade
                    </a>
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="validationFormCheck2" required>
                <label class="form-check-label" for="validationFormCheck2">
                    Li e aceito os
                    <a type="button" class="text-decoration-underline" data-bs-toggle="modal" data-bs-target="#contrato_locacao">
                    Termos de Contratação do Aluguel de Brinquedos
                    </a>
                </label>
            </div>
        </div>
     
    </div>
    <div class="col-12 col-sm-4" id="card_resumo">
        <div class="card mb-3">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-8 col-12">
                        <h5>Resumo da compra</h5>
                    </div>
                    <div class="col-sm-4 col-12 text-sm-end">
                        <h5>Pedido #{{$pedido->numero}} </h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col">Produto({{$pedido->itens->sum('qtd')}})</div>
                    <div class="col-auto text-end">
                        @if($pedido->id_cupom && $pedido->cupom?->modalidade == 'produtos')
                        <span class="valor" id="textvalorTotal"><s>{{getMoney($pedido->valor_total_produtos)}}</s></span>
                        <div id="valor_produto_desconto">{{getMoney($pedido->valor_total_produtos - $pedido->valor_desconto)}}</div>
                        @else
                        <span class="valor" id="textvalorTotal">{{getMoney($pedido->valor_total_produtos)}}</span>
                        <div id="valor_produto_desconto"></div>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                    Frete
                    </div>
                    <div class="col-auto text-end">
                        
                        
                    </div>
                    <div class="col-auto text-end">
                        @if($pedido->id_cupom && $pedido->cupom?->modalidade == 'frete')
                        <span class="valor" id="valor_frete"><s>{{getMoney($pedido->valor_frete)}}</s></span>
                        <div id="valor_frete_desconto">{{getMoney($pedido->valor_frete - $pedido->valor_desconto)}}</div>
                        @else
                        <span class="valor" id="valor_frete">{{getMoney($pedido->valor_frete)}}</span>
                        <div id="valor_frete_desconto"></div>
                        @endif
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                    <strong class="m-0">Total</strong>
                    </div>
                    <div class="col-auto text-end">
                    <strong> <span class="valor" id="textTotal">{{getMoney($pedido->valor_liquido)}}</span></strong>
                    </div>
                    <div class="col-12 text-end">
                        @if($pedido->pagamento == 'parcial')
                                <small>Pagamento parcial</small>
                            @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3 justify-content-between my-3">
            <div class="col-4">
                <a href="{{route('site.pagamento.forma_pagamento', $pedido->token)}}" class="btn btn-secondary btn-lg w-100 h-100 pt-3">Voltar</a>
            </div>
            <div class="col-4 text-end">
                <button type="button" class="btn btn-primary btn-lg w-100" id="bnt-continuar">Continuar</button>
            </div>
        </div>
</div>
@include('site.pagamento._termos')
@endsection
@section('scripts')
<script>
    $("body").on('click', '#bnt-continuar', function(e) {
        e.preventDefault();
        var bothChecked = $('#validationFormCheck').prop('checked') && $('#validationFormCheck2').prop('checked');
        if(!bothChecked){
            highlightRequiredFields();
            return;
        }
        var idformapagamento = '{{$pedido->id_forma_pagamento}}';
        cupom();
        var valorTot = parseFloat($('input[name="valor_total_produto"]').val());
        var valor_frete = parseFloat($('input[name="valor_frete"]').val());

        valorTotal = valorTot + valor_frete;

        if(valorTotal != 0){
            $("span.error").remove();
            $("span.success").remove();
            if(idformapagamento == 1){
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var formData = getRequestPayload(idformapagamento);
                $.ajax({
                    type: "POST",
                    url: "{{ route('site.pagamentos.pagamento') }}",
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function(response) {
                        window.location.href = '{{ route("site.pagamento.pix", $pedido->token) }}';     
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        $('#error-list').empty();
                        $('#error-message-box').removeClass('d-none'); 
                        
                        if (xhr.status === 500) {
                            $('#error-list').append('<li>Oops! Ocorreu um erro no servidor. Tente novamente mais tarde.</li>');
                            $('#error-message-box').removeClass('d-none'); 
                            swal({
                                title: "Oops!",
                                text: "Ocorreu um erro no servidor. Tente novamente mais tarde.",
                                icon: "error",
                            });
                        } else {
                            let errorMessage = xhr.responseJSON && xhr.responseJSON.errors 
                            ? Object.values(xhr.responseJSON.errors).flat().join('<li></li>')
                            : "Ocorreu um erro em sua transação, tente novamente mais tarde!";
                            
                            $('#error-list').append('<li>' + errorMessage + '</li>');
                        }
                        $('html, body').animate({
                            scrollTop: $('#forma-pagamento-card').offset().top
                        }, 500);
                    }
                });
            }
            else if(idformapagamento == 2){
                window.location.href = '{{ route("site.pagamento.cartao", $pedido->token) }}';     
            }
        }
        else{
            var id = '{{$pedido->id}}';
            var url = '{{ route("site.pagamento.finalizar", ["id" => ":id"]) }}';
            url = url.replace(':id', id);
            $.get(url, function (data) {
                $('#forma-pagamento-card').css('display', 'none');
                $('#pagamento-feito').css('display', 'block');
                window.location.href = '{{ route("site.conta.resumo") }}';   
            });  
        }
    });

    function getRequestPayload(tipoOperacao) {

        var cliente = @json($pedido->cliente);
        var pedido = @json($pedido);
        var dados = cliente.dados;
        var enderecoPedido = @json($pedido->endereco_entrega);


        formData = {};
        let valorTotal = parseFloat($("#valor_total_cartao").val().replace(',', '.')) * 100;

        formData = {
            idPedido: pedido.id,
            tipoPagamento: 'pix',
            customer_id: dados.id_gateway,
            items: [{
                amount: valorTotal, 
                description: "Pedido Facilitrip",
                quantity: 1,
                code: "001"
            }],
            payments: [{
                Pix: {
                    expires_in: 3600
                },
                payment_method: "pix"
            }]
        }

        return formData;
    }

        function createGatewayClient() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var urlClienteGateway = '{{ route("site.cliente.create") }}';

            var cliente = @json($pedido->cliente);
            var dados = cliente.dados;

            var documentType = dados.cpf ? 'cpf' : 'cnpj';
            var document = (dados.cpf || dados.cnpj).replace(/[\.\-]/g, '');
            var type = dados.cpf ? 'individual' : 'corporation';
            var cleanPhoneNumber = dados.celular.replace(/[\s-]/g, '');
            var arrayCliente = {
                "name": cliente.name,
                "email": cliente.email,
                "document": document,
                "document_type": documentType,
                "type": type,
                "phones": {
                    "home_phone": {
                    "area_code": cleanPhoneNumber.substring(1, 3),
                        "number": cleanPhoneNumber.substring(3)
                    },
                    "mobile_phone": {
                        "country_code": "55",
                        "area_code": cleanPhoneNumber.substring(1, 3),
                        "number": cleanPhoneNumber.substring(3)
                    }
                }
            };

            $.ajax({
                type: "POST",
                url: urlClienteGateway,
                data: JSON.stringify(arrayCliente),
                contentType: 'application/json',
                success: function(data) {
                    console.log('cusGateway: ' + data);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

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
            $("#formCupom").append('<span class="success" style="font-size: 12px; color: green">Cupom aplicado com sucesso!</span>');
                    $('input[name="valor_total_produto"]').val("{{$pedido->valor_total_produtos}}");
                    $('input[name="valor_frete"]').val("{{$pedido->valor_frete}}");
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

                        if (isNaN(desconto_frete) ||  desconto_frete < 0) {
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
                    // $('input[name="cupom"]').val(data.codigo);
                    $('input[name="id_cupom"]').val(data.id);

                    var valorTot = parseFloat($('input[name="valor_total_produto"]').val());
                    var valor_frete = parseFloat($('input[name="valor_frete"]').val());

                    valorTotal = valorTot + valor_frete;

                    var valorTotalText = document.querySelector('#textTotal');
                    valorTotalText.innerHTML = `${getMoney(valorTotal)}`;

                    var formapagamento = document.querySelector('#formapagamento');
                    var formaPagamentoTexto = '';

                    var forma_pagamento = parseInt('{{$pedido->id_forma_pagamento}}'); 

                    if (forma_pagamento === 1) {
                        formaPagamentoTexto = 'PIX<br> <b>Nós não reservamos o item até que o pagamento seja aprovado. Não perca tempo!</b>';
                    } else if (forma_pagamento === 2) {
                        formaPagamentoTexto = 'Cartão de Crédito<br>';
                        formaPagamentoTexto += `Você pagará R$${getMoney(valorTotal)} em até `;

                        formaPagamentoTexto += valorTotal >= 199.00 ? '3 vezes' : '1 vez';
                        formaPagamentoTexto += '<br> <b>Nós não reservamos o item até que o pagamento seja aprovado. Não perca tempo!</b>';
                    }

                    formapagamento.innerHTML = formaPagamentoTexto;
        },
        error: function(xhr, status, error) {
            $('input[name="valor_desconto"]').val('00.00');
            $('input[name="id_cupom"]').val('');
            console.log("erro");
            var cupom = $('input[name="cupom"]').val();
            if(cupom){
            $("span.success").remove();
            var errorMessage = xhr.responseJSON ? xhr.responseJSON.error : 'Erro ao aplicar o cupom';
            $("#formCupom").append('<span class="error" style="font-size: 12px; color: red">' + errorMessage + '</span>');
            $('input[name="valor_total_produto"]').val("{{$pedido->valor_total_produtos}}");
            $('input[name="valor_frete"]').val("{{$pedido->valor_frete}}");

            var valor_frete_desconto = document.querySelector('#valor_frete_desconto');
            valor_frete_desconto.innerHTML = ``;
            var valor_produto_desconto = document.querySelector('#valor_produto_desconto');
            valor_produto_desconto.innerHTML = ``;

            var valor_total_produtoTxt = document.querySelector('#textvalorTotal');
            valor_total_produtoTxt.innerHTML = `${getMoney({{$pedido->valor_total_produtos}})}`;

            var freteTxt = document.querySelector('#valor_frete');
            freteTxt.innerHTML = ` ${getMoney({{$pedido->valor_frete}})}`;

            var valorTot = parseFloat($('input[name="valor_total_produto"]').val());
            var valor_frete = parseFloat($('input[name="valor_frete"]').val());

            valorTotal = valorTot + valor_frete;

            var valorTotalText = document.querySelector('#textTotal');
            valorTotalText.innerHTML = `${getMoney(valorTotal)}`;

            $('input[name="valor"]').val(valorTotal);
            }
        }
    });  
}

$("body").on('click', '#aceito_privacidade', function(e) {
    e.preventDefault();
    document.getElementById("validationFormCheck").checked = true;
    $('#privacidade').modal('hide');
});
$("body").on('click', '#aceito_contrato', function(e) {
    e.preventDefault();
    document.getElementById("validationFormCheck2").checked = true;
    $('#contrato_locacao').modal('hide');
});

function highlightRequiredFields() {
    $('input[required]').each(function () {
        if (!$(this).val()) {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid'); 
            $(this).next('.invalid-feedback').remove();
        }
    });
}

</script>
@endsection