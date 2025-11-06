@extends('layouts.site')

@section('content')
    <section class="topo">
        <div class="container">
            <p>Redefinir Senha</p>
        </div>
    </section>

    <div class="container">
        <section class="formulario mt-5 mb-5 p-sm-5 p-4 pb-sm-4">
            <div class="row mx-0">
                <h2 class="subtitulo mb-4 mb-sm-0">Redefina sua senha</h2>

                <!-- Mensagens de status -->
                @if(session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="d-flex flex-column align-items-center" method="POST" action="{{ route('site.auth.processarRedefinicao') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="col-12">
                        <p class="pt-sm-4 pb-sm-3 mb-4 mb-sm-0">Digite seu e-mail</p>
                        <input type="email" class="form-control" name="email" placeholder="Digite seu e-mail" required>
                    </div>

                    <div class="col-12">
                        <p class="pt-sm-4 pb-sm-3 mb-4 mb-sm-0">Nova Senha</p>
                        <input type="password" class="form-control" name="password" placeholder="Nova Senha" required>
                    </div>

                    <div class="col-12">
                        <p class="pt-sm-4 pb-sm-3 mb-4 mb-sm-0">Confirme a Nova Senha</p>
                        <input type="password" class="form-control" name="password_confirmation" placeholder="Confirme a Nova Senha" required>
                    </div>

                    <div class="btn-enviar mt-sm-4 mt-5">
                        <button type="submit" class="btn btn-primary">Redefinir Senha</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div class="clearfix"></div>
@endsection
