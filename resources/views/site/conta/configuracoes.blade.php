@extends('layouts.site')

@section('content')

<section class="topo">
    <div class="container">
        <p>Configurações</p>
    </div>
</section>
<form action="{{route('site.auth.update')}}" id="formStore" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="container">
        <section class="card-cadastro mt-sm-5 mb-sm-5 p-sm-5 pb-sm-4 p-3 mt-4">
            <i class="fas fa-user"></i><span> Conta</span>

            <!-- <div class="row pb-sm-4">
                        <form class="d-flex flex-column align-items-center">
                            <div class="col-12">
                                <div class="col-sm-10 col-12">
                                    <label for="" class="title-cadastro">Nome Completo*</label>
                                    <input type="text" class="form-control" id="exampleFormControlInput1">
                                </div>
                                <div class="row">
                                    <div class="col-sm-5 col-12">
                                        <label for="" class="title-cadastro">Email*</label>
                                        <input type="email" class="form-control" id="exampleFormControlInput1">
                                    </div>
                                    <div class="col-sm-5 col-12">
                                        <label for="" class="title-cadastro">Telefone</label>
                                        <input type="number" class="form-control" id="exampleFormControlInput1">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div> -->

            <div class="row pb-sm-4">
                <div class="col-sm-10 col-12">
                    <label for="" class="title-cadastro">Nome Completo*</label>
                    <input type="text" class="form-control" name="name" value="{{Auth::user()->name}}">
                </div>
                <div class="col-sm-10 col-12">
                    <label for="" class="title-cadastro">Email*</label>
                    <input type="text" class="form-control" name="email" value="{{Auth::user()->email}}">
                </div>
                <div class="col-sm-5 col-12 cpf">
                    <label for="" class="title-cadastro">CPF*</label>
                    <input type="text" class="form-control cpfMask" name="cpf" value="{{ Auth::user()?->dados?->cpf }}">
                </div>
                <div class="col-sm-5 col-12 cnpj" @if (Auth::user()?->dados?->cpf) style="display: none" @endif>
                    <label for="" class="title-cadastro">CNPJ*</label>
                    <input type="text" class="form-control cnpjMask" name="cnpj" value="{{Auth::user()?->dados?->cnpj}}">
                </div>
                <div class="col-sm-5 col-12 data_nascimento">
                    <label for="" class="title-cadastro">Data de nascimento</label>
                    <input type="date" class="form-control " name="data_nascimento" value="{{Auth::user()?->dados?->data_nascimento->format('Y-m-d')}}">
                </div>
                <div class="col-sm-5 col-12">
                    <label for="" class="title-cadastro">Celular*</label>
                    <input type="text" class="form-control phoneMask" name="celular" value="{{Auth::user()?->dados?->celular}}">
                </div>
                <div class="col-sm-5 col-12">
                    <label for="" class="title-cadastro">Telefone</label>
                    <input type="text" class="form-control phoneMask" name="telefone" value="{{Auth::user()?->dados?->telefone}}">
                </div>
            </div>

            <!-- <i class="fa-regular fa-money-bill-1 mt-sm-0 mt-4"></i> <span>Pagamento</span>
                    <div class="row pb-sm-4">
                        <form class="d-flex flex-column align-items-center">
                            <div class="col-12">

                                <div class="row">
                                    <div class="col-sm-5 col-12">
                                        <label for="" class="title-cadastro">Plano</label>
                                        <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="">
                                    </div>
                                    <div class="col-sm-5 col-12">
                                        <label for="" class="title-cadastro">Intervalo de Cobrança</label>
                                        <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Mensal">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div> -->

            <i class="fas fa-location-dot mt-sm-0 mt-4"></i> <span>Endereço</span>
            <div class="row pb-sm-4">
                @foreach (Auth::user()->enderecos as $endereco)
                @if($endereco->numero)
                <div class="row" id="endereco-{{$endereco->id}}">
                    <div class="col-sm-6 col-8">
                        <div class="d-flex m-3 ms-0">
                            <div class="me-2" style="width: 40px; height: 40px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                            <label class="form-check-label" for="endereco">
                                {{$endereco->apelido}}<br>
                                {{$endereco->enderecoCompleto()}} <br>
                                {{$endereco->enderecoCompleto2()}}
                            </label>
                        </div>
                    </div>
                    <div class="align-content-center col-sm-2 col-4 row">
                        <a href="{{route('site.auth.editEndereco', $endereco->id) }}" class="btn btn-sm btn-icon-only btn-secondary edit col-6"> <i class="fas fa-pencil"></i> </a>
                        <a href="{{route('site.auth.deleteEndereco', $endereco->id) }}" class="btn btn-sm btn-icon-only btn-danger btn-destroyEndereco col-6" data-id="{{$endereco->id}}"> <i class="fas fa-trash"></i> </a>
                    </div>
                </div>
                @endif
                @endforeach
                <div class="" id="enderecosview"></div>
            </div>
            <div class="col-12 d-flex pb-3">
                <a href="#" class="abrirEndereco">
                    <i class="fas fa-plus-circle" style="font-size:35px;"></i>
                    <span style="font-size: 20px" class="ps-2">Adicionar Endereço</span>
                </a>
            </div>

            <!-- <i class="fas fa-lock mt-sm-0 mt-4"></i> <span>Redefinir Senha</span>
                    <div class="row pb-sm-4">
                        <form class="d-flex flex-column align-items-center">
                            <div class="col-12">

                                <div class="row">
                                    <div class="col-sm-5 col-12">
                                        <label for="" class="title-cadastro">Senha</label>
                                        <input type="password" class="form-control" id="exampleFormControlInput1" placeholder="Mínimo 8 caracteres">
                                    </div>
                                    <div class="col-sm-5 col-12">
                                        <label for="" class="title-cadastro">Confirmar Senha</label>
                                        <input type="password" class="form-control" id="exampleFormControlInput1">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div> -->

            <div class="row p-5">
                <div class="col-12 mt-sm-4">
                    <div class="row d-flex justify-content-end gap-sm-3">
                        <div class="col-sm-2 col-12 btn-descartar">
                            <a id="btnDeleteAccount" href="{{route('site.auth.delete', Auth::user()->id)}}">Excluir Conta</a>
                        </div>
                        <div class="col-sm-2 col-12 mt-sm-0 mt-3">
                            <button type="submit" class="btn-atualizar">Atualizar</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</form>

<div class="clearfix"></div>

<div class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-hidden="true" id="modalEndereco">

    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Novo Endereço</h5>
                <button type="button" class="btn btn-sm close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body" id="conteudo-login">
                <form action="" id="formEndereco" method="POST" enctype="multipart/form-data" class="d-flex flex-column align-items-center">
                    @csrf
                    <div class="row">
                        <input type="hidden" name="editado">
                        <div class="col-sm-12 col-12">
                            <label for="" class="title-cadastro">Apelido*</label>
                            <input type="text" class="form-control" name="apelido" required>
                        </div>
                        <div class="col-12">
                            <!-- <input type="text" class="form-control" name="cep" id="cep"> -->
                            <label for="" class="title-cadastro">CEP*</label>
                            <div class="input-group ">
                                <input type="text" class="form-control cepMask border-radius-bottom-end-0 cep-input" name="cep" id="buscaCep" required>
                                <button class="btn botaocep mb-0" type="button">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-12 col-12">
                            <label for="" class="title-cadastro">Endereço*</label>
                            <input type="text" class="form-control" name="endereco" required>
                        </div>
                        <div class="col-sm-9 col-12">
                            <label for="" class="title-cadastro">Bairro*</label>
                            <input type="text" class="form-control" name="bairro" required>
                        </div>
                        <div class="col-sm-3 col-12">
                            <label for="" class="title-cadastro">Número*</label>
                            <input type="text" class="form-control" name="numero" required>
                        </div>
                        <div class="col-sm-5 col-12">
                            <label for="" class="title-cadastro">Cidade*</label>
                            <input type="text" class="form-control" name="cidade" required>
                        </div>
                        <div class="col-sm-3 col-12">
                            <label for="" class="title-cadastro">Estado*</label>
                            <!-- <input type="text" class="form-control" name="estado" required> -->
                            <select name="estado" class="form-select" required>
                                @foreach (estados() as $sigla => $estado)
                                <option value="{{ $sigla }}">{{ $sigla }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-4 col-12">
                            <label for="" class="title-cadastro">País*</label>
                            <input type="text" class="form-control" name="pais" required>
                        </div>
                        <div class="col-sm-6 col-12">
                            <label for="" class="title-cadastro">Complemento</label>
                            <input type="text" class="form-control" name="complemento">
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    function buscaCep(cep) {
        $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function(dados) {
            if (dados.erro) {
                var el = $(document).find('.cep-input');
                el.after('<span class="error" style="color: red;">CEP não encontrado!</span>');
            } else {
                $("input[name='endereco']").val(dados.logradouro);
                $("input[name='bairro']").val(dados.bairro);
                $("input[name='cidade']").val(dados.localidade);
                $("select[name='estado']").val(dados.uf);
                $("input[name='pais']").val('BR');
            }
        }).fail(function() {
            alert("Erro ao buscar CEP. Tente novamente.");
        });
    }
    $("body").on('change', '.cep-input', function() {
        buscaCep($(this).val())
    });

    $('#btnDeleteAccount').on('click', function(e) {
        e.preventDefault();

        swal({
            title: "Você tem certeza?",
            text: "Você removerá permanentemente sua conta.",
            icon: "warning",
            dangerMode: true,
            buttons: {
                cancel: {
                    text: "Cancelar",
                    value: null,
                    visible: true,
                    className: "",
                    closeModal: true,
                },
                confirm: {
                    text: "Sim, excluir conta!",
                    value: true,
                    visible: true,
                    className: "",
                    closeModal: true
                }
            }
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: "{{ route('site.auth.delete', Auth::user()->id) }}",
                    type: 'GET',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        swal("Excluída!", "Sua conta foi excluída.", "success").then(() => {
                            window.location.href = "{{ route('site.index') }}";
                        });
                    },
                    error: function(xhr, status, error) {
                        swal("Erro!", "Ocorreu um erro ao tentar excluir sua conta.", "error");
                    }
                });
            }
        });
    });

    $("body").on('submit', '#formEndereco', function(e) {

        e.preventDefault();
        $("span.error").remove()

        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(data) {
                var url = '{{ route("site.auth.deleteEndereco", ["id" => ":id"]) }}';
                url = url.replace(':id', data.id);
                var url2 = '{{ route("site.auth.editEndereco", ["id" => ":id"]) }}';
                url2 = url2.replace(':id', data.id);
                var editado = $("#formEndereco input[name='editado']").val();

                if (editado == 'sim') {
                    var endereco = document.querySelector(`#endereco-${data.id}`);
                    endereco.innerHTML = `
                    <div class="row">
                        <div class="col-6">
                            <div class="d-flex m-3 ms-0">
                                <div class="me-2" style="width: 40px; height: 40px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-map-marked-alt"></i>
                                </div>
                                <label class="form-check-label" for="endereco">
                                    ${data.apelido}<br>
                                    ${data.endereco}, n° ${data.numero} - ${data.bairro}<br>
                                    CEP: ${data.cep} - ${data.cidade}, ${data.estado}
                                </label>
                            </div>
                        </div>
                        <div class="align-content-center col-2 row">
                            <a href="${url2}" class="btn btn-sm btn-icon-only btn-secondary edit col-6"> 
                                <i class="fas fa-pencil"></i> 
                            </a>
                            <a href="${url}" class="btn btn-sm btn-icon-only btn-danger btn-destroy col-6">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                `;
                } else {
                    var enderecos = document.querySelector('#enderecosview');
                    enderecos.insertAdjacentHTML('afterend', `
                    <div class="row">
                        <div class="col-6">
                            <div class="d-flex m-3 ms-0">
                                <div class="me-2" style="width: 40px; height: 40px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-map-marked-alt"></i>
                                </div>
                                <label class="form-check-label" for="endereco">
                                    ${data.apelido}<br>
                                    ${data.endereco}, n° ${data.numero} - ${data.bairro}<br>
                                    CEP: ${data.cep} - ${data.cidade}, ${data.estado}
                                </label>
                            </div>
                        </div>
                        <div class="align-content-center col-2 row">
                            <a href="${url2}" class="btn btn-sm btn-icon-only btn-secondary edit col-6"> 
                                <i class="fas fa-pencil"></i> 
                            </a>
                            <a href="${url}" class="btn btn-sm btn-icon-only btn-danger btn-destroy col-6">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                `);
                }

                $("#formEndereco")[0].reset();
                $('#modalEndereco').modal('hide');
                location.reload();
            },

            error: function(err) {
                console.log(err);

                if (err.status == 422) {
                    console.log(err.responseJSON);
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    console.warn(err.responseJSON.errors);

                    $.each(err.responseJSON.errors, function(i, error) {
                        var el = $(document).find('[name="' + i + '"]');
                        el.after($('<span class="error" style="color: red; font-size:12px; margin-left:10px; border: none; font-weight: bold;">' + error[0] +
                            '</span>'));
                    });
                }
            }
        })
    })

    $("body").on('click', '.abrirEndereco', function(e) {
        e.preventDefault();

        var usuario = $(this).data('usuario');

        var url = '{{ route("site.auth.storeEnderecos") }}';

        $('#modalEndereco').modal('show');
        $("#formEndereco")[0].reset();
        $("#formEndereco").attr('action', url);
        $("#formEndereco").append('<input type="hidden" name="_method" value="POST">');
        $("#formEndereco input[name='editado']").val('nao');
    });

    $("body").on('click', '.edit', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        $.get(url, function(data) {
            console.log(data)

            $("#modalEndereco").modal('show');

            var url = '{{ route("site.auth.updateEnderecos", ["id" => ":id"]) }}';
            url = url.replace(':id', data.id);

            $("#formEndereco").attr('action', url);
            $("#formEndereco").append('<input type="hidden" name="_method" value="PUT">');

            $("#formEndereco input[name='apelido']").val(data.apelido);
            $("#formEndereco input[name='editado']").val('sim');
            $("#formEndereco input[name='cep']").val(data.cep);
            $("#formEndereco input[name='endereco']").val(data.endereco);
            $("#formEndereco input[name='bairro']").val(data.bairro);
            $("#formEndereco input[name='numero']").val(data.numero);
            $("#formEndereco input[name='cidade']").val(data.cidade);
            $("#formEndereco select[name='estado']").val(data.estado);
            $("#formEndereco input[name='pais']").val(data.pais);
            $("#formEndereco input[name='complemento']").val(data.complemento);


            $("#formEndereco").addClass('show');

        })
    })

    $("body").on('click', '.btn-destroyEndereco', function(e) {
        var url = $(this).attr('href');
        e.preventDefault();
        var id = $(this).data('id');
        var endereco = document.querySelector(`#endereco-${id}`);
        $(this).closest('tr').addClass("remove-row");
        $(this).closest('.row').addClass("remove-row");

        swal({
            title: "Você tem certeza?",
            text: "Você removerá permanentemente este item",
            icon: "warning",
            dangerMode: true,
            buttons: {
                cancel: {
                    text: "Cancelar",
                    value: null,
                    visible: true,
                    className: "",
                    closeModal: true,
                },
                confirm: {
                    text: "OK",
                    value: true,
                    visible: true,
                    className: "",
                    closeModal: true
                }
            }
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(data) {
                        if (willDelete) {
                            endereco.remove();
                            swal("Sucesso!", "Item removido com sucesso", "success");
                        }
                    },
                    error: function(err) {
                        var erro = err.responseJSON;
                        swal("Atenção!", erro.error, "error");
                    }
                });
            }
        });
    });

    $("#formStore").submit(function(e) {
        e.preventDefault();
        $("span.error").remove();
        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(data) {
                swal({
                    title: "Parabéns",
                    text: "Atualização realizada com sucesso!.",
                    icon: "success",
                }).then(function() {
                    window.location.href = '{{route("site.index")}}';
                });
                $("#formStore")[0].reset();
                $(".disabled").remove();
            },
            error: function(err) {
                console.log(err);

                if (err.status == 422) { // when status code is 422, it's a validation issue
                    console.log(err.responseJSON);
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    // you can loop through the errors object and show it to the user
                    console.warn(err.responseJSON.errors);
                    // display errors on each form field
                    $.each(err.responseJSON.errors, function(i, error) {
                        var el = $(document).find('[name="' + i + '"]');
                        el.after($('<span class="error" style="color: red;">' + error[0] +
                            '</span>'));
                    });
                }
            }
        });
    });
</script>
@endsection