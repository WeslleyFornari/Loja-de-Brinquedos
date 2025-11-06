@extends('layouts.site')
@section('assets')
<style>
    .resumo-pagamento .card-pagamento span {
        font-weight: 500;
        font-size: 14px !important;
        color: #000;
        position: relative;
        top: 10px;
    }
</style>
@endsection
@section('content')

<section class="topo">
    <div class="container">
        <p>Pagamento</p>
    </div>
</section>

<div class="container">

    <div class="card-resumo">
        <div class="row">
            <h4 class="mt-3">Pedido: {{$pedido->numero}}</h4>
            <div class="col-12">
                <div class="pt-sm-3">
                    <div class="row align-items-center" style="background: #c5c5c5; font-weight: 700; padding: 15px;">
                        <div class="col-4">
                            Produto
                        </div>
                        <div class="col-3">
                            Preço Uni.
                        </div>
                        <div class="col-2 text-center">
                            Qtd.
                        </div>
                        <div class="col-3 text-end">
                            Subtotal Produto
                        </div>
                    </div>
                    @foreach ($pedido->itens as $itens)
                    <div class="row align-items-center mb-3 mt-3 mb-0">
                        <div class="col-4 row">
                            <div class="col-3 d-sm-block d-none">
                                <img src="{{ asset('uploads/' . $itens->produto->fotoprincipal?->imagem->file) }}" alt="" style="width: 100%">
                            </div>
                            <div class="col-6">
                                <div class="produto-escolhido">{{$itens->produto->nome}}</div>
                            </div>
                        </div>
                        <div class="col-3">
                            R$ {{getMoney($itens->valor_unitario)}}
                        </div>
                        <div class="col-2 text-center">
                            {{$itens->qtd}}
                        </div>
                        <div class="col-3 text-end">
                            R$ {{getMoney($itens->valor_total)}}
                        </div>
                    </div>
                    @endforeach
                    <hr>
                    <div class="col-12 text-end" style="font-size: 18px; color: #02719E;">
                        Total {{$pedido->itens->count()}} Produto(s) <strong>R$ {{getMoney($pedido->valor_total_produtos)}}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="card-resumo">
                    <div class="row">
                        <div class="col-12">
                            <div class="tabela pt-sm-5">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Total de Produtos</th>
                                            <th>Frete</th>
                                            <th>Cupom</th>
                                            <th>Valor Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td data-label="total-produtos">{{$pedido->itens->count()}}</td>
                                            <td data-label="frete">R$</td>
                                            <td data-label="cupom"><input type="text" name="" id="placeholder-text"
                                                    placeholder="Inserir cupom"></td>
                                            <td data-label="valor-total"><strong>R$</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="ver-todos mt-sm-5">
                    <div class="row">
                        <div class="col-12">
                            <select class="form-select" aria-label="Default select example">
                                <option selected>Ver todos os produtos</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>
                    </div>
                </section> -->

    <section class="resumo-pagamento mb-sm-5">
        <div class="row mx-0 mb-2">
                @if (!$pedido->id_cliente)
                <div class="col-sm-4 col-12 mt-sm-5">
                    <div class="row mx-0">
                        <div class="col-12">
                            <div class="card-pagamento px-3 pb-3 mt-3">
                            <i class="fas fa-user"></i> <span> Novo cadastro ou faça
                            <a href="#" class="login" style="text-decoration: underline;"><strong>Login</strong></a>
                            </span>
                            <hr>
                            <form action="{{route('site.auth.store')}}" id="formCriarConta" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row pb-sm-4">
                                    <div class="col-12">
                                        <label for="" class="title-cadastro">Email*</label>
                                        <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="user123@usermail.com" name="email">
                                    </div>
                                    <div class="col-12">
                                        <label for="" class="title-cadastro">Confirmar Email*</label>
                                        <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="user123@usermail.com" name="confirmar_email">
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <label for="" class="title-cadastro">Senha*</label>
                                        <input type="password" class="form-control" id="exampleFormControlInput1" name="password">
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <label for="" class="title-cadastro">Confirmar senha*</label>
                                        <input type="password" class="form-control" id="exampleFormControlInput1" name="confirmar_senha">
                                    </div>
                                </div>
                                <hr>
                                <div class="row pb-sm-4">
                                    <div class="row">
                                        <div class="col-sm-6 col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" checked>
                                                <label class="form-check-label" for="flexRadioDefault1">
                                                    Pessoa física
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2">
                                                <label class="form-check-label" for="flexRadioDefault2">
                                                    Pessoa jurídica
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="" class="title-cadastro">Nome Completo*</label>
                                        <input type="text" class="form-control" id="exampleFormControlInput1" name="name">
                                    </div>
                                    <div class="col-sm-6 cpf">
                                        <label for="" class="title-cadastro">CPF*</label>
                                        <input type="text" class="form-control cpfMask" name="cpf" id="cpf">
                                    </div>
                                    <div class="col-sm-6 cnpj" style="display: none">
                                        <label for="" class="title-cadastro">CNPJ*</label>
                                        <input type="text" class="form-control cnpjMask" name="cnpj">
                                    </div>
                                    <div class="col-sm-6 data_nascimento">
                                        <label for="" class="title-cadastro">Data de nascimento*</label>
                                        <input type="text" class="form-control data_nascimento_flatpicker" name="data_nascimento">
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <label for="" class="title-cadastro">Celular*</label>
                                        <input type="text" class="form-control phoneMask" id="exampleFormControlInput1" name="celular">
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <label for="" class="title-cadastro">Telefone</label>
                                        <input type="text" class="form-control phoneMask" id="exampleFormControlInput1" name="telefone">
                                    </div>

                                    <div id="errorContainer2" style="color: red"></div>
                                </div>
                                <div class="row justify-content-end col-12 mt-4">
                                    <div class="col-6">
                                        <button class="bnt-finalizar-compra w-100" style="font-size: 15px; padding: 10px">Salvar</button>
                                    </div>
                                </div>
                                <hr>
                            </form>
                            @else
                <div class="col-sm-4 col-12 mt-sm-5">
                    <div class="row mx-0">
                        <div class="col-12">
                            <div class="card-pagamento px-3 pb-3 mt-3">
                                <i class="fas fa-user"></i> <span> Cadastro</span>
                                <hr>
                                <input type="hidden" name="id_cliente" value="{{$pedido->id_cliente}}">
                                @if ($pedido->id_endereco_entrega)
                                <input type="hidden" name="id_endereco" value="tem">
                                @else
                                <input type="hidden" name="id_endereco" value="">
                                @endif
                                <input type="hidden" name="id_retirada" value="{{$pedido->id_retirada}}">
                                <input type="hidden" name="tipo_frete" value="{{$pedido->tipo_frete}}">
                                <form class="d-flex flex-column align-items-center">
                                    <div class="row pb-sm-4">
                                        <div class="row">
                                            <div class="col-sm-6 col-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" @if(!$pedido->cliente->cnpj) checked @endif disabled>
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        Pessoa física
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" @if($pedido->cliente->cnpj) checked @endif disabled>
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        Pessoa jurídica
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label for="" class="title-cadastro">Email</label>
                                            <input type="email" class="form-control" id="exampleFormControlInput1" value="{{$pedido->cliente->email}}" disabled>
                                        </div>

                                        <div class="col-12">
                                            <label for="" class="title-cadastro">Nome Completo</label>
                                            <input type="text" value="{{$pedido->cliente->name}}" class="form-control" id="exampleFormControlInput1" disabled>
                                        </div>
                                        <div class="col-sm-6 col-12">
                                            <label for="" class="title-cadastro">CPF</label>
                                            <input type="text" class="form-control cpfMask" id="exampleFormControlInput1" value="{{$pedido->cliente?->dados?->cpf}}" disabled>
                                        </div>
                                        <div class="col-sm-6 col-12">
                                            <label for="" class="title-cadastro">Data de nascimento*</label>
                                            <input type="date" class="form-control" id="exampleFormControlInput1" value="{{$pedido->cliente?->dados?->data_nascimento}}" disabled>
                                        </div>
                                        <div class="col-sm-6 col-12">
                                            <label for="" class="title-cadastro">Celular</label>
                                            <input type="text" class="form-control phoneMask" id="exampleFormControlInput1" value="{{$pedido->cliente?->dados?->celular}}" disabled>
                                        </div>
                                        <div class="col-sm-6 col-12">
                                            <label for="" class="title-cadastro">Telefone</label>
                                            <input type="text" class="form-control phoneMask" id="exampleFormControlInput1" value="{{$pedido->cliente?->dados?->telefone}}" disabled>
                                        </div>
                                    </div>
                                    <hr>
                                </form>
                                @endif
                                <div class="row pb-sm-4" @if(!$pedido->id_cliente) style="opacity: 0.5" @endif>
                                    <div class="col-12">
                                        <label for="" class="title-cadastro">Nome de quem vai receber o
                                            produto*</label>
                                        <input type="text" class="form-control" name="nome_receber" id="exampleFormControlInput1" value="{{$pedido->cliente?->name}}" @if(!$pedido->id_cliente) disabled @endif>
                                    </div>
                                    <div class="col-12">
                                        <label for="" class="title-cadastro">Telefone de quem vai receber o
                                            produto*</label>
                                        <input type="text" class="form-control phoneMask" name="telefone_receber" id="exampleFormControlInput1" value="{{$pedido->cliente?->dados?->celular}}" @if(!$pedido->id_cliente) disabled @endif>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                        
                <div class="col-sm-8 col-12 mt-sm-5 mt-3">
                    <div class="row mx-0">
                        <div class="col-sm-6 col-12" id="2etapa">
                            <div class="card-pagamento px-3 pb-3  mb-4">
                                <i class="fas fa-location-dot"></i> <span> Tipo de Retirada</span>
                                <hr>
                                <div class="row justify-content-center">
                                    <div class="col-sm-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="envio"
                                                id="envio" data-id="{{$pedido->id}}" data-frete="economico" @if ($pedido->tipo_frete == 'economico') checked @endif>
                                            <label class="form-check-label" for="envio">
                                                <div class="tipo">Econômico</div>
                                                <small>Das 09h às 18h.</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="envio"
                                                id="envio" data-id="{{$pedido->id}}" data-frete="expresso" @if ($pedido->tipo_frete == 'expresso') checked @endif>
                                            <label class="form-check-label" for="envio">
                                                <div class="tipo">Expresso</div>
                                                <small>Retiradas a cada 2 horas. Ex: 09h às 11h, 11h às 13h,
                                                        13h às 15h, 15h às 17h.</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mt-sm-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="envio"
                                                id="envio" value="retirar_loja" data-id="{{$pedido->id}}" data-frete="retirar_loja" @if ($pedido->tipo_frete == 'retirar_loja') checked @endif>
                                            <label class="form-check-label" for="envio">
                                                <div class="tipo">Retire e devolva na unidade</div>
                                                <small>Agendar Previamente</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-pagamento px-3 pb-3 frete-normal-entrega  mb-4" @if($pedido->tipo_frete == 'retirar_loja') style="display:none" @endif>
                                <i class="fas fa-location-dot"></i> <span> Retirada</span>

                                <hr>
                                <div id="endereco-container">
                                    @include('site.conta._listEndereco')
                                </div>
                            </div>
                            <div class="card-pagamento px-3 pb-3 mt-3 frete-normal-devolucao" @if($pedido->tipo_frete == 'retirar_loja') style="display:none" @endif> 
                                <i class="fas fa-location-dot"></i> <span> Devolução</span>

                                <hr>
                                <div id="outra-container">
                                    @include('site.conta._listEnderecoDevolucao')
                                </div>
                            </div>
                            <div class="card-pagamento px-3 pb-3 frete-normal-loja mb-4" @if($pedido->tipo_frete != 'retirar_loja') style="display:none" @endif>
                                <i class="fas fa-location-dot"></i> <span> Retirada e Devolução</span>
                                <hr>
                                <div class="selecionar_unidade" @if($pedido->id_retirada) style="display: none" @endif>
                                    <p>Selecione a unidade que deseja retirar e devolver seu pedido:</p>
                                    <div class="row mx-0 mt-2">
                                        <select name="cidade" class="form-select" id="cidade_retirada">
                                            <option value="">Selecione Cidade</option>
                                                @foreach($cidades as $cid)
                                                <option value="{{$cid}}">{{$cid}}</option>
                                                @endforeach
                                        </select> 
                                    </div>
                                    <div class="row mt-3">
                                        <div class="" id="bairros_retirada"></div>
                                    </div>
                                </div>
                                <div class="unidade_selecionada" @if(!$pedido->id_retirada) style="display: none" @endif>
                                    <strong>Unidade Selecionada para Retirada e Devolução</strong>
                                    <input type="text" value="{{$pedido->retirada?->nome_franquia}}" id="unidade" disabled>
                                    <button class="btn btn-sm btn-danger" onclick="MudarUnidade();">Mudar</button>
                                </div>
                            </div>
                            <div class="card-pagamento px-3 pb-3 mt-4">
                                <i class="fas fa-location-dot"></i> <span> Informações de Retirada</span>
                                <hr>
                                <form action="" id="formFinalizar">
                                @php
                                    $entregaData = 0;
                                    $devolucaoData = 0; 
                                    $cont_itens = 0;
                                @endphp
                                @foreach($pedido->itens as $item)
                                <div class="">
                                    <strong>{{$item->produto->nome}}</strong>
                                    <input type="hidden" name="entrega[id_entrega][]" value="{{$item->entrega->id}}">
                                    @if ($entregaData != $item->entrega->data_entrega || $devolucaoData != $item->entrega->data_devolucao)
                                    <div class="row">
                                        <div class="col-sm-6 col-12">
                                            <label for="" class="title-cadastro mt-0">Data Retirada</label>
                                            <input type="date" class="form-control" name="entrega[data_entrega][]" value="{{$item->entrega->data_entrega}}" disabled>
                                        </div>
                                        <div class="mt-2 text-danger" id="alert_hora"></div>
                                        <div class="col-sm-12 col-12" @if ($pedido->tipo_frete == 'economico' || !$pedido->tipo_frete) style="display:none;" @endif id="hora_entrega-{{$cont_itens}}">
                                            <label for="" class="title-cadastro mt-0">Hora de Retirada</label>
                                            <!-- <div class="d-flex">
                                            <input type="time" class="form-control hora_entrega_de" name="entrega[hora_entrega_de][]" data-itens="{{$cont_itens}}"  min="08:00" max="16:00"> 
                                            <p class="mb-0 px-2 mt-2">até</p>
                                            <input type="time" class="form-control" id="hora_entrega_ate-{{$cont_itens}}" data-itens="{{$cont_itens}}" disabled>
                                            <input type="hidden" class="form-control" name="entrega[hora_entrega_ate][]" id="hora_entrega_ate_hidden-{{$cont_itens}}">
                                            </div> -->
                                            <div class="align-content-center d-flex flex-wrap">
                                                <input class="me-2" type="radio" id="09-11" name="entrega[horario_entrega][]" value="09-11">
                                                <label class="mt-0" for="09-11">09:00 às 11:00</label><br>
                                            </div>
                                            <div class="align-content-center d-flex flex-wrap">
                                                <input class="me-2" type="radio" id="11-13" name="entrega[horario_entrega][]" value="11-13">
                                                <label class="mt-0" for="11-13">11:00 às 13:00</label><br>
                                            </div>
                                            <div class="align-content-center d-flex flex-wrap">
                                                <input class="me-2" type="radio" id="13-15" name="entrega[horario_entrega][]" value="13-15">
                                                <label class="mt-0" for="13-15">13:00 às 15:00</label>
                                            </div>
                                            <div class="align-content-center d-flex flex-wrap">
                                                <input class="me-2" type="radio" id="15-17" name="entrega[horario_entrega][]" value="15-17">
                                                <label class="mt-0" for="15-17">15:00 às 17:00</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-12">
                                            <label for="" class="title-cadastro mt-0">Data Devolução</label>
                                            <input type="date" class="form-control" name="entrega[data_devolucao][]" value="{{$item->entrega->data_devolucao}}" disabled>
                                        </div>
                                        <div class="col-sm-12 col-12" @if ($pedido->tipo_frete == 'economico' || !$pedido->tipo_frete) style="display:none;" @endif id="hora_devolucao-{{$cont_itens}}">
                                            <label for="" class="title-cadastro mt-0">Hora de Devolução</label>
                                            <!-- <div class="d-flex">
                                            <input type="time" class="form-control hora_devolucao_de" name="entrega[hora_devolucao_de][]" data-itens="{{$cont_itens}}" min="08:00" max="16:00"> 
                                            <p class="mb-0 px-2 mt-2">até</p>
                                            <input type="time" class="form-control" id="hora_devolucao_ate-{{$cont_itens}}" data-itens="{{$cont_itens}}" disabled>
                                            <input type="hidden" class="form-control" name="entrega[hora_devolucao_ate][]" id="hora_devolucao_ate_hidden-{{$cont_itens}}">
                                            </div> -->
                                            <div class="align-content-center d-flex flex-wrap">
                                                <input class="me-2" type="radio" id="09-11" name="entrega[horario_devolucao][]" value="09-11">
                                                <label class="mt-0" for="09-11">09:00 às 11:00</label><br>
                                            </div>
                                            <div class="align-content-center d-flex flex-wrap">
                                                <input class="me-2" type="radio" id="11-13" name="entrega[horario_devolucao][]" value="11-13">
                                                <label class="mt-0" for="11-13">11:00 às 13:00</label><br>
                                            </div>
                                            <div class="align-content-center d-flex flex-wrap">
                                                <input class="me-2" type="radio" id="13-15" name="entrega[horario_devolucao][]" value="13-15">
                                                <label class="mt-0" for="13-15">13:00 às 15:00</label>
                                            </div>
                                            <div class="align-content-center d-flex flex-wrap">
                                                <input class="me-2" type="radio" id="15-17" name="entrega[horario_devolucao][]" value="15-17">
                                                <label class="mt-0" for="15-17">15:00 às 17:00</label>
                                            </div>
                                        </div>
                                    </div>
                                    @php
                                    $cont_itens++;
                                    @endphp
                                    @endif
                                    @php
                                    $entregaData = $item->entrega->data_entrega;
                                    $devolucaoData = $item->entrega->data_devolucao; 
                                    @endphp
                                </div>
                                @endforeach
                                <input type="hidden" name="cont" value = "{{$cont_itens}}">
                                </form>
                            </div>
                            <div class="card-pagamento px-3 pb-3 mt-4">
                                <i class="fas fa-pencil"></i> <span> Observação</span>
                                <hr>
                                <div class="mt-sm-5">
                                    Para qualquer observação ou comentário sobre seu pedido use esse espaço:

                                    <div class="form-floating mt-sm-5">
                                        <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" name="observacao"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                        <div class="col-sm-6 col-12" id="3etapa">
                            <div class="card-pagamento px-3 pb-3 mt-sm-0 mt-3" id="forma-pagamento-card">
                                <i class="fas fa-dollar-sign"></i> <span> Forma de Pagamento</span>
                                <hr class="mb-5">
                                @foreach ($formas_pagamentos as $forma_pagamento)
                                <div class="form-check mb-sm-3">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault" @if ($forma_pagamento->id === $pedido->id_forma_pagamento) checked @endif data-id="{{$pedido->id}}" data-idformapagamento="{{$forma_pagamento->id}}" id="id_forma_pagamento">
                                    <label class="form-check-label input-custon" for="flexRadioDefault1">
                                        {{$forma_pagamento->nome}}
                                    </label>
                                </div>
                                @endforeach
                                <div id="error-message-box" class="alert alert-danger d-none mb-0 pb-0" role="alert">
                                        <ul id="error-list" class="p-0"></ul>
                                    </div>
                            </div>
                            <div class="card-pagamento px-3 pb-3 mt-4 card-dados-cartao @if($pedido->id_forma_pagamento != 2) d-none @endif">
                                <div class="container p-2">
                                    <h3 class="">Dados Cartão</h3>
                                    <form action="#" method="post" name="formCartaoCredito">
                                        <input type="hidden" name="valor" id="valor_total_cartao" value="">
                                        @CSRF
                                        <div class="row">
                                            <div class="col-12">
                                                <label for="">Nome</label>
                                                <input type="text" name="nomeCartao" id="nomeCartao" class="w-100 form-control required">
                                            </div>
                                            <div class="col-12">
                                                <label for="">Número Cartão</label>
                                                <input type="text" name="numeroCartao" id="numeroCartao" class="w-100 form-control creditCardMask required">
                                            </div>
                                            <div class="col-6">
                                                <label for="">Expiração <small>(mês/ano)</small></label>
                                                <input type="text" name="expDateCartao" id="expDateCartao" class="form-control expirationDateMask required">
                                            </div>
                                            <div class="col-6">
                                                <label for="">CCV</label>
                                                <input type="text" name="ccvCartao" id="ccvCartao" class="form-control required">
                                            </div>
                                        </div>
                                        <label for="">Quantia de parcelas</label>
                                        <select name="installments" id="installments" class="form-select required">
                                            <option value="">Selecione</option>
                                            <option value="1">1</option>
                                            @if ($pedido->valor_total_produtos >= 199.00)
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            @endif
                                        </select>
                                        <hr>
                                        <div class="col-12 mb-3" id="caixa" @if($pedido->tipo_frete == 'retirar_loja') style="display: none;" @endif>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="toggleEndereco" @if($pedido->tipo_frete != 'retirar_loja') checked @endif>
                                                <label class="form-check-label" for="toggleEndereco">
                                                    Usar mesmo endereço da retirada?
                                                </label>
                                            </div>
                                        </div>
                                        <div id="camposEndereco" @if($pedido->tipo_frete != 'retirar_loja') style="display: none;" @endif>
                                            <div class="row">
                                                <div class="col-sm-12 col-12">
                                                    <label for="" class="title-cadastro">Endereço</label>
                                                    <input type="text" class="form-control required" name="endereco" id="endereco">
                                                </div>
                                                <div class="col-sm-6 col-12">
                                                    <label for="" class="title-cadastro">CEP</label>
                                                    <input type="text" class="form-control cepMask required" name="cep" id="cep">
                                                </div>
                                                <div class="col-sm-6 col-12">
                                                    <label for="" class="title-cadastro">Cidade</label>
                                                    <input type="text" class="form-control required" name="cidade" id="cidade">
                                                </div>
                                                <div class="col-sm-6 col-12">
                                                    <label for="" class="title-cadastro">Estado</label>
                                                    <input type="text" class="form-control required" name="estado" id="estado">
                                                </div>
                                                <div class="col-sm-6 col-12">
                                                    <label for="" class="title-cadastro">País <small>(Sigla)</small></label>
                                                    <input type="text" class="form-control required" name="pais" id="pais">
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="card-pagamento px-3 pb-3 mt-4">
                                <div class="row mt-sm-4 p-sm-2 texto-resumo mt-2">
                                    <div class="col-sm-4 col-6">
                                        Subtotal
                                    </div>
                                    <div class="col-sm-4 col-6">
                                        R$
                                    </div>
                                    <input type="hidden" name="valor_total_produto" value="{{$pedido->valor_total_produtos}}">
                                    <div class="col-sm-4" id="valor_total_produto">
                                        {{getMoney($pedido->valor_total_produtos)}}
                                    </div>
                                </div>
                                <div class="row p-sm-2 texto-resumo mt-sm-0 mt-2">
                                    <div class="col-sm-4 col-6">
                                        Frete
                                    </div>
                                    <div class="col-sm-4 col-6">
                                        R$
                                    </div>
                                    <input type="hidden" name="frete" value="{{$pedido->valor_frete}}">
                                    <div class="col-sm-4 col-6" id="frete">
                                        {{getMoney($pedido->valor_frete)}}
                                    </div>
                                </div>
                                <form action="{{route('site.pagamento.buscarCupom')}}" id="formCupom" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
                                    @csrf
                                    <div class="row p-sm-2 texto-resumo mt-sm-0 mt-2">
                                        <div class="col-sm-4 col-6">
                                            Cupom
                                        </div>
                                        <div class="col-sm-5 col-6">
                                            <input type="hidden" name="id" value="{{$pedido->id}}">
                                            <input type="hidden" name="valor_desconto">
                                            <input type="text" name="cupom" id="placeholder-text" placeholder="Inserir cupom" style="width: 100%" class="text-uppercase">
                                            <div class="linha"></div>
                                        </div>
                                        <div class="col-sm-3 col-12">
                                            <button class="bnt-finalizar-compra w-sm-100" style="font-size: 10px; padding: 5px">Inserir</button>
                                        </div>
                                    </div>
                                </form>
                                <div class="row mt-sm-4 p-sm-2 texto-total mt-2">
                                    <div class="col-sm-4 col-6">
                                        Total
                                    </div>
                                    <div class="col-sm-4 col-1">
                                        R$
                                    </div>
                                    <div class="col-sm-4 col-5" id="valor_total">

                                    </div>
                                </div>

                                <hr>
                                <div id="errorContainerFinalizacao" style="color: red"></div>
                                <div class="row mx-0 mt-sm-3 mt-2">
                                    <div class="col-12">
                                        <div class="form-check mb-3">
                                            <input type="checkbox" class="form-check-input" id="validationFormCheck" required>
                                            <label class="form-check-label p-sm-1" for="validationFormCheck"> 
                                                <button type="button" class="btn p-0 text-start" data-bs-toggle="modal" data-bs-target="#privacidade">
                                                Li e aceito o Termos de Privacidade
                                                </button>
                                            </label>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input type="checkbox" class="form-check-input" id="validationFormCheck2" required>
                                            <label class="form-check-label p-sm-1" for="validationFormCheck2">
                                                <button type="button" class="btn p-0 text-start" data-bs-toggle="modal" data-bs-target="#contrato_locacao">
                                                    Li e aceito o Termos de Contrato de Locação
                                                </button>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-sm-4">
                                        <button class="bnt-finalizar-compra w-100" id="bnt-finalizar" disabled>Finalizar compra</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
    </section>
</div>

<div class="clearfix"></div>

<!-- Modal LOGIN -->
<div class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true" id="modal-login">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-body" id="conteudo-login">
                <!-- Formulario -->
                <form action="{{route('site.auth.storeLogin')}}" id="formStore" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
                    @csrf
                    <div id="errorContainer" style="color: red"></div>
                    <div class="col-sm-10 col-12">
                        <label for="login">Email</label>
                        <input type="text" class="form-control" name="email" id="exampleFormControlInput1">
                    </div>

                    <div class="col-sm-10 col-12">
                        <label for="senha">Senha</label>
                        <input type="password" class="form-control" name="password" id="exampleFormControlInput1">
                    </div>

                    <div class="col-sm-10 col-12 btn-esquici-senha">
                        <a href="#">Esqueci minha senha</a>
                    </div>

                    <div class="mt-sm-4">
                        <button class="btn-login">Entrar</button>
                    </div>

                    <div class="btn-link pt-sm-4">
                        <a href="{{route('site.auth.criar')}}">Não tem Login? <span>Clique aqui e faça seu cadastro agora!</span></a>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true" id="modalEndereco">

    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Novo Endereço</h5>
                <button type="button" class="btn btn-sm close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body" id="conteudo-login">
                <form action="" id="formEndereco" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
                    @csrf
                    <div class="row">
                        <div class="col-sm-12 col-12">
                            <label for="" class="title-cadastro">Apelido*</label>
                            <input type="text" class="form-control" name="apelido" required>
                        </div>
                        <div class="col-12">
                            <!-- <input type="text" class="form-control" name="cep" id="cep"> -->
                            <label for="" class="title-cadastro">CEP*</label>
                            <div class="input-group ">
                                <input type="text" class="form-control cepMask border-radius-bottom-end-0 cep-input" name="cep" id="buscaCep" required>
                                <button class="btn botaocep mb-0" type="button">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-12 col-12">
                            <label for="" class="title-cadastro">Endereço*</label>
                            <input type="text" class="form-control" name="endereco" required>
                        </div>
                        <div class="col-sm-9 col-12">
                            <label for="" class="title-cadastro">Bairro*</label>
                            <input type="text" class="form-control" name="bairro" required>
                        </div>
                        <div class="col-sm-3 col-12">
                            <label for="" class="title-cadastro">Número*</label>
                            <input type="text" class="form-control" name="numero" required>
                        </div>
                        <div class="col-sm-5 col-12">
                            <label for="" class="title-cadastro">Cidade*</label>
                            <input type="text" class="form-control" name="cidade" required>
                        </div>
                        <div class="col-sm-3 col-12">
                            <label for="" class="title-cadastro">Estado*</label>
                            <!-- <input type="text" class="form-control" name="estado" required> -->
                            <select name="estado" class="form-select" required>
                                @foreach (estados() as $sigla => $estado)
                                    <option value="{{ $sigla }}">{{ $sigla }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-4 col-12">
                            <label for="" class="title-cadastro">País*</label>
                            <input type="text" class="form-control" name="pais" required>
                        </div>
                        <div class="col-sm-6 col-12">
                            <label for="" class="title-cadastro">Complemento</label>
                            <input type="text" class="form-control" name="complemento">
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="contrato_locacao" tabindex="-1" aria-labelledby="contrato_locacaoLabel" aria-hidden="true">
  <div class="modal-dialog" style="max-width:700px">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="contrato_locacaoLabel">CONTRATO DE LOCAÇÃO DE EQUIPAMENTOS E/OU ACESSÓRIOS INFANTIS PARA VIAGEM</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="termos-condicoes" style="width: 100%; margin-top: 0; border: none">

                <h5>Cláusula 1ª – OBJETO</h5>
                <p><strong>1.1.</strong> O presente contrato tem como objeto a locação de equipamentos e/ou acessórios infantis fornecidos pela {{$pedido->franquia?->nome_franquia}}, CNPJ: {{$pedido->franquia?->cnpj}}, com sede na {{$pedido->franquia?->endereco}}, {{$pedido->franquia?->numero}}, {{$pedido->franquia?->cidade}} – {{$pedido->franquia?->estado}}, representada por {{$pedido->franquia?->nome_responsavel}}, brasileira, portadora do CPF {{$pedido->franquia?->cpf}}, residente na Avenida Dom Pedro I, 773 - bloco 3, apto 5, São Paulo – SP, ao LOCATÁRIO, de acordo com o prazo previamente estabelecido entre as partes.</p>
                <p><strong>1.2.</strong> O serviço concedido ao LOCATÁRIO abrange o direito de alugar, por tempo determinado, os equipamentos escolhidos, conforme disponibilidade.</p>
                <p><strong>1.3.</strong> A prestação do serviço limita-se aos municípios onde a empresa possui filial e ocorre a locação. É proibida a cessão, sublocação, empréstimo, venda ou doação dos equipamentos locados.</p>
   
                <h5>Cláusula 2ª – CADASTRO</h5>
                <p><strong>2.1.</strong> O LOCATÁRIO declara que os dados fornecidos no ato do cadastro são verdadeiros. A FACILITRIP poderá cancelar unilateralmente a locação em caso de informação falsa ou incorreta.</p>
                <p><strong>2.2.</strong> As partes reconhecem o e-mail e número de WhatsApp cadastrados como meios válidos de comunicação, sendo o site www.facilitrip.com.br considerado suficiente para as interações e questões relacionadas a este contrato.</p>
            
                <h5>Cláusula 3ª – ALUGUEL</h5>
                <p><strong>3.1.</strong> O LOCATÁRIO poderá realizar a locação de equipamentos por meio do site, WhatsApp, ou pessoalmente, escolhendo os equipamentos, preenchendo o cadastro, selecionando o período de locação e realizando o pagamento. Os equipamentos poderão ser entregues em local de hospedagem (hotel, pousada) em data pré-agendada por WhatsApp, seguindo as condições de entrega delineadas abaixo.</p>
                <p><strong>3.2.</strong> O período de locação varia conforme a disponibilidade do equipamento, com opções como diária, 7 a 13 dias, 14 a 27 dias, acima de 28 dias. Em caso de renovação, o LOCATÁRIO deverá verificar a disponibilidade e efetuar nova contratação, não sendo permitida a extensão do prazo.</p>
                <p><strong>3.3.</strong> O serviço de entrega e devolução poderá incluir cobrança de frete, dependendo da localização e do valor locado. As informações detalhadas sobre o frete estão disponíveis no site.</p>
                <p><strong>3.4.</strong> Em municípios com frete gratuito, as entregas e devoluções devem ocorrer no mesmo dia. Se o LOCATÁRIO optar por datas diferentes, o frete grátis não será aplicável.</p>
            
                <h5>Cláusula 4ª – ENTREGA E DEVOLUÇÃO</h5>
                <p><strong>4.1.</strong> O contrato de locação vigora pelo período contratado, contado a partir da data de assinatura do TERMO DE ENTREGA, e o LOCATÁRIO compromete-se a devolver os equipamentos nas mesmas condições em que foram recebidos.</p>
                <p><strong>4.2.</strong> Caso a devolução não seja solicitada dentro do prazo estabelecido, o contrato será automaticamente renovado por igual período, e o pagamento será cobrado de forma antecipada.</p>
                <p><strong>4.3.</strong> A devolução antecipada dos equipamentos não dá direito ao LOCATÁRIO a qualquer reembolso pelos dias não utilizados.</p>
                <p><strong>4.4.</strong> A entrega será realizada em até 3 dias úteis após a solicitação, com confirmação da entrega via WhatsApp no dia útil anterior.</p>
                <p><strong>4.5.</strong> O LOCATÁRIO ou responsável deverá estar presente no local para receber o equipamento, assinar o TERMO DE ENTREGA e verificar o estado do produto.</p>
                <p><strong>4.6.</strong> Quaisquer avarias ou irregularidades devem ser reportadas imediatamente no ato da entrega. Após a aceitação, o LOCATÁRIO é responsável por qualquer dano.</p>
                <p><strong>4.7.</strong> Caso a entrega, devolução ou troca não possa ser realizada por culpa do LOCATÁRIO, será cobrada uma nova taxa de frete e o LOCATÁRIO desde já se compromete a efetuar o pagamento de uma nova locação do produto proporcional aos dias de atraso, mas respeitando os valores estipulados para diária, 7 a 13, 14 a 27 e acima de 28 dias.</p>
                <p><strong>4.8.</strong> Caso o equipamento não se adapte à criança, o LOCATÁRIO pode solicitar a troca em até 24 horas, mediante pagamento de novo frete.</p>
                <p><strong>4.9.</strong> Em áreas de difícil acesso, a entrega poderá ser feita em um ponto de encontro acordado previamente entre as partes.</p>
            
                <h5>Cláusula 5ª – DANOS E EXTRAVIOS</h5>
                <p><strong>5.1.</strong> O LOCATÁRIO é responsável por quaisquer danos ocorridos durante o período de locação, devendo arcar com o reparo, reposição ou pagamento do valor de mercado do equipamento, com desconto de 20%.</p>
                <p><strong>5.2.</strong> No caso de perda ou dano total, o LOCATÁRIO será responsável pelo valor integral de mercado do equipamento.</p>
                <p><strong>5.3.</strong> Embalagens retornáveis também devem ser devolvidas. Caso contrário, será aplicada uma multa correspondente ao valor da embalagem.</p>
                <p><strong>5.4.</strong> Os equipamentos deverão ser devolvidos limpos. Caso contrário, será cobrada uma taxa de limpeza.</p>
                <p><strong>5.5.</strong> Em caso de inadimplência, a FACILITRIP poderá tomar as medidas judiciais cabíveis, sendo os custos do processo suportados pelo LOCATÁRIO.</p>
            
                <h5>Cláusula 6ª – PAGAMENTO</h5>
                <p><strong>6.1.</strong> O início da locação só será confirmado após o pagamento integral do valor acordado, incluindo taxas adicionais, se houver.</p>
            
                <h5>Cláusula 7ª – CANCELAMENTO</h5>
                <p><strong>7.1.</strong> O cancelamento da locação por parte do LOCATÁRIO não o isenta de débitos pendentes.</p>
                <p><strong>7.2.</strong> A FACILITRIP reserva-se o direito de suspender ou cancelar o contrato de locação nas seguintes situações:</p>
                <p class="sub-clause"><strong>7.2.1.</strong> Atraso no pagamento por mais de 2 (dois) dias úteis.</p>
                <p class="sub-clause"><strong>7.2.2.</strong> Uso indevido dos equipamentos, como sublocação ou qualquer outra finalidade não prevista.</p>
                <p class="sub-clause"><strong>7.2.3.</strong> Volume elevado de perdas ou danos aos equipamentos, ou suspeita de fraude.</p>
            
                <h5>Cláusula 8ª – CONDIÇÕES GERAIS</h5>
                <p><strong>8.1.</strong> Todos os equipamentos são entregues ao LOCATÁRIO higienizados e em perfeitas condições de uso.</p>
                <p><strong>8.2.</strong> O foro competente para dirimir questões oriundas deste contrato será o da comarca onde foi realizada a entrega.</p>
                <p><strong>8.3.</strong> A não contestação por parte do LOCATÁRIO no prazo de 24 horas após o envio deste contrato eletrônico implicará na aceitação de todas as condições estabelecidas.</p>
            
        </div>
      </div>
      <div class="modal-footer">
        <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button> -->
        <button type="button" class="btn btn-success" id="aceito_contrato">Aceitar</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="privacidade" tabindex="-1" aria-labelledby="privacidadeLabel" aria-hidden="true">
  <div class="modal-dialog" style="max-width:700px">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="privacidadeLabel">POLÍTICA DE PRIVACIDADE</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="termos-condicoes" style="width: 100%; margin-top: 0; border: none">

            <p>A Política de Privacidade e Proteção de Dados Pessoais apresentada tem como objetivo orientar sobre o gerenciamento, em amplo aspecto, das atividades e operações de tratamento de dados pessoais existentes na Facilitrip, de acordo com a Lei Geral de Proteção de Dados (Lei nº 13.709/2018) e o Marco Civil da Internet (Lei nº 12.965/2014), além das demais legislações pertinentes.</p>

            <p>Esta Política de Privacidade e Proteção de Dados Pessoais aplica-se a todos os clientes e usuários da Facilitrip, devidamente inscrita no CNPJ sob o nº 54.331.423/0001-13 situado em Rua Franca Pinto, 619 – Vila Mariana – São Paulo / SP.</p>

            <p>Nosso intuito é garantir que você entenda quais dados pessoais coletamos e a razão desta coleta, assim como deixar claro os respectivos direitos que você, titular, tem sobre seus próprios dados pessoais e de que forma protegeremos a sua privacidade.</p>

            <p>Esperamos que a presente Política auxilie você a compreender os nossos compromissos referentes à sua privacidade. Para obter informações sobre como entrar em contato conosco, em caso de quaisquer dúvidas ou preocupações, consulte o Item 12 "Canal de Comunicação".</p>

            <p>Por outro lado, se você não concordar com o conteúdo da presente Política, destacamos que é livre para decidir se pretende utilizar os nossos serviços ou não.</p>

            <h5>1. TERMOS E DEFINIÇÕES</h5>
            <ul>
                <li><strong>DADOS PESSOAIS</strong>: Informação relacionada a pessoa natural identificada ou identificável. Também são considerados dados pessoais aqueles utilizados para formação do perfil comportamental de determinada pessoa natural, chamadas “inferências”.</li>
                <li><strong>DADOS PESSOAIS SENSÍVEIS</strong>: Dado pessoal sobre origem racial ou étnica, convicção religiosa, opinião política, filiação a sindicato ou a organização de caráter religioso, filosófico ou político, dado referente à saúde ou à vida sexual, dado genético ou biométrico quando vinculado a pessoa natural, e dados de menores equiparados a dados pessoais sensíveis.</li>
                <li><strong>TITULAR</strong>: Pessoa natural a quem se referem os dados pessoais que são objeto de tratamento.</li>
                <li><strong>LEI GERAL DE PROTEÇÃO DE DADOS (“LGPD”)</strong>: Diploma normativo (Lei nº 13.709, de 14 de agosto de 2018) que dispõe sobre o tratamento de dados pessoais em meios digitais ou físicos realizados por pessoa natural ou por pessoa jurídica, de direito público ou privado, com o objetivo de defender os direitos dos titulares de dados pessoais e permitir o uso dos dados para finalidades específicas.</li>
                <li><strong>AUTORIDADE NACIONAL DE PROTEÇÃO DE DADOS (“ANPD”)</strong>: Órgão instituído pela Lei nº 13.709/18, da administração pública responsável por zelar, implementar e fiscalizar o cumprimento da LGPD em todo território nacional.</li>
                <li><strong>AGENTES DE TRATAMENTO DE DADOS PESSOAIS</strong>: O controlador e o operador de dados pessoais. Também se estende a figura do encarregado.</li>
                <li><strong>CONTROLADOR DE DADOS PESSOAIS</strong>: Pessoa física ou jurídica, de direito público ou privado, a quem competem as decisões referentes ao tratamento de dados pessoais.</li>
                <li><strong>OPERADOR DE DADOS PESSOAIS</strong>: Pessoa física ou jurídica, de direito público ou privado, que realiza o tratamento de dados pessoais em nome do Controlador.</li>
                <li><strong>ENCARREGADO OU DATA PROTECTION OFFICER (“DPO”)</strong>: Pessoa física ou jurídica indicada pelo Agente de Tratamento para atuar como canal de comunicação entre o Controlador, os titulares de dados e a Autoridade Nacional de Proteção de Dados.</li>
                <li><strong>TRATAMENTO DE DADOS PESSOAIS (“TRATAMENTO”)</strong>: Toda operação realizada com dados pessoais, como coleta, produção, recepção, classificação, utilização, acesso, reprodução, transmissão, distribuição, processamento, arquivamento, armazenamento, eliminação, avaliação, controle da informação, modificação, comunicação, transferência, difusão ou extração.</li>
            </ul>

            <h5>2. DIREITOS E PREFERÊNCIAS DOS TITULARES DE DADOS PESSOAIS</h5>
            <p>No contexto de suas atividades, a Facilitrip reforça o seu compromisso com os direitos dos titulares de dados pessoais, conforme a Lei Geral de Proteção de Dados (Lei n.º 13.709/18), quais sejam:</p>
            <ul>
                <li><strong>DIREITO À CONFIRMAÇÃO DA EXISTÊNCIA DO TRATAMENTO</strong>: O titular de dados pessoais pode buscar junto à Facilitrip a confirmação da existência de operações de tratamento relativas aos seus dados pessoais.</li>
                <li><strong>DIREITO DE ACESSO</strong>: O titular de dados pessoais pode solicitar e receber uma cópia de todos os dados pessoais coletados e armazenados.</li>
                <li><strong>DIREITO DE CORREÇÃO</strong>: O titular de dados pessoais pode requisitar a correção de dados pessoais que estejam incompletos, inexatos ou desatualizados.</li>
                <li><strong>DIREITO DE ELIMINAÇÃO</strong>: O titular de dados pessoais pode requisitar a exclusão de seus dados pessoais de bancos de dados geridos pela Facilitrip, salvo se houver um motivo legítimo para a sua manutenção, como uma obrigação legal de retenção de dados. A Facilitrip se reserva o direito de escolher o procedimento de eliminação, comprometendo-se a utilizar um meio que garanta a segurança e evite a recuperação dos dados.</li>
                <li><strong>DIREITO DE SOLICITAR anonimização, bloqueio ou eliminação de dados desnecessários, excessivos ou tratados em desconformidade com a Lei.</strong></li>
                <li><strong>DIREITO À PORTABILIDADE</strong> dos dados a outro fornecedor de serviço ou produto, mediante requisição expressa, de acordo com a regulamentação da autoridade nacional, observados os segredos comercial e industrial.</li>
                <li><strong>DIREITO À INFORMAÇÃO</strong> das entidades públicas e privadas com as quais a Facilitrip realizou uso compartilhado de dados.</li>
                <li><strong>DIREITO À REVOGAÇÃO DO CONSENTIMENTO</strong>, nos termos da Lei.</li>
                <li><strong>DIREITO DE OPOSIÇÃO A UM TRATAMENTO DE DADOS PESSOAIS</strong>: Nas hipóteses de tratamento de dados pessoais, o titular de dados pessoais poderá apresentar à Facilitrip uma oposição, que será analisada junto ao cliente corporativo no que tange à participação deste titular na viagem ou no evento. Sendo este o caso, o titular de dados pessoais deverá ser informado.</li>
                <li>Se lhe enviarmos mensagens de publicidade eletrônica com base no seu consentimento ou de outra forma permitida pela lei aplicável, você poderá, a qualquer momento e de forma gratuita, retirar a sua autorização ou declarar a sua recusa.</li>
            </ul>

            <p>O titular dos dados pessoais poderá exercer estes direitos entrando em contato pelo meio fornecido no Item 12.</p>

            <h5>3. PRINCÍPIOS DE PRIVACIDADE E PROTEÇÃO DE DADOS</h5>
            <p>Nos termos da LGPD, a Facilitrip cumprirá com os seguintes princípios de proteção de dados pessoais quando do tratamento de dados pessoais:</p>
            <ul>
                <li><strong>FINALIDADE</strong>: A Facilitrip realizará o tratamento de dados pessoais apenas para propósitos legítimos, específicos, explícitos e informados ao titular de dados pessoais, sem possibilidade de tratamento posterior de forma incompatível com essas finalidades.</li>
                <li><strong>NECESSIDADE</strong>: O tratamento de dados pessoais realizado pela Facilitrip será limitado ao necessário para a realização de suas finalidades, com abrangência dos dados pertinentes, proporcionais e não excessivos em relação às finalidades do tratamento, no sentido de garantir a segurança e o conforto do titular de dados pessoais.</li>
                <li><strong>LIVRE ACESSO</strong>: A Facilitrip garantirá aos titulares de dados pessoais a consulta facilitada e gratuita sobre a forma e a duração do tratamento, bem como sobre a integralidade de seus dados.</li>
                <li><strong>QUALIDADE DOS DADOS</strong>: A Facilitrip garantirá aos titulares de dados pessoais a exatidão, clareza, relevância e atualização dos dados, de acordo com a necessidade e para o cumprimento da finalidade de seu tratamento.</li>
                <li><strong>TRANSPARÊNCIA</strong>: A Facilitrip garantirá aos titulares de dados pessoais informações claras, precisas e facilmente acessíveis sobre a realização do tratamento e os respectivos agentes de tratamento, respeitados os segredos comercial e industrial.</li>
                <li><strong>SEGURANÇA</strong>: A Facilitrip utilizará medidas técnicas e administrativas aptas a proteger os dados pessoais de acessos não autorizados e de situações acidentais ou ilícitas de destruição, perda, alteração, comunicação ou difusão.</li>
                <li><strong>PREVENÇÃO</strong>: A Facilitrip adotará medidas para prevenir a ocorrência de danos em virtude do tratamento de dados pessoais.</li>
                <li><strong>RESPONSABILIZAÇÃO E PRESTAÇÃO DE CONTAS</strong>: A Facilitrip demonstrará a adoção de medidas eficazes e capazes de comprovar a observância e o cumprimento das normas de proteção de dados pessoais e, inclusive, da eficácia dessas medidas.</li>
            </ul>

            <h5>4. COMO USAMOS OS DADOS PESSOAIS</h5>
            <p>Utilizamos os dados pessoais que coletamos conforme o contexto de nossa interação com você e as finalidades da nossa prestação de serviços. O tratamento dos seus dados pessoais pode ocorrer nos seguintes cenários:</p>
            <ul>
                <li>Permitir que a Facilitrip possa exercer a sua atividade, cumprindo o que foi contratado.</li>
                <li>Cumprimento de obrigação legal, regulatória ou administrativa.</li>
                <li>Com base no consentimento fornecido pelo titular dos dados.</li>
                <li>Proteção ao crédito.</li>
                <li>Garantir a segurança dos clientes em nossas operações e oferecer a melhor experiência de uso dos nossos serviços.</li>
            </ul>

            <h5>5. SEGURANÇA DOS DADOS PESSOAIS</h5>
            <p>A Facilitrip se compromete a aplicar as medidas técnicas, físicas e organizacionais adequadas para proteger os seus dados pessoais de acessos não autorizados e de situações acidentais ou ilícitas de destruição, perda, alteração, comunicação ou difusão.</p>

            <h5>6. COMPARTILHAMENTO DE DADOS PESSOAIS</h5>
            <p>Os dados pessoais coletados e armazenados pela Facilitrip podem ser compartilhados com:</p>
            <ul>
                <li>Clientes e parceiros comerciais, sempre garantindo a confidencialidade e o sigilo dessas informações.</li>
                <li>Entidades públicas ou privadas, em decorrência de obrigações legais, fiscais, regulatórias ou administrativas.</li>
                <li>Autoridades regulatórias ou outros terceiros, quando a divulgação for exigida por lei ou necessária para proteger os direitos da Facilitrip.</li>
            </ul>

            <h5>7. PRAZO DE RETENÇÃO DE DADOS</h5>
            <p>A Facilitrip manterá os seus dados pessoais somente pelo tempo que for necessário para cumprir as finalidades para as quais os coletamos, inclusive para efeitos de cumprimento de quaisquer obrigações legais, contratuais, de prestação de contas ou solicitações de autoridades competentes.</p>

            <h5>8. COMO EXERCER OS SEUS DIREITOS</h5>
            <p>Você pode exercer os direitos relativos aos seus dados pessoais entrando em contato conosco por meio dos nossos canais de comunicação indicados no Item 12.</p>

            <h5>9. ALTERAÇÕES NA POLÍTICA</h5>
            <p>Reservamo-nos o direito de modificar esta Política de Privacidade e Proteção de Dados Pessoais a qualquer momento, mediante publicação da versão atualizada em nosso site. Recomendamos que você consulte esta Política regularmente para manter-se informado sobre quaisquer alterações.</p>

            <h5>10. LEGISLAÇÃO E FORO</h5>
            <p>Esta Política será regida, interpretada e executada de acordo com as leis da República Federativa do Brasil, especialmente a Lei Geral de Proteção de Dados (Lei nº 13.709/2018) e o Marco Civil da Internet (Lei nº 12.965/2014), sendo competente o foro da Comarca de São Paulo, SP, para dirimir qualquer dúvida decorrente deste documento.</p>

            <h5>11. COOKIES</h5>
            <p>Utilizamos cookies para garantir a funcionalidade e otimização do nosso site e de nossos serviços. Para saber mais sobre nossa utilização de cookies, consulte nossa Política de Cookies.</p>

            <h5>12. CANAL DE COMUNICAÇÃO</h5>
            <p>Para exercer seus direitos ou se tiver dúvidas sobre a Política de Privacidade e Proteção de Dados Pessoais da Facilitrip, entre em contato através dos seguintes canais:</p>
            <ul>
                <li><strong>E-mail:</strong> contato@facilitrip.com.br</li>
                <li><strong>WhatsApp:</strong> (11) 91602-1020</li>
                <li><strong>Endereço:</strong> Rua Franca Pinto, 619 – Vila Mariana – São Paulo/SP</li>
            </ul>
        </div>
      </div>
      <div class="modal-footer">
        <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button> -->
        <button type="button" class="btn btn-success" id="aceito_privacidade">Aceitar</button>
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')
<script>
    verificacao();
    function verificacao(){
        
        var cliente = $('input[name="id_cliente"]').val();
        var endereco = $('input[name="id_endereco"]').val();
        var retirada = $('input[name="id_retirada"]').val();
        var frete = $('input[name="tipo_frete"]').val();

        console.log("aaaa", frete);
        if(cliente){
            $("#2etapa input, #3etapa button").prop("disabled", false);
            $("#2etapa").css("opacity", "1");
            $("#3etapa input, #3etapa button").prop("disabled", true);
            $("#3etapa").css("opacity", "0.5");

            if(frete){
                if(frete != 'retirar_loja'){
                    if(endereco){
                        $("#3etapa input, #3etapa button").prop("disabled", false);
                        $("#3etapa").css("opacity", "1");
                    }
                    else{
                        $("#3etapa input, #3etapa button").prop("disabled", true);
                        $("#3etapa").css("opacity", "0.5");
                    }
                }
                else{
                    if(retirada){
                        $("#3etapa input, #3etapa button").prop("disabled", false);
                        $("#3etapa").css("opacity", "1");
                    }
                    else{
                        $("#3etapa input, #3etapa button").prop("disabled", true);
                        $("#3etapa").css("opacity", "0.5");
                    }
                }
            }
        }
        else{
            $("#2etapa input, #3etapa button").prop("disabled", true);
            $("#2etapa").css("opacity", "0.5");
            $("#3etapa input, #3etapa button").prop("disabled", true);
            $("#3etapa").css("opacity", "0.5");
        }

        $('#bnt-finalizar').prop('disabled', true);
    }
</script>
<script>

$('#cpf').on('change', function() {

    var cpfInput = this.value;

    if (validaCPF(cpfInput)) { 

        return true

    } else {

        swal({
            title: "CPF inválido!",
            icon: "error",
            }).then(function() {
        
                $('#cpf').val('');
            });
    }
});

function validaCPF(cpf) {
    var Soma = 0
    var Resto

    var strCPF = String(cpf).replace(/[^\d]/g, '')

    if (strCPF.length !== 11)
    return false

    if ([
    '00000000000',
    '11111111111',
    '22222222222',
    '33333333333',
    '44444444444',
    '55555555555',
    '66666666666',
    '77777777777',
    '88888888888',
    '99999999999',
    ].indexOf(strCPF) !== -1)
    return false

    for (i=1; i<=9; i++)
    Soma = Soma + parseInt(strCPF.substring(i-1, i)) * (11 - i);

    Resto = (Soma * 10) % 11

    if ((Resto == 10) || (Resto == 11)) 
    Resto = 0

    if (Resto != parseInt(strCPF.substring(9, 10)) )
    return false

    Soma = 0

    for (i = 1; i <= 10; i++)
    Soma = Soma + parseInt(strCPF.substring(i-1, i)) * (12 - i)

    Resto = (Soma * 10) % 11

    if ((Resto == 10) || (Resto == 11)) 
    Resto = 0

    if (Resto != parseInt(strCPF.substring(10, 11) ) )
    return false

    return true
}

    $("body").on('change', '#cidade_retirada', function (e) {
        e.preventDefault();
        var cidade = $(this).val();

        console.log(cidade);

        var url = '{{ route("site.bairros", ["cidade" => ":cidade"]) }}';
        url = url.replace(':cidade', cidade);
        $.get(url, function (data) {
            $('#bairros_retirada').html(data);
        });
    });

    $("body").on('change', '#bairro', function (e) {
        e.preventDefault();
        var bairro = $(this).val();
        var id = '{{$pedido->id}}';

        console.log(cidade);

        var url = '{{ route("site.pagamento.unidadeRetirada", ["id" => ":id", "bairro" => ":bairro"]) }}';
        url = url.replace(':id', id).replace(':bairro', bairro);
        $.get(url, function (data) {
            $('.unidade_selecionada').css('display', 'block');
            $('.selecionar_unidade').css('display', 'none');
            $('#unidade').val(data.nome_franquia);
            $('input[name="id_retirada"]').val(data.id);

            verificacao();
        });
    });
    function MudarUnidade(){
        $('.unidade_selecionada').css('display', 'none');
        $('.selecionar_unidade').css('display', 'block');
    }
    function esconder(){
        $(".pop-up").css("display", "none");
    }
    esconder();
    document.addEventListener('DOMContentLoaded', (event) => {
        const radioPessoaFisica = document.getElementById('flexRadioDefault1');
        const radioPessoaJuridica = document.getElementById('flexRadioDefault2');
        const cpf = document.querySelector('.cpf');
        const cnpj = document.querySelector('.cnpj');
        const data_nascimento = document.querySelector('.data_nascimento');

        radioPessoaJuridica.addEventListener('change', function() {
            if (this.checked) {
                cnpj.style.display = 'block';
                cpf.style.display = 'none';
                data_nascimento.style.display = 'none';
            }
        });

        radioPessoaFisica.addEventListener('change', function() {
            if (this.checked) {
                cnpj.style.display = 'none';
                cpf.style.display = 'block';
                data_nascimento.style.display = 'block';
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
    const toggleEndereco = document.getElementById('toggleEndereco');
    const camposEndereco = document.getElementById('camposEndereco');

    toggleEndereco.addEventListener('change', function() {
        if (toggleEndereco.checked) {
            camposEndereco.style.display = 'none';
        } else {
            camposEndereco.style.display = 'block';
        }
    });
});
</script>
<script>
    $('#formStore').submit(function(e) {
        e.preventDefault();
        var errorContainer = $('#errorContainer');

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(data) {
                // swal({
                //     title: "Parabéns",
                //     text: "Login realizado com sucesso!",
                //     icon: "success",
                // }).then(function() {
                    $.ajax({
                        type: 'GET',
                        url: '{{route("site.pagamento.storeLoginPedido", $pedido->id)}}',
                        data: {},
                        success: function(data) {
                            console.log("Segunda requisição executada com sucesso.");
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            var response = JSON.parse(xhr.responseText);
                            if (response.error) {
                                // Atualize o conteúdo do elemento de erro
                                errorContainer.html(response.error);
                                
                            } else {
                                errorContainer.html('Ocorreu um erro desconhecido na segunda requisição.');
                            }
                        }
                    });
                // });
            },
            error: function(xhr, status, error) {
                var response = JSON.parse(xhr.responseText);
                if (response.error) {
                    // Atualize o conteúdo do elemento de erro
                    errorContainer.html(response.error);
                } else {
                    errorContainer.html('Ocorreu um erro desconhecido.');

                }
            }
        });
    });

$("#formCriarConta").submit(function (e) {
    e.preventDefault();
    $("span.error").remove();
    $.ajax({
        type: "POST",
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function (data) {
            $.ajax({
                type: 'GET',
                url: '{{route("site.pagamento.storeLoginPedido", $pedido->id)}}',
                data: {},
                success: function(data) {
                    console.log("Segunda requisição executada com sucesso.");
                    location.reload();
                },
                error: function (err) {
                    console.log(err);

                    if (err.status == 422) { // when status code is 422, it's a validation issue
                        console.log(err.responseJSON);
                        $('#success_message').fadeIn().html(err.responseJSON.message);
                        // you can loop through the errors object and show it to the user
                        console.warn(err.responseJSON.errors);
                        // display errors on each form field
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error" style="color: red;">' + error[0] +
                                '</span>'));
                        });
                    }
                }
            });
        },
        error: function (err) {
            console.log(err);

            if (err.status == 422) { // when status code is 422, it's a validation issue
                console.log(err.responseJSON);
                $('#success_message').fadeIn().html(err.responseJSON.message);
                // you can loop through the errors object and show it to the user
                console.warn(err.responseJSON.errors);
                // display errors on each form field
                $.each(err.responseJSON.errors, function (i, error) {
                    var el = $(document).find('[name="' + i + '"]');
                    el.after($('<span class="error" style="color: red;">' + error[0] +
                        '</span>'));
                });
            }
        }
    });
});

    $("body").on('click', '.login', function(e) {
        e.preventDefault();
        $('#modal-login').modal('show');
    });
    $("body").on('click', '#aceito_privacidade', function(e) {
        e.preventDefault();
        document.getElementById("validationFormCheck").checked = true;
        $('#privacidade').modal('hide');
    });
    $("body").on('click', '#aceito_contrato', function(e) {
        e.preventDefault();
        document.getElementById("validationFormCheck2").checked = true;
        $('#contrato_locacao').modal('hide');
    });

    $("body").on('click', '.abrirEndereco', function(e) {
        e.preventDefault();
        
        var tipo = $(this).data('tipo');
        var id = '{{ $pedido->id }}';
        
        var devolucao = $("input[name='devolucao']");
        if (devolucao.is(':checked')) {
            tipo = 'dois';
        }
        
        var url = '{{ route("site.pagamento.storeEndereco", ["id" => ":id", "idEndereco" => ":idEndereco", "tipo" => ":tipo"]) }}';
        url = url.replace(':id', id).replace(':idEndereco', 0).replace(':tipo', tipo);
        
        $('#modalEndereco').modal('show');
        $("#formEndereco").attr('action', url);
    });

    $("#formEndereco").submit(function(e) {
        e.preventDefault();

        $("span.error").remove();

        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response) {
                $('#endereco-container').html(response.enderecoView);
                $('#outra-container').html(response.outraView);
                $("#modalEndereco").modal('hide');
                // $("#viewEndereco").html(data);
                $("input[name='frete']").val(response.valor_frete);
                var freteTxt = document.querySelector('#frete');
                freteTxt.innerHTML = `${getMoney(response.valor_frete)}<br>`;
                $("#formEndereco")[0].reset();
                $('input[name="id_endereco"]').val('tem');
                $(".disabled").remove();

                verificacao();
                calcTotal();

            },
            error: function(err) {
                console.log(err);

                if (err.status == 422) {
                    if(err.responseJSON.error === 'cep') {
                        var el = $(document).find('[name="cep"]');
                        el.after($('<span class="error" style="color: red;">' + err.responseJSON.msg + '</span>'));
                    }
                    else{
                        $('#success_message').fadeIn().html(err.responseJSON.message);
                        // you can loop through the errors object and show it to the user
                        console.warn(err.responseJSON.errors);
                        // display errors on each form field
                        $.each(err.responseJSON.errors, function (i, error) {
                            var el = $(document).find('[name="' + i + '"]');
                            el.after($('<span class="error" style="color: red;">' + error[0] +
                                '</span>'));
                        });
                    }
                }
            }
        });
    });
    $("#formupdateEndereco").submit(function (e) {
        e.preventDefault();
        
        $("span.error").remove();

        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response) {
                    $('#endereco-container').html(response.enderecoView);
                    $('#outra-container').html(response.outraView);
                    $("#modalEndereco").modal('hide');
                    $("#formupdateEndereco")[0].reset();
                    $('input[name="id_endereco"]').val('tem');
                    $(".disabled").remove();

                    verificacao();
            },
            error: function (xhr, status, error) {
                console.log(err);

                if (err.status == 422) { // when status code is 422, it's a validation issue
                    console.log(err.responseJSON);
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    // you can loop through the errors object and show it to the user
                    console.warn(err.responseJSON.errors);
                    // display errors on each form field
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="' + i + '"]');
                        el.after($('<span class="error" style="color: red;">' + error[0] +
                            '</span>'));
                    });
                }

            }
        });
    });

    $("#formCupom").submit(function(e) {
        e.preventDefault();

        $("span.error").remove();
        $("span.success").remove();

        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(data) {
                $("span.error").remove();
                $("#formCupom")[0].reset();
                $(".disabled").remove();
                $("#formCupom").append('<span class="success" style="font-size: 12px; color: green">Cupom aplicado com sucesso!</span>');
                console.log(data);
                $('input[name="valor_total_produto"]').val("{{$pedido->valor_total_produtos}}");
                if (data.modalidade == 'frete'){
                    var frete =  parseFloat($('input[name="frete"]').val());

                    if (data.tipo == 'porcentagem'){
                        var porc = (data.valor/100) * frete;

                        var desconto_frete = frete - porc;

                        var valor_desconto = porc;
                    }
                    else if(data.modalidade == 'real'){
                        var desconto_frete = frete - data.valor; 

                        var valor_desconto = data.valor;
                    }

                    var freteTxt = document.querySelector('#frete');
                    freteTxt.innerHTML = ` <s>${getMoney(frete)}</s><br>
                    ${getMoney(desconto_frete)}`;

                    $('input[name="frete"]').val(desconto_frete);

                }
                else if (data.modalidade == 'produtos'){
                    
                    var valor_total_produto =  parseFloat($('input[name="valor_total_produto"]').val());
                    if (data.tipo == 'porcentagem'){
                        var porc = (data.valor/100) * valor_total_produto;

                        var desconto = valor_total_produto - porc;

                        var valor_desconto = porc;
                    }
                    else if(data.tipo == 'real'){
                        var desconto = valor_total_produto - data.valor; 

                        var valor_desconto = data.valor;
                    }

                    var valor_total_produtoTxt = document.querySelector('#valor_total_produto');
                    valor_total_produtoTxt.innerHTML = ` <s>${getMoney(valor_total_produto)}</s><br>
                    ${getMoney(desconto)}`;

                    $('input[name="valor_total_produto"]').val(desconto);

                }
                
                $('input[name="valor_desconto"]').val(valor_desconto);
                $('input[name="cupom"]').val(data.codigo);

                calcTotal();
            },
            error: function(xhr, status, error) {
                console.log("erro");
                $("span.success").remove();
                var errorMessage = xhr.responseJSON ? xhr.responseJSON.error : 'Erro ao aplicar o cupom';
                $("#formCupom").append('<span class="error" style="font-size: 12px; color: red">' + errorMessage + '</span>');
            }
        });
    });

    $("body").on('change', '.devolucao', function(e) {
        if (!this.checked){
            $("#devolucao_endereco").css("display", "block");
        } else {
            $("#devolucao_endereco").css("display", "none");
        }
    });

    $("body").on('change', '#id_endereco', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var idEndereco = $(this).data('idendereco');
        var tipo = $(this).data('tipo');

        var devolucao = $("input[name='devolucao']");
        if (devolucao.is(':checked')) {
            tipo = 'dois';
        }
        
        var url = '{{ route("site.pagamento.storeEndereco", ["id" => ":id", "idEndereco" => ":idEndereco", "tipo" => ":tipo"]) }}';
        url = url.replace(':id', id).replace(':idEndereco', idEndereco).replace(':tipo', tipo);
        console.log(idEndereco);
        $.get(url, function(data) {
            $("#modalEndereco").modal('hide');
            $('input[name="id_endereco"]').val('tem');
            verificacao();
        });
        devolucao.attr('data-idendereco', idEndereco);
    });
    $("body").on('change', '.hora_entrega_de', function(e) {
        e.preventDefault();
        var itens = $(this).data('itens');
        var hora_entrega_de = $(this).val();
        var alert_hora = document.querySelector('#alert_hora');
        alert_hora.innerHTML = ``;

        var minHora = "08:00";
        var maxHora = "16:00";
        if (hora_entrega_de < minHora || hora_entrega_de > maxHora) {
            alert_hora.innerHTML = `A hora de entrega deve estar entre 08:00 e 16:00.`;
            $(this).val('');
            return;
        }
        if (hora_entrega_de) {
            var horaRetiradaDe = new Date("2000-01-01T" + hora_entrega_de + "Z");
            horaRetiradaDe.setHours(horaRetiradaDe.getHours() + 4); 
            
            var hora_entrega = $('#hora_entrega_ate-' + itens);
            var horaRetiradaAte = ("0" + horaRetiradaDe.getHours()).slice(-2) + ":" + ("0" + horaRetiradaDe.getMinutes()).slice(-2); 
            
            hora_entrega.val(horaRetiradaAte); 
            $('#hora_entrega_ate_hidden-' + itens).val(horaRetiradaAte);
        }
    });

    $("body").on('change', '.hora_devolucao_de', function(e) {
        e.preventDefault();
        var itens = $(this).data('itens');
        var hora_devolucao_de = $(this).val();
        var alert_hora = document.querySelector('#alert_hora');
        alert_hora.innerHTML = ``;

        var minHora = "08:00";
        var maxHora = "16:00";
        if (hora_devolucao_de < minHora || hora_devolucao_de > maxHora) {
            alert_hora.innerHTML = `A hora de devolução deve estar entre 08:00 e 16:00.`;
            $(this).val('');
            return;
        }

        if (hora_devolucao_de) {
            var horaRetiradaDe = new Date("2000-01-01T" + hora_devolucao_de + "Z");
            horaRetiradaDe.setHours(horaRetiradaDe.getHours() + 4); 
            
            var hora_devolucao = $('#hora_devolucao_ate-' + itens);
            var horaRetiradaAte = ("0" + horaRetiradaDe.getHours()).slice(-2) + ":" + ("0" + horaRetiradaDe.getMinutes()).slice(-2); 
            
            hora_devolucao.val(horaRetiradaAte); 
            $('#hora_devolucao_ate_hidden-' + itens).val(horaRetiradaAte);
        }
    });
    $("body").on('change', '#id_endereco_devolucao', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var idEndereco = $(this).data('idendereco');
        var tipo = $(this).data('tipo');
        var url = '{{ route("site.pagamento.storeEndereco", ["id" => ":id", "idEndereco" => ":idEndereco", "tipo" => ":tipo"]) }}';
        url = url.replace(':id', id).replace(':idEndereco', idEndereco).replace(':tipo', tipo);
        console.log(idEndereco);
        $.get(url, function(data) {
            $("#modalEndereco").modal('hide');
            $('input[name="id_endereco"]').val(data.id);
            verificacao();
        });
    });
    $("body").on('change', '#id_forma_pagamento', function(e) {

        e.preventDefault();
        $('#error-list').empty();
        $('#error-message-box').addClass('d-none');
        var id = $(this).data('id');
        var idformapagamento = $(this).data('idformapagamento');
        var url = '{{ route("site.pagamento.mudarFormaPagamento", ["id" => ":id", "idFormaPagamento" => ":idformapagamento"]) }}';

        if (idformapagamento == 2) {
            $(".card-dados-cartao").removeClass('d-none');
        } else {
            $(".card-dados-cartao").addClass('d-none');
        }

        url = url.replace(':id', id).replace(':idformapagamento', idformapagamento);
        console.log('id', idformapagamento);

        $.get(url, function(data) {
            console.log("forma de pagamento salvo")
        });

    });
    $("body").on('change', '#validationFormCheck, #validationFormCheck2', function(e) {
        var bothChecked = $('#validationFormCheck').prop('checked') && $('#validationFormCheck2').prop('checked');
        $('#bnt-finalizar').prop('disabled', !bothChecked);
    });
    $("body").on('change', '#envio', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var frete = $(this).data('frete');
        var url = '{{ route("site.pagamento.mudarFrete", ["id" => ":id", "frete" => ":frete"]) }}';
        url = url.replace(':id', id).replace(':frete', frete);

        $('input[name="tipo_frete"]').val(frete);
        
        var freteTxt = document.querySelector('#frete');
        console.log(frete);

        $.get(url, function(data) {
            console.log(data);
            freteTxt.innerHTML = `${getMoney(data)}`;
            const toggleEndereco = document.getElementById('toggleEndereco');
            $("input[name='frete']").val(data);
            calcTotal();
            var cont = '{{$pedido->itens->count()}}';

            $('.frete-normal-loja').css('display', 'none');
            $('.frete-normal-devolucao').css('display', 'block');
            $('.frete-normal-entrega').css('display', 'block');

            if (frete === 'economico') {
                for (var x = 0; x <= cont; x++) {
                    var entrega = document.querySelector('#hora_entrega-' + x);
                    var devolucao = document.querySelector('#hora_devolucao-' + x);
                    if (entrega && devolucao) {
                        entrega.style.display = 'none';
                        devolucao.style.display = 'none';
                    }
                }
                $('#camposEndereco').css('display', 'none');
                $('#caixa').css('display', 'block');
                toggleEndereco.checked = true;
            } else if (frete === 'expresso') {
                for (var x = 0; x <= cont; x++) {
                    var entrega = document.querySelector('#hora_entrega-' + x);
                    var devolucao = document.querySelector('#hora_devolucao-' + x);
                    if (entrega && devolucao) {
                        entrega.style.display = 'block';
                        devolucao.style.display = 'block';
                    }
                }
                $('#camposEndereco').css('display', 'none');
                $('#caixa').css('display', 'block');
                toggleEndereco.checked = true;
            } else if (frete === 'retirar_loja') {
                $('.frete-normal-loja').css('display', 'block');
                $('.frete-normal-devolucao').css('display', 'none');
                $('.frete-normal-entrega').css('display', 'none');

                $('#camposEndereco').css('display', 'block');
                $('#caixa').css('display', 'none');
                toggleEndereco.checked = false;

                for (var x = 0; x <= cont; x++) {
                    var entrega = document.querySelector('#hora_entrega-' + x);
                    var devolucao = document.querySelector('#hora_devolucao-' + x);
                    if (entrega && devolucao) {
                        entrega.style.display = 'block';
                        devolucao.style.display = 'block';
                    }
                }
            }
        });
    });
    
$("body").on('click', '#bnt-finalizar', function(e) {
    e.preventDefault();

    const horariosEntrega = document.querySelectorAll('input[name^="entrega[horario_entrega]"]:checked');
    const horariosDevolucao = document.querySelectorAll('input[name^="entrega[horario_devolucao]"]:checked');
    var errorContainerFinalizacao = $('#errorContainerFinalizacao');
    errorContainerFinalizacao.html(' ');
    if (horariosEntrega.length === 0 || horariosDevolucao.length === 0) {
        errorContainerFinalizacao.html('Por favor, selecione pelo menos um horário de retirada e devolução.');
        return false;
    }

    var idformapagamento = $(this).data('idformapagamento');

    if (idformapagamento == 2) {
        validatePaymentInfos();
    }

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var formData = getRequestPayload(idformapagamento);

    $.ajax({
        type: "POST",
        url: "{{ route('site.pagamentos.pagamento') }}",
        data: JSON.stringify(formData),
        contentType: 'application/json',
        success: function(response) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            var nome_receber = $('input[name="nome_receber"]').val();
            var telefone_receber = $('input[name="telefone_receber"]').val();
            var observacao = $('input[name="observacao"]').val();
            var valor_desconto = $('input[name="valor_desconto"]').val();

            var formFinalizar = new FormData($('#formFinalizar')[0]);
            formFinalizar.append('id', '{{ $pedido->id}}');
            formFinalizar.append('nome_receber', nome_receber);
            formFinalizar.append('telefone_receber', telefone_receber);
            formFinalizar.append('observacao', observacao);
            formFinalizar.append('valor_desconto', valor_desconto);
            formFinalizar.append('_token', csrfToken);
            var idformapagamento = @json($pedido->id_forma_pagamento);
            console.log('response:', response)
                swal({
                    title: "Parabéns",
                    text: "Pagamento efetuado com sucesso!",
                    icon: "success",
                }).then(function() {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('site.pagamento.finalizar') }}",
                        data: formFinalizar,
                        processData: false,
                        contentType: false,
                        success: function(data) {
                            console.log('data:', data)
                            window.location.href = data.url;
                        },
                        error: function(err, error) {
                            console.error('AJAX Error: ' + error);
                            var errorContainerFinalizacao = $('#errorContainerFinalizacao');
                            if(err.responseJSON.error === 'horario') {
                                errorContainerFinalizacao.html(err.responseJSON.msg);
                            }
                        }
                    });
                });


        },
        error: function(xhr, status, error) {
            console.error(error);
            $('#error-list').empty();
            $('#error-message-box').removeClass('d-none'); 
            
            if (xhr.status === 500) {
                $('#error-list').append('<li>Oops! Ocorreu um erro no servidor. Tente novamente mais tarde.</li>');
                $('#error-message-box').removeClass('d-none'); 
                swal({
                    title: "Oops!",
                    text: "Ocorreu um erro no servidor. Tente novamente mais tarde.",
                    icon: "error",
                });
            } else {
                let errorMessage = xhr.responseJSON && xhr.responseJSON.errors 
                ? Object.values(xhr.responseJSON.errors).flat().join('<li></li>')
                : "Ocorreu um erro em sua transação, tente novamente mais tarde!";
                
                $('#error-list').append('<li>' + errorMessage + '</li>');
            }
            $('html, body').animate({
                scrollTop: $('#forma-pagamento-card').offset().top
            }, 500);
        }
    });
});
// $(document).ready(function() {
//     $("body").on('click', '#bnt-finalizar', function(e) {
//         e.preventDefault();

//         var idformapagamento = $(this).data('idformapagamento');
//         var csrfToken = $('meta[name="csrf-token"]').attr('content');
//         var nome_receber = $('input[name="nome_receber"]').val();
//         var telefone_receber = $('input[name="telefone_receber"]').val();
//         var observacao = $('input[name="observacao"]').val();
//         var valor_desconto = $('input[name="valor_desconto"]').val();

//         var formFinalizar = new FormData($('#formFinalizar')[0]);
//         formFinalizar.append('id', '{{ $pedido->id }}');
//         formFinalizar.append('nome_receber', nome_receber);
//         formFinalizar.append('telefone_receber', telefone_receber);
//         formFinalizar.append('observacao', observacao);
//         formFinalizar.append('valor_desconto', valor_desconto);
//         formFinalizar.append('_token', csrfToken);

//         var idformapagamento = @json($pedido->id_forma_pagamento);
//             $.ajax({
//                 type: "POST",
//                 url: "{{ route('site.pagamento.finalizar') }}",
//                 data: formFinalizar,
//                 processData: false,
//                 contentType: false,
//                 success: function(response) {
//                     console.log('data:', data)
//                     window.location.href = data.url;
//                 },
//                 error: function(err, error) {
//                     console.error('AJAX Error: ' + error);
//                     var errorContainerFinalizacao = $('#errorContainerFinalizacao');
//                     if(err.responseJSON.error === 'horario') {
//                         errorContainerFinalizacao.html(err.responseJSON.msg);
//                     }
//                 }
//             });
//     });
// });


    function calcTotal() {
        var frete = parseFloat($("input[name='frete']").val());
        var valor_produto = parseFloat($("input[name='valor_total_produto']").val());

        var valorTotal = frete + valor_produto;

        var valorTotalDiv = document.querySelector('#valor_total');
        var valorTotalHidden = document.querySelector('#valor_total_cartao');

        valorTotalDiv.innerHTML = `${getMoney(valorTotal)}`;

        $('#valor_total_cartao').val(getMoney(valorTotal));
    }

    calcTotal();

    function validatePaymentInfos(){
    $(".form-control").removeClass("is-invalid");

        var isValid = true;
        $(".required").each(function() {
            if (!$(this).val().trim()) {
                isValid = false;
                $(this).addClass("is-invalid");
            }
        });

        var usarMesmoEndereco = $("#toggleEndereco").prop("checked");
        if (!usarMesmoEndereco) {
            $("#camposEndereco .required").each(function() {
                if (!$(this).val().trim()) {
                    isValid = false;
                    $(this).addClass("is-invalid");
                }
            });
        }
        
        if (!isValid) {
            return;
            }
    }

    function getRequestPayload(tipoOperacao) {

        var cliente = @json($pedido->cliente);
        var pedido = @json($pedido);
        var dados = cliente.dados;
        var enderecoPedido = @json($pedido->endereco_entrega);
        

        formData = {};

        if (pedido.id_forma_pagamento == 2) {
            var usarMesmoEndereco = $("#toggleEndereco").prop("checked");
            console.log('usarMesmoEndereco: ' + usarMesmoEndereco)
            let expDate = $("#expDateCartao").val()
            let installments = $("#installments").val()
            let [expMonth, expYear] = expDate.split('/');
            if (usarMesmoEndereco) {
                formData = {
                    idPedido: pedido.id,
                    tipoPagamento: 'cartao',
                    customer_id: dados.id_gateway,
                    items: [{
                        amount: $("#valor_total_cartao").val(),
                        description: "Pedido Facilitrip",
                        quantity: 1,
                        code: "001"
                    }],
                    payments: [{
                        credit_card: {
                            card: {
                                billing_address: {
                                    line_1: enderecoPedido.endereco,
                                    zip_code: enderecoPedido.cep,
                                    city: enderecoPedido.cep,
                                    state: enderecoPedido.estado,
                                    country: enderecoPedido.pais
                                },
                                number: $("#numeroCartao").val(),
                                holder_name: $("#nomeCartao").val(),
                                exp_month: expMonth,
                                exp_year: expYear,
                                cvv: $("#ccvCartao").val()
                            },
                            operation_type: "auth_and_capture",
                            installments: installments,
                            statement_descriptor: "AVENGERS"
                        },
                        payment_method: "credit_card"
                    }]
                }
            }else{
                formData = {
                    idPedido: pedido.id,
                    tipoPagamento: 'cartao',
                    customer_id: dados.id_gateway,
                    items: [{
                        amount: $("#valor_total_cartao").val(),
                        description: "Pedido Facilitrip",
                        quantity: 1,
                        code: "001"
                    }],
                    payments: [{
                        credit_card: {
                            card: {
                                billing_address: {
                                    line_1: $("#endereco").val(),
                                    zip_code: $("#cep").val(),
                                    city: $("#cidade").val(),
                                    state: $("#estado").val(),
                                    country: $("#pais").val()
                                },
                                number: $("#numeroCartao").val(),
                                holder_name: $("#nomeCartao").val(),
                                exp_month: expMonth,
                                exp_year: expYear,
                                cvv: $("#ccvCartao").val()
                            },
                            operation_type: "auth_and_capture",
                            installments: installments ?? 1,
                            statement_descriptor: "AVENGERS"
                        },
                        payment_method: "credit_card"
                    }]
                };
            }
           
        }else {
            let valorTotal = parseFloat($("#valor_total_cartao").val().replace(',', '.')) * 100;

            formData = {
                idPedido: pedido.id,
                tipoPagamento: 'pix',
                customer_id: dados.id_gateway,
                items: [{
                    amount: valorTotal, 
                    description: "Pedido Facilitrip",
                    quantity: 1,
                    code: "001"
                }],
                payments: [{
                    Pix: {
                        expires_in: 3600
                    },
                    payment_method: "pix"
                }]
            }
        }

        return formData;
    }

    function createGatewayClient() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var urlClienteGateway = '{{ route("site.cliente.create") }}';

        var cliente = @json($pedido->cliente);
        var dados = cliente.dados;

        var documentType = dados.cpf ? 'cpf' : 'cnpj';
        var document = (dados.cpf || dados.cnpj).replace(/[\.\-]/g, '');
        var type = dados.cpf ? 'individual' : 'corporation';
        var cleanPhoneNumber = dados.celular.replace(/[\s-]/g, '');
        var arrayCliente = {
            "name": cliente.name,
            "email": cliente.email,
            "document": document,
            "document_type": documentType,
            "type": type,
            "phones": {
                "home_phone": {
                   "area_code": cleanPhoneNumber.substring(1, 3),
                    "number": cleanPhoneNumber.substring(3)
                },
                "mobile_phone": {
                    "country_code": "55",
                    "area_code": cleanPhoneNumber.substring(1, 3),
                    "number": cleanPhoneNumber.substring(3)
                }
            }
        };

        $.ajax({
            type: "POST",
            url: urlClienteGateway,
            data: JSON.stringify(arrayCliente),
            contentType: 'application/json',
            success: function(data) {
                console.log('cusGateway: ' + data);
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    function buscaCep(cep) {
        $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function (dados) {
        if (dados.erro) {
            var el = $(document).find('.cep-input');
            el.after('<span class="error" style="color: red;">CEP não encontrado!</span>');
        } else {
            $("input[name='endereco']").val(dados.logradouro);
            $("input[name='bairro']").val(dados.bairro);
            $("input[name='cidade']").val(dados.localidade);
            $("input[name='estado']").val(dados.uf);
        }
        }).fail(function () {
            alert("Erro ao buscar CEP. Tente novamente.");
        });
    }
    $("body").on('change', '.cep-input', function() {
        buscaCep($(this).val())
    });

    $("body").on('change', '.devolucao', function(e) {
        if (!this.checked){
            $("#devolucao_endereco").css("display", "block");
        } else {
            $("#devolucao_endereco").css("display", "none");
        }
    });
    
</script>
@endsection