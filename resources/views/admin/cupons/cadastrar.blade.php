@if(isset($cupom))
<a href="#" class="tooglegeCollapse float-end" data-target="#collapse-Cupom2"><i class="fas fa-times"></i></a>

<!--FORMULARIO EDITAR-->
    <form action="{{route('admin.cupons.update',['id'=>$cupom->id])}}" id="atualizar-cupons" enctype="multipart/form-data">
            @csrf
            <div class="row mt-2 arial12-font">
           
                <div class="form-group col-sm-4">
                    <span class="titulo"> Código: *</span>          
                    <input type="text" name="codigo" value="{{$cupom->codigo}}"  class="form-control text-uppercase" required>  
                </div>

                <div class="form-group col-sm-4">
                <span class="titulo"> Modalidade: *</span>          
                    <select name="modalidade" required id="" class="form-select">
                       
                        <option value="frete" @if($cupom->modalidade == 'frete') selected @endif>Frete</option>
                        <option value="produtos" @if($cupom->modalidade == 'produtos') selected @endif>Produtos</option>
                    </select>
               </div>    
               <div class="form-group col-sm-4">
                    <span class="titulo"> Tipo: *</span>          
                    <select name="tipo" required id="" class="form-select">
                        
                        <option value="porcentagem" @if($cupom->tipo == 'porcentagem') selected @endif>Porcentagem</option>
                        <option value="real" @if($cupom->tipo == 'real') selected @endif>Real</option>
                    </select>
                </div>
                <div class="form-group col-sm-3">
                    <span class="titulo"> Quantidade: *</span>          
                    <input type="number" name="qtd" value="{{$cupom->qtd}}"   class="form-control" required>  
                </div>

                <div class="form-group col-sm-3">
                    <span class="titulo"> Valor: *</span>          
                    <input type="text" name="valor" value="{{$cupom->valor}}"  class="form-control moneyMask" required>  
                </div>

                <div class="form-group col-sm-3">
                    <span class="titulo"> Valor Minimo: *</span>          
                    <input type="text" name="valor" value="{{$cupom->valor_minimo}}"  class="form-control moneyMask" required>  
                </div>
                    

                    <div class="col-sm-2 text-center ms-4 mt-3"> 
                        <button class="btn btn-success" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i> Atualizar</button>
                    </div>
            </div>
    </form>

@else

<a href="#" class="tooglegeCollapse float-end" data-target="#collapse-Cupom"><i class="fas fa-times"></i></a>  <!-- X -->

<!--FORMULARIO CADASTRO-->
        <form id="cadastrar-cupons" enctype="multipart/form-data">
        @csrf
        <div class="row mt-2 arial12-font">

            <div class="form-group col-sm-4">
                <span class="titulo"> Código: *</span>          
                <input type="text" name="codigo"   class="form-control text-uppercase" required>  
            </div>
            <div class="form-group col-sm-4">
                <span class="titulo"> Modalidade: *</span>          
                <select name="modalidade" required id="" class="form-select">
                    <option value="">Selecione</option>
                    <option value="frete">Frete</option>
                    <option value="produtos">Produtos</option>
                </select>
            </div>    
            <div class="form-group col-sm-4">
                <span class="titulo"> Tipo: *</span>          
                <select name="tipo" required id="" class="form-select">
                    <option value="">Selecione</option>
                    <option value="porcentagem">Porcentagem</option>
                    <option value="real">Real</option>
                </select>
            </div>    
            <div class="form-group col-sm-3">
                <span class="titulo"> Quantidade: *</span>          
                <input type="number" name="qtd"   class="form-control" required>  
            </div>
            <div class="form-group col-sm-3">
                <span class="titulo"> Valor: *</span>          
                <input type="text" name="valor"   class="form-control moneyMask" required>  
            </div>
            <div class="form-group col-sm-3">
                <span class="titulo"> Valor Minimo: *</span>          
                <input type="text" name="valor_minimo"   class="form-control moneyMask" required>  
            </div>

            <div class="col-sm-3 mt-3 text-center"> 
                        <button class="btn btn-success" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i> Salvar</button>
            </div>
            
        </div>         
        
        </form>
@endif        


  