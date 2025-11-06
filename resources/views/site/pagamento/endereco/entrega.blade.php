@forelse($pedido->cliente?->enderecos as $endereco)
    @if($endereco->tipo != 'temporario')
    <div class="card-header d-flex gap-2 align-items-center" @if (!entrega_carrinho($endereco)) style="opacity: 0.5" @endif>
        <div class="radio-custom">
            <input type="radio" name="id_endereco_entrega" id="id_endereco" @if ($endereco->id === $pedido->id_endereco_entrega) checked @endif data-id="{{$pedido->id}}" data-idendereco="{{$endereco->id}}" data-tipo="entrega" value="{{$endereco->id}}" @if (!entrega_carrinho($endereco)) disabled @endif>
            <span></span>
        </div>
        <h5>{{$endereco->apelido}}<br>
            {{$endereco->enderecoCompleto()}} <br>
            {{$endereco->enderecoCompleto2()}}</h5>
    </div>
    @else
    <div class="card-body">
        <!-- <form action="{{route('site.pagamento.updateEndereco', ['id' => $pedido->id, 'idEndereco' => $endereco->id])}}" id="formupdateEndereco" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center"> -->
        <fieldset id="formupdateEndereco">
            @csrf
            @method('PUT')
            <input type="hidden" name="tipo" value="dois">
            <div class="row ">
                <div class="col-12 col-sm-4">
                    <label for="">CEP</label>
                    <input type="text" class="form-control cepMask" name="cep" value="{{$endereco->cep}}" required>
                </div>
                <div class="col-12 col-sm-6">
                    <label for="">Endereço</label>
                    <input type="text" class="form-control" name="endereco" value="{{$endereco->endereco}}" required> 
                </div>
                <div class="col-12 col-sm-2">
                    <label for="">Número</label>
                    <input type="text" class="form-control" name="numero" value="{{$endereco->numero}}" required>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 col-sm-4">
                    <label for="">Complemento</label>
                    <input type="text" class="form-control" name="complemento" value="{{$endereco->complemento}}">
                </div>
                <div class="col-12 col-sm-4">
                    <label for="">Bairro</label>
                    <input type="text" class="form-control" name="bairro" value="{{$endereco->bairro}}" required>
                </div>
                <div class="col-12 col-sm-4">
                    <label for="">Cidade</label>
                    <input type="text" class="form-control" name="cidade" value="{{$endereco->cidade}}" required>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 col-sm-4">
                    <label for="">Estado</label>
                    <!-- <input type="text" class="form-control" name="estado" value="{{$endereco->estado}}" required> -->
                    <select name="estado" class="form-select" required>
                        @foreach (estados() as $sigla => $estado)
                            <option value="{{ $sigla }}" @if($endereco->estado == $sigla) selected @endif>{{ $sigla }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-4">
                    <label for="">País</label>
                    <input type="text" class="form-control" name="pais" value="{{$endereco->pais}}" required>
                </div>
                <div class="col-12 col-sm-4">
                    <label for="">Apelido</label>
                    <input type="text" class="form-control" name="apelido" value="{{$endereco->apelido}}" required>
                </div>
            </div>
            <div class="row justify-content-end col-12 mt-4">
                <div class="col-4">
                    <button type="button" class="btn btn-primary w-100" data-idendereco="{{$endereco->id}}" data-id="{{$pedido->id}}" id="botaoUpdateEndereco">Salvar</button>
                </div>
            </div>
        </fieldset>
        <!-- </form> -->
    </div>
    @endif
@empty
<div class="card-body">
    <!-- <form action="{{route('site.pagamento.storeEndereco', ['id' => $pedido->id, 'idEndereco' => 0, 'tipo' => 'dois'])}}" id="formEndereco" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center"> -->
    <fieldset id="formStoreEndereco">    
        @csrf
        <div class="row ">
            <div class="col-12 col-sm-4">
                <label for="">CEP</label>
                <input type="text" class="form-control cepMask cep-input" name="cep" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="">Endereço</label>
                <input type="text" class="form-control" name="endereco" required> 
            </div>
            <div class="col-12 col-sm-2">
                <label for="">Número</label>
                <input type="text" class="form-control" name="numero" required>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12 col-sm-4">
                <label for="">Complemento</label>
                <input type="text" class="form-control" name="complemento">
            </div>
            <div class="col-12 col-sm-4">
                <label for="">Bairro</label>
                <input type="text" class="form-control" name="bairro" required>
            </div>
            <div class="col-12 col-sm-4">
                <label for="">Cidade</label>
                <input type="text" class="form-control" name="cidade" required>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12 col-sm-4">
                <label for="">Estado</label>
                <!-- <input type="text" class="form-control" name="estado" required> -->
                <select name="estado" class="form-select" required>
                    @foreach (estados() as $sigla => $estado)
                        <option value="{{ $sigla }}">{{ $sigla }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-4">
                <label for="">País</label>
                <input type="text" class="form-control" name="pais" required>
            </div>
            <div class="col-12 col-sm-4">
                <label for="">Apelido</label>
                <input type="text" class="form-control" name="apelido" required>
            </div>
        </div>
        <div class="row justify-content-end col-12 mt-4">
            <div class="col-6">
                <button type="button" class="btn btn-primary w-100" id="botaoStoreEndereco">Salvar</button>
            </div>
        </div>
    <!-- </form> -->
    </fieldset>
</div>
@endforelse