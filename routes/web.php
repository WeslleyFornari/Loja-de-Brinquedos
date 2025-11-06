<?php

// Admin
use App\Http\Controllers\Admin\RelatoriosController as AdminRelatoriosController;
use App\Http\Controllers\Admin\DuvidasFrequentesController as AdminDuvidasFrequentesController;
use App\Http\Controllers\Admin\DepoimentosController as AdminDepoimentosController;
use App\Http\Controllers\Admin\ConfiguracoesController as AdminConfiguracoesController;
use App\Http\Controllers\Admin\BannersController as AdminBannersController;
use App\Http\Controllers\Admin\CuponsController;
use App\Http\Controllers\Admin\DadosClientesController;
use App\Http\Controllers\Admin\FranquiasController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\EstoqueController;
use App\Http\Controllers\Admin\PermissoesController;
use App\Http\Controllers\Admin\ProdutosController;
use App\Http\Controllers\Admin\ProdutosCategoriasController;
use App\Http\Controllers\Admin\PedidosController;
use App\Http\Controllers\Admin\BaseConhecimentoController;
use App\Http\Controllers\Admin\BaseConhecimentoCategoriasController;
use App\Http\Controllers\Admin\FormularioFranquiaController;;
use App\Http\Controllers\Admin\RegiaoAtendidaController;
use App\Http\Controllers\Admin\CEPBloqueadosController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\ClientesController;

use App\Http\Controllers\Site\ProdutosController as FacilitoyProdutosController;
use App\Http\Controllers\Site\CarrinhoController as FacilitoyCarrinhoController;

use App\Http\Controllers\Site\HomeController as FacilitoyHomeController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\Admin\PDFController;
use App\Http\Controllers\Site\FavoritosController;
use App\Http\Controllers\HomeController;

use App\Http\Controllers\LocalizacaoController;
use App\Http\Controllers\PerguntasFrequentesController;
use App\Http\Controllers\Site\AuthController;
use App\Http\Controllers\Site\CheckoutController;
use App\Http\Controllers\Site\ContaController;

Route::get('/', [FacilitoyHomeController::class, 'index'])->middleware('subdomain')->name('index');

Route::name('site.')->middleware('subdomain')->group(function () {

    Route::get('/index', [FacilitoyHomeController::class, 'index'])->name('index');
    Route::get('/obterDatasBloqueadas', [FacilitoyHomeController::class, 'obterDatasBloqueadas'])->name('obterDatasBloqueadas');
    Route::get('/detahes', [FacilitoyHomeController::class, 'detahes'])->name('detahes');

    Route::name('produtos.')->prefix('produtos')->controller(FacilitoyProdutosController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/detalhes/{slug}', 'detalhes')->name('detalhes');
        Route::get('/detalhes_alugar/{slug}', 'detalhes_alugar')->name('detalhes_alugar');
        Route::get('/detalhes_vender/{slug}', 'detalhes_vender')->name('detalhes_vender');
        Route::post('/storeDetalhes/{id}', 'storeDetalhes')->name('storeDetalhes');
        Route::post('/storeDetalhesAlugar/{id}', 'storeDetalhesAlugar')->name('storeDetalhesAlugar');
        Route::post('/filtrarDetalhesVenda', 'filtrarDetalhesVenda')->name('filtrarDetalhesVenda');
        Route::post('/filtrarDetalhesAlugar', 'filtrarDetalhesAlugar')->name('filtrarDetalhesAlugar');
        Route::post('/filtrarDetalhes', 'filtrarDetalhes')->name('filtrarDetalhes');
        Route::post('/buscaProdutos', 'buscaProdutos')->name('buscaProdutos');
        Route::post('/filtrar', 'filtrar')->name('filtrar');
    });
    Route::name('carrinhos.')->prefix('carrinhos')->controller(FacilitoyCarrinhoController::class)->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/valorPeriodo/{id?}/{id_produto?}', 'valorPeriodo')->name('valorPeriodo');
        Route::post('/endereco', 'endereco')->name('endereco');
        Route::post('/storecarrinho', 'storecarrinho')->name('storecarrinho');
    });

    Route::name('pagamento.')->prefix('pagamento')->controller(\App\Http\Controllers\Site\PagamentoController::class)->group(function () {
        Route::get('dados/{token?}', 'dados')->name('dados');
        Route::get('entrega/{token?}', 'entrega')->name('entrega');
        Route::get('resumo/{token?}', 'resumo')->name('resumo');
        Route::get('finalizar/{id?}', 'finalizar')->name('finalizar');
        Route::get('cartao/{token?}', 'cartao')->name('cartao');
        Route::get('pix/{token?}', 'pix')->name('pix');
        Route::get('endereco/{token?}', 'endereco')->name('endereco');
        Route::get('forma_pagamento/{token?}', 'forma_pagamento')->name('forma_pagamento');
        Route::post('storeDados/{id?}', 'storeDados')->name('storeDados');
        Route::post('storeEntrega/{id?}', 'storeEntrega')->name('storeEntrega');
        Route::post('storeEnderecoPagamento/{id?}', 'storeEnderecoPagamento')->name('storeEnderecoPagamento');
        Route::post('storeFormaPagamento/{id?}', 'storeFormaPagamento')->name('storeFormaPagamento');

        Route::get('/mudarFrete/{id?}/{tipo?}', 'mudarFrete')->name('mudarFrete');
        Route::get('/pagamento-pix/{id?}', [CheckoutController::class, 'pagamentoPix'])->name('pagamentoPix');

        Route::get('/storeLoginPedido/{id?}', 'storeLoginPedido')->name('storeLoginPedido');
        Route::match(['get', 'post'], '/storeEndereco/{id?}/{idEndereco?}/{tipo?}', 'storeEndereco')->name('storeEndereco');
        Route::match(['get', 'post'], '/storeEnderecoCartao/{id?}/{idEndereco?}', 'storeEnderecoCartao')->name('storeEnderecoCartao');
        Route::put('/updateEndereco/{id?}/{idEndereco?}', 'updateEndereco')->name('updateEndereco');
        Route::post('/buscarCupom', 'buscarCupom')->name('buscarCupom');
    });

    Route::name('cliente.')->prefix('cliente')->group(function () {
        Route::get('/{id}', [CheckoutController::class, 'show'])->name('show');
        Route::post('/', [CheckoutController::class, 'create'])->name('create');
        Route::put('/{id}', [CheckoutController::class, 'update'])->name('update');
        Route::delete('/{id}', [CheckoutController::class, 'delete'])->name('delete');
    });

    Route::name('auth.')->prefix('auth')->controller(AuthController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::get('/criar-conta', 'criar')->name('criar');
        Route::post('/store', 'store')->name('store');
        Route::post('/storeLogin', 'storeLogin')->name('storeLogin');
        Route::get('/recuperarSenha', 'recuperarSenha')->name('recuperarSenha');
        Route::post('/recuperarSenha', 'enviarLinkRecuperacao')->name('enviarLinkRecuperacao');
        Route::get('/resetar-senha/{token}', 'mostrarFormularioRedefinicao')->name('resetarSenha'); 
        Route::post('/resetar-senha', 'resetarSenha')->name('processarRedefinicao'); 
        Route::post('/storeEnderecos', 'storeEnderecos')->name('storeEnderecos');
        Route::put('/update', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/deleteEndereco/{id?}', 'deleteEndereco')->name('deleteEndereco');
        Route::put('/updateEnderecos/{id?}', 'updateEnderecos')->name('updateEnderecos');
        Route::get('/editEndereco/{id?}', 'editEndereco')->name('editEndereco');
    });

    Route::name('conta.')->prefix('conta')->middleware(['auth'])->controller(ContaController::class)->group(function () {
        Route::get('/pedidos', 'pedidos')->name('pedidos');
        Route::get('/protocolos', 'protocolos')->name('protocolos');
        Route::get('/configuracoes', 'configuracoes')->name('configuracoes');
        Route::get('/resumo', 'resumo')->name('resumo');
        Route::get('/avaliacoes', 'avaliacoes')->name('avaliacoes');
        Route::post('/storeAvaliacoes', 'storeAvaliacoes')->name('storeAvaliacoes');
    });

    Route::name('pagamentos.')->prefix('pagamentos')->group(function () {
        Route::post('/pagamento', [CheckoutController::class, 'pagamento'])->name('pagamento');
        Route::post('/webhook-process', [CheckoutController::class, 'webhookProcess'])->name('webhookProcess');
        Route::get('/pedido/status/{token}', [CheckoutController::class, 'verificarStatusPedido'])->name('verificarStatusPedido');
    });

    Route::name('termos_condicoes.')->prefix('termos_condicoes')->controller(\App\Http\Controllers\Site\TermosCondicoesController::class)->group(function () {
        Route::get('/termos_uso', 'termos_uso')->name('termos_uso');
        Route::get('/privacidade', 'privacidade')->name('privacidade');
        Route::get('/reembolso', 'reembolso')->name('reembolso');
        Route::get('/devolucao', 'devolucao')->name('devolucao');
    });
});

// Route::name('facilitrip.')->group(function () {

//     Route::get('/', [\App\Http\Controllers\Site\HomeController::class, 'index'])->name('index');
//     Route::get('/bairros/{cidade?}', [\App\Http\Controllers\Site\HomeController::class, 'bairros'])->name('bairros');
//     Route::post('/search', [\App\Http\Controllers\Site\HomeController::class, 'search'])->name('search');
//     Route::post('/localRetirada', [\App\Http\Controllers\Site\HomeController::class, 'localRetirada'])->name('localRetirada');
//     Route::post('/searchProdutos', [\App\Http\Controllers\Site\HomeController::class, 'searchProdutos'])->name('searchProdutos');
//     Route::post('/sendNovidade', [\App\Http\Controllers\Site\HomeController::class, 'sendNovidade'])->name('sendNovidade');

//     Route::get('/franquia/formulario', function () {
//         return view('site.franquia.seja-franqueado');
//     })->name('franquia.formulario');

//     Route::name('formulario_contato.')->prefix('formulario_')->controller(FormularioFranquiaController::class)->group(function () {

//         Route::post('/store', 'store')->name('store');
//     });


//     Route::name('produtos.')->prefix('produtos')->controller(\App\Http\Controllers\Site\ProdutosController::class)->group(function () {
//         Route::get('/{slug?}', 'lista')->name('lista');
//         Route::get('/detalhes/{slug?}', 'detalhes')->name('detalhes');
//         Route::post('/descontos', 'descontos')->name('descontos');
//         Route::post('/PesquisarProdutos', 'PesquisarProdutos')->name('PesquisarProdutos');
//         Route::post('/carrinho/{id}', 'carrinho')->name('carrinho');
//         Route::get('/facilitoy', 'facilitoy')->name('facilitoy');
//         Route::post('/filtrar/{slug?}', 'filtrar')->name('filtrar');
//         Route::post('/filtrarDetalhes', 'filtrarDetalhes')->name('filtrarDetalhes');
//     });

//     Route::name('termos_condicoes.')->prefix('termos_condicoes')->controller(\App\Http\Controllers\Site\TermosCondicoes::class)->group(function () {
//         Route::get('/termos_uso', 'termos_uso')->name('termos_uso');
//         Route::get('/privacidade', 'privacidade')->name('privacidade');
//         Route::get('/reembolso', 'reembolso')->name('reembolso');
//         Route::get('/devolucao', 'devolucao')->name('devolucao');
//     });


//     Route::name('auth.')->prefix('auth')->controller(AuthController::class)->group(function () {
//         Route::get('/login', 'login')->name('login');
//         Route::get('/criar-conta', 'criar')->name('criar');
//         Route::post('/store', 'store')->name('store');
//         Route::post('/storeLogin', 'storeLogin')->name('storeLogin');
//         Route::get('/recuperarSenha', 'recuperarSenha')->name('recuperarSenha');
//         Route::post('/recuperarSenha', 'enviarLinkRecuperacao')->name('enviarLinkRecuperacao');
//         Route::get('/resetar-senha/{token}', 'mostrarFormularioRedefinicao')->name('resetarSenha'); 
//         Route::post('/resetar-senha', 'resetarSenha')->name('processarRedefinicao'); 
//         Route::post('/storeEnderecos', 'storeEnderecos')->name('storeEnderecos');
//         Route::put('/update', 'update')->name('update');
//         Route::get('/delete/{id}', 'delete')->name('delete');
//         Route::get('/deleteEndereco/{id?}', 'deleteEndereco')->name('deleteEndereco');
//         Route::put('/updateEnderecos/{id?}', 'updateEnderecos')->name('updateEnderecos');
//         Route::get('/editEndereco/{id?}', 'editEndereco')->name('editEndereco');
//     });
//     Route::name('conta.')->prefix('conta')->controller(ContaController::class)->group(function () {
//         Route::get('/pedidos', 'pedidos')->name('pedidos');
//         Route::get('/protocolos', 'protocolos')->name('protocolos');
//         Route::get('/configuracoes', 'configuracoes')->name('configuracoes');
//         Route::get('/resumo', 'resumo')->name('resumo');
//         Route::get('/avaliacoes', 'avaliacoes')->name('avaliacoes');
//         Route::post('/storeAvaliacoes', 'storeAvaliacoes')->name('storeAvaliacoes');
//     });

//     Route::name('carrinho.')->prefix('carrinho')->controller(CarrinhoController::class)->group(function () {
//         Route::get('/', 'index')->name('index');
//         Route::post('/storecarrinho', 'storecarrinho')->name('storecarrinho');
//         Route::post('/endereco', 'endereco')->name('endereco');
//         Route::get('/delete/{id}', 'delete')->name('delete');

//         Route::get('/cart', 'cart')->name('cart');
//         Route::get('/dados', 'dados')->name('dados');
//         Route::get('/entrega', 'entrega')->name('entrega');
//         // Route::get('/endereco', 'endereco_entrega')->name('endereco');
//         Route::get('/pagamento', 'formaPagamento')->name('formaPagamento');
//         Route::get('/resumo', 'resumo')->name('resumo');
//         Route::get('/pagamento/{forma}', 'pagamento')->name('pagamento');
     

//     });

//     Route::name('pagamento.')->prefix('pagamento')->controller(\App\Http\Controllers\Site\PagamentoController::class)->group(function () {
//         Route::get('/{id?}', 'index')->name('index');
//         Route::get('dados/{id?}', 'dados')->name('dados');
//         Route::get('entrega/{id?}', 'entrega')->name('entrega');
//         Route::get('resumo/{id?}', 'resumo')->name('resumo');
//         Route::get('finalizar/{id?}', 'finalizar')->name('finalizar');
//         Route::get('cartao/{id?}', 'cartao')->name('cartao');
//         Route::get('pix/{id?}', 'pix')->name('pix');
//         Route::get('endereco/{id?}', 'endereco')->name('endereco');
//         Route::get('forma_pagamento/{id?}', 'forma_pagamento')->name('forma_pagamento');
//         Route::post('storeDados/{id?}', 'storeDados')->name('storeDados');
//         Route::post('storeEntrega/{id?}', 'storeEntrega')->name('storeEntrega');
//         Route::post('storeEnderecoPagamento/{id?}', 'storeEnderecoPagamento')->name('storeEnderecoPagamento');
//         Route::post('storeFormaPagamento/{id?}', 'storeFormaPagamento')->name('storeFormaPagamento');

//         Route::get('/mudarFrete/{id?}/{tipo?}', 'mudarFrete')->name('mudarFrete');
//         Route::get('/pagamento/{id?}', 'pagamento')->name('pagamento');
//         Route::get('/pagamento-pix/{id?}', [CheckoutController::class, 'pagamentoPix'])->name('pagamentoPix');

//         Route::get('/storeLoginPedido/{id?}', 'storeLoginPedido')->name('storeLoginPedido');
//         Route::match(['get', 'post'], '/storeEndereco/{id?}/{idEndereco?}/{tipo?}', 'storeEndereco')->name('storeEndereco');
//         Route::match(['get', 'post'], '/storeEnderecoCartao/{id?}/{idEndereco?}', 'storeEnderecoCartao')->name('storeEnderecoCartao');
//         Route::put('/updateEndereco/{id?}/{idEndereco?}', 'updateEndereco')->name('updateEndereco');

//         Route::get('/mudarFormaPagamento/{id?}/{idFormaPagamento?}', 'mudarFormaPagamento')->name('mudarFormaPagamento');
//         // Route::get('/mudarFrete/{id?}/{frete?}', 'mudarFrete')->name('mudarFrete');
//         Route::post('/buscarCupom', 'buscarCupom')->name('buscarCupom');
//         // Route::post('/finalizar', 'finalizar')->name('finalizar');
//         Route::get('/unidadeRetirada/{id?}/{bairro?}', 'unidadeRetirada')->name('unidadeRetirada');
//         Route::get('/pagamento-pix/{id?}', [CheckoutController::class, 'pagamentoPix'])->name('pagamentoPix');
//     });

//     Route::name('favoritos.')->prefix('favoritos')->controller(FavoritosController::class)->group(function () {
//         Route::post('/favoritos/store', 'store')->name('store');
//         Route::post('/favoritos/delete', 'delete')->name('delete');
//         Route::get('/', 'index')->name('index');
//         Route::get('/lista', 'lista')->name('lista');
//         Route::get('/detalhes/{slug}', 'detalhes')->name('detalhes');
//     });

//     Route::name('cliente.')->prefix('cliente')->group(function () {
//         Route::get('/{id}', [CheckoutController::class, 'show'])->name('show');
//         Route::post('/', [CheckoutController::class, 'create'])->name('create');
//         Route::put('/{id}', [CheckoutController::class, 'update'])->name('update');
//         Route::delete('/{id}', [CheckoutController::class, 'delete'])->name('delete');
//     });
//     Route::name('pagamentos.')->prefix('pagamentos')->group(function () {
//         Route::post('/pagamento', [CheckoutController::class, 'pagamento'])->name('pagamento');
//         Route::post('/webhook-process', [CheckoutController::class, 'webhookProcess'])->name('webhookProcess');
//     });
// });



Route::name('admin.')->prefix('admin')->middleware(['auth'])->group(function () {

    Route::get('/', [AdminHomeController::class, 'index'])->name('home');
    Route::post('/filtrar', [AdminHomeController::class, 'filtrar_entregas'])->name('filtrar_entregas');
    Route::get('/limpar', [AdminHomeController::class, 'limpar_filtro'])->name('limpar_filtro');

    Route::name('dashboard.')->prefix('dashboard')->controller(AdminHomeController::class)->group(function () {
         
        Route::get('/index',  'index')->name('index');
        Route::get('/graficosQtdPedidos/{franquia?}', 'graficosQtdPedidos')->name('graficosQtdPedidos');
        Route::get('/graficosPedidoSemana/{franquia?}', 'graficosPedidoSemana')->name('graficosPedidoSemana');
        Route::get('/graficosProdutosMaisAlugados/{franquia?}', 'graficosProdutosMaisAlugados')->name('graficosProdutosMaisAlugados');
        Route::get('/graficosValorPedidosTodos', 'graficosValorPedidosTodos')->name('graficosValorPedidosTodos');
        Route::get('/graficosPedidoSemanaTodos', 'graficosPedidoSemanaTodos')->name('graficosPedidoSemanaTodos');
        Route::get('/graficosFranquiaPorDia/{data?}', 'graficosFranquiaPorDia')->name('graficosFranquiaPorDia');
    });
    

    Route::name('formulario_contato.')->prefix('formulario_')->controller(FormularioFranquiaController::class)->group(function () {
           
        Route::get('/', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/preview/{id}', 'preview')->name('preview');
            
      });
     
    Route::name('franquias.')->prefix('franquias')->controller(FranquiasController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'new')->name('new');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/preview/{id}', 'preview')->name('preview');
        // Route::match(['get', 'post'], '/empresas/status', 'status')->name('status');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');
        
    });

    Route::name('usuarios.')->prefix('usuarios')->controller(UsuarioController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'new')->name('new');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id_user}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/preview/{id}', 'preview')->name('preview');
        // Route::match(['get', 'post'], '/usuarios/status', 'status')->name('status');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');
        Route::match(['get', 'post'], '/procurar', 'procurar')->name('procurar');
    });
    Route::name('clientes.')->prefix('clientes')->controller(ClientesController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'new')->name('new');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id_user}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::post('/enderecos/{idUsuario?}', 'enderecos')->name('enderecos');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/deleteEndereco/{id?}', 'deleteEndereco')->name('deleteEndereco');
        Route::get('/preview/{id}', 'preview')->name('preview');
        // Route::match(['get', 'post'], '/usuarios/status', 'status')->name('status');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');
        Route::match(['get', 'post'], '/procurar', 'procurar')->name('procurar');
    });

    Route::name('dados_clientes.')->prefix('dados_clientes')->controller(DadosClientesController::class)->group(function () {
      
        Route::get('/edit/{id_user}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::match(['get', 'post'], '/usuarios/status', 'status')->name('status');
    });
    Route::name('permissoes.')->prefix('permissoes')->controller(PermissoesController::class)->group(function () {
      
        Route::get('/index', 'index')->name('index');
        Route::get('/permissoes/{id}', 'permissoes')->name('permissoes');
        Route::post('/store/{id}', 'store')->name('store');
    });

    Route::name('produtos.')->prefix('produtos')->controller(ProdutosController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'new')->name('new');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/deleteDetalhes/{id}', 'deleteDetalhes')->name('deleteDetalhes');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');
        Route::get('/mudarStatusDetalhes/{id?}', 'mudarStatusDetalhes')->name('mudarStatusDetalhes');

    });
    Route::name('produtos_categorias.')->prefix('produtos_categorias')->controller(ProdutosCategoriasController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'new')->name('new');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');

    });

    Route::name('base_conhecimento.')->prefix('base_conhecimento')->controller(BaseConhecimentoController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');

    });
    Route::name('base_conhecimento_categoria.')->prefix('base_conhecimento_categoria')->controller(BaseConhecimentoCategoriasController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');
    });
    Route::name('estoque.')->prefix('estoque')->controller(EstoqueController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');
    });

    
   

// Pedidos
    Route::name('pedidos.')->prefix('pedidos')->controller(PedidosController::class)->group(function () {

        Route::get('/', 'index')->name('index');
        Route::get('/preview/{id}', 'preview')->name('preview');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::get('/new', 'new')->name('new');
        Route::post('/pesquisarFranquia', 'pesquisarFranquia')->name('pesquisarFranquia');
        Route::post('/produtosDisponivel', 'produtosDisponivel')->name('produtosDisponivel');
        Route::post('/store', 'store')->name('store');
        Route::post('/EntregueDevolvido/{id}', 'EntregueDevolvido')->name('EntregueDevolvido');
        Route::post('/endereco/{id?}', 'endereco')->name('endereco');
        Route::get('/mudarStatus/{id?}/{idStatus?}', 'mudarStatus')->name('mudarStatus');
        Route::get('/mudarStatusEntregueDevolvido/{id?}/{tipo?}', 'mudarStatusEntregueDevolvido')->name('mudarStatusEntregueDevolvido');

        Route::get('/mostrar', 'mostrar')->name('mostrar');
        Route::get('/mudarItens/{id?}/{idItem?}', 'mudarItens')->name('mudarItens');
        Route::get('/mudarUnidade/{id?}/{idFranquia?}', 'mudarUnidade')->name('mudarUnidade');
   });

                
    // Relatorios
    Route::name('relatorios.')->prefix('relatorios')->controller(AdminRelatoriosController::class)->group(function () {

        Route::get('/', 'index')->name('index');
        Route::get('/pedidosSemPagamento', 'pedidosSemPagamento')->name('pedidosSemPagamento');
        Route::post('/pedidosCliente', 'pedidosCliente')->name('pedidosCliente');
        Route::post('/pedidosFiltro', 'pedidosFiltro')->name('pedidosFiltro');

        Route::get('/mostrar', 'mostrar')->name('mostrar');
        Route::get('/mudarItens/{id?}/{idItem?}', 'mudarItens')->name('mudarItens');
        Route::match(['get', 'post'], '/data/{id?}/{idProduto?}', 'data')->name('data');
        Route::post('/save', 'save')->name('save');
        Route::get('/calendario', 'calendario')->name('calendario');

        
        Route::get('/clientesAll', 'clientesAll')->name('clientesAll');
        //  Route::get('/porCliente', 'porCliente')->name('porCliente');
        Route::post('/itemLogistica', 'itemLogistica')->name('itemLogistica');
        Route::post('/logistica', 'logistica')->name('logistica');
        Route::post('/financeiro', 'financeiro')->name('financeiro');
        Route::post('/pagamentos', 'pagamentos')->name('pagamentos');
        Route::post('/clientes', 'clientes')->name('clientes');
        Route::post('/ClientesMaisPedidos', 'ClientesMaisPedidos')->name('ClientesMaisPedidos');
        Route::post('/ClientesMaisGastam', 'ClientesMaisGastam')->name('ClientesMaisGastam');
    
    });

    Route::name('calendario.')->prefix('calendario')->controller(AdminRelatoriosController::class)->group(function () {

        Route::get('/index', 'calendario')->name('index');
    });


    Route::name('pdf.')->prefix('pdf')->controller(PDFController::class)->group(function () {

        Route::get('/pdfEntrega/{id}', 'pdfEntrega')->name('pdfEntrega');
        Route::get('/pdfDevolucao/{id}', 'pdfDevolucao')->name('pdfDevolucao');
        Route::get('/pdfEntregaDevolucao/{id}', 'pdfEntregaDevolucao')->name('pdfEntregaDevolucao');
   });

   Route::name('regiao_atendida.')->prefix('regiao_atendida')->controller(RegiaoAtendidaController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/cadastro', 'cadastro')->name('cadastro');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');
    });
   Route::name('cep_bloqueados.')->prefix('cep_bloqueados')->controller(CEPBloqueadosController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/cadastro', 'cadastro')->name('cadastro');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');
    });

    Route::name('media.')->prefix('media')->controller(MediaController::class)->group(function () {
        Route::get('/popUp/{folder?}', 'popUp')->name('popUp');
        Route::post('/list-folder/{folder?}', 'listFiles')->name('list-files');
        Route::post('/newFolder', 'newFolder')->name('newFolder');
        Route::get('/delFolder', 'delFolder')->name('delFolder');
        Route::get('/getFile/{id?}', 'getFile')->name('getFile');
        Route::get('/{folder??}', 'index')->name('index');
        Route::get('/tokenUrl', 'tokenUrl')->name('tokenUrl');
        Route::post('/upload-media', 'moveFile')->name('upload-media');
        Route::post('/delete-media', 'deleteFile')->name('delete-media');
        
    });

    Route::name('banners.')->prefix('banners')->controller(AdminBannersController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'new')->name('new');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id_user}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        // Route::match(['get', 'post'], '/banners/status', 'status')->name('status');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');
        Route::match(['get', 'post'], '/procurar', 'procurar')->name('procurar');
    });

    Route::name('cupons.')->prefix('cupons')->controller(CuponsController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'new')->name('new');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/preview/{id}', 'preview')->name('preview');
        // Route::match(['get', 'post'], '/cupons/status', 'status')->name('status');
        Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');
        Route::match(['get', 'post'], '/procurar', 'procurar')->name('procurar');
    });

    Route::name('depoimentos.')->prefix('depoimentos')->controller(AdminDepoimentosController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'new')->name('new');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/preview/{id}', 'preview')->name('preview');
        Route::match(['get', 'post'], '/depoimentos/status', 'status')->name('status');
        Route::match(['get', 'post'], '/procurar', 'procurar')->name('procurar');
        
    });

    Route::name('duvidas.')->prefix('duvidas')->controller(AdminDuvidasFrequentesController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'new')->name('new');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/preview/{id}', 'preview')->name('preview');
        Route::match(['get', 'post'], '/duvidas/status', 'status')->name('status');
        Route::match(['get', 'post'], '/procurar', 'procurar')->name('procurar');
        
    });

    Route::name('configuracoes.')->prefix('configuracoes')->controller(AdminConfiguracoesController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'new')->name('new');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::get('/preview/{id}', 'preview')->name('preview');
        Route::match(['get', 'post'], '/cupons/status', 'status')->name('status');
        Route::match(['get', 'post'], '/procurar', 'procurar')->name('procurar');
    });

});

Route::get('/perguntas-frequentes', [PerguntasFrequentesController::class, 'index'])->name('admin.perguntas_frequentes.index');


Route::name('favoritos.')->prefix('favoritos')->controller(FavoritosController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/lista', 'lista')->name('lista');
    Route::post('/store', 'store')->name('store');
});
Route::name('perguntas_frequentes.')->prefix('perguntas_frequentes')->controller(PerguntasFrequentesController::class)->group(function () {
    Route::get('/index', 'index')->name('index');
    Route::post('/store/{id}', 'store')->name('store');
    Route::get('/responder/{id}', 'responder')->name('responder');
    Route::put('/update', 'update')->name('update');
    Route::get('/delete/{id}', 'delete')->name('delete');
    Route::get('/mudarStatus/{id?}', 'mudarStatus')->name('mudarStatus');
});
Route::name('localizacao.')->prefix('localizacao')->controller(LocalizacaoController::class)->group(function () {
    Route::get('/index', 'index')->name('index');
    Route::post('/store', 'store')->name('store');
    Route::post('/buscaCidade', 'buscaCidade')->name('buscaCidade');

    Route::post('/storeUnidade', 'storeUnidade')->name('storeUnidade');
});
Route::name('estoque.')->prefix('estoque')->controller(EstoqueController::class)->group(function () {
    Route::post('/consulta', 'consulta')->name('index');
});

Route::get('/bairros/{cidade?}', [HomeController::class, 'bairros'])->name('bairros');

Auth::routes();