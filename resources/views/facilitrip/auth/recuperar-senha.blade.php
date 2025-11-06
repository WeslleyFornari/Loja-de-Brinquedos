@extends('layouts.facilitrip')

@section('content')
    <section class="topo">
        <div class="container">
            <p>Recuperar Senha</p>
        </div>
    </section>

    <div class="container">

        <section class="formulario mt-5 mb-5 p-sm-5 p-4 pb-sm-4">

            <div class="row mx-0">

                <h2 class="subtitulo mb-4 mb-sm-0">Recupere sua senha</h2>

                <form class="d-flex flex-column align-items-center">

                    <div class="col-12">

                        <p class="pt-sm-4 pb-sm-3 mb-4 mb-sm-0">Digite seu e-mail para receber um link onde poderá redefinir sua senha</p>
                        
                        <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="Digite seu e-mail" required>
                    </div>

                    <div class="btn-enviar mt-sm-4 mt-5">
                        <a href="#">Enviar</a>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div class="clearfix"></div>
@endsection