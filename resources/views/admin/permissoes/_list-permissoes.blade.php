
<div class="col-12">
    <div class="row bg-dark arial16-font text-light text-bold m-0 py-2">
        <div class="col-3">Nome</div>
        <div class="col-2">Permissoes</div>
        <div class="col-2 text-center">Status</div>
        <div class="col-2 text-center">Ações</div>
    </div>
</div>
<div class="col-12 mt-4">
@foreach($usuarios as $k => $user)
    <div class="row m-0 py-2 border-bottom arial14-font-normal ">

        <div class="col-3">
            {{$user->name ?? ''}}
        </div>
        <div class="col-2">
            <a href="{{route('admin.permissoes.permissoes', $user->id)}}" target="_blank" class="btn btn-sm btn-primary">Ver</a>
        </div>
        <div class="col-2"></div>
        <div class="col-2 text-center">
            <a href="" class="btn btn-sm btn-icon-only btn-secondary edit"> <i class="fas fa-pencil"></i> </a>
            <a href="" class="btn btn-sm btn-icon-only btn-danger btn-delete"> <i class="fas fa-trash"></i> </a>           
        </div>
    </div>
@endforeach
</div>
            
    
          


