@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="col-7">
                    <h4>Editar Região Atendida</h4>          
                </div>
                <form action="{{route('admin.regiao_atendida.update', $regiao_atendida->id)}}" id="formStore" method="POST" enctype="multipart/form-data">
                @csrf
                    <div class="row mt-3">
                        <input type="hidden" name="id">
                        <div class="form-group col-sm-12">
                            <span class="titulo"> Bairro: *</span>
                            <input id="bairro" type="text" name="bairro" class="form-control" placeholder="Pesquisar bairro..." value="{{$regiao_atendida->bairro}},{{$regiao_atendida->cidade}} - {{$regiao_atendida->estado}}">
                        </div>
                        <div class="form-group col-sm-4">
                            <span class="titulo"> Valor Entrega Expresso: *</span>
                            <input type="text" name="valor_entrega_expresso" value="{{$regiao_atendida->valor_entrega_expresso}}" class="form-control moneyMask" required>  
                        </div>
                        <div class="form-group col-sm-4">
                            <span class="titulo"> Valor Entrega Econômico: *</span>
                            <input type="text" name="valor_entrega_economico" value="{{$regiao_atendida->valor_entrega_economico}}" class="form-control moneyMask" required>  
                        </div>
                        <div class="form-group col-sm-4">
                            <span class="titulo"> Tempo de Entrega: *</span>
                            <input type="text" name="tempo_entrega" value="{{$regiao_atendida->tempo_entrega}}" class="form-control" required>  
                        </div>
                        @if (Auth::user()->role != 'franqueado')
                        <div class="form-group col-sm-4">
                            <span class="titulo"> Franquias: </span>
                            <select class="form-select" name="id_franqueado">
                                <option value="">Selecione</option>
                                @foreach($selecionarFranquia as $franquias)
                                    <option value="{{$franquias->id}}" @if($regiao_atendida->id_franqueado === $franquias->id) selected @endif >{{ $franquias->nome_franquia}}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                    </div>

                    <div class="row mt-3">

                   
                    <div class=" col-sm-6">
                             <a href="{{route('admin.regiao_atendida.index')}}" class="btn btn-warning">Voltar</a>
                    </div>
                    <div class="col-sm-6 text-end pe-4">
                        <button type="submit" class="btn btn-primary">Salvar</button>
                    </div>
                    </div>
                </form>
           </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyATu3LXXWnjLPyTje84fXVoQBafTmf_2oc"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyATu3LXXWnjLPyTje84fXVoQBafTmf_2oc&libraries=places"></script>
<script>
    function initAutocomplete() {
        var input = document.getElementById('bairro');
        var options = {
            types: ['(regions)']
        };
        var autocomplete = new google.maps.places.Autocomplete(input, options);
    }
    google.maps.event.addDomListener(window, 'load', initAutocomplete);
</script>

<script>

$("#formStore").submit(function (e) {
    e.preventDefault();
    $("span.error").remove();

    $.ajax({
        type: "POST",
        url: $(this).attr('action'),
        data: $(this).serialize(),

        success: function (data) {
            swal({
                title: "Parabéns",
                text: "Alteração realizado com sucesso!.",
                icon: "success",
            }).then(function() {
                window.location.href = '{{route("admin.regiao_atendida.index")}}';
            });
            $("#formStore")[0].reset();
            $(".disabled").remove();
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
</script>
@endsection
  