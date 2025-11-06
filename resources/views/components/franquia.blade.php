<div>

    <!-- <div class="modal" id="modalFranquia" tabindex="-1">
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="container">
                    <div class="row">
                            <div class="col">
                                <img src="{{ asset('assets/img_facilitoy/logo.png') }}" alt="">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                    <h5 > Em qual região você vai alugar?<br>
                                <div >Mostraremos apenas os produtos disponíveis para a área selecionada abaixo.</div>
                            </h5>
                            </div>
                        </div>
                        <div class="row mx-0">
                            <div class="col">
                                <form action="{{route('localizacao.store')}}" id="formLocalizacao">
                                @csrf
                                    <div class="col-12">
                                        <label for="">CEP</label>
                                        <input type="text" class="form-control cepMask text-center" value="{{@localizacao()->cep}}"  name="cep" id="cep_loc">
                                        <span></span>
                                    </div>  
                                    <input type="hidden" class="form-control" name="bairro" value="" id="bairro_loc">
                                    <input type="hidden" class="form-control" name="cidade" value="" id="cidade_loc">
                                    <input type="hidden" class="form-control" name="estado" value="" id="estado_loc">
                                    <div class="d-flex justify-content-center col-12 mt-4">
                                        <button type="submit" class="btn-salvar btn btn-info text-light w-100 rounded-5">Confirmar Localização</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-modal p-sm-4">
                    <hr>
                    <div class="row mx-0">
                        <div class="col-12">
                            <p>Você também pode: </p> 
                        </div>

                        <div class="col-12">
                            <a href="#" class="btn-permitir link-primary">Permitir o uso de sua localização <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <div class="modal" id="modalFranquia" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <img src="{{ asset('assets/img_facilitoy/logo.png') }}" alt="">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div>Aluguel de brinquedos e acessórios infantis</div>
                        </div>
                    </div>
                    <div class="row mx-0">
                        <div class="col">
                            <form action="{{ route('localizacao.storeUnidade') }}" id="formSelecaoUnidade" method="POST">
                                @csrf
                                <div class="row mx-0 mt-2">
                                    <select name="id_franqueado" class="form-select" id="cidade">
                                        <option value="">Selecione a Facilitoy mais próxima de você</option>
                                        @foreach($regioesAtendidas as $estado => $regioes)
                                            <optgroup label="{{ $estado }}">
                                                @foreach($regioes as $regiao)
                                                    <option value="{{ $regiao->id_franqueado }}" data-cidade="{{ $regiao->cidade }}" data-estado="{{ $estado }}">
                                                        {{ $regiao->cidade }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                </div>
                                <input type="hidden" name="cidade" id="cidadeInput">
                                <input type="hidden" name="estado" id="estadoInput">
                                <div class="d-flex justify-content-center col-12 mt-3">
                                    <button type="submit" class="btn-salvar btn btn-info text-light w-100 rounded-5">Confirmar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



</div>

@push('scripts')
<script>

@if(localizacao()->franquia_id  === null )
    const myModal = new bootstrap.Modal('#modalFranquia', {
  keyboard: false,
  backdrop:'static',
})
myModal.show()
@endif

document.getElementById('cidade').addEventListener('change', function () {
        var selectedOption = this.options[this.selectedIndex];
        document.getElementById('cidadeInput').value = selectedOption.getAttribute('data-cidade');
        document.getElementById('estadoInput').value = selectedOption.getAttribute('data-estado');
    });




$("body").on('submit','#storeLocalizacao',function(e){
    e.preventDefault();
    $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (data) {
                window.location.href = data.url;      
            },
            error: function(err) {
                if (err.responseJSON.error === 'horario' || err.responseJSON.error === 'frete') {
                    var errorContainer = document.querySelector('#errorContainer');
                    errorContainer.innerHTML = err.responseJSON.msg;
                }
            }
        });
})
$("body").on('change','#storeLocalizacao',function(e){
    e.preventDefault();
    $.ajax({
            type: "POST",
            url: '{{asset("localizacao.buscaCidade")}}',
            data: $("#storeLocalizacao").serialize(),
            success: function (data) {
                   
            },
            error: function(err) {
                if (err.responseJSON.error === 'horario' || err.responseJSON.error === 'frete') {
                    var errorContainer = document.querySelector('#errorContainer');
                    errorContainer.innerHTML = err.responseJSON.msg;
                }
            }
        });
})
</script>
@endpush