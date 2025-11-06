@extends('layouts.facilitrip')

@section('content')

    
<!-- Produtos -->
    <section id="produtos">

        <div class="container">
            <div class="row">

                    <!-- Lista de Produtos -->
                    <div class="col-sm-12 col-12 lista-produtos">
                        @include('facilitrip.favoritos._lista')

                        {{ $favoritos->links() }}
                    </div>
                        
                    </div>

                    <!-- <div class="col-sm-12 mt-sm-5">
                        <nav aria-label="Page navigation example">
                            <ul class="pagination custom-pagination justify-content-center">
                                <li class="page-item"><a class="page-link" href="#"><i class="fas fa-chevron-left"></i></a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a></li>
                            </ul>
                        </nav>
                    </div> -->
        </div>
    </section>

    <div class="clearfix"></div>


@endsection


@section('scripts')




@endsection