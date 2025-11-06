<!-- Formulario Não encontrado -->
<div class="row">
    <div class="col-6">
        <p><h3>Ei mamãe!</h3></p>
        <p>Torne-se dona do próprio negócio e trabalhe de casa, ao lado dos seus filhos!
        Investimento a partir de R$ 39.990</p>
    </div>
</div>

<form action="{{route('facilitrip.formulario_contato.store')}}" class="form" id="formulario-contato" method="POST" enctype="multipart/form-data">
@csrf

<div class="row">
    <div class="col-6">

        <div class="row">
            <div class="col-sm-6 col-12 my-2 ">
                
                    <input type="text" name="nome" required  class="form-control" placeholder="Nome">
                
            </div>
            <div class="col-sm-6 col-12 my-2 ">
              
                    <input type="email" name="email" required class="form-control" placeholder="Email">
               
            </div>
           
            <div class="col-sm-12 col-12 my-2 ">
                
                    <input type="text" name="telefone" required  placeholder="Telefone/WhatsApp*" class=" form-control phoneMask">
               
            </div>

            <div class="col-sm-6 col-12 my-2 ">
               
                    <input type="text" name="cidade" class="form-control" required placeholder="Cidade">
               
            </div>

            <div class="col-sm-6 col-12 my-2 ">
               
                 <select name="estado" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="">Estado</option>
                        @foreach($estados as $k => $estado)
                            <option value="{{$estado}}">{{$estado}}</option>
                        @endforeach        
                </select>
                
            </div>

            <div class="col-sm-12 col-12 my-2 ">
               
                <select name="capital" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="">Capital disponivel</option>
                       
                        <option value="nao" >Não tenho o valor para investir</option>
                        <option value="parte" >Tenho parte do valor para investir</option>
                        <option value="sim" >Sim, tenho $39.990,00 para investir</option>
                </select>
                
            </div>

            

            <button type="submit" class="btn col-12 btn-success mt-3 btn-lg">Quero minha Liberdade Financeira</button>
        </div>
    </div>
</div>

                   
      
</form>

      