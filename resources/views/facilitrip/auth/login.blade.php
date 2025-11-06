@extends('layouts.facilitrip')

@section('content')
    <section class="topo">
        <div class="container">
            <p>Fazer Login</p>
        </div>
    </section>

    <div class="container">
        <section class="formulario mt-5 mb-5 p-sm-5 p-3 pb-sm-4">
            <div class="row mx-0">
                <h2 class="subtitulo">Faça Login!</h2>
                <form action="{{route('facilitrip.auth.storeLogin')}}" id="formStore" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
                @csrf
                <div id="errorContainer" style="color: red"></div>
                    <div class="col-sm-10 col-12">
                        <label for="login">Email</label>
                        <input type="text" class="form-control"  name="email" id="exampleFormControlInput1">
                    </div>

                    <div class="col-sm-10 col-12">
                        <label for="senha">Senha</label>
                        <input type="password" class="form-control" name="password" id="exampleFormControlInput1">
                    </div>

                    <div class="col-sm-10 col-12 btn-esquici-senha">
                        <a href="#">Esqueci minha senha</a>
                    </div>
                    
                    <div class="mt-4 mb-sm-0 mb-4">
                        <button class="btn-login">Entrar</button>
                    </div>

                    <div class="btn-link pt-sm-4">
                        <a href="{{route('facilitrip.auth.criar')}}">Não tem Login? <span>Clique aqui e faça seu cadastro agora!</span></a>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div class="clearfix"></div>
@endsection
@section('scripts')
<script>
$(document).ready(function () {
    $('#formStore').submit(function (e) {
        e.preventDefault();
        var errorContainer = $('#errorContainer');

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                window.location.href = '{{ route("facilitrip.index") }}';
            },
            error: function (xhr, status, error) {
                var response = JSON.parse(xhr.responseText);
                if (response.error) {
                    // Atualize o conteúdo do elemento de erro
                    errorContainer.html(response.error);
                } else {
                    errorContainer.html('Ocorreu um erro desconhecido.');
                }
            }
        });
    });
});


 

</script>
@endsection