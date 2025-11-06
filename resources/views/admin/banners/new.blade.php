@extends('layouts.app')

@section('content')
<div class="row justify-content-center">

<form action="{{route('admin.banners.store')}}" id="formStore" method="POST" enctype="multipart/form-data">

@csrf

    <div class="col-md-12">
       
            <div class="card">
                <div class="card-body">

                <div class="row mb-4 border-bottom">
                        <div class="col-6">
                            <h4>Cadastro</h4>
                        </div>
      
                    </div>

                    <div class="row ms-5 arial14-font">

                        <div class="col">
                            <div class="row mt-2">
                                <div class="form-group col-sm-6">
                                    <span class="titulo"> Titulo: *</span>
                                    <input type="text" name="titulo" id="titulo" class="form-control" required>
                                </div>
                                <div class="form-group col-sm-5">
                                    <span class="titulo"> URL: *</span>
                                    <input type="text" name="url" id="url" class="form-control">
                                </div>
                                <div class="form-group col-sm-2 me-5">
                                    <span class="titulo"> Ordem: *</span>
                                    <input type="number" name="ordem" id="ordem" class="form-control" required>
                                </div>
                                
                                <div class="form-group col-sm-2 me-5">
                                    <span class="titulo"> Nova Janela: *</span>
                                    <select name="new_window" class="form-select" required>
                                        <option value="">Selecione</option>
                                        <option value="sim">SIM</option>
                                        <option value="não">NÃO</option>
                                    
                                   </select>
                                </div>

                                <div class="col-12 col-sm-2">
                                    <label for="">Tipo * </label>

                                    <select class="form-select"  name="tipo" required>
                                        <option value="">Selecione</option>
                                        <option value="banner">Banner</option>
                                        <option value="pop-up">POP-UP</option>
                                        <!-- <option value="user">Usuário</option> -->
                                    </select>
                                </div>

                                <div class="form-group col-sm-3 mt-1 me-5">
                                    <span class="titulo"> Status: </span>
                                    <div class="form-check form-switch mt-2">
                                            <input class="form-check-input" type="checkbox" name="status" role="switch" value="ativo" id="flexSwitchCheckChecked" checked>
                                        <label class="form-check-label" for="flexSwitchCheckChecked">Ativo</label>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                </div>

            </div>
            </div>

    <div class="row mt-3">

        <div class="col-md-6">
            <div class="card">
            <div class="card-body p-2">

            <div class="my-2 ms-5">
                        <label for="exampleInputFile" class="control-label">
                        Imagem Desktop <small>(500 x 500px)</small>
                    </label>
                    <x-upload-file target="logo" collum="id_media_desktop" type="single"/>
            </div>
               
            </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
            <div class="card-body p-2">
            
            <div class="my-2 ms-5" style="margin-left:140px;">
                    <label for="exampleInputFile" class="control-label">
                     Imagem Mobile <small>(500 x 500px)</small>
                    </label>
                    <x-upload-file target="logo" collum="id_media_mobile" type="single"/>
                </div>
            </div>
            </div>
        </div>

    </div>


        <div class="card mt-3">
            <div class="card-body">
            
                <div class="row">
                    <div class="col"> 
                        <a class="btn btn-secondary m-0" href="{{route('admin.banners.index')}}"><i class="fa fa-fw fa-lg fa-arrow-left"></i> Voltar</a>
                    </div>
                    <div class="col text-end">
                    <button class="btn btn-success m-0" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i> Salvar</button>
                    </div>
                </div>
            </div>
        </div>
        

</form>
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

                   // location.reload();
                    window.location.href = '{{route("admin.banners.index")}}';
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


</script>
@endsection