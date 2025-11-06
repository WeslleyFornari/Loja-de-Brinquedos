@extends('layouts.site')

@section('content')
<section class="topo" style="background-color: #12bcc6;">
    <div class="container">
        <p>TERMOS DE USO</p>
    </div>
</section>

<div class="container d-flex justify-content-center">
    <div id="termos-condicoes" class="mt-3">
        @include('site.termos_condicoes.conteudo_termos')
    </div>
</div>

@endsection
@section('scripts')

@endsection