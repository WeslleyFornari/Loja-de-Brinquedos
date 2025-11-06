<script>

function bloquear() {
    var localizacao = $("input[name='localizacao']").val();

    if (!localizacao) {
        document.querySelectorAll('#categorias button, #categorias input, #categorias select, #categorias textarea, #categorias a').forEach(function(element) {
                element.classList.add('disabled');
        });
        document.querySelectorAll('#pesquisar input, #pesquisar select').forEach(function(element) {
                element.classList.add('disabled');
        });
    }
}


document.addEventListener('click', function(event) {
    var localizacao = $("input[name='localizacao']").val();

    console.log('aaaa', localizacao);

    // var modal = document.getElementById('modalLocalizacao');
    var modal2 = document.getElementById('modalUnidades');
    var pop_up = document.getElementById('pop-up');
    var permitir = document.querySelector('.btn-permitir');
    var areaBloqueado = document.getElementById('categorias');
    var areaBloqueado2 = document.getElementById('mais-procurados');

    // var isClickInsideModal = modal.contains(event.target);
    var isClickInsideModal2 = modal2.contains(event.target);
    var isClickInsidepop_up = pop_up.contains(event.target);
    // var isClickpermitir = permitir.contains(event.target);
    var isClickInsideAreaBloqueado = areaBloqueado.contains(event.target);
    var isClickInsideareaBloqueado2 = areaBloqueado2.contains(event.target);

    if (!localizacao){
        if(!isClickInsideModal2 && !isClickInsidepop_up && isClickInsideAreaBloqueado || isClickInsideareaBloqueado2)
        {
            $("#modalLocalizacao").modal('show');
        }
    }
});

</script>