<form id="filtrar-entregas" method="POST" action="{{ route('admin.filtrar_entregas') }}">
@csrf  
<div class="row my-4">

    <div class="col-2">
        <h4>Devoluções</h4>
    </div>
        
    <div class="col-3">
    <input type="text" class="form-control" size="5" id="procurar" name="procurar" placeholder="Procurar...">
    </div>

    <div class="col-2">
        <input type="text" name="data_inicial" value="" id="placeholder-text" class="text-center form-input flatPicker"
        placeholder="00/00/00">
    </div>

    <div class="col-1 text-center pt-2">
        até
    </div>

    <div class="col-2">
        <input type="text" name="data_final" id="placeholder-text" value="" class="text-center form-input flatPicker"
        placeholder="00/00/00">
    </div>
    <div class="col-2 pt-2">
        <a href="#" class="limpar-filtro"><i class="fas fa-filter"></i><span class="ms-1">Limpar</span></a>
    </div>

</div>
</form>

    <div class="lista-Devolucoes">
        @include('admin.dashboard.include._list-devolucoes')
    </div>


