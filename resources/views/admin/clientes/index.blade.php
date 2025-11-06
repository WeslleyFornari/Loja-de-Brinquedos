@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">

        <div class="card">
            <div class="card-body">

                <div class="row mb-3">

                    <div class="col-3 ps-4 my-2">
                        <h4>Clientes</h4>          
                    </div>

                    <div class="col-2 text-end mt-3">
                        Procurar
                    </div>
                    <div class="col-4 mt-2">
                        <input type="text" class="form-control procurar" size="15" name="procurar" placeholder="Digite aqui">
                    </div>
                   
                    <div class="col-3 my-2 pe-4 text-end">
                            <a href="{{route('admin.clientes.new')}}" class="btn btn-primary">Adicionar</a>
                    </div>
                </div>


                <div id="lista-clientes" class="lista-clientes">
                    @include('admin.clientes._list-clientes')
                </div> 
           </div>
        </div>

    </div>
</div>

<!-- Modal-->
<div class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true" id="Modalcliente">

<div class="modal-dialog modal-lg" >
    <div class="modal-content">

        <div class="modal-header">
        <h5 class="modal-title">Detalhes do Cliente</h5>
        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
        </div>
      
        <div class="modal-body" id="conteudo-cliente">
                        
        </div>
    
    </div>
</div>
</div>

@endsection

@section('scripts')
<script>

$("body").on('change', '.status-categoria', function (e) {
    e.preventDefault();
    var id = this.getAttribute('data-id');
    console.log("O estado do checkbox mudou! " + id);

    var url = '{{ route("admin.clientes.mudarStatus", ["id" => ":id"]) }}';
    url = url.replace(':id', id);
    $.get(url, function (data) {
        swal({
            title: "Parabéns",
            text: "Status alterado com sucesso!.",
            icon: "success",
        })
    });
});


$(".procurar").on('input', function() {

    var procurar = $(".procurar").val().toLowerCase();

    console.log(procurar);

    $.ajax({
        url: "{{route('admin.clientes.procurar')}}",
        type: 'POST',
        data: {

            _token: $('meta[name="csrf-token"]').attr('content'),
            procurar:procurar
        },

        success: function(response) {

            $(".lista-clientes").html(response);
            console.log(response);
        },
        error: function(error) {
            // Lide com erros aqui
            console.error(error);
        }
    });
});

// PREVIEW

$("body").on('click','.preview-cliente',function() {
       
       event.preventDefault();
       var url = $(this).attr('href'); 
       console.log(url);

       $.ajax({
           url: url,
           type: "GET",
        
           success: function(response) {

               $("#conteudo-cliente").html(response);
               $("#Modalcliente").modal('show')

           },       
       });
   });

</script>
@endsection







  