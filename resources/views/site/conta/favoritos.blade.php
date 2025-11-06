@extends('layouts.site')
@section('content')
<div class="loading">
    <div class="loader-dot"></div>
    <div class="loader-dot"></div>
    <div class="loader-dot"></div>
</div>
<section id="bread-crumb">
    <div class="container mt-sm-4">
        <nav  aria-label="breadcrumb">
            @php
                $link = url('/');
            @endphp
            <ol class="breadcrumb p-sm-1">
                <li class="breadcrumb-item"><a href="">Home</a></li>
                @foreach(request()->segments() as $segment)
                    @php
                        $link .= "/$segment";
                    @endphp
                    @if ($loop->last)
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ ucfirst($segment) }}
                        </li>
                    @else
                        <li class="breadcrumb-item">
                            <a href="{{ $link }}">{{ ucfirst($segment) }}</a>
                        </li>
                    @endif
                @endforeach
            </ol>
        </nav>
    </div>
</section>

<!-- Produtos -->
    <section id="produtos" class="mt-3">
  
        <div class="container">
            <div class="row">

        <!-- Aside FIltrar -->
                

    <!-- Lista de Produtos -->
                <div class="col-sm-9 col-12">
                   
                    <div class="lista-produtos mt-3">
                      
                    </div>
                </div>
            </div>
            
        </div>
      
    </section>

    <div class="clearfix"></div>

        <!-- Modal LOGIN -->
       

@endsection


@section('scripts')




<script>
function listaFavoritos(){


    $.ajax({
        url: '{{route("favoritos.lista")}}',
        method: 'GET',
     

        success: function(response) {
            
            $('.lista-produtos').html(response); 
        },
        error: function(xhr) {
            
            console.error(xhr.responseText);
        }
    });
}
listaFavoritos()
$("body").on('click', '#btn-search', function (e) {
    filtrar();
});


window.onload = function () {
    // filtrar();
    setTimeout(function() {
        $(".loading").css("display", "none");
    }, 1000);

};

$("body").on('change', '.periodo', function (e) { 
    e.preventDefault();
    mudarData();
});
$("body").on('change', '.categoria', function (e) { 
    e.preventDefault();
    filtrar();
});
$("body").on('change', '.marcas', function (e) { 
    e.preventDefault();
    filtrar();
});




</script>

@endsection