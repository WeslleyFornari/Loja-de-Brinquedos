@extends('layouts.site')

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

                <!-- Mensagens de status -->
                @if(session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="d-flex flex-column align-items-center" method="POST" action="{{ route('site.auth.enviarLinkRecuperacao') }}">
                    @csrf
                    <div class="col-12">
                        <p class="pt-sm-4 pb-sm-3 mb-4 mb-sm-0">Digite seu e-mail para receber um link onde poderá redefinir sua senha</p>
                        <input type="email" class="form-control" name="email" placeholder="Digite seu e-mail" required>
                    </div>

                    <div class="mt-sm-4 mt-5">
                        <button type="submit" class="btn btn-primary">Enviar</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div class="clearfix"></div>
@endsection
