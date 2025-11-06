@extends('layouts.site')

@section('assets')
<style>
.single-input{
    position: relative;
    display: flex;
}

.single-input i{
    padding: 5px;
    display: block;
    position: absolute;
    right: 0;
    top: 5px;
}

</style>
@endsection


@section('content')

<div class="container mt-5" id="cart">
    <div class="row">
        <div class="col">
            <h4>Escolha como seu aluguel chegará e será retirado</h4>
        </div>
    </div>
    <form action="{{route('site.pagamento.storeEntrega', $pedido->id)}}" id="formEntrega" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-12 col-sm-8 mb-3">
        
        <div class="card ">
                <div class="card-header">
                    <h5>Frete</h5>
                </div>
                <div class="card-body">
                    @if ($pedido->franquia->frete_economico == 'sim')
                        <div class="row mb-3">
                            <div class="col-sm-6 col-12  d-flex gap-2">
                                <div class="radio-custom">
                                    <input type="radio" name="tipo_frete" id="" value="economico" @if($pedido->tipo_frete == 'economico') checked @endif>
                                    <span></span>
                                </div>
                                <label for="">Frete Econômico</label>
                            </div>
                            <div class="col text-sm-end">
                                <small class="text-success">entre 09h às 18h</small>
                            </div>
                        </div>
                        @if (itens_compras($pedido->id)->count() != 0)
                        <div class="col-12 economico" @if($pedido->tipo_frete != 'economico') style="display:none" @endif>
                        @php
                            $produtoAnterior = 'anterior';
                        @endphp
                            @foreach(itens_compras($pedido->id) as $item)
                                @php
                                    $ident = $item->produto->slug . "_venda"
                                @endphp
                                @if ($produtoAnterior != $item->produto->slug)
                                    <div class="horarios-express">
                                        <strong>{{$item->produto->nome}} (Venda)</strong>
                                        <div class="row mt-2">
                                            <div class="col-sm-6 col-12 mb-3">
                                                <h6>Data da Entrega</h6>
                                                <div class="col-10">
                                                    <div class="single-input">
                                                        <input type="date" name="entrega[data_entrega_economico][{{$ident}}]" id="data_inicio" class="form-control flatPicker" placeholder="00/00/0000">
                                                        <i class="icon-calendar"></i>
                                                        <input type="hidden" name="data_devolucao" id="data_devolucao">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @php
                                        $produtoAnterior = $item->produto->slug;
                                    @endphp
                                @endif
                            @endforeach
                        </div>
                        @endif
                    @endif
                    @if ($pedido->franquia->frete_expresso == 'sim')
                    <div class="row mb-3">
                        <div class="col-sm-6 col-12  d-flex gap-2">
                            <div class="radio-custom">
                                <input type="radio" name="tipo_frete" id="" value="expresso" @if($pedido->tipo_frete == 'expresso') checked @endif>
                                <span></span>
                            </div>
                            <label for="">Frete Expresso</label>
                        </div>
                        <div class="col text-sm-end">
                            <small class="text-success">escolha intervalo 2 horas</small>
                        </div>
                        <div class="col-12 expresso" @if($pedido->tipo_frete != 'expresso') style="display:none" @endif>
                            @php
                                $entregaData = 0;
                                $devolucaoData = 0; 
                            @endphp
                            @foreach($pedido->itens as $item)
                                @if($item->tipo_locacao == 'aluguel')
                                @if ($entregaData != $item->entrega->data_entrega && $item->tipo_locacao === 'aluguel' || $devolucaoData != $item->entrega->data_devolucao && $item->tipo_locacao === 'aluguel')
                                    <div class="horarios-express">
                                        <strong>{{$item->produto->nome}} (Locação)</strong>
                                        @php 
                                            $identificador = str_replace('-', '', $item->entrega->data_entrega . $item->entrega->data_devolucao)
                                        @endphp
                                        <div class="row mt-2">

                                            <div class="col-sm-6 col-12 mb-3">
                                                <h6>Recebimento</h6>
                                                <h6>Data:{{ \Carbon\Carbon::parse($item->entrega->data_entrega)->format('d/m/Y') }}</h6>
                                                <h6>Hora:</h6>
                                                
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_entrega][{{$identificador}}]" id="09-11R" value="09-11">
                                                        <span></span>
                                                    </div>
                                                    <label for="09-11R" class="shipping-time-option">09:00 às 11:00</label>
                                                </div>              
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_entrega][{{$identificador}}]" id="11-13R" value="11-13">
                                                        <span></span>
                                                    </div>
                                                    <label for="11-13R" class="shipping-time-option">11:00 às 13:00</label>
                                                </div>
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_entrega][{{$identificador}}]" id="13-15R" value="13-15">
                                                        <span></span>
                                                    </div>
                                                    <label for="13-15R" class="shipping-time-option">13:00 às 15:00</label>
                                                </div>
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_entrega][{{$identificador}}]" id="15-17R" value="15-17">
                                                        <span></span>
                                                    </div>
                                                    <label for="15-17R" class="shipping-time-option">15:00 às 17:00</label>
                                                </div>
                                            </div>

                                            <div class="col-sm-6 col-12 mb-3">
                                                <h6>Devolução</h6>
                                                <h6>Data:{{ \Carbon\Carbon::parse($item->entrega->data_devolucao)->format('d/m/Y') }}</h6>
                                                <h6>Hora</h6>
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_devolucao][{{$identificador}}]" id="09-11D" value="09-11">
                                                        <span></span>
                                                    </div>
                                                    <label for="09-11D" class="shipping-time-option">09:00 às 11:00</label>
                                                </div>
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_devolucao][{{$identificador}}]" id="11-13D" value="11-13">
                                                        <span></span>
                                                    </div>
                                                    <label for="11-13D" class="shipping-time-option">11:00 às 13:00</label>
                                                </div>
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_devolucao][{{$identificador}}]" id="13-15D" value="13-15">
                                                        <span></span>
                                                    </div>
                                                    <label for="13-15D" class="shipping-time-option">13:00 às 15:00</label>
                                                </div>
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_devolucao][{{$identificador}}]" id="15-17D" value="15-17">            
                                                        <span></span>
                                                    </div>                                
                                                    <label for="15-17D" class="shipping-time-option">15:00 às 17:00</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @php
                                    $entregaData = $item->entrega->data_entrega;
                                    $devolucaoData = $item->entrega->data_devolucao; 
                                @endphp
                                @elseif ($item->tipo_locacao == 'venda')
                                    @php
                                        $produtoAnterior = 'anterior';
                                        $ident = $item->produto->slug . "_venda"
                                    @endphp
                                    @if ($produtoAnterior != $item->produto->nome)
                                    <div class="horarios-express">
                                        <strong>{{$item->produto->nome}} (Venda)</strong>
                                        <div class="row mt-2">
                                            <div class="col-sm-6 col-12 mb-3">
                                                <h6>Data da Entrega</h6>
                                                <div class="col-10">
                                                    <div class="single-input">
                                                        <input type="date" name="entrega[data_entrega][{{$ident}}]" id="data_inicio" class="form-control flatPicker" placeholder="00/00/0000">
                                                        <i class="icon-calendar"></i>
                                                        <input type="hidden" name="data_devolucao" id="data_devolucao">
                                                    </div>
                                                </div>
                                                <h6>Hora:</h6>
                                                
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_entrega][{{$ident}}]" id="09-11R" value="09-11">
                                                        <span></span>
                                                    </div>
                                                    <label for="09-11R" class="shipping-time-option">09:00 às 11:00</label>
                                                </div>              
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_entrega][{{$ident}}]" id="11-13R" value="11-13">
                                                        <span></span>
                                                    </div>
                                                    <label for="11-13R" class="shipping-time-option">11:00 às 13:00</label>
                                                </div>
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_entrega][{{$ident}}]" id="13-15R" value="13-15">
                                                        <span></span>
                                                    </div>
                                                    <label for="13-15R" class="shipping-time-option">13:00 às 15:00</label>
                                                </div>
                                                <div class="d-flex gap-2 mb-2">
                                                    <div class="radio-custom">
                                                        <input type="radio" name="entrega[horario_entrega][{{$ident}}]" id="15-17R" value="15-17">
                                                        <span></span>
                                                    </div>
                                                    <label for="15-17R" class="shipping-time-option">15:00 às 17:00</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        @php
                                            $produtoAnterior = $item->produto->nome;
                                        @endphp
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @if ($pedido->franquia->retirada_balcao == 'sim')
                    <div class="row mb-3">
                        <div class="col-sm-6 col-12  d-flex gap-2">
                            <div class="radio-custom">
                                <input type="radio" name="tipo_frete" id="" value="retirar_loja" @if($pedido->tipo_frete == 'retirar_loja') checked @endif>
                                <span></span>
                            </div>
                            <label for="">Retire e devolva na unidade</label>
                        </div>
                        <div class="col text-sm-end">
                            <small class="text-success">Agendar Previamente</small>
                        </div>
                      
                        <div class="col-12 retirar_loja mt-3" @if($pedido->tipo_frete != 'retirar_loja') style="display:none" @endif>
                            <div class="bg-light p-3 border">
                                    <strong>{{$pedido->franquia?->nome_franquia}}</strong><br>
                                    Unidade: {{$pedido->franquia?->endereco}}, {{$pedido->franquia?->numero}} - {{$pedido->franquia?->bairro}}. <br> 
                                {{$pedido->franquia?->cidade}}/{{$pedido->franquia?->estado}} - CEP: {{$pedido->franquia?->cep}}
                                <br><br>
                                <p>Um atendente entrará em contato para agendar o horário de retirada.</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
        </div>
       
        </div>
        <div class="col-12 col-sm-4  mb-3" id="card_resumo">
            <fieldset id="formCupom">
            @csrf
            <input type="hidden" name="pedido" value="{{$pedido->id}}">
            <input type="hidden" name="valor_frete" value="{{$pedido->valor_frete}}">
            <input type="hidden" name="valor_desconto" value="{{$pedido->valor_desconto}}">
            <input type="hidden" name="id_cupom" value="{{$pedido->id_cupom}}">
            <input type="hidden" name="tipo_frete_fixo" value="{{$pedido->tipo_frete}}">
            <input type="hidden" name="valor_total_produto" id="" value="{{$pedido->valor_total_produtos}}">
            <input type="hidden" class="form-control" name="cupom" value="{{$pedido->cupom?->codigo}}">
            </fieldset>
            <div class="card mb-3">
                <div class="card-header">
                    <div class="row">
                        <div class="col-sm-8">
                            <h5>Resumo da compra</h5>
                        </div>
                        <div class="col-sm-4 text-sm-end">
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
    <div class="row justify-content-end mb-3">
            <div class="col">
            <div id="errorContainer" style="color: red"></div>
            </div>
            <div class="col-sm-4 col-12 text-end">
                <button type="submit" class="btn btn-primary btn-lg w-100">Continuar</button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    $("body").on('change', 'input[name="tipo_frete"]', function (e) {
        var tipo = $(this).val();
        var expresso = document.querySelector('.expresso');
        var economico = document.querySelector('.economico');
        var retirar_loja = document.querySelector('.retirar_loja');
        var expressoValido = {!! json_encode($pedido->franquia->frete_expresso) !!};
        var economicoValido = {!! json_encode($pedido->franquia->frete_economico) !!};
        var retiradaValido = {!! json_encode($pedido->franquia->frete_retirada_balcao) !!};
        var expressoValido = {!! json_encode($pedido->franquia->frete_expresso) !!};

        var itens_compras = '{{itens_compras($pedido->id)->count()}}';

        if(tipo == 'expresso'){
            if(retiradaValido == 'sim'){
                retirar_loja.style.display = 'none';
            }
            expresso.style.display = 'block';
            if(itens_compras != 0 && economicoValido == 'sim'){
                economico.style.display = 'none';
            }
        }
        else if(tipo == 'economico'){
            if(retiradaValido == 'sim'){
                retirar_loja.style.display = 'none';
            }
            if(expressoValido == 'sim'){
                expresso.style.display = 'none';
            }
            if(itens_compras != 0 && economicoValido == 'sim'){
                economico.style.display = 'block';
            }
        }
        else if(tipo == 'retirar_loja'){
            if(retiradaValido == 'sim'){
                retirar_loja.style.display = 'block';
            }
            if(expressoValido == 'sim'){
                expresso.style.display = 'none';
            }
            if(itens_compras != 0 && economicoValido == 'sim'){
                economico.style.display = 'none';
            }
        }

        var id = '{{$pedido->id}}';

        var url = '{{ route("site.pagamento.mudarFrete", ["id" => ":id", "tipo" => ":tipo"]) }}';
        url = url.replace(':id', id).replace(':tipo', tipo);

        $.get(url, function (data) {
            if (data == '-'){
                $('input[name="valor_frete"]').val(0);
                var valor_frete = parseFloat(0);
                var valor_total_produto = parseFloat($('input[name="valor_total_produto"]').val());

                valorTotal = valor_total_produto + valor_frete;

                var valorTotalText = document.querySelector('#textTotal');
                valorTotalText.innerHTML = `${getMoney(valorTotal)}`;

                var text_frete = document.querySelector('#valor_frete');
                text_frete.innerHTML = `--`;
            }
            else{
                $('input[name="valor_frete"]').val(data);
                var valor_frete = parseFloat(data);
                var valor_total_produto = parseFloat($('input[name="valor_total_produto"]').val());

                valorTotal = valor_total_produto + valor_frete;

                var valorTotalText = document.querySelector('#textTotal');
                valorTotalText.innerHTML = `${getMoney(valorTotal)}`;

                var text_frete = document.querySelector('#valor_frete');
                text_frete.innerHTML = `${getMoney(data)}`;
            }
        });

        $('input[name="tipo_frete_fixo"]').val(tipo);
        var inputcupom = $('input[name="cupom"]').val();
        if(inputcupom){
            cupom();
        }
    });

    $("#formEntrega").submit(function (e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                window.location.href = '{{ route("site.pagamento.endereco", $pedido->token) }}';      
            },
            error: function(err) {
                if (err.responseJSON.error === 'horario' || err.responseJSON.error === 'frete') {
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
                // console.log("erro");
                // $("span.success").remove();
                // var errorMessage = xhr.responseJSON ? xhr.responseJSON.error : 'Erro ao aplicar o cupom';
                // $("#formCupom").append('<span class="error" style="font-size: 12px; color: red">' + errorMessage + '</span>');
            }
        });
    }
</script>
@endsection