<div class="container">
    <div class="row">
        <div class="col">
        <p class="" style="font-weight: 600">
        {{ $produtos->count() }} 
        
        {{ $produtos->count() === 1 || $produtos->count() === 0 ? 'item' : 'itens' }} 
        <!-- {{ Str::plural('item', $produtos->count()) }}  -->
        {{ $produtos->count() === 1 || $produtos->count() === 0 ? 'encontrado' : 'encontrados' }} 
        <!-- para o período selecionado -->
    </p> 
        </div>
    </div>
  
<div class="row">
        @foreach($produtos as $k => $prod)
        <div class="col-sm-4 col-6 mb-3">
           @include('site.produtos._card-produto')
        </div>

        @endforeach
        
    </div>
</div>