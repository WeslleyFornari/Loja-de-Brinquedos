@extends('layouts.facilitrip')

@section('content')

<section class="topo">
    <div class="container">
        <p>Pagamento</p>
    </div>
</section>

<div class="container text-center p-3">
    <h1>Pagamento Pix</h1>
    <p>Tempo restante para expiração:</p>
    <div id="contador"></div>
    <p>Utilize o QR Code abaixo para realizar o pagamento:</p>
    <img src="{{ $pedido->qr_code_url }}" alt="QR Code Pix">
    <p id="codigoPix">{{ $pedido->qr_code }}</p>
    <button id="btnCopiar" class="btn btn-primary mt-3">Copiar Código Pix</button>
</div>

<div class="clearfix"></div>


@endsection
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var codigoPix = document.getElementById('codigoPix');
        var btnCopiar = document.getElementById('btnCopiar');
        var contador = document.getElementById('contador');

        function atualizarContador() {
            var segundosRestantes = 3600; 
            setInterval(function () {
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

        atualizarContador();

        btnCopiar.addEventListener('click', function () {
            var input = document.createElement('input');
            input.setAttribute('value', codigoPix.textContent);
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            alert('Código Pix copiado para a área de transferência!');
        });
    });
</script>
@endsection