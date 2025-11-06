<div class="card-itens">

<a href="#" class="favoritos  @if($prod->favorito()) active @endif" data-id="{{$prod->id}}">
    @if($prod->favorito())
        <i class="fas fa-heart"></i>
    @else
        <i class="fal fa-heart"></i>
    @endif
</a>

<div class="img-card">

    <img src="{{ asset('uploads/' . $prod->fotoprincipal?->imagem->file) }}" alt="">
</div>

<div class="descricao-produto">
    <div class="nome-produto"> {{$prod->nome}} </div>
    <div class="valores">
        Á partir <strong>R$ {{getMoney($prod->valor_base_diaria)}}</strong> <small>/diárias</small>
    </div>
</div>

<div class="espaco-btn-alugar">
  
    @if(null !== @$availableProducts && !in_array($prod->id,@$availableProducts))
    <a class="btn-indisponivel" href="{{route('facilitrip.produtos.detalhes', $prod->slug)}}">Indisponivel</a>
    @else
    <a class="btn-alugar" href="{{route('facilitrip.produtos.detalhes', $prod->slug)}}">Alugar</a>
    @endif
</div>
</div>