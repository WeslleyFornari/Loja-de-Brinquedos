@extends('layouts.app')


@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">

                <div class="card-body">

                <form action="{{route('admin.franquias.store')}}" id="formStore">
                @csrf

                    <div class="row mb-4 border-bottom">
                        <div class="col-6">
                            <h4>Cadastro</h4>
                        </div>
      
                    </div>

                    <div class="row">
                            <div class="col-12 col-sm-2">
                                <label for="">Tipo * </label>

                                <select class="form-select"  name="tipo_franqueado" required id="tipo">
                                    <option value="">Selecione</option>
                                    <option value="trip">TRIP</option>
                                    <option value="toy">TOY</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-3">
                                <label for="">Prefixo Cód. (ex: CAD) *</label>
                                <input type="text"  name="prefix" required class="form-control">
                            </div>
                            <div class="col-12 col-sm-4">
                                <label for="">Razão Social *</label>
                                <input type="text"  name="nome_franquia" required class="form-control">
                            </div>
                            <div class="col-12 col-sm-3">
                                <label for="">CNPJ *</label>
                                <input type="text" name="cnpj" required class="form-control cnpjMask">
                            </div>
                            <div class="col-12 col-sm-3">
                                <label for="">Responsavel *</label>
                                <input type="text"  name="nome_responsavel" required class="form-control">
                            </div>
                            
                            

                     </div>

                     <div class="row mt-3">
                             <div class="col-12 col-sm-3">
                                <label for="">CPF *</label>
                                <input type="text" name="cpf" required class="form-control cpfMask" id="cpf">
                            </div>
                            <div class="col-12 col-sm-3">
                                <label for="">Celular *</label>
                                <input type="text" name="celular" required class="form-control phoneMask">
                            </div>
                            <div class="col-12 col-sm-3">
                                <label for="">Telefone*</label>
                                <input type="text" name="telefone" class="form-control phoneMask">
                            </div>
                            
                        <div class="col-12 col-sm-3">
                                <label for="">CEP *</label>
                                <div class="input-group ">
                                <input type="text" class="form-control cepMask border-radius-bottom-end-0" name="cep" id="buscaCep" required>
                                <button class="btn btn-outline-primary mb-0" type="button" >  <i class="fa fa-search"></i></button>
                                </div>  
                            </div>
       
                    </div>

                    <div class="row mt-3">
                             <div class="col-12 col-sm-4">
                                <label for="">Endereço *</label>
                                <input type="text" name="endereco" required class="form-control">
                            </div>

                            <div class="col-6 col-sm-2">
                                <label for="">Número *</label>
                                <input type="text" name="numero" required class="form-control">
                            </div>
                            <div class="col-3">
                                <label for="">Complemento</label>
                                <input type="text" name="complemento"  class="form-control">
                            </div>
                            <div class="col-3">
                                <label for="">Bairro * </label>
                                <input type="text" name="bairro" required class="form-control">
                            </div>
                            
                            
                    </div>

                    <div class="row mt-3">
                             <div class="col-3">
                                <label for="">Cidade *</label>
                                <input type="text" name="cidade" required class="form-control">
                            </div>
                            <div class="col-2">
                                <label for="">Estado * </label>
                                <input type="text" name="estado" required class="form-control">
                            </div>
                            <div class="col-3">
                                <label for="">Pais * </label>
                                <input type="text" name="pais" required class="form-control">
                            </div>

                    </div>
                    <div class="row mt-3">
                        <label for="">Retirada no Balcão</label>
                        <fieldset>
                            <div>
                                <input type="radio" id="sim_balcao" name="retirada_balcao" value="sim" />
                                <label for="sim_balcao">Sim</label>
                            </div>
                            <div>
                                <input type="radio" id="nao_balcao" name="retirada_balcao" value="nao" />
                                <label for="nao_balcao">Não</label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="row mt-3">
                        <label for="">Frete Ecomônico</label>
                        <fieldset>
                            <div>
                                <input type="radio" id="sim_economico" name="frete_economico" value="sim" />
                                <label for="sim_economico">Sim</label>
                            </div>
                            <div>
                                <input type="radio" id="nao_economico" name="frete_economico" value="nao" />
                                <label for="nao_economico">Não</label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="row mt-3">
                        <label for="">Frete Expresso</label>
                        <fieldset>
                            <div>
                                <input type="radio" id="sim_expresso" name="frete_expresso" value="sim" />
                                <label for="sim_expresso">Sim</label>
                            </div>
                            <div>
                                <input type="radio" id="nao_expresso" name="frete_expresso" value="nao" />
                                <label for="nao_expresso">Não</label>
                            </div>
                        </fieldset>
                    </div>
                    <hr>
                    <div class="" id="periodo" style="display: none">
                        <h5>Périodos que possui de aluguel</h5>
                        <div class="" id="periodosview"></div>
                        <a href="" class="btn btn-sm btn-primary adicionarperiodos" style="font-size: 15px"><i class="fas fa-plus-circle" style="font-size: 15px"></i> Adicionar Périodo</a>     
                    </div>
                
                    <hr>
                    <div class="row mt-3">
                             <div class="col-3">
                                <label for="">Id</label>
                                <input type="text" name="cod_franqueado" class="form-control">
                            </div>
                            <div class="col-2">
                                <label for="">Percentual da Unidade (Pedido realizado pelo Site) </label>
                                <input type="text" name="percentual_automatico_franqueado" class="form-control">
                            </div>
                            <div class="col-2">
                                <label for="">Percentual da Unidade (Pedido realizado Manualmente) </label>
                                <input type="text" name="percentual_manual_franqueado" class="form-control">
                            </div>

                    </div>

                    <div class="row mt-3 border-top pt-5 mt-5">
                        <div class="col">
                            <a href="{{route('admin.franquias.index')}}" class="btn btn-primary">Voltar</a>
                        </div>
                        <div class="col text-end">
                            <button class="btn btn-success" type="submit">Salvar</button>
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

// STORE
      $("#formStore").submit(function (e) {
        e.preventDefault();
        $("span.error").remove()
        
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                console.log(data);
            
                    
                swal({
                    title: "Parábens",
                    text: "Cadastro realizado com sucesso!.",
                    icon: "success",
                }).then(function() {
                    location.reload();
                });
            },
            error: function (err) {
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