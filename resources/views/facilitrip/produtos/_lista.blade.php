<div class="container">
    <p class="text-end" style="font-weight: 600">
        {{ $produtos->count() }} 
        {{ Str::plural('item', $produtos->count()) }} 
        {{ $produtos->count() === 1 ? 'encontrado' : 'encontrados' }} 
        para o período selecionado
    </p> 
<div class="row">
        @foreach($produtos as $k => $prod)
        <div class="col-sm-4 col-12 mb-3">
           @include('facilitrip.produtos._card-produto')
        </div>

        @endforeach
        
    </div>
</div>