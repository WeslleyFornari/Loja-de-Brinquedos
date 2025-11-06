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
    @if ($pedido->id_status < 3)
    <form action="#" method="post" name="formCartaoCredito">
    <input type="hidden" name="valor" id="valor_total_cartao" value="{{$pedido->valor_liquido}}">
    @CSRF
    <div class="row justify-content-center mt-5 pt-5" id="forma-pagamento-card">
        <div class="col-12 col-sm-8">
            <div class="card">
                <div class="icon-pagamento">
                    <i class="icon-credit-card-02"></i>
                </div>
                <div class="card-body">
                    <div class="row mt-5 text-center text-sm-left">
                        <div class="col-sm col-12">
                            <h4> <i class="icon-file-02"></i> Pedido #{{$pedido->numero}} </h4>
                        </div>
                        <div class="col-sm col-12 text-sm-end text-center">
                            <div class="valor">
                               {{getMoney($pedido->valor_liquido)}}
                            </div>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-sm col-12">
                            <label for="">Nome impresso no cartão</label>
                            <input type="text" class="form-control required" name="nomeCartao" id="nomeCartao" required>
                        </div>
                        <div class="col-sm col-12">
                            <label for="">Número do cartão</label>
                            <input type="text" class="form-control creditCardMask required" name="numeroCartao" id="numeroCartao" required>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-sm col-6">
                            <label for="">Validade</label>
                            <input type="text" class="form-control expirationDateMask required" name="expDateCartao" id="expDateCartao" required>
                        </div>
                        <div class="col-sm col-6">
                            <label for="">CVV</label>
                            <input type="text" class="form-control required" name="ccvCartao" id="ccvCartao" required max="4">
                        </div>
                        <div class="col">
                            <label for="">Parcela</label>
                            <select name="installments" id="installments" class="form-select required" required>
                                <option value="1" checked>1 vez (à vista)</option>
                                @if ($pedido->valor_total_produtos >= 199.00)
                                    <option value="2">2 parcelas</option>
                                    <option value="3">3 parcelas</option>
                                @endif
                            </select>
                            @if ($pedido->valor_total_produtos < 199.00)
                                <small style="font-size:0.6em"> Valores menores que R$ 199,00 não podem ser parcelados</small>
                            @endif
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-12 mb-2">
                            <strong>Endereço fatura do cartão</strong>
                        </div>
                        <div class="col-auto">
                                <i class="icon-marker-pin-01 fa-2x"></i>
                        </div>
                        @if ($endereco_selecionado)
                        <div class="col" id="card_endereco">
                            <label>
                            {{$endereco_selecionado?->endereco}}, {{$endereco_selecionado?->numero}} - {{$endereco_selecionado?->bairro}}. <br> 
                            {{$endereco_selecionado?->cidade}}/{{$endereco_selecionado?->estado}} - CEP: {{$endereco_selecionado?->cep}} <br>
                            Recebedor: {{$pedido->nome_receber}} - {{$pedido->telefone_receber}}
                            </label>
                        </div>
                        <input type="hidden" id="endereco_selecionado" name="endereco_selecionado" value="{{$endereco_selecionado?->endereco}}">
                        <input type="hidden" id="cep_selecionado" name="cep_selecionado" value="{{$endereco_selecionado?->cep}}">
                        <input type="hidden" id="bairro_selecionado" name="bairro_selecionado" value="{{$endereco_selecionado?->bairro}}">
                        <input type="hidden" id="numero_selecionado" name="numero_selecionado" value="{{$endereco_selecionado?->numero}}">
                        <input type="hidden" id="cidade_selecionado" name="cidade_selecionado" value="{{$endereco_selecionado?->cidade}}">
                        <input type="hidden" id="estado_selecionado" name="estado_selecionado" value="{{$endereco_selecionado?->estado}}">
                        <input type="hidden" id="pais_selecionado" name="pais_selecionado" value="{{$endereco_selecionado?->pais}}">
                        <div class="col-auto text-end">
                            <button class="link-primary text-decoration-underline small border-0 abrirEndereco" style="background: transparent;">Escolher outro endereço</button>
                        </div>
                        <input type="hidden" name="endereco_fatura" value="tem">
                        @else
                        <div class="col-10">
                            <div class="row ">
                                <div class="col-12 col-sm-4">
                                    <label for="">CEP</label>
                                    <input type="text" class="form-control cepMask cep-input required" name="cep" required id="cep">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="">Endereço</label>
                                    <input type="text" class="form-control required" name="endereco" required id="endereco"> 
                                </div>
                                <div class="col-12 col-sm-2">
                                    <label for="">Número</label>
                                    <input type="text" class="form-control required" name="numero" required id="numero">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12 col-sm-4">
                                    <label for="">Bairro</label> 
                                    <input type="text" class="form-control required" name="bairro" required id="bairro">
                                </div>
                                <div class="col-12 col-sm-4">
                                    <label for="">Cidade</label>
                                    <input type="text" class="form-control required" name="cidade" required id="cidade">
                                </div>
                                <div class="col-12 col-sm-2">
                                    <label for="">Estado</label>
                                    <!-- <input type="text" class="form-control" name="estado" required id="estado"> -->
                                    <select name="estado" class="form-select required" required id="estado"> 
                                        @foreach (estados() as $sigla => $estado)
                                            <option value="{{ $sigla }}">{{ $sigla }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-sm-2">
                                    <label for="">País (Sigla)</label>
                                    <!-- <input type="text" class="form-control" name="pais" required id="pais"> -->
                                    <select name="pais" class="form-select required" required id="pais">
                                        <option value="">Selecione um País</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="endereco_fatura" value="nao_tem">
                        @endif
                    </div>
                    <div id="error-message-box" class="alert alert-danger d-none mb-0 pb-0 mt-2" role="alert">
                        <ul id="error-list" class="p-0"></ul>
                    </div>
                    <div class="row mt-5 justify-content-center">
                        <div class="col-sm-6 col-12 text-center">
                            <button class="btn btn-success btn-lg w-100 p-3" id="bnt-pagamento">Pagar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </form>
    @else
    <div class="row justify-content-center mt-5 pt-5" id="forma-pagamento-card">
        <div class="col-12 col-sm-8">
            <div class="card">
                <div class="card-body">
                    <div class="row mt-5">
                        <div class="col">
                            <h4> <i class="icon-file-02"></i> O Pagamento do seu Pedido já foi realizado </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row justify-content-center mt-5 pt-5" id="pagamento-feito" style="display:none">
        <div class="col-12 col-sm-8">
            <div class="card">
                <div class="card-body">
                    <div class="row mt-5">
                        <div class="col">
                            <h4> <i class="icon-file-02"></i> O Pagamento do seu Pedido já foi realizado </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true" id="modalEndereco">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Novo Endereço</h5>
                <button type="button" class="btn btn-sm close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="conteudo-login">
                <form action="{{route('site.pagamento.storeEnderecoCartao', ['id' => $pedido->id, 'idEndereco' => 0])}}" id="formEndereco" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
                    @csrf
                    <div class="row ">
                        <div class="col-12 col-sm-4">
                            <label for="">CEP</label>
                            <input type="text" class="form-control cepMask cep-input" name="cep" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="">Endereço</label>
                            <input type="text" class="form-control" name="endereco" required> 
                        </div>
                        <div class="col-12 col-sm-2">
                            <label for="">Número</label>
                            <input type="text" class="form-control" name="numero" required>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12 col-sm-4">
                            <label for="">Complemento</label>
                            <input type="text" class="form-control" name="complemento">
                        </div>
                        <div class="col-12 col-sm-4">
                            <label for="">Bairro</label>
                            <input type="text" class="form-control" name="bairro" required>
                        </div>
                        <div class="col-12 col-sm-4">
                            <label for="">Cidade</label>
                            <input type="text" class="form-control" name="cidade" required>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12 col-sm-4">
                            <label for="">Estado</label>
                            <!-- <input type="text" class="form-control" name="estado" required> -->
                            <select name="estado" class="form-select" required>
                                @foreach (estados() as $sigla => $estado)
                                    <option value="{{ $sigla }}">{{ $sigla }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-4">
                            <label for="">País</label>
                            <!-- <input type="text" class="form-control" name="pais" required> -->
                            <select name="pais" class="form-select" required id="pais_outro">
                                <option value="">Selecione um País</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-4">
                            <label for="">Apelido</label>
                            <input type="text" class="form-control" name="apelido" required>
                        </div>
                    </div>
                    <div class="row justify-content-end col-12 mt-4">
                        <div class="col-6">
                            <button class="btn btn-primary w-100" style="font-size: 15px; padding: 10px">Salvar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true" id="modalAbrirEndereco">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Alterar Endereço</h5>
                <button type="button" class="btn btn-sm close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="conteudo-login">
                <div class="card" id="endereco-todos">
                        @include('site.pagamento.endereco.todos')
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script>

    pais();
    function pais(){
        fetch('https://restcountries.com/v3.1/all?lang=pt')
            .then(response => response.json())
            .then(countries => {
                const select = document.querySelector('#pais_outro');
                
                countries.forEach(country => {
                    const option = document.createElement('option');
                    option.value = country.cca2; 
                    option.textContent = `${country.cca2}`;
                    select.appendChild(option);
                });
            })
            .catch(error => console.error('Erro ao buscar países:', error));
        fetch('https://restcountries.com/v3.1/all?lang=pt')
            .then(response => response.json())
            .then(countries => {
                const select = document.querySelector('#pais');
                
                countries.forEach(country => {
                    const option = document.createElement('option');
                    option.value = country.cca2; 
                    option.textContent = `${country.cca2}`;
                    select.appendChild(option);
                });
            })
            .catch(error => console.error('Erro ao buscar países:', error));
    }
        
    $("body").on('click', '#bnt-pagamento', function(e) {
        e.preventDefault();

        var idformapagamento = 2;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var formData = getRequestPayload(idformapagamento);

        if (!validatePaymentInfos()) {
            return;
        }

        $.ajax({
            type: "POST",
            url: "{{ route('site.pagamentos.pagamento') }}",
            data: JSON.stringify(formData),
            contentType: 'application/json',
            success: function(response) {
                swal({
                    title: "Parabéns",
                    text: "Pagamento efetuado com sucesso!",
                    icon: "success",
                }).then(function() {
                    var id = '{{$pedido->id}}';
                    var url = '{{ route("site.pagamento.finalizar", ["id" => ":id"]) }}';
                    url = url.replace(':id', id);
                    $.get(url, function (data) {
                        $('#forma-pagamento-card').css('display', 'none');
                        $('#pagamento-feito').css('display', 'block');
                        window.location.href = '{{ route("site.conta.resumo") }}';   
                    });  
                });
            },
            error: function(xhr, status, error) {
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
                    console.log(xhr.responseJSON.errors);
                    let errorMessage = xhr.responseJSON && xhr.responseJSON.errors 
                    ? Object.values(xhr.responseJSON.errors).flat().join('<li></li>')
                    : "Ocorreu um erro em sua transação, tente novamente mais tarde!";

                    if (xhr.responseJSON.errors == 'waiting') {
                        $('#error-message-box').addClass('d-none'); 
                        swal({
                            title: 'Processando Pagamento',
                            text: 'Estamos processando seu pedido, acompanhe o status do mesmo pela guia de meus pedidos.',
                            icon: 'warning',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result) {
                                window.location.href = "{{ route('site.conta.resumo') }}";
                            }
                        });
                    }

                    else{
                        falt_endereco = 0;

                        var endereco_fatura = $('input[name="endereco_fatura"]').val();

                        if (endereco_fatura == 'tem') {
                            var cep = $('#cep_selecionado').val();

                            if(!cep){
                                falt_endereco = 1;
                            }
                        }else if (endereco_fatura == 'nao_tem'){
                            var cep = $('#cep').val();
                            console.log(cep);
                            if(!cep){
                                falt_endereco = 1;
                            }
                        }
                        if( falt_endereco == 1){
                            $('#error-list').append('<li> Preencher Endereço Fatura </li>');
                        }else{
                            console.log(errorMessage)
                    
                            $('#error-list').append('<li>' + errorMessage + '</li>');
                        }
                    }

                    
                }
                $('html, body').animate({
                    scrollTop: $('#forma-pagamento-card').offset().top
                }, 500);
            }
        });
    });

    function getRequestPayload(tipoOperacao) {

        var cliente = @json($pedido->cliente);
        var pedido = @json($pedido);
        var dados = @json($pedido->cliente->dados);
        var enderecoPedido = @json($pedido->endereco_entrega);


        formData = {};

        if (pedido.id_forma_pagamento == 2) {
            var endereco_fatura = $('input[name="endereco_fatura"]').val();
            let expDate = $("#expDateCartao").val()
            let installments = $("#installments").val()
            let [expMonth, expYear] = expDate.split('/');
            if (endereco_fatura == 'tem') {
                formData = {
                    idPedido: pedido.id,
                    tipoPagamento: 'cartao',
                    customer_id: dados.id_gateway,
                    items: [{
                        amount: $("#valor_total_cartao").val(),
                        description: "Pedido Facilitrip",
                        quantity: 1,
                        code: "001"
                    }],
                    payments: [{
                        credit_card: {
                            card: {
                                billing_address: {
                                    line_1: $("#endereco_selecionado").val(),
                                    zip_code: $("#cep_selecionado").val(),
                                    city: $("#cidade_selecionado").val(),
                                    state: $("#estado_selecionado").val(),
                                    country: $("#pais_selecionado").val(),
                                },
                                number: $("#numeroCartao").val(),
                                holder_name: $("#nomeCartao").val(),
                                exp_month: expMonth,
                                exp_year: expYear,
                                cvv: $("#ccvCartao").val()
                            },
                            operation_type: "auth_and_capture",
                            installments: installments,
                            statement_descriptor: "AVENGERS"
                        },
                        payment_method: "credit_card"
                    }]
                }
            }else if (endereco_fatura == 'nao_tem'){
                console.log(dados);
                formData = {
                    idPedido: pedido.id,
                    tipoPagamento: 'cartao',
                    customer_id: dados.id_gateway,
                    items: [{
                        amount: $("#valor_total_cartao").val(),
                        description: "Pedido Facilitrip",
                        quantity: 1,
                        code: "001"
                    }],
                    payments: [{
                        credit_card: {
                            card: {
                                billing_address: {
                                    line_1: $("#endereco").val(),
                                    zip_code: $("#cep").val(),
                                    city: $("#cidade").val(),
                                    state: $("#estado").val(),
                                    country: $("#pais").val()
                                },
                                number: $("#numeroCartao").val(),
                                holder_name: $("#nomeCartao").val(),
                                exp_month: expMonth,
                                exp_year: expYear,
                                cvv: $("#ccvCartao").val()
                            },
                            operation_type: "auth_and_capture",
                            installments: installments ?? 1,
                            statement_descriptor: "AVENGERS"
                        },
                        payment_method: "credit_card"
                    }]
                };
            }
        
        }else {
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

    function buscaCep(cep) {
        $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function (dados) {
        if (dados.erro) {
            var el = $(document).find('.cep-input');
            el.after('<span class="error" style="color: red;">CEP não encontrado!</span>');
        } else {
            $("input[name='endereco']").val(dados.logradouro);
            $("input[name='bairro']").val(dados.bairro);
            $("input[name='cidade']").val(dados.localidade);
            $("select[name='estado']").val(dados.uf);
            $("select[name='pais']").val('BR');
        }
        }).fail(function () {
            alert("Erro ao buscar CEP. Tente novamente.");
        });
    }
    $("body").on('change', '.cep-input', function() {
        buscaCep($(this).val())
    });
</script>

<script>

    $("body").on('click', '.abrirEndereco', function(e) {
        e.preventDefault();
        $('#modalAbrirEndereco').modal('show');
    });
    $("body").on('click', '.storeEndereco', function(e) {
        e.preventDefault();
        $('#modalAbrirEndereco').modal('hide');
        $('#modalEndereco').modal('show');
    });

    $("#formEndereco").submit(function(e) {
        e.preventDefault();
        $("span.error").remove();
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response) {
                $('#endereco-todos').html(response.enderecoView);
                $("#modalEndereco").modal('hide');
                $("#modalAbrirEndereco").modal('hide');

                $("#formEndereco")[0].reset();

                $("input[name='cep_selecionado']").val(response.endereco.cep);
                $("input[name='endereco_selecionado']").val(response.endereco.endereco);
                $("input[name='bairro_selecionado']").val(response.endereco.bairro);
                $("input[name='numero_selecionado']").val(response.endereco.numero);
                $("input[name='cidade_selecionado']").val(response.endereco.cidade);
                $("input[name='estado_selecionado']").val(response.endereco.estado);
                $("input[name='pais_selecionado']").val('BR');

                var card_endereco = document.querySelector('#card_endereco');
                card_endereco.innerHTML = `
                    <label>
                        ${response.endereco.endereco}, ${response.endereco.numero} - ${response.endereco.bairro}. <br> 
                        ${response.endereco.cidade}/${response.endereco.estado} - CEP: ${response.endereco.cep} <br>
                        Recebedor: {{$pedido->nome_receber}} - {{$pedido->telefone_receber}}
                    </label>
                `;

            },
            error: function(err) {
                console.log(err);
                if (err.status == 422) {
                    if(err.responseJSON.error === 'cep') {
                        var el = $(document).find('[name="cep"]');
                        el.after($('<span class="error" style="color: red;">' + err.responseJSON.msg + '</span>'));
                    }
                    else{
                        $('#success_message').fadeIn().html(err.responseJSON.message);
                        console.warn(err.responseJSON.errors);
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error" style="color: red;">' + error[0] +
                                '</span>'));
                        });
                    }
                }
            }
        });
    });
    $("body").on('change', '#id_endereco', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var idEndereco = $(this).data('idendereco');
        
        var url = '{{ route("site.pagamento.storeEnderecoCartao", ["id" => ":id", "idEndereco" => ":idEndereco"]) }}';
        url = url.replace(':id', id).replace(':idEndereco', idEndereco);
        console.log(idEndereco);
        $.get(url, function(response) {
            $('#endereco-todos').html(response.enderecoView);
            $("#modalEndereco").modal('hide');
            $("#modalAbrirEndereco").modal('hide');

            $("#formEndereco")[0].reset();

            $("input[name='cep_selecionado']").val(response.endereco.cep);
            $("input[name='endereco_selecionado']").val(response.endereco.endereco);
            $("input[name='bairro_selecionado']").val(response.endereco.bairro);
            $("input[name='numero_selecionado']").val(response.endereco.numero);
            $("input[name='cidade_selecionado']").val(response.endereco.cidade);
            $("input[name='estado_selecionado']").val(response.endereco.estado);
            $("input[name='pais_selecionado']").val('BR');

            var card_endereco = document.querySelector('#card_endereco');
            card_endereco.innerHTML = `
                <label>
                    ${response.endereco.endereco}, ${response.endereco.numero} - ${response.endereco.bairro}. <br> 
                    ${response.endereco.cidade}/${response.endereco.estado} - CEP: ${response.endereco.cep} <br>
                    Recebedor: {{$pedido->nome_receber}} - {{$pedido->telefone_receber}}
                </label>
            `;

        });
    });

    function buscaCep(cep) {
        $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function (dados) {
        if (dados.erro) {
            var el = $(document).find('.cep-input');
            el.after('<span class="error" style="color: red;">CEP não encontrado!</span>');
        } else {
            $("input[name='endereco']").val(dados.logradouro);
            $("input[name='bairro']").val(dados.bairro);
            $("input[name='cidade']").val(dados.localidade);
            $("select[name='estado']").val(dados.uf);
            $("select[name='pais']").val('BR');
        }
        }).fail(function () {
            alert("Erro ao buscar CEP. Tente novamente.");
        });
    }
    $("body").on('change', '.cep-input', function() {
        buscaCep($(this).val())
    });

    function validatePaymentInfos(){
    $(".form-control").removeClass("is-invalid");

        var isValid = true;
        $(".required").each(function() {
            if (!$(this).val().trim()) {
                isValid = false;
                $(this).addClass("is-invalid");
            }
        });

        console.log(isValid);

        return isValid;
    }
</script>
@endsection