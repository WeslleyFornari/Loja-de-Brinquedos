@foreach($pedido->cliente?->enderecos as $endereco)
    @if($endereco->tipo != 'temporario')
    <div class="card-header d-flex gap-2 align-items-center">
        <div class="radio-custom">
            <input type="radio" id="id_endereco" @if ($endereco->id === $endereco_selecionado->id) checked @endif data-id="{{$pedido->id}}" data-idendereco="{{$endereco->id}}" value="{{$endereco->id}}">
            <span></span>
        </div>
        <h5>{{$endereco->apelido}}<br>
            {{$endereco->enderecoCompleto()}} <br>
            {{$endereco->enderecoCompleto2()}}</h5>
    </div>
    @endif
@endforeach
<div class="card-header d-flex gap-2 align-items-center flex-wrap">
    <a href="#" class="storeEndereco">
        <h5><i class="icon-plus"></i> Adicionar Endereço</h5>
    </a>
</div>