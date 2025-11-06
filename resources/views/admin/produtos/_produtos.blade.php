<div class="row">
    <div class="form-group col-sm-3">
        <span class="titulo"> Tipo:</span>
        <select class="form-select" name="tipo" id="tipo">
            <option value="trip" selected @if($produto?->tipo == 'trip') selected @endif>Trip</option>
            <option value="toy" @if($produto?->tipo == 'toy') selected @endif>Toy</option>
        </select>
    </div>
    <div class="form-group col-sm-6">
        <span class="titulo"> Nome: *</span>
        <input type="text" name="nome" value="{{$produto?->nome}}" class="form-control" required>  
    </div>
    <div class="form-group col-sm-3">
        <span class="titulo"> Categoria: *</span>
        <select class="form-select cat_trip" name="id_categoria">
            <option value="">Selecione</option>
            @foreach($categorias_trip as $cat_trip)
                <option value="{{ $cat_trip->id }}" @if ($cat_trip->id == $produto?->id_categoria) selected @endif>{{ $cat_trip->nome }}</option>
            @endforeach
        </select>
        <select class="form-select cat_toy" name="id_categoria" style="display: none">
            <option value="">Selecione</option>
            @foreach($categorias_toy as $cat_toy)
                <option value="{{ $cat_toy->id }}" @if ($cat_toy->id == $produto?->id_categoria) selected @endif>{{ $cat_toy->nome }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-sm-6">
        <span class="titulo"> Descriçao: *</span>
        <textarea id="summernote" name="descricao">
            {{$produto?->descricao}}
        </textarea>
        <!-- <input type="text" name="descricao" value="{{$produto?->descricao}}" class="form-control" required>   -->
    </div>
    <div class="form-group col-sm-6">
        <span class="titulo"> Orientações ao cliente: </span>
        <textarea id="summernote_orientacoes" name="orientacoes">
            {{$produto?->orientacoes}}
        </textarea>
    </div>
    <div class="form-group col-sm-4" id="modalidade" @if($produto?->tipo != 'toy')style="display: none" @endif >
        <span class="titulo"> Modalidade:</span>
        <select class="form-select" name="modalidade">
            <option value="alugar" selected @if($produto?->modalidade == 'alugar') selected @endif>Alugar</option>
            <option value="vender" @if($produto?->modalidade == 'vender') selected @endif>Vender</option>
            <option value="alugar_vender" @if($produto?->modalidade == 'alugar_vender') selected @endif>Alugar/Vender</option>
        </select>
    </div>
    <div class="form-group col-sm-4">
        <span class="titulo"> Marca: *</span>
        <input type="text" name="marca" value="{{$produto?->marca}}" class="form-control">  
    </div>
    <div class="form-group col-sm-4">
        <span class="titulo"> Idade Recomendada:</span>
        <input type="text" name="idade" value="{{$produto?->idade}}" class="form-control">  
    </div>
    <div class="form-group col-sm-4" id="valores_aluguel">
        @foreach (Auth::user()->franquia->periodos as $periodo)
            <span class="titulo"> Valor Périodo de {{$periodo->dias}} dias: *</span>
            <input type="hidden" name="valores_periodos[id_periodo][]" value="{{$periodo->id}}">
            @if ($produto?->valor_periodo($periodo->id))
            <input type="text" name="valores_periodos[valor][]" value="{{$produto?->valor_periodo($periodo->id)->valor_periodo}}" class="form-control moneyMask">  
            @else
            <input type="text" name="valores_periodos[valor][]" value="" class="form-control moneyMask">  
            @endif
        @endforeach
    </div>
    <div class="form-group col-sm-4" id="valor_div">
        <span class="titulo" id="valor"> Valor diário: *</span>
        <input type="text" name="valor_base_diaria" value="{{$produto?->valor_base_diaria}}" class="form-control moneyMask">  
    </div>
    <div class="form-group col-sm-4">
        <span class="titulo"> Peso Máximo em KG:</span>
        <input type="int" name="peso_maximo" value="{{$produto?->peso_maximo}}" class="form-control">  
    </div>

    <h4>Produto Recomendado</h4>
    <p>Produto que recomenda para alugar junto</p>
    <div class="form-group col-sm-4">
        <select class="form-select" name="id_produto_recomendado">
            <option value="">Selecione</option>
            @foreach($produtos as $prod)
                <option value="{{ $prod->id }}" @if ($prod->id == $produto?->id_produto_recomendado) selected @endif>{{ $prod->nome }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="text-end">
    <button type="button" class="btn btn-primary caracteristica">Próximo</button>
</div>