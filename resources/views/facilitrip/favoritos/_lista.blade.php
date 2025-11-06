

    <div class="container">

    @if($favoritos->isEmpty())
        <div class="row mt-sm-2">
            <h1>Nenhum produto encontrado</h1>
        </div>
    @else
        <div class="row mb-sm-5">
            <h1>Meus Favoritos</h1>

                    @foreach($favoritos as $k => $favorito)
                            <div class="col-sm-4 my-3">
                                <div class="card-itens">

                                    <a href="#" class="favoritos active" data-id="{{$favorito->produto->id}}">
                                        <i class="fas fa-heart favoritos"></i>
                                    </a>

                                    <div class="img-card">
                                       
                                        <img src="{{asset('uploads/' . $favorito->produto->fotoprincipal?->imagem->file) }}" alt="">
                                    </div>

                                    <div class="descricao-produto">
                                        <div class="row">{{$favorito->produto->nome}}</div>
                                        <div class="row">
                                            <div class="col-sm-8 col-12 text-end">
                                                R${{getMoney($favorito->produto->valor_base_diaria)}}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="espaco-btn-alugar">
                                        <a class="btn-alugar" href="{{route('facilitrip.produtos.detalhes', $favorito->produto->slug)}}">Alugar</a>
                                    </div>
                                </div>
                            </div>
                    @endforeach
                         
            </div>
        @endif

    </div>
             