@forelse($pedido->cliente?->enderecos as $endereco)
    @if($endereco->tipo != 'temporario' && $endereco->id != $pedido->id_endereco_entrega)
    <div class="card-header d-flex gap-2 align-items-center" @if (!entrega_carrinho($endereco)) style="opacity: 0.5" @endif>
        <div class="radio-custom">
            <input type="radio" name="id_endereco_devolucao" id="id_endereco" @if (!entrega_carrinho($endereco)) disabled @endif @if ($endereco->id === $pedido->id_endereco_devolucao) checked @endif data-id="{{$pedido->id}}" data-idendereco="{{$endereco->id}}" data-tipo="devolucao" value="{{$endereco->id}}" @if (!entrega_carrinho($endereco)) disabled @endif>
            <span></span>
        </div>
        <h5>{{$endereco->apelido}}<br>
            {{$endereco->enderecoCompleto()}} <br>
            {{$endereco->enderecoCompleto2()}}</h5>
    </div>
    @endif
@empty
@endforelse