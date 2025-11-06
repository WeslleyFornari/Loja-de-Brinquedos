
<div class="p-4">
    <div class="row bg-dark arial16-font text-light text-bold m-0 py-2">
        <div class="col-3 text-center">Franquia</div>
        <div class="col-4 text-center">Produto</div>
        <div class="col-3 text-center">Código.</div>
        <div class="col-2 text-center">Ações</div>
    </div>
@foreach($estoques as $k => $estoque)
    <div class="row m-0 py-2 border-bottom arial14-font-normal align-items-center">
        <div class="col-3 text-center">
            {{$estoque->franquia->nome_franquia ?? ''}}
        </div>
        <div class="col-4 text-center">
            {{$estoque->produto->nome ?? ''}}
        </div>
        <div class="col-3 text-center">
            {{$estoque->codigo ?? ''}}
        </div>
        <div class="col-2 text-center">
            <a href="{{route('admin.estoque.edit', $estoque->id)}}" class="btn btn-icon-only btn-secondary edit btn-sm m-0"> <i class="fas fa-pencil"></i> </a>
            <a href="{{route('admin.estoque.delete', $estoque->id) }}" class="btn btn-icon-only btn-danger btn-delete btn-sm m-0"> <i class="fas fa-trash"></i> </a>           
        </div>
    </div>
@endforeach
</div>

<div class="p-4 d-flex justify-content-center">
    {!!$estoques->links()!!}
</div>
            
    