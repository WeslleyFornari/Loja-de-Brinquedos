@extends('layouts.app')

@section('assets')

<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{asset('css/estilos.css')}}">
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
   
        <div class="card">
            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-4 ps-4 my-2">
                        <h4>Pedidos</h4>          
                    </div>
                    <!-- <div class="col-2 text-end mt-3">
                        Procurar
                    </div>
                    <div class="col-4 mt-2">
                        <input type="text" class="form-control procurar" size="15" name="procurar" placeholder="Digite aqui">
                    </div> -->
                    <div class="col-2 text-end">
                        <a href="{{route('admin.pedidos.new')}}" target="_blank" class="btn btn-primary">Criar</a>
                    </div>
                </div>
               

               

                <div id="lista-Pedidos">
                    @include('admin.pedidos._list-pedidos')
                </div> 
                {{ $pedidos->links() }}
           </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPedido" tabindex="-1" aria-labelledby="modalPedidoLabel" aria-hidden="true">
  <div class="modal-dialog" style="max-width: 800px">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalPedidoLabel">Detalhes Pedido</h5>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close"><i class="fas fa-times"></i></button>
      </div>
      <div class="modal-body" id="conteudo-pedido">

      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="modalItens" tabindex="-1" aria-labelledby="modalItensLabel" aria-hidden="true">
  <div class="modal-dialog" style="max-width: 800px">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalItensLabel">Selecione os itens Entregues/Devolvidos</h5>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close"><i class="fas fa-times"></i></button>
      </div>
      <div class="modal-body" id="itens">

      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyATu3LXXWnjLPyTje84fXVoQBafTmf_2oc"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyATu3LXXWnjLPyTje84fXVoQBafTmf_2oc&libraries=places"></script>
<script>

$("body").on('click','.preview-pedido',function() {
       
       event.preventDefault();
       var url = $(this).attr('href');
       console.log(url);

       $.ajax({
           url: url,
           type: "GET",
           success: function(response) {

               $("#conteudo-pedido").html(response);
               $("#modalPedido").modal('show')

           },       
       });
   });


</script>
<script>
    function initAutocomplete() {
        var input = document.getElementById('bairro');
        var options = {
            types: ['(regions)']
        };
        var autocomplete = new google.maps.places.Autocomplete(input, options);
    }
    google.maps.event.addDomListener(window, 'load', initAutocomplete);

    $("body").on('change', '.status', function (e) {
        e.preventDefault();
        var id = this.getAttribute('data-id');
        var idStatus = $(this).val();

        if(idStatus == '6' || idStatus == '7'){
            if(idStatus == '6'){
                var tipo = "entregue";
            }else if(idStatus == '7'){
                var tipo = "devolvido";
            }
            var url = '{{ route("admin.pedidos.mudarStatusEntregueDevolvido", ["id" => ":id", "tipo" => ":tipo"]) }}';
            url = url.replace(':id', id).replace(':tipo', tipo);
            $.get(url, function (data) {
                $("#itens").html(data);
                $("#modalItens").modal('show')
            });
        }
        else{
            var url = '{{ route("admin.pedidos.mudarStatus", ["id" => ":id", "idStatus" => ":idStatus"]) }}';
            url = url.replace(':id', id).replace(':idStatus', idStatus);
            $.get(url, function (data) {
                swal({
                    title: "Parabéns",
                    text: "Status alterado com sucesso!.",
                    icon: "success",
                })
            });
        }
    });

$("body").on("submit", "#formStoreEntregueDevolvido", function (e) {
    e.preventDefault();
    $("span.error").remove();
    $.ajax({
        type: "POST",
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function (data) {
            swal({
                title: "Parabéns",
                text: "Os Itens Entregues/Devolvidos foram registrados com Sucesso!.",
                icon: "success",
            }).then(function() {
                location.reload();
            });
            $("#formStore")[0].reset();
            $(".disabled").remove();
        },
        error: function (err) {
            console.log(err);
            if (err.status == 422) {
                console.log(err.responseJSON);
                $('#success_message').fadeIn().html(err.responseJSON.message);
                $.each(err.responseJSON.errors, function (i, error) {
                    var el = $(document).find('[name="' + i + '"]');
                    el.after($('<span class="error" style="color: red;">' + error[0] + '</span>'));
                });
            }
        }
    });
});
</script>

@endsection







  