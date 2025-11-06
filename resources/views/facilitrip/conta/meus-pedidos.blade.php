@extends('layouts.facilitrip')

@section('content')
            <section class="topo">
                <div class="container">
                    <p>Meus Pedidos</p>
                </div>
            </section>

            <div class="container">

                <div class="row mt-5">
                    <div class="col-12">
                        <p class="data-encomenda mb-sm-0">Encomenda feita em 25 de Dezembro de 2023</p>

                        <div class="row mx-0">
                            <div class="col-sm-4 card-pedido">
                                <img src="/assets/img/item-2.png" alt="">
                                <p class="mt-sm-4">Bebê conforto</p>
                                <p class="mb-sm-0">R$150,00</p>
                            </div>
                            <div class="col-sm-4 card-pedido">
                                <a href="#">Alugar novamente</a>
                            </div>
                            <div class="col-sm-4 card-pedido">
                                <div class="col-sm-3">
                                    <a href="#">Recebido</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <div class="col-12">
                        <p class="data-encomenda mb-sm-0">Encomenda feita em 25 de Dezembro de 2023</p>

                        <div class="row mx-0 mb-sm-0 mb-5">
                            <div class="col-sm-4 card-pedido">
                                <img src="/assets/img/item-3.png" alt="">
                                <p class="mt-sm-4">Berço Moisés</p>
                                <p class="mb-sm-0">R$123,00</p>
                            </div>
                            <div class="col-sm-4 card-pedido">
                                <a href="#">Alugar novamente</a>
                            </div>
                            <div class="col-sm-4 card-pedido">
                                <div class="col-sm-3">
                                    <a href="#">Recebido</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="clearfix"></div>
@endsection