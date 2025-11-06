
<div class="col-12">
<div class="row bg-dark arial16-font text-light text-bold m-0 py-2">

        <div class="col-2">Franquia</div>
        <div class="col-2">Localização</div>
        <div class="col-2">Valor Entrega</div>
        <div class="col-2">Tempo Entrega</div>
        <div class="col-2 text-center">Status</div>
        <div class="col-2 text-center">Ações</div>
    </div>
</div>
<div class="col-12 mt-4">
@foreach($regioes as $k => $regiao)
<div class="row m-0 py-2 border-bottom arial14-font-normal ">
        <div class="col-2">
            {{$regiao->franquia->nome_responsavel ?? ''}}
        </div>
        <div class="col-2">
            {{$regiao->bairro ?? ''}}<br>
            {{$regiao->cidade ?? ''}}
        </div>
        <div class="col-2">
        R$ {{ getMoney($regiao->valor_entrega_expresso) }} <br>
        R$ {{ getMoney($regiao->valor_entrega_economico) }}
        </div>
        <div class="col-2">
            {{$regiao->tempo_entrega ?? ''}}
        </div>
        <div class="col-2 justify-content-center d-flex">
            <div class="form-check form-switch">
                <input class="form-check-input status-categoria"
                    type="checkbox" name="status" role="switch" 
                    value="ativo"
                    data-id="{{$regiao->id}}"
                    @if($regiao->status == 'ativo')
                    checked
                    @endif>
                <label class="form-check-label" for="flexSwitchCheckChecked"> @if($regiao->status == 'ativo') Ativo @else Inativo @endif</label>
            </div>
        </div>
        <div class="col-2 text-center">
            <a href="{{route('admin.regiao_atendida.edit', $regiao->id)}}" class="btn btn-sm btn-icon-only btn-secondary"> <i class="fas fa-pencil"></i> </a>
            <a href="{{route('admin.regiao_atendida.delete', $regiao->id) }}" class="btn btn-sm btn-icon-only btn-danger btn-delete"> <i class="fas fa-trash"></i> </a>           
        </div>
    </div>
@endforeach
</div>
            
    
          


