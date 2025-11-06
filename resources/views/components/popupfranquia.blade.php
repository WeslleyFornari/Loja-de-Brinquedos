<div>
    <div class="modal" id="modalFranquia" tabindex="-1">
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content">
                

                
                
                <div class="modal-body">
                    <form action="{{route('localizacao.storeUnidade')}}" id="storeLocalizacao">
                        @csrf
                        
                        <div class="row">
                            <div class="col">
                                <img src="{{ asset('assets/img_facilitoy/logo.png') }}" alt="">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <h4>Aluguel de brinquedos e acessórios infantis</h4>
                            </div>
                            <div class="col-12 mb-3">
                                <select name="franquia_id" class="form-select" placeholder="">
                                    <option value="" disabled selected>Selecione a Facilitoy mais proxima de você</option>
                                    @foreach(@$franquias as $k => $group)
                                    <optgroup label="{{$k}}">
                                        @foreach($group as $key => $val)
                                            <option value="{{$val->id}}">{{$val->cidade}}</option>
                                        @endforeach
                                    </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <button class="btn btn-info text-light w-100 rounded-5">Ir para o Site</button>
                            </div>
                            <div class="col-12 mb-3">
                                <p>Não encontrou sua cidade? <a href="https://facilitoyfranquia.com.br/" class="link-primary" target="_blank">Seja um franqueado Facilitoy!</a></p>
                            </div>
                        </div>
                    </form>
                </div>
              
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>

@if($setFranquia  === null )
    const myModal = new bootstrap.Modal('#modalFranquia', {
  keyboard: false,
  backdrop:'static',
})
myModal.show()
@endif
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
</script>
@endpush