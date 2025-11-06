@extends('layouts.app')


@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
               
                <div class="card-body">
                    <form action="{{route('admin.franquias.update', $franquia->id)}}" id="formStore">
                        @csrf
                        <div class="row mb-4">
                            <div class="col-6  border-bottom">
                                <h4>Atualizar</h4>
                            </div>

                            <div class="col-6">
                            
                        </div>

                        <div class="row mt-3">
                            <div class="col-12 col-sm-2">
                                <label for="">Tipo * </label>

                                <select class="form-select"  name="tipo_franqueado" required id="tipo">
                                    <option value="toy" @if($franquia->tipo_franqueado == 'toy') selected @endif>TOY</option>
                                    <option value="trip" @if($franquia->tipo_franqueado == 'trip') selected @endif>TRIP</option>
                                  
                                </select>
                            </div>
                            <div class="col-12 col-sm-4">
                                <label for="">Razão Social *</label>
                                <input type="text"  name="nome_franquia" value="{{$franquia->nome_franquia}}" required class="form-control">
                            </div>
                            <div class="col-12 col-sm-3">
                                <label for="">Prefixo Cód. (ex: CAD) *</label>
                                <input type="text"  name="prefix" value="{{$franquia->prefix}}" required class="form-control">
                            </div>
                            <div class="col-12 col-sm-3">
                                <label for="">CNPJ *</label>
                                <input type="text" name="cnpj" required class="form-control cnpjMask" value="{{$franquia->cnpj}}">
                            </div>
                            <div class="col-12 col-sm-3">
                                <label for="">Responsavel *</label>
                                <input type="text"  name="nome_responsavel" required class="form-control" value="{{$franquia->nome_responsavel}}">
                            </div>
                            
                            

                     </div>

                     <div class="row mt-3">
                            <div class="col-12 col-sm-3">
                                <label for="">CPF *</label>
                                <input type="text" name="cpf" required class="form-control cpfMask"  value="{{$franquia->cpf}}">
                            </div>
                            <div class="col-12 col-sm-3">
                                <label for="">Celular *</label>
                                <input type="text" name="celular" required class="form-control phoneMask"  value="{{$franquia->celular}}">
                            </div>
                            <div class="col-12 col-sm-3">
                                <label for="">Telefone *</label>
                                <input type="text" name="telefone" class="form-control phoneMask"  value="{{$franquia->telefone}}">
                            </div>
                            
                        <div class="col-12 col-sm-3">
                                <label for="">CEP *</label>
                                <div class="input-group ">
                                <input type="text" class="form-control cepMask border-radius-bottom-end-0" name="cep" id="buscaCep" value="{{$franquia->cep}}" required>
                                <button class="btn btn-outline-primary mb-0" type="button" >  <i class="fa fa-search"></i></button>
                                </div>  
                            </div>
       
                    </div>

                    <div class="row mt-3">
                             <div class="col-12 col-sm-4">
                                <label for="">Endereço *</label>
                                <input type="text" name="endereco" required class="form-control" value="{{$franquia->endereco}}">
                            </div>

                            <div class="col-6 col-sm-2">
                                <label for="">Número *</label>
                                <input type="text" name="numero" required class="form-control" value="{{$franquia->numero}}">
                            </div>
                            <div class="col-3">
                                <label for="">Complemento</label>
                                <input type="text" name="complemento" class="form-control" value="{{$franquia->complemento}}">
                            </div>
                            <div class="col-3">
                                <label for="">Bairro * </label>
                                <input type="text" name="bairro" required class="form-control" value="{{$franquia->bairro}}">
                            </div>
                            
                            
                    </div>

                    <div class="row mt-3">
                             <div class="col-3">
                                <label for="">Cidade *</label>
                                <input type="text" name="cidade" required class="form-control"  value="{{$franquia->cidade}}">
                            </div>
                            <div class="col-2">
                                <label for="">Estado * </label>
                                <input type="text" name="estado" required class="form-control" value="{{$franquia->estado}}">
                            </div>
                            <div class="col-3">
                                <label for="">Pais * </label>
                                <input type="text" name="pais" required class="form-control" value="{{$franquia->pais}}">
                            </div>

                    </div>

                    <div class="row mt-3">
                        <label for="">Retirada no Balcão</label>
                        <fieldset>
                            <div>
                                <input type="radio" id="sim_balcao" name="retirada_balcao" value="sim" @if($franquia->retirada_balcao == 'sim') checked @endif/>
                                <label for="sim_balcao">Sim</label>
                            </div>
                            <div>
                                <input type="radio" id="nao_balcao" name="retirada_balcao" value="nao" @if($franquia->retirada_balcao == 'nao') checked @endif/>
                                <label for="nao_balcao">Não</label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="row mt-3">
                        <label for="">Frete Ecomônico</label>
                        <fieldset>
                            <div>
                                <input type="radio" id="sim_economico" name="frete_economico" value="sim" @if($franquia->frete_economico == 'sim') checked @endif/>
                                <label for="sim_economico">Sim</label>
                            </div>
                            <div>
                                <input type="radio" id="nao_economico" name="frete_economico" value="nao" @if($franquia->frete_economico == 'nao') checked @endif/>
                                <label for="nao_economico">Não</label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="row mt-3">
                        <label for="">Frete Expresso</label>
                        <fieldset>
                            <div>
                                <input type="radio" id="sim_expresso" name="frete_expresso" value="sim" @if($franquia->frete_expresso == 'sim') checked @endif/>
                                <label for="sim_expresso">Sim</label>
                            </div>
                            <div>
                                <input type="radio" id="nao_expresso" name="frete_expresso" value="nao" @if($franquia->frete_expresso == 'nao') checked @endif/>
                                <label for="nao_expresso">Não</label>
                            </div>
                        </fieldset>
                    </div>
                    <hr>
                    <div class="" id="periodo" @if($franquia->tipo_franqueado != 'toy') style="display: none" @endif>
                        <h5>Périodos que possui de aluguel</h5>
                        @foreach ($franquia->periodos as $periodo)
                            <div class="col-12 mt-2 row">
                                <div class="col-2">
                                    <span class="titulo"> Qtd Dias: </span>
                                    <input type="text" name="periodos[dias][]" value="{{ $periodo->dias }}" class="form-control">
                                </div>
                                <div class="col-2">
                                    <span class="titulo"></span><br>
                                    <a href="#" class="btn btn-icon-only btn-danger close" onclick="excluirperiodos(this)"><i class="fas fa-trash"></i></a>
                                </div>
                            </div>
                        @endforeach
                        <div class="" id="periodosview"></div>
                        <a href="" class="btn btn-sm btn-primary adicionarperiodos" style="font-size: 15px"><i class="fas fa-plus-circle" style="font-size: 15px"></i> Adicionar Périodo</a>     
                    </div>
                
                    <hr>

                    <div class="row mt-3">
                             <div class="col-3">
                                <label for="">Id</label>
                                <input type="text" name="cod_franqueado" class="form-control" value="{{$franquia->cod_franqueado}}">
                            </div>

                            <div class="col-2">
                                <label for="">Percentual da Unidade (Pedido realizado pelo Site) </label>
                                <input type="text" name="percentual_automatico_franqueado" class="form-control" value="{{$franquia->percentual_automatico_franqueado}}">
                            </div>
                            <div class="col-2">
                                <label for="">Percentual da Unidade (Pedido realizado Manualmente) </label>
                                <input type="text" name="percentual_manual_franqueado" class="form-control" value="{{$franquia->percentual_manual_franqueado}}">
                            </div>

                    </div>

                    <div class="row mt-3 border-top pt-5 mt-5">
                        <div class="col">
                            <a href="{{route('admin.franquias.index')}}" class="btn btn-primary">Voltar</a>
                        </div>
                        <div class="col text-end">
                            <button class="btn btn-success" type="submit">Atualizar</button>
                        </div>
                    </div>


                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('scripts')
<script>
    $("#formStore").submit(function(e) {
        e.preventDefault();
        $("span.error").remove()
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(data) {
                console.log(data);

                // Aqui você pode tratar a resposta da requisição AJAX
                swal({
                    title: "Parábens",
                    text: "Atualização realizado com sucesso!.",
                    icon: "success",
                }).then((result) => {

                    window.location.href = '{{route("admin.franquias.index")}}'

                });
            },
            error: function(err) {
                console.log(err);

                if (err.status == 422) { 
                    console.log(err.responseJSON);
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                 
                    console.warn(err.responseJSON.errors);
                    
                  
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="' + i + '"]');
                        el.after($('<span class="error" style="color: red; font-size:12px; font-weight: bold; margin-left:10px; border: none;">' + error[0] +
                            '</span>'));
                    });
                }
            }
        })
    })

$("body").on('click', '.adicionarperiodos', function (e) {
    e.preventDefault();
    var periodos = document.querySelector('#periodosview');
    var newDiv = document.createElement("div");
    newDiv.classList.add("col-12", "mt-2", "row");
    newDiv.innerHTML = `
        <div class="col-2">
            <span class="titulo"> Qtd Dias: </span>
            <input type="text" name="periodos[dias][]" value="" class="form-control">
        </div>
        <div class="col-2">
            <span class="titulo"></span><br>
            <a href="#" class="btn btn-icon-only btn-danger close" onclick="excluirperiodos(this)"><i class="fas fa-trash"></i></a>
        </div>
    `;
    periodos.appendChild(newDiv);
});

function excluirperiodos(element) {
    element.parentNode.parentNode.remove();
}

$("body").on('change', '#tipo', function (e) {
    e.preventDefault();
    var tipo = $(this).val();

    if(tipo != 'toy'){
        $("#periodo").css('display', 'none');
    }
    else{
        $("#periodo").css('display', 'block');
    }
});
</script>
@endsection