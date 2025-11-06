<a href="" class="close">
    <div class="icon-x-close"></div>
</a>
<dl>
    @forelse($produtosBusca as $k => $produto)
        <dd>
        @if($produto->modalidade == 'alugar')
            <a href="{{ route('site.produtos.detalhes_alugar',['slug'=>$produto->slug]) }}" class="item">
        @elseif($produto->modalidade == 'vender')
            <a href="{{ route('site.produtos.detalhes',['slug'=>$produto->slug]) }}" class="item">
        @else
            <a href="{{ route('site.produtos.detalhes_vender',['slug'=>$produto->slug]) }}" class="item">
        @endif
                <div class="img">
                    <img src="{{$produto->fotoPrincipal?->imagem?->fullpatch() }}" alt="">
                </div>
                <div class="content">
                    @if($produto->modalidade == 'alugar')
                        <div class="titulo-produto">{{$produto->nome}} (Locação)</div>
                        <div class="valor-produto">Á partir <strong>R$ {{getMoney(valor_periodo_min($produto->id))}}</strong></div>
                    @elseif($produto->modalidade == 'vender')
                        <div class="titulo-produto">{{$produto->nome}} (Venda)</div>
                        <div class="valor-produto">R$ {{getMoney($produto->valor_base_diaria)}}</div>
                    @else
                        <div class="titulo-produto">{{$produto->nome}} (Locação ou Venda)</div>
                        <div class="valor-produto">Á partir <strong>R$ {{getMoney(valor_periodo_min($produto->id))}}</strong></div>
                    @endif
                </div>
            </a>
        </dd>
    @empty
    <dd class="p-3">
        <h4 class="m-0">Nenhum item encontrado</h4>
    </dd>
    @endforelse
</dl>