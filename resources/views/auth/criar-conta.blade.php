@extends('layouts.site')

@section('assets')
<style>
    button:disabled {
        opacity: 0.3;
    }
    .botaocep{
        background-color: #02719E;
        border: 1px #02719E solid;
    }
    .botaocep:hover{
        background-color: transparent;
        border: 1px #02719E solid;
    }
    .botaocep i{
        color: #fff !important;
        font-size: 20px !important;
    }
    .botaocep:hover i{
        color: #02719E !important;
    }

    .error{
        font-size: 15px;
    }
</style>
@endsection

@section('content')

<section class="topo">
    <div class="container">
        <p>Criar conta</p>
    </div>
</section>

<div class="container">
    <section class="card-cadastro mt-5 mb-sm-5 p-sm-5 pb-sm-4">
        <div class="row pb-sm-4 p-3">
            <form action="{{route('site.auth.store')}}" id="formStore" method="POST" enctype="multipart/form-data">
                @csrf
                <i class="fas fa-user"></i><span> Informações Pessoais</span>
                <hr>
                <div class="row pb-sm-4">
                    <div class="col-sm-3 col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" value="fisica" id="flexRadioDefault1" checked>
                            <label class="form-check-label txt-check" for="flexRadioDefault1">
                                Pessoa física
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-3 col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" value="juridica" id="flexRadioDefault2">
                            <label class="form-check-label txt-check" for="flexRadioDefault2">
                                Pessoa jurídica
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-10 col-12">
                        <label for="" class="title-cadastro">Nome Completo*</label>
                        <input type="text" class="form-control" name="name">
                    </div>
                    <div class="col-sm-5 col-12 cpf">
                        <label for="" class="title-cadastro">CPF*</label>
                        <input type="text" class="form-control cpfMask" name="cpf" id="cpf">
                    </div>
                    <div class="col-sm-5 col-12 cnpj" style="display: none">
                        <label for="" class="title-cadastro">CNPJ*</label>
                        <input type="text" class="form-control cnpjMask" name="cnpj">
                    </div>
                    <div class="col-sm-5 col-12 data_nascimento">
                        <label for="" class="title-cadastro">Data de nascimento*</label>
                        <input type="date" class="form-control data_nascimento_flatpicker" name="data_nascimento">
                    </div>
                    <div class="col-sm-5 col-12">
                        <label for="" class="title-cadastro">Celular*</label>
                        <input type="text" class="form-control phoneMask" name="celular">
                    </div>
                    <div class="col-sm-5 col-12">
                        <label for="" class="title-cadastro">Telefone</label>
                        <input type="text" class="form-control phoneMask" name="telefone">
                    </div>
                </div>
                <!-- <span>Endereço</span>
                <hr>
                <div class="row pb-sm-4">
                    <div class="col-sm-3 col-12">
                        <label for="" class="title-cadastro">CEP*</label>
                        <input type="text" class="form-control" name="cep" id="cep">
                        <label for="" class="title-cadastro">CEP*</label>
                            <div class="input-group ">
                            <input type="text" class="form-control cepMask border-radius-bottom-end-0" name="cep" id="buscaCep" required>
                            <button class="btn botaocep mb-0" type="button" >  
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-7 col-12">
                        <label for="" class="title-cadastro">Endereço*</label>
                        <input type="text" class="form-control" name="endereco">
                    </div>
                    <div class="col-sm-5 col-12">
                        <label for="" class="title-cadastro">Bairro*</label>
                        <input type="text" class="form-control" name="bairro">
                    </div>
                    <div class="col-sm-2 col-12">
                        <label for="" class="title-cadastro">Número*</label>
                        <input type="text" class="form-control" name="numero">
                    </div>
                    <div class="col-sm-3 col-12">
                        <label for="" class="title-cadastro">Cidade*</label>
                        <input type="text" class="form-control" name="cidade">
                    </div>
                    <div class="col-sm-3 col-12">
                        <label for="" class="title-cadastro">Estado*</label>
                        <input type="text" class="form-control" name="estado">
                    </div>
                    <div class="col-sm-3 col-12">
                        <label for="" class="title-cadastro">País*</label>
                        <input type="text" class="form-control" name="pais">
                    </div>
                    <div class="col-sm-4 col-12">
                        <label for="" class="title-cadastro">Complemento</label>
                        <input type="text" class="form-control" name="complemento">
                    </div>
                </div> -->
                <span>Informações de Login</span>
                <hr>
                <div class="row pb-sm-4">
                    <div class="col-sm-10 col-12">
                        <label for="" class="title-cadastro">E-mail*</label>
                        <input type="email" class="form-control" name="email" placeholder="user123@usermail.com">
                    </div>
                    <div class="col-sm-10 col-12">
                        <label for="" class="title-cadastro">Confirmar e-mail*</label>
                        <input type="email" class="form-control" name="confirmar_email" placeholder="user123@usermail.com">
                    </div>
                    <div class="col-sm-5 col-12">
                        <label for="" class="title-cadastro">Senha*</label>
                        <input type="password" class="form-control" name="password" placeholder="********">
                    </div>
                    <div class="col-sm-5 col-12">
                        <label for="" class="title-cadastro">Confirmar senha*</label>
                        <input type="password" class="form-control" name="confirmar_senha" placeholder="********">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="termos">
                            <label class="form-check-label txt-check" for="termos">
                                Concordo com os <strong>Termos e Condições</strong> e <strong>Política de privacidade</strong>
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-10 col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="autorizo">
                            <label class="form-check-label txt-check" for="autorizo">
                                Autorizo o FaciliTrip a salvar os dados meus fornecidos neste cadastro para otimizar o atendimento e melhorar minha experiência com o serviço.
                            </label>
                        </div>
                    </div>
                </div>
                <div class="row d-flex justify-content-center p-sm-4 mt-4">
                    <div class="col-sm-4 col-12">
                        <button type="submit" class="btn-finalizar-cadastro" id="finalizarCadastroBtn" disabled>Finalizar cadastro</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<div class="clearfix"></div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', (event) => {
        const radioPessoaFisica = document.getElementById('flexRadioDefault1');
        const radioPessoaJuridica = document.getElementById('flexRadioDefault2');
        const cpf = document.querySelector('.cpf');
        const cnpj = document.querySelector('.cnpj');
        const data_nascimento = document.querySelector('.data_nascimento');

        radioPessoaJuridica.addEventListener('change', function() {
            if (this.checked) {
                cnpj.style.display = 'block';
                cpf.style.display = 'none';
                data_nascimento.style.display = 'none';
            }
        });

        radioPessoaFisica.addEventListener('change', function() {
            if (this.checked) {
                cnpj.style.display = 'none';
                cpf.style.display = 'block';
                data_nascimento.style.display = 'block';
            }
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const nomeCompleto = document.querySelector("input[name='name']");
        const celular = document.querySelector("input[name='celular']");
        const email = document.querySelector("input[name='email']");
        const confirmarEmail = document.querySelector("input[name='confirmar_email']");
        const senha = document.querySelector("input[name='password']");
        const confirmarSenha = document.querySelector("input[name='confirmar_senha']");
        const termos = document.getElementById('termos');
        const autorizo = document.getElementById('autorizo');
        const finalizarCadastroBtn = document.getElementById('finalizarCadastroBtn');

        let cpf_cnpj = document.querySelector("input[name='cpf']");
        
        document.querySelectorAll('input[name="flexRadioDefault"]').forEach(radio => {
            radio.addEventListener('change', function() {
                cpf_cnpj = this.value === 'fisica' ? document.querySelector("input[name='cpf']") : document.querySelector("input[name='cnpj']");
            });
        });

        function checkFormCompletion() {
            const isFormComplete = nomeCompleto.value && cpf_cnpj.value && celular.value &&
                email.value && confirmarEmail.value && senha.value && confirmarSenha.value &&
                termos.checked && autorizo.checked;

            finalizarCadastroBtn.disabled = !isFormComplete;
        }

        const inputs = [nomeCompleto, cpf_cnpj, celular, email, confirmarEmail, senha, confirmarSenha];
        inputs.forEach(input => input.addEventListener('input', checkFormCompletion));
        [termos, autorizo].forEach(checkbox => checkbox.addEventListener('change', checkFormCompletion));
    });

    
$("#formStore").submit(function (e) {
    e.preventDefault();
    $("span.error").remove();
    $.ajax({
        type: "POST",
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function (data) {
            swal({
                title: "Parabéns",
                text: "Cadastro realizado com sucesso!.",
                icon: "success",
            }).then(function() {
                window.location.href = '{{route("site.index")}}';
            });
            $("#formStore")[0].reset();
            $(".disabled").remove();
        },
        error: function (err) {
            console.log(err);

            if (err.status == 422) { // when status code is 422, it's a validation issue
                console.log(err.responseJSON);
                $('#success_message').fadeIn().html(err.responseJSON.message);
                // you can loop through the errors object and show it to the user
                console.warn(err.responseJSON.errors);
                // display errors on each form field
                $.each(err.responseJSON.errors, function (i, error) {
                    var el = $(document).find('[name="' + i + '"]');
                    el.after($('<span class="error" style="color: red;">' + error[0] +
                        '</span>'));
                });
            }
        }
    });
});

$('#cpf').on('change', function() {

    var cpfInput = this.value;

    if (validaCPF(cpfInput)) { 
    
        return true

    } else {
    
        swal({
            title: "CPF inválido!",
            icon: "error",
            }).then(function() {
        
                $('#cpf').val('');
            });
    }
});

function validaCPF(cpf) {
    var Soma = 0
    var Resto

    var strCPF = String(cpf).replace(/[^\d]/g, '')

    if (strCPF.length !== 11)
    return false

    if ([
    '00000000000',
    '11111111111',
    '22222222222',
    '33333333333',
    '44444444444',
    '55555555555',
    '66666666666',
    '77777777777',
    '88888888888',
    '99999999999',
    ].indexOf(strCPF) !== -1)
    return false

    for (i=1; i<=9; i++)
    Soma = Soma + parseInt(strCPF.substring(i-1, i)) * (11 - i);

    Resto = (Soma * 10) % 11

    if ((Resto == 10) || (Resto == 11)) 
    Resto = 0

    if (Resto != parseInt(strCPF.substring(9, 10)) )
    return false

    Soma = 0

    for (i = 1; i <= 10; i++)
    Soma = Soma + parseInt(strCPF.substring(i-1, i)) * (12 - i)

    Resto = (Soma * 10) % 11

    if ((Resto == 10) || (Resto == 11)) 
    Resto = 0

    if (Resto != parseInt(strCPF.substring(10, 11) ) )
    return false

    return true
}
</script>
@endsection
