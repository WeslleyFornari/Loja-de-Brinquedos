<div class="col-12 mb-3">
    <div class="form-check mt-sm-5 mb-sm-3">
        <input class="form-check-input devolucao" type="checkbox" name="devolucao" id="id_endereco_devolucao"  @if ($pedido->id_endereco_entrega == $pedido->id_endereco_devolucao)checked @endif data-id="{{$pedido->id}}" data-idendereco="{{$pedido->id_endereco_entrega}}" data-tipo="devolucao">
        <label class="form-check-label" for="endereco">
            Usar o mesmo endereço de entrega para a devolução
        </label>
    </div>
</div>
<div id="devolucao_endereco" @if ($pedido->id_endereco_entrega == $pedido->id_endereco_devolucao)style="display: none" @endif>
@if($pedido->id_cliente)
@forelse($pedido->cliente?->enderecos as $endereco)
@if ($endereco->id != $pedido->id_endereco_entrega)
<div class="form-check mt-sm-5 mb-sm-3" @if (!entrega_carrinho($endereco)) style="opacity: 0.5" @endif>
    <input class="form-check-input" type="radio" name="id_endereco_devolucao" id="id_endereco_devolucao" @if (!entrega_carrinho($endereco)) disabled @endif @if ($endereco->id === $pedido->id_endereco_devolucao) checked @endif data-id="{{$pedido->id}}" data-idendereco="{{$endereco->id}}" data-tipo="devolucao">
    <label class="form-check-label" for="endereco">
        {{$endereco->apelido}}<br>
        {{$endereco->enderecoCompleto()}} <br>
        {{$endereco->enderecoCompleto2()}}
    </label>
</div>
@endif
@empty
@endforelse
<div class="col-12 d-flex pb-3">
    <a href="#" class="abrirEndereco" data-tipo="devolucao">
        <i class="fas fa-plus-circle" style="font-size:35px;"></i> 
        <span style="font-size: 20px" class="ps-2">Adicionar Endereço</span>
    </a>
</div>
@endif
</div>