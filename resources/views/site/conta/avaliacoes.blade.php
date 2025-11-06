@extends('layouts.site')
@section('assets')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
<style>
    .btn-andamento {
        border-radius: 5px;
        border: none;
        background-color: #02719E;
        padding: 10px;
        text-align: center;
        font-weight: 600;
        font-size: 15px;
        color: #fff;
        text-transform: uppercase;
    }
    .btn-andamento a {
        font-weight: 600;
        font-size: 15px;
        color: #fff;
        text-transform: uppercase;
    }
</style>
@endsection
@section('content')
<section class="topo">
    <div class="container">
        <p>Avaliações</p>
    </div>
</section>
<div class="container mt-5">
    <div class="accordion" id="accordionExample">
        @foreach ($pedidos as $pedido)
        <div class="accordion-item mb-sm-5">
            <h2 class="accordion-header" id="headingOne">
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
                        <div class="col-2 text-center btn-andamento mx-4">
                            <a href="#" class="pt-2 avaliar" data-id="{{$pedido->id}}" data-numero="{{$pedido->numero}}">Avaliar</a>
                        </div>
                    </div>
                </button>
            </h2>
            <div id="collapse{{$pedido->id}}" class="accordion-collapse collapse collapsed" aria-labelledby="headingOne"
                data-bs-parent="#accordionExample">
                <div class="accordion-body">

                    <div class="row mx-0">
                        <div class="produtos">
                            <div class="col-12 mt-sm-3">
                                <p class="title">Produto(s)</p>
                            </div>
                            @foreach (itens($pedido->id) as $itens )
                            <div class="row align-items-center mb-3">
                                <div class="col-sm-2 col-12">
                                    <img src="{{ asset('uploads/' . $itens->produto->fotoprincipal?->imagem->file) }}" alt="">
                                </div>
                                <div class="col-sm-7 col-12">
                                    <a href="{{route('site.produtos.detalhes', $itens->produto->slug)}}" class="descricao">{{$itens->produto->nome}}</a><br>
                                    <small>Quantidade: {{qtdItens($pedido->id, $itens->id_produto, $itens->entrega->data_entrega, $itens->entrega->data_devolucao )}}</small>
                                </div>
                                <div class="col-sm-3 col-12">
                                    <div class="valor-final">R$ {{ getMoney($itens->valor_total)}}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="mt-sm-3">
                            <div class="linha">
                                
                            </div>
                        </div>
                    </div>

                    <div class="descricao">
                        <div class="container">
                            <div class="row mx-0 mt-sm-4 justify-content-end">
                                <div class="col-sm-3 col-12">
                                    <strong>Total do Pedido: R${{ getMoney($pedido->valor_total_produtos + $pedido->valor_frete - $pedido->valor_desconto)}}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

    <section id="avaliacoes-clientes">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="row p-sm-4">
                        <div class="col-12">
                            <div class="card-title">
                                <span>Avaliações de Anteriores</span>
                            </div>
                            @foreach($avaliacoes as $avaliacao)
                            <div class="col-12 mb-4 mt-3">
                                <div class="card-perguntas p-3">
                                    <a href="{{route('site.conta.resumo')}}"><p style="color: #02719E; font-weight: 700; font-size: 20px; padding: 0; margin-bottom: 0.5rem">Pedido {{$avaliacao->pedido->numero}}</p></a>
                                    <div class="row" style="height: 50px">
                                        <div class="col-sm-6 col-12 d-flex px-0">
                                            <div class="rating-item">
                                                <input type="hidden" class="ratingInput" value="{{$avaliacao->classificacao}}"> <!-- Exemplo de valor -->
                                                <div class="rateYo"></div>
                                            </div>
                                            <p class="pt-2 pb-0">{{ number_format($avaliacao->classificacao, 1)}} de 5</p>
                                        </div>
                                        <div class="col-sm-6 col-12 text-end">
                                            <p class="mb-0">{{ \Carbon\Carbon::parse($avaliacao->created_at)->format('d M. Y') }}</p>
                                        </div>
                                    </div>
                                    <p class="mb-0 py-0">{{$avaliacao->descricao}}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <meta name="csrf-token" content="{{ csrf_token() }}">

    </section>

    <div class="clearfix"></div>

    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Avaliação</h5>
        <button type="button" class="close btn btn-sm" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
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
@endsection
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>
<script>
    function fillStars(element, rating) {
        element.rateYo({
            rating: rating,
            spacing: "0px",
            numStars: 5,
            minValue: 0,
            maxValue: 5,
            normalFill: '#87BEFF',
            ratedFill: '#02719E',
            readOnly: true,
            starSvg: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" d="M0 0h24v24H0V0z"/><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>'
        });
    }

    $(document).ready(function(){
        $('.rating-item').each(function(){
            var rating = $(this).find('.ratingInput').val();
            var rateYoElement = $(this).find('.rateYo');
            fillStars(rateYoElement, rating);
        });
    });

    var rating = $('#avaliacaoMediaInput').val();

    function StarTotal(rating) {
        $("#avaliacaoMedia").rateYo({
            rating: rating,
            spacing: "10px",
            numStars: 5,
            minValue: 0,
            maxValue: 5,
            normalFill: '#87BEFF',
            ratedFill: '#02719E',
            readOnly: true,
            starSvg: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" d="M0 0h24v24H0V0z"/><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>'
        });

        $("#avaliacaoMedia2").rateYo({
            rating: rating,
            spacing: "10px",
            numStars: 5,
            minValue: 0,
            maxValue: 5,
            normalFill: '#87BEFF',
            ratedFill: '#02719E',
            readOnly: true,
            starSvg: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" d="M0 0h24v24H0V0z"/><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>'
        });
    }
        
    StarTotal(rating);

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