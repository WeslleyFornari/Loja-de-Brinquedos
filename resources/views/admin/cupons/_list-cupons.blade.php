
   
        <div class="row bg-dark arial16-font text-light text-bold m-0 py-2">

                       
                        <div class="col-2">Codigo </div>
                        
                        <div class="col-2">Modalidade </div>
                        <div class="col-1">Qtd </div>
                        <div class="col-2">Valor </div>
                        <div class="col-2">Tipo </div> 
                        <div class="col-1">Status </div>

                        <div class="col-2 text-center">Ações</div>                 
        </div>

                <!--BODY-->
                @foreach($cupons as $k => $cupom)
                <div class="row m-0 py-2 border-bottom arial14-font-normal align-cupoms-center">

                    
                     <div class="col-2">{{$cupom->codigo ?? ''}}</div>
                     
                     <div class="col-2">{{$cupom->modalidade ?? ''}}</div>
                     <div class="col-1">{{$cupom->qtd ?? ''}}</div>
                     <div class="col-2">{{getMoney($cupom->valor ?? '')}}</div>
                     <div class="col-2">{{$cupom->tipo ?? ''}}</div>

                        <div class="col-1 justify-content-center d-flex">
                                <div class="form-check form-switch">
                                    <input class="form-check-input status-categoria"
                                        type="checkbox" name="status" role="switch" 
                                        value="ativo"
                                        data-id="{{$cupom->id}}"
                                        @if($cupom->status == 'ativo')
                                        checked
                                        @endif>
                                    <label class="form-check-label" for="flexSwitchCheckChecked">@if($cupom->status == 'ativo') Ativo @else Inativo @endif</label>
                                </div>
                            </div>

                         <div class="col-2 text-center">
                               <a href="#"class="btn btn-info btn-sm show btn-icon-only preview-cupom"><i class="fas fa-eye"></i></a>
                       
                                <a href="{{route('admin.cupons.edit', $cupom->id)}}" class="btn btn-sm btn-icon-only btn-secondary editar-cupons"> <i class="fas fa-pencil"></i> </a>
                                <a href="{{route('admin.cupons.delete', $cupom->id) }}" class="btn btn-sm btn-icon-only btn-danger deletar-cupons"> <i class="fas fa-trash"></i> </a>          
                        </div>   
                </div>

                @endforeach  
                <div class="row mt-5 justify-content-center">
                            <div class="col-sm-12 mx-auto align-center">
                              {!!$cupons->links()!!}
                            </div>
                        </div>

                
                

    
            
    
          


