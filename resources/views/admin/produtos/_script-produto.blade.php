<script>
 modalidade();
 tipo();

$("body").on('click', '.adicionar', function (e) {
    e.preventDefault();
    var caracteristicas = document.querySelector('#caracteristicasview');
    var newDiv = document.createElement("div");
    newDiv.classList.add("col-12", "mt-2", "row");
    newDiv.innerHTML = `
    <div class="col-4">
        <span class="titulo"> Título: </span>
        <input type="text" name="caracteristicas[titulo][]" value="" class="form-control" >
    </div>
    <div class="col-4">
        <span class="titulo"> Descrição: </span>
        <input type="text" name="caracteristicas[descricao][]" value="" class="form-control" >
    </div>
    <div class="col-4">
        <span class="titulo"></span><br>
        <a href="#" class="btn btn-icon-only btn-danger close" onclick="excluirCaracteristica(this)"><i class="fas fa-trash"></i></a>
    </div>
    `;
    caracteristicas.appendChild(newDiv);
});

function excluirCaracteristica(elemento) {
    var div = elemento.parentNode.parentNode;
    div.parentNode.removeChild(div);
}

var contadorVideos = 0;

$("body").on('click', '.adicionarVideos', function (e) {
    e.preventDefault();
    var videos = document.querySelector('#videos');
    var newDiv = document.createElement("div");
    newDiv.classList.add("col-12", "mt-2", "row");
    contadorVideos++;
    newDiv.innerHTML = `
    <div class="col-4">
        <span class="titulo"> Id do Vídeo: </span>
        <input type="text" name="videos[url][]" value="" class="form-control" >
    </div>
    <div class="col-4">
        <span class="titulo"> Ordem: </span>
        <input type="text" name="videos[ordem][]" value="${contadorVideos}" class="form-control" >
    </div>
    <div class="col-4">
        <span class="titulo"></span><br>
        <a href="#" class="btn btn-icon-only btn-danger close" onclick="excluirVideos(this)"><i class="fas fa-trash"></i></a>
    </div>
    `;
    videos.appendChild(newDiv);
});

function excluirVideos(element) {
    element.parentNode.parentNode.remove();
    contadorVideos--;
}

var cont = 0;

$("body").on('click', '.adicionarPromocoes', function (e) {
    e.preventDefault();
    var promocoes = document.querySelector('#promocoesview');
    var newDiv = document.createElement("div");
    newDiv.classList.add("col-12", "mt-2", "row");
    newDiv.innerHTML = `
        <div class="col-2">
            <span class="titulo"> De: </span>
            <input type="text" name="promocoes[de][]" value="" class="form-control">
        </div>
        <div class="col-2">
            <span class="titulo"> Até: </span>
            <input type="text" name="promocoes[ate][]" value="" class="form-control">
        </div>
        <div class="col-2">
            <span class="titulo"> Tipo: </span>
            <select class="form-select" name="promocoes[tipo][]" id="tipo_desconto_${cont}" data-cont="${cont}">
                <option value="">Selecione</option>
                <option value="porcentagem">Porcentagem (%)</option>
                <option value="real">Real (R$)</option>
            </select>
        </div>
        <div class="col-3" id="desconto_${cont}">
            <span class="titulo"> Desconto: </span>
            <input type="text" name="promocoes[desconto][]" value="" class="form-control" disabled>
        </div>
        <div class="col-2">
            <span class="titulo"></span><br>
            <a href="#" class="btn btn-icon-only btn-danger close" onclick="excluirPromocoes(this)"><i class="fas fa-trash"></i></a>
        </div>
    `;
    promocoes.appendChild(newDiv);
    cont++;
});

function excluirPromocoes(element) {
    element.parentNode.parentNode.remove();
}

$("body").on('change', '[id^=tipo_desconto_]', function (e) {
    e.preventDefault();
    var tipo = $(this).val();
    var cont = $(this).data('cont'); 

    var desconto = document.querySelector('#desconto_' + cont);
    desconto.innerHTML = `
        <span class="titulo"> Desconto: (${tipo === 'real' ? 'R$' : '%'})</span>
        <input type="text" name="promocoes[desconto][]" value="" class="form-control ${tipo === 'real' ? 'moneyMask' : ''}">
    `;

    if (tipo === 'real') {
        $(`#desconto_${cont} .moneyMask`).mask('000.000.000.000.000,00', { reverse: true });
    }
});

function tipo(){
    var tipo = $("select[name='tipo']").val();

    if(tipo != 'toy'){
        $("#modalidade").css('display', 'none');
        $(".cat_trip").css('display', 'block');
        $(".cat_toy").css('display', 'none');
    }
    else{
        $("#modalidade").css('display', 'block');
        $(".cat_trip").css('display', 'none');
        $(".cat_toy").css('display', 'block');
    }
}
$("body").on('change', "select[name='tipo']", function (e) {
    e.preventDefault();
    tipo();
    modalidade();
});

function modalidade(){
    var modalidade = $("select[name='modalidade']").val();

    var tipo = $("select[name='tipo']").val();

    if(modalidade == 'alugar' && tipo == 'toy'){
        $("#valor_div").css('display', 'none');
        $("#valores_aluguel").css('display', 'block');
    }
    else if(modalidade == 'alugar' && tipo == 'trip'){
        $("#valor_div").css('display', 'block');
        $("#valores_aluguel").css('display', 'none');
    }
    else if(modalidade == 'vender'){
        $("#valores_aluguel").css('display', 'none');
        $("#valor_div").css('display', 'block');
        var valorText = document.querySelector('#valor');
        valorText.innerHTML = `Valor Venda: *`;
    }
    else if(modalidade == 'alugar_vender'){
        $("#valores_aluguel").css('display', 'block');
        $("#valor_div").css('display', 'block');
        var valorText = document.querySelector('#valor');
        valorText.innerHTML = `Valor Venda: *`;
    }
}
$("body").on('change', "select[name='modalidade']", function (e) {
    e.preventDefault();
    modalidade();
    tipo();
});
function produto(){
    var carac = document.querySelector('.carac');
    var prod = document.querySelector('.prod');
    var media = document.querySelector('.media');
    var promo = document.querySelector('.promo');
    var btn_carac = document.querySelector('.btn-carac');
    var btn_prod = document.querySelector('.btn-prod');
    var btn_media = document.querySelector('.btn-media');
    var btn_promo = document.querySelector('.btn-promo');
    prod.classList.add('active', 'show');
    carac.classList.remove('active', 'show');
    media.classList.remove('active', 'show');
    promo.classList.remove('active', 'show');
    btn_prod.classList.add('active');
    btn_carac.classList.remove('active');
    btn_media.classList.remove('active');
    btn_promo.classList.remove('active');
}
function caracteristicas(){
    var carac = document.querySelector('.carac');
    var prod = document.querySelector('.prod');
    var media = document.querySelector('.media');
    var promo = document.querySelector('.promo');
    var btn_carac = document.querySelector('.btn-carac');
    var btn_prod = document.querySelector('.btn-prod');
    var btn_media = document.querySelector('.btn-media');
    var btn_promo = document.querySelector('.btn-promo');
    carac.classList.add('active', 'show');
    prod.classList.remove('active', 'show');
    media.classList.remove('active', 'show');
    promo.classList.remove('active', 'show');
    btn_carac.classList.add('active');
    btn_prod.classList.remove('active');
    btn_media.classList.remove('active');
    btn_promo.classList.remove('active');
}
function foto(){
    var carac = document.querySelector('.carac');
    var prod = document.querySelector('.prod');
    var media = document.querySelector('.media');
    var promo = document.querySelector('.promo');
    var btn_carac = document.querySelector('.btn-carac');
    var btn_prod = document.querySelector('.btn-prod');
    var btn_media = document.querySelector('.btn-media');
    var btn_promo = document.querySelector('.btn-promo');
    media.classList.add('active', 'show');
    prod.classList.remove('active', 'show');
    carac.classList.remove('active', 'show');
    promo.classList.remove('active', 'show');
    btn_media.classList.add('active');
    btn_prod.classList.remove('active');
    btn_carac.classList.remove('active');
    btn_promo.classList.remove('active');
}
function promocoes(){
    var carac = document.querySelector('.carac');
    var prod = document.querySelector('.prod');
    var media = document.querySelector('.media');
    var promo = document.querySelector('.promo');
    var btn_carac = document.querySelector('.btn-carac');
    var btn_prod = document.querySelector('.btn-prod');
    var btn_media = document.querySelector('.btn-media');
    var btn_promo = document.querySelector('.btn-promo');
    promo.classList.add('active', 'show');
    prod.classList.remove('active', 'show');
    carac.classList.remove('active', 'show');
    media.classList.remove('active', 'show');
    btn_promo.classList.add('active');
    btn_prod.classList.remove('active');
    btn_carac.classList.remove('active');
    btn_media.classList.remove('active');
}

$("body").on('click', '.caracteristica', function (e) {
    e.preventDefault();
    caracteristicas();
});
$("body").on('click', '.media-prox', function (e) {
    e.preventDefault();
    foto();
});
$("body").on('click', '.promo-prox', function (e) {
    e.preventDefault();
    promocoes()
    
});

$(document).ready(function() {
    $('#summernote').summernote({
        tabsize: 2,
        height: 200
    });
    $('#summernote_orientacoes').summernote({
        tabsize: 2,
        height: 200
    });
});

</script>
