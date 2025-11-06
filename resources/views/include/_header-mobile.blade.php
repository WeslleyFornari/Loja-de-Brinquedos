<div class="header-principal-mobile container mt-2">
    <div class="row align-items-center">
        <div class="col-4">
            <div id="nav-icon2" data-alvo="nav#menu">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
        <div class="col-4 px-2 ">
            <a href="{{route('site.index')}}" class="logo">
                <img src="{{asset('assets/img_facilitoy/logo.png')}}" alt="">
            </a>
        </div>

        <div class="col-4 d-flex text-center justify-content-end icone">
            @if (Auth::check() && Auth::user()->role == 'user')
            <div class="menu-conta">
                <a href="#" class="btnLogado"><i class="icon-user-01"></i></a>
                <dl>
                    <dd>
                        <a class=""
                            href="{{ route('site.conta.resumo') }}">Meus
                            Pedidos</a>
                    </dd>

                    <dd> <a class=""
                            href="{{ route('site.conta.configuracoes') }}">Meus
                            Dados</a></dd>
                            <dd> <a class=""
                            href="{{ route('favoritos.index') }}">Favoritos</a></dd>
                    <dd>
                        <form method="POST"
                            action="{{ route('logout') }}">
                            @csrf
                            <button class="btnSair" type="submit">Sair</button>
                        </form>
                    </dd>
                </dl>
            </div>

            @else
            <a href="{{route('site.conta.resumo')}}"><i class="icon-user-01"></i></a>
            @endif



    
            <div class="col-6 ">
                <div class="carrinho">
                    <a href="{{ route('site.carrinhos.index') }}">
                        <i class="icon-shopping-cart-01"></i>
                    </a>

                    @if(carrinho()->count() > 0)
                        <div class="balao" id="balao"></div>
                    @endif
                </div>
            </div>
           
        </div>
        <div class="col-12 px-2">
            <form action="{{route('site.produtos.buscaProdutos')}}" class="formBusca">
                @csrf
                <div class="pesquisa">
                    <input type="text" name="busca" placeholder="Buscando algum brinquedo?">
                    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                    <div class="resultado-busca">

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>