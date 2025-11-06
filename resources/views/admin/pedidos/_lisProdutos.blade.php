<div class="col-8">
    <div>Produtos Disponíveis</div>
    <select class="form-select produto" name="produtos[id_produto][]" id="produto-{{$cont}}" data-cont="{{$cont}}">
        <option value="">Selecione a Item</option>
        @foreach($produtos as $produto)
            @if(null !== @$availableProducts && !in_array($produto->id,@$availableProducts))
            @else
            <option value="{{ $produto->id }}">{{ $produto->nome }}</option>
            @endif
        @endforeach
    </select>
</div>
<div class="col-sm-2">
    <div>Qtd.</div>
    <div class="number-input justify-content-center">
        <button class="menos" type="button" onclick="menos({{$cont}})">
            <i class="fas fa-minus"></i>
        </button>
        <input type="number" id="qtd-{{$cont}}" value="1" name="item[qtd][]"/>
        <button class="mais" type="button" onclick="mais({{$cont}})">
            <i class="fas fa-plus"></i>
        </button>
    </div>
</div>
<div class="col-12">
    <div>Valores</div>
    <div class="row">
        <div class="col-6">
            <label for="">Valor Unitário</label>
        </div>
        <div class="col-6">
            <input type="hidden" name="item[valor_unitario][]" id="inputvalorUni-{{$cont}}">
            <div class="d-flex" id="textvalorUni-{{$cont}}"></div>
        </div>
    </div>
    <div class="row">
        <div class="col-6">
            <label for="">Valor Total</label>
        </div>
        <div class="col-6">
        <input type="hidden" name="item[valor_total][]" id="inputvalor-{{$cont}}">
            <div class="d-flex" id="textvalor-{{$cont}}"></div>
        </div>
    </div>
</div>