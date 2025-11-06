@extends('layouts.facilitrip')

@section('content')

<section class="topo">
    <div class="container">
        <p class="pt-2 pt-sm-0">Protocolos e Atendimento</p>
    </div>
</section>

<div class="container">
    <div class="card-contato">
        <div class="row mt-5 p-sm-5 p-4">
            <div class="col-12">
                <div class="row">
                    <div class="col-sm-8 col-12">
                        <div class="title">Chat de atendimento</div>
                        <small>Segunda à sábado das 08:00 às 20:00 <br> Horário de Brasília (UTC -3) <br> Não atendemos aos domingos e feriados nacionais.</small>

                        <br>
                        <br>

                        <div class="title">E-mail de contato</div>
                        <small>Envie um e-mail para nossa equipe em <strong>facilitrip@email.com.br</strong>, responderemos o seu contato em até 2 dias úteis.</small>
                    </div>
                    <div class="col-sm-auto col-12 text-center">
                        <small>Estamos online!</small>
                        <div class="btn-atendimento mt-3">
                            <a href="#">Iniciar atendimento</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-contato mt-sm-0 mt-4">
        <div class="row mt-sm-5 mb-5 p-sm-5 p-4">
            <div class="col-12">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <div class="title">Filtrar Protocolos por:</div>
                    </div>
                    <div class="col-sm-3 col-12">
                        <label for="">Categorias</label>
                        <select class="form-select" aria-label="Default select example">
                            <option selected></option>
                            <option value="1">Brinquedos</option>
                            <option value="2">Aluguel</option>
                        </select>
                    </div>
                    <div class="col-sm-3 col-12">
                        <label for="">Status</label>
                        <select class="form-select" aria-label="Default select example">
                            <option selected></option>
                            <option value="1">Brinquedos</option>
                            <option value="2">Aluguel</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="clearfix"></div>

@endsection