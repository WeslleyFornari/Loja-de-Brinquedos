<div class="card-itens">

    <a href="#" class="favoritos  @if($prod->favorito()) active @endif" data-id="{{$prod->id}}">
        @if($prod->favorito())
        <i class="fas fa-heart"></i>
        @else
        <i class="fa-regular fa-heart"></i>
        @endif
    </a>

    <div class="img-card">
        <img src="{{ $prod->fotoPrincipal?->imagem?->fullpatch() }}" alt="">
    </div>

    <div class="descricao-produto">
        <div class="nome-produto"> {{$prod->nome}} </div>
        <div class="valores">
            @if ($prod->modalidade != 'vender')
                Á partir <strong>R$ {{getMoney(valor_periodo_min($prod->id))}}</strong>
            @else
                <strong>R$ {{getMoney($prod->valor_base_diaria)}}</strong>
            @endif
        </div>
    </div>
    <div class="espaco-btn-alugar">
    @php
        $produtomodalidade = $prod->id . '-' . $prod->modalidade;
    @endphp
    @if(!empty($availableProducts) && !in_array($produtomodalidade, $availableProducts))
        <a class="btn-indisponivel" href="{{route('site.produtos.detalhes', $prod->slug)}}">Indisponivel</a>
        @else
            @if($prod->modalidade == 'alugar')
            <a class="btn-alugar" href="{{route('site.produtos.detalhes_alugar', $prod->slug)}}">Alugar</a>
            @elseif($prod->modalidade == 'vender')
            <a class="btn-alugar" href="{{route('site.produtos.detalhes', $prod->slug)}}">Comprar</a>
            @else
            <a class="btn-alugar" href="{{route('site.produtos.detalhes', $prod->slug)}}">Alugar/Comprar</a>
            @endif
        @endif
    </div>
</div>