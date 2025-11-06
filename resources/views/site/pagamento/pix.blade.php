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

    <div class="row justify-content-center mt-5 pt-5">
        <div class="col-12 col-sm-8">
            <div class="card">
                <div class="icon-pagamento">
                    <i class="fa-brands fa-pix"></i>
                </div>
                <div class="card-body">
                    <div class="row  mt-5">
                        <div class="col">
                            <h4> <i class="icon-file-02"></i> Pedido #{{$pedido->numero}} </h4>
                        </div>
                        <div class="col-auto text-end">
                            <div class="valor">
                                {{getMoney($pedido->pagamento == 'parcial' ? $pedido->valor_liquido : $pedido->valor_total)}}
                            </div>
                            <div class="col-12 text-end">
                        @if($pedido->pagamento == 'parcial')
                                <small>Pagamento parcial</small>
                            @endif
                    </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col text-center">
                            <div class="qrcode">
                                @if($pedido->gateway_pagamento === 'Asaas')
                                <img src="data:image/png;base64,{{ $pedido->qr_code_url }}" alt="QR Code Pix">
                                @elseif($pedido->gateway_pagamento === 'Pagar.me')
                                <img src="{{ $pedido->qr_code_url }}" alt="QR Code Pix">
                                @elseif($pedido->gateway_pagamento === 'Inter')
                                <img src="data:image/png;base64,{{ $pedido->qr_code_url }}" alt="QR Code Pix">
                                @else
                                <p>QR Code não disponível</p>
                                @endif
                            </div>


                            <div class="timer">
                                Expira em: <div id="contador"></div>
                            </div>
                            <div class="codigo w-50 mx-auto">
                                <div class="input-group mb-3 ">
                                    <input type="text" class="form-control" id="pix" value="{{ $pedido->qr_code }}">
                                    <button class="btn btn-outline-secondary" type="button" onclick="copy()"><i class="icon-copy-01"></i></button>

                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const pedidosUrl = "{{ route('site.conta.pedidos') }}";
    const verificarStatusPedidoUrl = "{{ route('site.pagamentos.verificarStatusPedido', ['token' => '__TOKEN__']) }}";

    function copy() {
        var copyText = document.getElementById('pix');

        copyText.select();
        copyText.setSelectionRange(0, 99999); // For mobile devices

        navigator.clipboard.writeText(copyText.value);

        Toastify({

            text: "Copiado!",
            gravity: "bottom", // `top` or `bottom`
            position: "center", // `left`, `center` or `right`
            duration: 3000

        }).showToast();
    }

    function atualizarContador() {
        var segundosRestantes = 3600;
        setInterval(function() {
            var minutos = Math.floor(segundosRestantes / 60);
            var segundos = segundosRestantes % 60;
            contador.innerHTML = 'Tempo restante: ' + minutos + 'm ' + segundos + 's';
            segundosRestantes--;
            if (segundosRestantes < 0) {
                clearInterval();
                contador.innerHTML = 'Tempo expirado!';
            }
        }, 1000);
    }


    function getTokenFromUrl() {
        const path = window.location.pathname;
        const parts = path.split('/');
        return parts[parts.length - 1];
    }

    function verificarStatusPedido() {
        const token = getTokenFromUrl();
        const url = verificarStatusPedidoUrl.replace('__TOKEN__', token);

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.status === 3) { 
                    Toastify({
                        text: "Pagamento confirmado com sucesso!",
                        gravity: "top",
                        position: "center",
                        duration: 5000,
                        backgroundColor: "#28a745"
                    }).showToast();

                    window.location.href = pedidosUrl;
                }
            },
            error: function(error) {
                console.error('Erro ao verificar status:', error);
            }
        });
    }

    setInterval(verificarStatusPedido, 5000);
    atualizarContador();
</script>
@endsection