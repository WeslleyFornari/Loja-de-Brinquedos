<div class="header-principal-desktop container mt-2">
                <div class="col-sm-2 px-2 ">
                    <a href="{{route('site.index')}}" class="logo">
                        <img src="{{asset('assets/img_facilitoy/logo.png')}}" alt="">
                    </a>
                </div>
                <div class="col-sm-6  px-2">
                    <form action="{{route('site.produtos.buscaProdutos')}}" class="formBusca">
                        @csrf
                        <div  class="pesquisa">
                            <input type="text" name="busca" placeholder="Buscando algum brinquedo?">
                            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                            <div class="resultado-busca">
                                
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-sm-2 letra px-2 text-center">
                @if (Auth::check() && Auth::user()->role == 'user')
                                            <div class="menu-conta">
                                                    <a href="#" class="btnLogado">Olá, {{FirstName(Auth::user()->name)}}</a>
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
                                            <a href="{{route('site.conta.resumo')}}">Entrar / Cadastrar-se</a>
                                            @endif

                                            
                   
                </div>
                <div class="col-2 px-2 carrinho">
                    <div class="col-6 icone">
                        <a href="{{route('site.carrinhos.index')}}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"></path></svg>
                        </a>
                    </div>
                    <div class="col-6 ps-2">
                        <p class="vermelho" id="valor_carrinho">R$ {{getMoney(carrinho()->sum('valor_total'))}}</p>
                        <p id="cont_carrinho">{{carrinho()->sum('qtd')}} item</p>
                    </div>
                </div>
                
            </div>