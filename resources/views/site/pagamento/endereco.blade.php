@extends('layouts.site')

@section('assets')
@endsection


@section('content')
<div class="container mt-5" id="cart">
    <div class="row">
        <div class="col-8">
            <div class="row">
                @if ($pedido->tipo_frete != 'retirar_loja')
                    <div class="col-sm-8 col-12">
                        <h4>Defina seu endereço de entrega</h4>
                    </div>
                
                    <div class="col-sm-4">
                        <button class="btn btn-primary w-100 abrirEndereco">Novo Endereço</button>
                    </div>
                @else
                    <div class="col-sm-8 col-12">
                        <h4>Você irá devolver em:</h4>
                    </div>

                @endif

            </div>
        </div>
    </div>
    <form action="{{route('site.pagamento.storeEnderecoPagamento', $pedido->id)}}" id="formEnderecoPagamento" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row mt-2">
        @if ($pedido->tipo_frete != 'retirar_loja')
        <div class="col-12 col-sm-8">
            <div class="card">
                <div class="card-header">
                    <h5 style="font-size: 18px">Entrega</h5>
                </div>
            </div>
            <div class="card" id="endereco-entrega">
                    @include('site.pagamento.endereco.entrega')
            </div>
            <div class="card mt-3">
                <div class="card-header">
                    <h5 style="font-size: 18px">Devolução</h5>
                    <div class="gap-2 d-flex flex-wrap align-items-center mt-2">
                        <div class="radio-custom">
                            <input type="checkbox" name="mesmo_endereco" id="id_endereco"  @if ($pedido->id_endereco_entrega == $pedido->id_endereco_devolucao)checked @endif data-id="{{$pedido->id}}" data-idendereco="{{$pedido->id_endereco_entrega}}" data-tipo="devolucao">
                            <span></span>
                        </div>
                        <h5>Usar o mesmo endereço de entrega</h5>
                    </div>
                </div>
            </div>
            <div class="card mesmo_endereco" @if ($pedido->id_endereco_entrega == $pedido->id_endereco_devolucao) style="display: none" @endif id="endereco-devolucao">
                    @include('site.pagamento.endereco.devolucao')
            </div>
          
        </div>
        @else
        <div class="col-12 col-sm-8 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5 style="font-size: 18px">
                    {{$pedido->franquia?->nome_franquia}}<br>    
                    Unidade: {{$pedido->franquia?->endereco}}, {{$pedido->franquia?->numero}} - {{$pedido->franquia?->bairro}}. <br> 
                            {{$pedido->franquia?->cidade}}/{{$pedido->franquia?->estado}} - CEP: {{$pedido->franquia?->cep}}
                    </h5>
                </div>
            </div>
         
        </div>
        @endif
        <div class="col-12 col-sm-4" id="card_resumo">
            <fieldset id="formCupom">
            @csrf
            <input type="hidden" name="pedido" value="{{$pedido->id}}">
            <input type="hidden" name="valor_frete" value="{{$pedido->valor_frete}}">
            <input type="hidden" name="valor_desconto" value="{{$pedido->valor_desconto}}">
            <input type="hidden" name="id_cupom" value="{{$pedido->id_cupom}}">
            <input type="hidden" name="tipo_frete_fixo" value="{{$pedido->tipo_frete}}">
            <input type="hidden" name="valor_total_produto" id="" value="{{$pedido->pagamento == 'parcial' ? $pedido->valor_liquido : $pedido->valor_total_produtos}}">
            <input type="hidden" class="form-control" name="cupom" value="{{$pedido->cupom?->codigo}}">
            </fieldset>
            <div class="card mb-3">
                <div class="card-header">
                    <div class="row">
                        <div class="col-sm-8 col-12">
                            <h5>Resumo da compra</h5>
                        </div>
                        <div class="col-sm-4 col-12 text-end-sm">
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
 
            <div class="row my-3 justify-content-between ">
                <div class="col-12">
                <div id="errorContainer" style="color: red"></div>
                </div>
                <div class="col-4">
                    <a href="{{route('site.pagamento.entrega', $pedido->token)}}" class="btn btn-secondary btn-lg w-100 h-100 pt-3">Voltar</a>
                </div>
                <div class="col-4 text-end">
                    <button type="submit" class="btn btn-primary btn-lg w-100">Continuar</button>
                </div>
            </div>
    </form>
</div>

<div class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true" id="modalEndereco">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Novo Endereço</h5>
                <button type="button" class="btn btn-sm close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body" id="conteudo-login">
                <form action="{{route('site.pagamento.storeEndereco', ['id' => $pedido->id, 'idEndereco' => 0, 'tipo' => 'dois'])}}" id="formEndereco" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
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
                            <input type="text" class="form-control" name="pais" required>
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


@endsection

@section('scripts')
<script>
    function atualizarValorTotal() {
        var isParcial = "{{$pedido->pagamento}}" === "parcial";
        var valorParcial = parseFloat("{{$pedido->valor_liquido}}");
        
        if (isParcial) {
            // Se for pagamento parcial, sempre exibe o valor líquido fixo
            var valorTotalText = document.querySelector('#textTotal');
            valorTotalText.innerHTML = `${getMoney(valorParcial)}`;
        } else {
            // Se não for parcial, calcula normalmente
            var valor_total_produto = parseFloat($('input[name="valor_total_produto"]').val());
            var valor_frete = parseFloat($('input[name="valor_frete"]').val());
            var valorTotal = valor_total_produto + valor_frete;
            
            var valorTotalText = document.querySelector('#textTotal');
            valorTotalText.innerHTML = `${getMoney(valorTotal)}`;
        }
    }
    
    $(document).ready(function() {
        atualizarValorTotal();
    });
    $("body").on('change', 'input[name="mesmo_endereco"]', function (e) {
        var mesmo_endereco = document.querySelector('.mesmo_endereco');
        if (this.checked) {
            mesmo_endereco.style.display = 'none';
        }
        else{
            mesmo_endereco.style.display = 'block';
        }
    });

    $("body").on('click', '.abrirEndereco', function(e) {
        e.preventDefault();
        $('#modalEndereco').modal('show');
    });
    $("body").on('click', '#botaoUpdateEndereco', function(e) {
        e.preventDefault();
        $("span.error").remove();
        
        var id = $(this).data('id');
        var idEndereco = $(this).data('idendereco');
        
        var url = '{{ route("site.pagamento.updateEndereco", ["id" => ":id", "idEndereco" => ":idEndereco"]) }}';
        url = url.replace(':id', id).replace(':idEndereco', idEndereco);

        $.ajax({
            type: "POST",
            url: url,
            data: $("#formupdateEndereco").serialize(), // Removida vírgula extra
            success: function(response) {
                $('#endereco-entrega').html(response.enderecoView);
                $('#endereco-devolucao').html(response.outraView);
                $("#modalEndereco").modal('hide');

                $('input[name="valor_frete"]').val(response.valor_frete);
                
                // Atualizar exibição do frete
                var text_frete = document.querySelector('#valor_frete');
                text_frete.innerHTML = `${getMoney(response.valor_frete)}`;
                
                // Substituir o cálculo direto por nossa função
                atualizarValorTotal();

                $("#formEndereco")[0].reset();

                var inputcupom = $('input[name="cupom"]').val();
                if(inputcupom){
                    cupom();
                }
            },
            error: function(err) {
                console.log(err);
                if (err.status == 422) {
                    if (err.responseJSON.error === 'cep') {
                        var el = $(document).find('[name="cep"]');
                        el.after($('<span class="error" style="color: red;">' + err.responseJSON.msg + '</span>'));
                    } else {
                        $('#success_message').fadeIn().html(err.responseJSON.message);
                        console.warn(err.responseJSON.errors);
                        $.each(err.responseJSON.errors, function(i, error) {
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error" style="color: red;">' + error[0] + '</span>'));
                        });
                    }
                }
            }
        });
    });
    $("body").on('click', '#botaoStoreEndereco', function(e) {
        e.preventDefault();
        $("span.error").remove();
        
        var id = '{{$pedido->id}}';
        
        var url = '{{ route("site.pagamento.storeEndereco", ["id" => ":id", "idEndereco" => ":idEndereco", "tipo" => ":tipo"]) }}';
        url = url.replace(':id', id).replace(':idEndereco', 0).replace(':tipo', 'dois');

        $.ajax({
            type: "POST",
            url: url,
            data: $("#formStoreEndereco").serialize(),
            success: function(response) {
                $('#endereco-entrega').html(response.enderecoView);
                $('#endereco-devolucao').html(response.outraView);
                $("#modalEndereco").modal('hide');

                $('input[name="valor_frete"]').val(response.valor_frete);
                var valor_frete = parseFloat(response.valor_frete);
                var valor_total_produto = parseFloat($('input[name="valor_total_produto"]').val());

                valorTotal = valor_total_produto + valor_frete;

                var valorTotalText = document.querySelector('#textTotal');
                valorTotalText.innerHTML = `${getMoney(valorTotal)}`;

                var text_frete = document.querySelector('#valor_frete');
                text_frete.innerHTML = `${getMoney(response.valor_frete)}`;

                atualizarValorTotal();

                $("#formStoreEndereco")[0].reset();

                var inputcupom = $('input[name="cupom"]').val();
                if(inputcupom){
                    cupom();
                }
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


    $("#formEndereco").submit(function(e) {
        e.preventDefault();
        $("span.error").remove();
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response) {
                $('#endereco-entrega').html(response.enderecoView);
                $('#endereco-devolucao').html(response.outraView);
                $("#modalEndereco").modal('hide');

                $('input[name="valor_frete"]').val(response.valor_frete);
                var valor_frete = parseFloat(response.valor_frete);
                var valor_total_produto = parseFloat($('input[name="valor_total_produto"]').val());

                valorTotal = valor_total_produto + valor_frete;

                var valorTotalText = document.querySelector('#textTotal');
                valorTotalText.innerHTML = `${getMoney(valorTotal)}`;

                var text_frete = document.querySelector('#valor_frete');
                text_frete.innerHTML = `${getMoney(response.valor_frete)}`;

                atualizarValorTotal();

                $("#formEndereco")[0].reset();

                var inputcupom = $('input[name="cupom"]').val();
                if(inputcupom){
                    cupom();
                }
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
        var tipo = $(this).data('tipo');

        var devolucao = $("input[name='mesmo_endereco']");
        if (devolucao.is(':checked')) {
            tipo = 'dois';
        }
        
        var url = '{{ route("site.pagamento.storeEndereco", ["id" => ":id", "idEndereco" => ":idEndereco", "tipo" => ":tipo"]) }}';
        url = url.replace(':id', id).replace(':idEndereco', idEndereco).replace(':tipo', tipo);
        console.log(idEndereco);
        $.get(url, function(data) {
            $('input[name="valor_frete"]').val(data.valor_frete);
            var valor_frete = parseFloat(data.valor_frete);
            var valor_total_produto = parseFloat($('input[name="valor_total_produto"]').val());

            valorTotal = valor_total_produto + valor_frete;

            var valorTotalText = document.querySelector('#textTotal');
            valorTotalText.innerHTML = `${getMoney(valorTotal)}`;

            var text_frete = document.querySelector('#valor_frete');
            text_frete.innerHTML = `${getMoney(data.valor_frete)}`;

            atualizarValorTotal();

            $("#formEndereco")[0].reset();
        });
        devolucao.attr('data-idendereco', idEndereco);

        var inputcupom = $('input[name="cupom"]').val();
        if(inputcupom){
            cupom();
        }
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
            $("input[name='pais']").val('Brasil');
        }
        }).fail(function () {
            alert("Erro ao buscar CEP. Tente novamente.");
        });
    }
    $("body").on('change', '.cep-input', function() {
        buscaCep($(this).val())
    });

    $("#formEnderecoPagamento").submit(function (e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                window.location.href = '{{ route("site.pagamento.forma_pagamento", $pedido->token) }}';      
            },
            error: function(err) {
                if (err.responseJSON.error === 'endereco') {
                    var errorContainer = document.querySelector('#errorContainer');
                    errorContainer.innerHTML = err.responseJSON.msg;
                }
            }
        });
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
                // $("#formCupom").append('<span class="success" style="font-size: 12px; color: green">Cupom aplicado com sucesso!</span>');
                $('input[name="valor_total_produto"]').val("{{$pedido->valor_total_produtos}}");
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

                    var valor_total_produtoTxt = document.querySelector('#textvalorTotal');
                    var valor_produto_desconto = document.querySelector('#valor_produto_desconto');
                    valor_total_produtoTxt.innerHTML = `<s>${getMoney(valor_total_produto)}</s>`;
                    valor_produto_desconto.innerHTML = `${getMoney(desconto)}`;

                    $('input[name="valor_total_produto"]').val(desconto);

                    if (isNaN(desconto) ||  desconto < 0) {
                        desconto = 0.00;
                        valor_desconto = parseFloat($('input[name="valor_total_produto"]').val());
                    }

                }
                
                $('input[name="valor_desconto"]').val(valor_desconto);
                $('input[name="cupom"]').val(data.codigo)
                $('input[name="id_cupom"]').val(data.id);

                var valorTot = parseFloat($('input[name="valor_total_produto"]').val());
                var valor_frete = parseFloat($('input[name="valor_frete"]').val());

                valorTotal = valorTot + valor_frete;

                var valorTotalText = document.querySelector('#textTotal');
                valorTotalText.innerHTML = `${getMoney(valorTotal)}`;

                atualizarValorTotal();

            },
            error: function(xhr, status, error) {
                // console.log("erro");
                // $("span.success").remove();
                // var errorMessage = xhr.responseJSON ? xhr.responseJSON.error : 'Erro ao aplicar o cupom';
                // $("#formCupom").append('<span class="error" style="font-size: 12px; color: red">' + errorMessage + '</span>');
            }
        });
    }
</script>
@endsection