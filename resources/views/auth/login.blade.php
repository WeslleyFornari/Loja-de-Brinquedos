@extends('layouts.site')

@section('content')
    <section class="topo">
        <div class="container">
            <p>Fazer Login</p>
        </div>
    </section>

    <div class="container">
        <section class="formulario mt-5 mb-5 ">
            <div class="row mx-0">
                <h2 class="subtitulo">Faça Login!</h2>
                <form action="{{route('site.auth.storeLogin')}}" id="formStore" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
                @csrf
                <div id="errorContainer" class="text-center" style="color: red"></div>
                    <div class="col-sm-10 col-12">
                        <label for="login">Email</label>
                        <input type="text" class="form-control"  name="email" id="exampleFormControlInput1">
                    </div>

                    <div class="col-sm-10 col-12">
                        <label for="senha">Senha</label>
                        <input type="password" class="form-control" name="password" id="exampleFormControlInput1">
                    </div>

                    <div class="col-sm-10 col-12 btn-esquici-senha">
                        <a href="{{ route('site.auth.recuperarSenha') }}">Esqueci minha senha</a>
                    </div>
                    
                    <div class="mt-4 mb-sm-0 mb-4">
                        <button class="btn-login">Entrar</button>
                    </div>

                    <div class="btn-link pt-sm-4">
                        <a href="{{route('site.auth.criar')}}">Não tem Login? <span>Clique aqui e faça seu cadastro agora!</span></a>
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
        errorContainer.html(''); 

        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                window.location.href = '{{ route("site.index") }}';
            },
            error: function (xhr) {
                var response = xhr.responseJSON;
                
                if (response) {
                    if (response.error) {
                        errorContainer.html(response.error);
                    } else if (response.errors) {
                        var errorsHtml = '';
                        $.each(response.errors, function (key, errors) {
                            errorsHtml += '<span>' + errors[0] + '</span> <br>'; 
                        });
                        errorContainer.html(errorsHtml);
                    } else {
                        errorContainer.html('Ocorreu um erro desconhecido.');
                    }
                } else {
                    errorContainer.html('Ocorreu um erro desconhecido.');
                }
            }
        });
    });
});


 

</script>
@endsection