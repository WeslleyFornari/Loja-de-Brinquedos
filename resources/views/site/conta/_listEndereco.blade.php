@if($pedido->id_cliente)
@forelse($pedido->cliente?->enderecos as $endereco)
@if($endereco->numero)
<div class="form-check mt-sm-5 mb-sm-3" @if (!entrega_carrinho($endereco)) style="opacity: 0.5" @endif>
    @if (entrega_carrinho($endereco)) 
    <input class="form-check-input" type="radio" name="id_endereco" id="id_endereco" @if ($endereco->id === $pedido->id_endereco_entrega) checked @endif data-id="{{$pedido->id}}" data-idendereco="{{$endereco->id}}" data-tipo="entrega">
    @endif
    <label class="form-check-label" for="endereco">
        {{$endereco->apelido}}<br>
        {{$endereco->enderecoCompleto()}} <br>
        {{$endereco->enderecoCompleto2()}}
    </label>
</div>
@else
<form action="{{route('site.pagamento.updateEndereco', ['id' => $pedido->id, 'idEndereco' => $endereco->id])}}" id="formupdateEndereco" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
    @csrf
    @method('PUT')
<div class="row">
    <div class="col-12">
        <!-- <input type="text" class="form-control" name="cep" id="cep"> -->
        <label for="" class="title-cadastro">CEP*</label>
            <div class="input-group ">
            <input type="text" class="form-control cepMask border-radius-bottom-end-0 cep-input" name="cep" id="buscaCep" value="{{$endereco->cep}}" required>
            <button class="btn botaocep mb-0" type="button" >  
                <i class="fa fa-search"></i>
            </button>
        </div>
    </div>
    <div class="col-sm-12 col-12">
        <label for="">Endereço*</label>
        <input type="text" class="form-control" name="endereco" value="{{$endereco->endereco}}" required>
    </div>
    <div class="col-sm-9 col-12">
        <label for="">Bairro*</label>
        <input type="text" class="form-control" name="bairro" value="{{$endereco->bairro}}" required>
    </div>
    <div class="col-sm-3 col-12">
        <label for="">Número*</label>
        <input type="text" class="form-control" name="numero" required>
    </div>
    <div class="col-sm-5 col-12">
        <label for="">Cidade*</label>
        <input type="text" class="form-control" name="cidade" value="{{$endereco->cidade}}" required>
    </div>
    <div class="col-sm-3 col-12">
        <label for="">Estado*</label>
        <input type="text" class="form-control" name="estado" value="{{$endereco->estado}}" required>
    </div>
    <div class="col-sm-4 col-12">
        <label for="">País*</label>
        <input type="text" class="form-control" name="pais" value="{{$endereco->pais}}" required>
    </div>
    <div class="col-sm-6 col-12">
        <label for="">Complemento</label>
        <input type="text" class="form-control" name="complemento">
    </div>
    <div class="col-sm-6 col-12">
        <label for="">Apelido*</label>
        <input type="text" class="form-control" name="apelido" placeholder="ex. Trabalho" required>
    </div>
</div>
<div class="row justify-content-end col-12 mt-4">
    <div class="col-6">
        <button class="bnt-finalizar-compra w-100" style="font-size: 15px; padding: 10px">Salvar</button>
    </div>
</div>
</form>
@endif
@empty
<form action="{{route('site.pagamento.storeEndereco', ['id' => $pedido->id, 'idEndereco' => 0, 'tipo' => 'dois'])}}" id="formEndereco" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
        @csrf
<div class="row">
    <div class="col-12">
        <!-- <input type="text" class="form-control" name="cep" id="cep"> -->
        <label for="" class="title-cadastro">CEP*</label>
            <div class="input-group ">
            <input type="text" class="form-control cepMask border-radius-bottom-end-0 cep-input" name="cep" id="buscaCep" required>
            <button class="btn botaocep mb-0" type="button" >  
                <i class="fa fa-search"></i>
            </button>
        </div>
        <div class="text-decoration-underline ">
            <a a href="https://buscacepinter.correios.com.br/app/endereco/index.php" target="_blank">Não sei meu CEP</a>
        </div>
    </div>
    <div class="col-sm-12 col-12">
        <label for="">Endereço*</label>
        <input type="text" class="form-control" name="endereco" required>
    </div>
    <div class="col-sm-9 col-12">
        <label for="">Bairro*</label>
        <input type="text" class="form-control" name="bairro" required>
    </div>
    <div class="col-sm-3 col-12">
        <label for="">Número*</label>
        <input type="text" class="form-control" name="numero" required>
    </div>
    <div class="col-sm-5 col-12">
        <label for="">Cidade*</label>
        <input type="text" class="form-control" name="cidade" required>
    </div>
    <div class="col-sm-3 col-12">
        <label for="">Estado*</label>
        <input type="text" class="form-control" name="estado" required>
    </div>
    <div class="col-sm-4 col-12">
        <label for="">País*</label>
        <input type="text" class="form-control" name="pais" required>
    </div>
    <div class="col-sm-6 col-12">
        <label for="">Complemento</label>
        <input type="text" class="form-control" name="complemento">
    </div>
    <div class="col-sm-6 col-12">
        <label for="">Apelido*</label>
        <input type="text" class="form-control" name="apelido" placeholder="ex. Trabalho" required>
    </div>
</div>
<div class="row justify-content-end col-12 mt-4">
    <div class="col-6">
        <button class="bnt-finalizar-compra w-100" style="font-size: 15px; padding: 10px">Salvar</button>
    </div>
</div>
</form>
@endforelse
@if ($pedido->cliente->enderecos->isNotEmpty())
<div class="col-12 d-flex pb-3">
    <a href="#" class="abrirEndereco" data-tipo="entrega">
        <i class="fas fa-plus-circle" style="font-size:35px;"></i> 
        <span style="font-size: 20px" class="ps-2">Adicionar Endereço</span>
    </a>
</div>
<hr>
@endif
@endif