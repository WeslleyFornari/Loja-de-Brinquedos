@extends('layouts.app')

@section ('assets')

<style>
    nav .justify-between{
        display: none;
    }

    nav .hidden .relative a svg{
        width: 2% !important;
    }
    nav .hidden .relative span svg{
        width: 2% !important;
    }

    .hidden .relative span span{
        background: #ed3237 !important;
        color: #fff;
    }

    .hidden .relative span .rounded-l-md{
        background: #fff !important;
        color: #67748E;
    }

    .hidden .relative span .rounded-r-md{
        background: #fff !important;
        color: #67748E;
    }

    .icon i{
        font-size: 15px;
        color: #ed3237 !important;
    }

@media (max-width: 950px) {
    nav .hidden .relative a svg{
        width: 10% !important;
    }
    nav .hidden .relative span svg{
        width: 10% !important;
    }
}

.cadastro_estoque{
        display: none;
    }

</style>
@endsection
@section('content')

<div class="row justify-content-center">
    <div class="col-md-12">
   
        <div class="card">
            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-7 ps-4 my-2">
                        <h4>Estoque</h4>          
                    </div>
                    <div class="col-5 my-2 pe-4 text-end">
                        <button id="cadastro_estoque" class="btn btn-primary float-end mb-0 me-3 ">
                            Cadastro
                        </button>
                    </div>
                </div>
            </div>    
            <div class="card-body  pt-0 pb-2 cadastro_estoque">
                <form action="{{route('admin.estoque.store')}}" id="formStore" method="POST" enctype="multipart/form-data">
                @csrf
                <div class=" row">
                    <input type="hidden" name="id">
                    @if (Auth::user()->role != 'franqueado')
                        <div class="form-group col-sm-3">
                            <span class="titulo"> Franquias: </span>
                            <select class="form-select" name="id_franqueado">
                                <option value="">Selecione</option>
                                @foreach($selecionarFranquia as $franquias)
                                    <option value="{{$franquias->id}}">{{ $franquias->nome_franquia}}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="form-group col-sm-3">
                        <span class="titulo"> Produtos: </span>
                        <select class="form-select" name="id_produto">
                            <option value="">Selecione</option>
                            @foreach($selecioneProdutos as $produto)
                                <option value="{{$produto->id}}">{{ $produto->nome}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-sm-3">
                        <span class="titulo"> Prefixo Cód. (ex: CAD) *</span>
                        <input type="text" name="codigo" value="" class="form-control text-uppercase" required>  
                    </div>
                    <div class="form-group col-sm-3">
                        <span class="titulo"> Qtd.: *</span>
                        <input type="text" name="qtd" value="" class="form-control" required>  
                    </div>
                </div>
                <div class="row justify-content-end">
              
                    <div class="col-sm-3 col-12  text-end">
                        <button type="submit" class="btn btn-primary mt-2">Salvar</button>
                        <button type="button" class="btn btn-secondary mt-2" id="close">Cancelar</button>
                    </div>
                </div>
                </form>
            </div>

            <div id="lista-categorias">
                @include('admin.estoque._list')
            </div> 
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script>
  $("#formStore").submit(function (e) {
    e.preventDefault();
    $("span.error").remove()
    $.ajax({
        type: "POST",
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function (data) {
            console.log(data);
            if (data === "editado") {
                swal({
                    title: "Parabéns",
                    text: "Editado com sucesso!",
                    icon: "success",
                }).then(function() {
                    location.reload();
                });
            } else {
                swal({
                    title: "Parabéns",
                    text: "Cadastro realizado com sucesso!",
                    icon: "success",
                }).then(function() {
                    location.reload();
                });
            }
            $("#formStore")[0].reset();
            $(".disabled").remove();
        },
        error: function (err) {
            console.log(err);

            if (err.status == 422) { // when status code is 422, it's a validation issue
                var result = err.responseJSON;
                swal({
                    title: "Atenção",
                    text: result.msg,
                    icon: "error",
                })
            }
        }
    })
})

$("body").on('click', '.edit', function (e) {
    e.preventDefault();
    var url = $(this).attr('href');
    $.get(url, function (data) {
        console.log(data)
        if ($(".cadastro_estoque").css("display") === "none") {
            $(".cadastro_estoque").show();
        }
        $("#formStore").attr('action', "{{route('admin.estoque.update')}}");
        $("#formStore").append('<input type="hidden" name="_method" value="PUT">');
        $("#formStore input[name='id']").val(data.id);
        $("#formStore input[name='codigo']").val(data.codigo);
        $("#formStore input[name='qtd']").attr('disabled',true);
        $("#formStore select[name='id_franqueado']").val(data.id_franqueado);
        $("#formStore select[name='id_produto']").val(data.id_produto);
        $("#formStore").addClass('show');
       
    })
})

$(document).ready(function() {
    $("#cadastro_estoque").click(function() {
    if ($(".cadastro_estoque").css("display") === "none") {
        $(".cadastro_estoque").show();
    }
    $("#formStore")[0].reset();
    });
});

$(document).ready(function() {
    $("#close").click(function() {
        $(".cadastro_estoque").hide();
        $("#formStore").find('input[name="_method"]').remove(); 
        $("#formStore").attr('action', '{{route('admin.base_conhecimento_categoria.store')}}');
    });
});

    
  </script>
@endsection







  