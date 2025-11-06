@extends('layouts.site')

@section('assets')
@endsection


@section('content')

<div class="container mt-5" id="cart">
    <div class="row">
        <div class="col">
            <h4>Escolha como pagar</h4>
        </div>
    </div>
    <form action="{{route('site.pagamento.storeFormaPagamento', $pedido->id)}}" id="storeFormaPagamento" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-12 col-sm-8 mb-3">
        <div class="card mb-3">
            <div class="card-header">
                <div class="row">
                    <div class="col-6  d-flex gap-2 align-items-center">
                        <div class="radio-custom">
                            <input type="radio" name="forma_pagamento" id="" value="1">
                            <span></span>
                        </div>
                        <label for="" class="forma-pagamento pix"><i class="fa-brands fa-pix"></i> PIX</label>
                    </div>
                </div>
                </div>
            </div>  
            <div class="card mb-3">
                <div class="card-header">
                    <div class="row">
                        <div class="col-sm-6  d-flex gap-2 align-items-center">
                            <div class="radio-custom">
                                <input type="radio" name="forma_pagamento" id="" value="2">
                                <span></span>
                            </div>
                            <label for="" class="forma-pagamento card-credit"><i class="icon-credit-card-02"></i> Cartão de Crédito</label>
                        </div>
                    </div>
                </div>
            </div>
            
            
        </div>
        <div class="col-12 col-sm-4 mb-3" id="card_resumo">
            <fieldset id="formCupom">
            @csrf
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
    <div class="row my-3 justify-content-between">
                <div class="col-12">
                <div id="errorContainer" style="color: red"></div>
                </div>
                <div class="col-4">
                    <a href="{{route('site.pagamento.endereco', $pedido->token)}}" class="btn btn-secondary btn-lg w-100 h-100 pt-3">Voltar</a>
                </div>
                <div class="col-4 text-end">
                    <button type="submit" class="btn btn-primary btn-lg w-100">Continuar</button>
                </div>
            </div>
</div>
@endsection
@section('scripts')
<script>
    $("#storeFormaPagamento").submit(function (e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                window.location.href = '{{ route("site.pagamento.resumo", $pedido->token) }}';  ;  
            },
            error: function(err) {
                if (err.responseJSON.error === 'forma_pagamento') {
                    var errorContainer = document.querySelector('#errorContainer');
                    errorContainer.innerHTML = err.responseJSON.msg;
                }
            }
        });
    });
    
</script>
@endsection