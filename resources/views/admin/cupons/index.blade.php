@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">

                <div class="collapse" id="collapse-Cupom">
                    <div class="card shadow mb-4">
                        <div class="card-body " id="cadastro-cupons">
                  <!--      <a href="#" class="tooglegeCollapse float-right" data-target="#collapse-User"><i class="fas fa-times"></i></a> -->
                            @include('admin.cupons.cadastrar')
                        </div>
                    </div>
                </div>

                <div class="collapse" id="collapse-Cupom2">
                    <div class="card shadow mb-4">
                        <div class="card-body " id="edit-cupons">
                  <!--      <a href="#" class="tooglegeCollapse float-right" data-target="#collapse-User"><i class="fas fa-times"></i></a> -->
                            @include('admin.cupons.cadastrar')
                        </div>
                    </div>
                </div>

        <div class="card">
            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-7 ps-4 my-2">
                        <h4>Cupons</h4>          
                    </div>
                   
                    <div class="col-5 my-2 pe-4 text-end">
                          <a class="btn btn-primary tooglegeCollapse" type="button" data-target="#collapse-Cupom">Cadastrar</a>
                    <!--    <a href="#collapse-Cupom" data-bs-toggle="collapse">teste</a> -->
                        
                    </div>
                </div>

      

                <div id="lista-Cupons">
                    @include('admin.cupons._list-cupons')
                </div> 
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

    var url = '{{ route("admin.cupons.mudarStatus", ["id" => ":id"]) }}';
    url = url.replace(':id', id);
    $.get(url, function (data) {
        swal({
            title: "Parabéns",
            text: "Status alterado com sucesso!.",
            icon: "success",
        })
    });
});

// CADASTRAR
    $("body").on('submit','#cadastrar-cupons', function(e) {

    e.preventDefault();
    var formData = $(this).serialize();
    console.log(formData);

    $("span.error").remove()

    $.ajax({
        url: '{{route("admin.cupons.store")}}',
        type: "POST",
        data: formData,
        
        success: function(response) {
        console.log(response);

        $("#cadastrar-cupons")[0].reset();
         
            $('#lista-Cupons').html(response);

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
        },      
    });
    });

// EDITAR
    $("body").on('click','.editar-cupons',function() {
       
        event.preventDefault(); // Impede o comportamento padrão do link
        var url = $(this).attr('href'); // Pega a route{id} EDIT -> DELETE
        console.log(url);

        $.ajax({
            url: url,
            type: "GET",

            success: function(response) {
                
                $("#edit-cupons").html(response);
                $("#collapse-Cupom2").collapse('show');
            },       
        });
    });

// ATUALIZAR
$("body").on('submit','#atualizar-cupons', function(e) {

    e.preventDefault();
    var formData = $(this).serialize();
    console.log(formData);
   
    $("span.error").remove()

    $.ajax({

        url: $(this).attr('action'),  
        type: "POST",                
        data: formData,
        
        success: function(response) {
            
            console.log(response);

            $("#atualizar-cupons")[0].reset();
            $("#collapse-Cupom2").collapse('hide');
            $('#lista-Cupons').html(response);
            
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
        },      
    });
    });


// DELETAR
$("body").on('click', '.deletar-cupons', function (event) {
// alert('ssssssssss')
    event.preventDefault(); // Prevents the default behavior of the link
    var url = $(this).attr('href'); // Gets the route{id} EDIT -> DELETE
    console.log(url);

    swal({
        title: `Você tem certeza que deseja apagar as informações?`,
        text: "",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((willDelete) => {
        if (willDelete) {
            
            $.ajax({
                url: url,
                type: "GET",
                success: function (response) {

                    $("#lista-Cupons").html(response);

                   
                },
            });
        }
    });
});

</script>
@endsection







  