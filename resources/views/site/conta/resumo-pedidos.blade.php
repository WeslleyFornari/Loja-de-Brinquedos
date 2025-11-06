@extends('layouts.site')
@section('content')

<section class="topo">
    <div class="container">
        <p class="pt-2 pt-sm-0">Resumo Pedidos</p>
    </div>
</section>

<div class="container mt-5">
        <div class="accordion" id="accordionExample">
            @foreach ($pedidos as $pedido)
            <div class="accordion-item mb-sm-5 mb-3">
                <div class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapse{{$pedido->id}}" aria-expanded="true" aria-controls="collapse{{$pedido->id}}">
                        <div class="row w-100">
                            <div class="col text-center">
                                <strong>Número do Pedido</strong><br>
                                #{{$pedido->numero}}
                            </div>
                            <div class="col text-center">
                                <strong>Status</strong><br>
                                {{$pedido->status->nome}}
                            </div>
                            <div class="col text-center">
                                <strong>Data do Pedido</strong><br>
                                {{ \Carbon\Carbon::parse($pedido->created_at)->format('d/m/Y') }}
                            </div>
                            <div class="col text-center">
                                <strong>Pagamento</strong><br>
                                {{$pedido->forma_pagamento?->nome}}
                            </div>
                        </div>
                    </button>
                </div>
                <div id="collapse{{$pedido->id}}" class="accordion-collapse collapse" aria-labelledby="headingOne"
                    data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <div class="row mx-0">
                            <div class="col-12">
                                @if($pedido->id_forma_pagamento == 1 && $pedido->id_status == 2)
                                <div class="pix-payment float-end">
                                    <a class="btn btn-outline-primary" style="" href="{{route('site.pagamento.pagamentoPix', ['id' => $pedido->id])}}">Visualizar QR Code</a>
                                </div>
                                @endif
                                <p class="title">Endereço</p>
                                <p class="sub-title">{{$pedido->endereco?->enderecoCompleto()}} <br>
                                 {{$pedido->endereco?->enderecoCompleto2()}}</p>
                            </div>
                        </div>
                        
                        <div class="row mx-0">
                            <div class="col-12">
                                <p class="title">Andamento do Pedido</p>
                                <div class="card-andamento">
                                    <div class="row align-items-center">
                                        <div class="p-sm-5 p-1">
                                            <div class="col-12">
                                                <div class="d-flex flex-wrap">
                                                    <div class="icones-andamento"  @if($pedido->status->id < 1 ) style="opacity: 0.5" @endif>
                                                        <div class="icone">
                                                            <i class="fas fa-shopping-cart"></i>
                                                            <p>Pedido em<br> Andamento</p>
                                                        </div>
                                                    </div>
                                                    <div class="icones-andamento"  @if($pedido->status->id < 3) style="opacity: 0.5" @endif>
                                                        <div class="icone">
                                                            <i class="fas fa-money-check-alt"></i>
                                                            <p>Pedido <br> Pago</p>
                                                        </div>
                                                    </div>
                                                    <div class="icones-andamento"  @if($pedido->status->id < 4 || $pedido->status->id == 11) style="opacity: 0.5" @endif>
                                                        <div class="icone">
                                                            <i class="fas fa-boxes"></i>
                                                            <p>Pedido na <br> Transportadora</p>
                                                        </div>
                                                    </div>
                                                    <div class="icones-andamento"  @if($pedido->status->id < 5 || $pedido->status->id == 11) style="opacity: 0.5" @endif>
                                                        <div class="icone">
                                                            <i class="fas fa-truck"></i>
                                                            <p>Pedido em <br> Trânsito</p>
                                                        </div>
                                                    </div>
                                                    <div class="icones-andamento"  @if($pedido->status->id < 6 || $pedido->status->id == 11) style="opacity: 0.5" @endif>
                                                        <div class="icone">
                                                            <i class="fas fa-box"></i>
                                                            <p>Pedido <br> Entregue</p>
                                                        </div>
                                                    </div>
                                                    <div class="icones-andamento2"  @if($pedido->status->id < 7 || $pedido->status->id == 11) style="opacity: 0.5" @endif>
                                                        <div class="icone">
                                                            <i class="fas fa-undo"></i>
                                                            <p>Pedido <br> Devolvido</p>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                <!-- <ul class="andamento">
                                                    <li @if($pedido->status->id < 3) style="opacity: 0.5" @endif>
                                                        <img src="{{url('assets/img_site/shopping-cart.png')}}" alt="">
                                                        <div class="txt-andamento">Pedido <br> Pago</div>
                                                    </li>
                                                    <li @if($pedido->status->id < 4) style="opacity: 0.5" @endif>
                                                    <img src="{{url('assets/img_site/archive.png')}}" alt="">
                                                        <div class="txt-andamento">Pedido na <br> Transportadora</div>
                                                    </li>
                                                    <li @if($pedido->status->id < 5) style="opacity: 0.5" @endif>
                                                    <img src="{{url('assets/img_site/truck.png')}}" alt="">
                                                        <div class="txt-andamento">Pedido em <br> Transito</div>
                                                    </li>
                                                    <li @if($pedido->status->id < 6) style="opacity: 0.5" @endif>
                                                    <img src="{{url('assets/img_site/Group.png')}}" alt="">
                                                        <div class="txt-andamento">Pedido <br> Entregue</div>
                                                    </li>
                                                    <li @if($pedido->status->id < 7) style="opacity: 0.5" @endif>
                                                    <img src="{{url('assets/img_site/devolvido.png')}}" alt="" style="padding-left: 20px; width: 60px; height: 40px;">
                                                        <div class="txt-andamento ps-3">Pedido <br> Devolvido</div>
                                                    </li>
                                                </ul> -->
                                            </div>
                                            @if ($pedido->status->id == 7)
                                            <div class="col-sm-2 col-12">
                                                <button class="btn-andamento avaliar w-100" data-id="{{$pedido->id}}" data-numero="{{$pedido->numero}}">Avaliar</button>
                                            </div>
                                        @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mx-0">
                            <div class="produtos">
                                <div class="col-12 mt-sm-3">
                                    <p class="title">Produto(s)</p>
                                </div>
                                
                                @if(isset($pedido->itens) && count($pedido->itens) > 0)
                                    @foreach($pedido->itens as $item)
                                    <div class="row align-items-center mb-3">
                                        <div class="col-sm-2 col-12">
                                            <img src="{{ $item->produto->fotoprincipal?->imagem?->fullpatch() }}" alt="">
                                            <div class="produto-escolhido d-sm-block d-none">{{$item->produto->nome}}</div>
                                            <div class="valor-produto d-sm-block d-none">R$ {{ getMoney($item->valor_unitario)}}</div>
                                        </div>
                                        <div class="col-sm-7 col-12">
                                            <a href="{{route('site.produtos.detalhes', $item->produto->slug)}}" class="descricao">{{$item->produto->nome}}</a><br>
                                            <small>Quantidade: {{$item->qtd}}</small>
                                            
                                            @if($item->produto->modalidade == 'variavel')
                                                <p class="descricao mt-2"><strong>Observações:</strong> {{$pedido->observacoes_cliente ?? 'Nenhuma observação'}}</p>
                                            @endif
                                        </div>
                                        <div class="col-sm-3 col-12">
                                            <div class="valor-final">R$ {{ getMoney($item->valor_total)}}</div>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="row align-items-center mb-3">
                                        <div class="col-12 text-center">
                                            <p>Nenhum produto encontrado neste pedido.</p>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-sm-3">
                                <div class="linha"></div>
                            </div>
                        </div>

                        <div class="descricao">
                            <div class="container">
                                <div class="row mx-0 mt-sm-4">
                                    <div class="col-sm-9 col-6">
                                        Produto(s)
                                    </div>
                                    <div class="col-sm-3 col-6">
                                        R$ {{ getMoney($pedido->valor_total_produtos)}}
                                    </div>
                                </div>
                                <div class="row mx-0 mt-sm-4">
                                    <div class="col-sm-9 col-6">
                                        Frete
                                    </div>
                                    <div class="col-sm-3 col-6">
                                        R$ {{ getMoney($pedido->valor_frete)}}
                                    </div>
                                </div>
                                @if($pedido->valor_desconto !== null && $pedido->valor_desconto > 0)
                                    <div class="row mx-0 mt-sm-4">
                                        <div class="col-sm-9 col-6">
                                            Desconto
                                        </div>
                                        <div class="col-sm-3 col-6">
                                            - R$ {{ getMoney($pedido->valor_desconto) }}
                                        </div>
                                    </div>
                                @endif
    
                                <hr>

                                <div class="row mx-0 mt-sm-4">
                                    <div class="col-sm-9 col-6">
                                        Subtotal
                                    </div>
                                    <div class="col-sm-3 col-6">
                                       R$ {{ getMoney($pedido->valor_total)}}
                                    </div>
                                </div>

                                <div class="row mx-0 mt-sm-4 grifado">
                                    <div class="col-sm-9 col-6">
                                        <strong>Total</strong>
                                    </div>
                                    <div class="col-sm-3 col-6">
                                       <strong>R${{ getMoney($pedido->valor_total_produtos + $pedido->valor_frete - $pedido->valor_desconto)}}</strong>
                                    </div>
                                </div>
                                @if($pedido->pagamento == 'parcial')
                                <div class="parcial-container">
                                    <div class="container-title row mx-0 mt-sm-4">
                                        <strong>Pagamento parcial de pedido</strong>
                                    </div>
                                    <div class="container-body">
                                    <div class="row mx-0 mt-sm-4">
                                    <div class="col-sm-9 col-6">
                                        Pago Parcial
                                    </div>
                                    <div class="col-sm-3 col-6">
                                       R$ {{ getMoney($pedido->valor_liquido)}}
                                    </div>
                                </div>
                                <div class="row mx-0 mt-sm-4">
                                    <div class="col-sm-9 col-6">
                                        Total a ser pago
                                    </div>
                                    <div class="col-sm-3 col-6">
                                       R$ {{ getMoney(($pedido->valor_total_produtos + $pedido->valor_frete - $pedido->valor_desconto) - $pedido->valor_liquido)}}
                                    </div>
                                </div>
                                    </div>

                                </div>
                                
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Avaliação</h5>
        <button type="button" class="close btn btn-sm" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="{{route('site.conta.storeAvaliacoes')}}" method="POST" enctype="multipart/form-data" id="formAvaliacao">
            @csrf
        <h5 id="numero">Pedido</h5>
        <input type="hidden" name="id">
        <span class="titulo"> Classificação: </span>
        <div class="position-relative col-12">
            <div class="rating">
                <input type="radio" name="star" id="star5" value="5"><label for="star5"></label>
                <input type="radio" name="star" id="star4" value="4"><label for="star4"></label>
                <input type="radio" name="star" id="star3" value="3"><label for="star3"></label>
                <input type="radio" name="star" id="star2" value="2"><label for="star2"></label>
                <input type="radio" name="star" id="star1" value="1"><label for="star1"></label>
            </div>
        </div>
        
        <div class="form-group col-sm-12 mt-5">
            <span class="titulo"> Comentário: </span>
            <input type="text" name="descricao" value="" class="form-control" required>  
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Enviar</button>
      </div>
      </form>
    </div>
  </div>
</div>

<div class="clearfix"></div>

@endsection
@section('scripts')
<script>
    $("body").on('click', '.avaliar', function (e) {
        e.preventDefault();
        var id = $(this).data('id'); 
        var numero = $(this).data('numero'); 

        $("#formAvaliacao input[name='id']").val(id);
        var numeroTxt = document.querySelector('#numero');
        numeroTxt.innerHTML = `Pedido #${numero}`;

        $('#exampleModal').modal('show')
    });

$("#formAvaliacao").submit(function (e) {
    e.preventDefault();
    $("span.error").remove();
    console.log($(this).attr('action'));
    $.ajax({
        type: "POST",
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function (data) {
            swal({
                text: "Avaliação enviada com sucesso!.",
                icon: "success",
            }).then(function() {
                location.reload();
            });
            $("#formAvaliacao")[0].reset();
            $(".disabled").remove();
        },
        error: function (err) {
            console.log(err);
            if (err.status == 422) {
                console.log(err.responseJSON);
                $('#success_message').fadeIn().html(err.responseJSON.message);
                $.each(err.responseJSON.errors, function (i, error) {
                    var el = $(document).find('[name="' + i + '"]');
                    el.after($('<span class="error" style="color: red;">' + error[0] + '</span>'));
                });
            }
        }
    });
});

</script>
@endsection