<?php

namespace App\Http\Controllers\Admin;

use App\Models\PeriodosValores;
use App\Models\ProdutoCategoria;
use App\Models\ProdutosCaracteristicas;
use App\Models\ProdutosFotos;
use App\Models\ProdutosVideos;
use App\Models\Promocoes;
use Illuminate\Http\Request;
use App\Models\Produtos;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProdutosController extends Controller
{
    public function index(Request $request){

        $produtos = Produtos::paginate(5);
    
        return view('admin.produtos.index', compact('produtos'));
    }

    public function new(Request $request){
        $categorias_trip = ProdutoCategoria::where('tipo', 'trip')->select()->distinct()->get();
        $categorias_toy = ProdutoCategoria::where('tipo', 'toy')->select()->distinct()->get();
        $produto = null;
        $produtos = Produtos::all();
        return view('admin.produtos.new', compact('produtos','categorias_trip','categorias_toy', 'produto'));
    }

    
    public function store(Request $request)
    {
        $data = $request->except('_token');

        if($data['tipo'] == 'trip'){
            $data['valor_base_diaria'] = str_replace(',', '.', str_replace('.', '', $data['valor_base_diaria']));
            $produto = Produtos::create([
                'nome' => $data['nome'],
                'descricao' => $data['descricao'],
                'id_categoria' => $data['id_categoria'],
                'modalidade' => 'alugar',
                'marca' => $data['marca'],
                'valor_base_diaria' => $data['valor_base_diaria'],
                'status'=> 'ativo',
                'idade' => $data['idade'],
                'orientacoes' => $data['orientacoes'],
                'peso_maximo' => $data['peso_maximo'],
                'id_produto_recomendado' => $data['id_produto_recomendado'] ?? null,
                'slug'=> 'novo',
                'tipo'=> "trip",
            ]);
        }
        else if ($data['tipo'] == 'toy'){
            $produto = Produtos::create([
                'nome' => $data['nome'],
                'descricao' => $data['descricao'],
                'id_franquia' => Auth::user()->id_franquia,
                'id_categoria' => $data['id_categoria'],
                'tipo' => 'toy',
                'modalidade' => $data['modalidade'],
                'marca' => $data['marca'],
                'status'=> 'ativo',
                'idade' => $data['idade'],
                'orientacoes' => $data['orientacoes'],
                'peso_maximo' => $data['peso_maximo'],
                'id_produto_recomendado' => $data['id_produto_recomendado'] ?? null,
                'slug'=> 'novo',
            ]);

            if($produto->modalidade == 'vender' || $produto->modalidade == 'alugar_vender'){
                $data['valor_base_diaria'] = str_replace(',', '.', str_replace('.', '', $data['valor_base_diaria']));
                $produto->update([
                    'valor_base_diaria' => $data['valor_base_diaria'],
                ]);

            }
            else if ($produto->modalidade == 'alugar' || $produto->modalidade == 'alugar_vender'){

                $valores_peridos = $request->input('valores_periodos');

                if($valores_peridos){
                    foreach ($valores_peridos['id_periodo'] as $index => $id_periodo) {
                        $valor = new PeriodosValores();
                        $valores_peridos['valor'][$index] = str_replace(',', '.', str_replace('.', '', $valores_peridos['valor'][$index]));
                        $valor->id_produto = $produto->id;
                        $valor->id_periodo = $id_periodo;
                        $valor->valores_periodos = $valores_peridos['valor'][$index];
                        $valor->save();
                    }
                }
            }
        }

        $slug = Str::slug($data['nome'], '-') . '-' . $produto->id;
        $produto->update([
            'slug' => $slug,
        ]);

        $caracteristicas = $request->input('caracteristicas');

        if ($caracteristicas){

            foreach ($caracteristicas['titulo'] as $index => $titulo) {
                $caracteristica = new ProdutosCaracteristicas();
                $caracteristica->id_produto = $produto->id;
                $caracteristica->titulo = $titulo;
                $caracteristica->descricao = $caracteristicas['descricao'][$index];
                $caracteristica->status = 'ativo';
                $caracteristica->save();
            }
        }

        // $foto = new ProdutosFotos();
        // $foto->id_produto = $produto->id;
        // $foto->id_media = $data['id_media'];

        // $foto->save();

        $ordem = $request->input('ordem');
        $id_media = $request->input('id_media');

        if ($ordem){

            $cont = 0;

            foreach ($ordem as $index => $ordemItem) {
                $foto = new ProdutosFotos();
                $foto->id_produto = $produto->id;
                $foto->ordem = $cont;
                $foto->id_media = $id_media[$index];
                $foto->status = 'ativo';
                $foto->save();

                $cont++;
            }
        }


        $videos = $request->input('videos');

        if($videos){

        foreach ($videos['ordem'] as $index => $ordem) {
            $video = new ProdutosVideos();
            $video->id_produto = $produto->id;
            $video->ordem = $ordem;
            $video->url = $videos['url'][$index];
            $video->status = 'ativo';
            $video->save();
        }
        }

        $promocoes = $request->input('promocoes');

        if($promocoes){

            foreach ($promocoes['desconto'] as $index => $desconto) {
                $promocao = new Promocoes();
                $promocao->id_produto = $produto->id;
                $promocao->desconto = $desconto;
                $promocao->de = $promocoes['de'][$index];
                $promocao->ate = $promocoes['ate'][$index];
                $promocao->tipo = $promocoes['tipo'][$index];
                $promocao->save();
            }
        }
        // $produtos_relac = $request->input('prod_relac');

        // if($produtos_relac){

        //     foreach ($produtos_relac['nome'] as $index => $nome) {
        //         $prod_relac = new Produtos();
        //         $produtos_relac['valor_base_diaria'][$index] = str_replace(',', '.', str_replace('.', '', $produtos_relac['valor_base_diaria'][$index]));
        //         $prod_relac->id_produto_relacionado = $produto->id;
        //         $prod_relac->nome = $nome;
        //         $prod_relac->marca = $produtos_relac['marca'][$index];
        //         $prod_relac->descricao = $produtos_relac['descricao'][$index];
        //         $prod_relac->valor_base_diaria = $produtos_relac['valor_base_diaria'][$index];
        //         $prod_relac->tipo = 'venda';
        //         $prod_relac->status = 'ativo';
        //         $prod_relac->save();
        //     }
        // }

        return response()->json(['status' => 'ok'], 200);
    }





public function edit(Request $request, $id){
                
    $produto = Produtos::find($id);
    $categorias_trip = ProdutoCategoria::where('tipo', 'trip')->select()->distinct()->get();
    $categorias_toy = ProdutoCategoria::where('tipo', 'toy')->select()->distinct()->get();

    $produtos = Produtos::all();

    return view('admin.produtos.edit', compact('produto', 'categorias_trip','categorias_toy', 'produtos'));

}

public function update(Request $request, $id){
        $data = $request->except(['_token', '_method']);

        $produto = Produtos::find($id);

        $slug = Str::slug($data['nome'], '-');

        $data = $request->except('_token');

        if($data['tipo'] == 'trip'){
            $data['valor_base_diaria'] = str_replace(',', '.', str_replace('.', '', $data['valor_base_diaria']));
            $produto->update([
                'nome' => $data['nome'],
                'descricao' => $data['descricao'],
                'id_categoria' => $data['id_categoria'],
                'modalidade' => 'alugar',
                'marca' => $data['marca'],
                'valor_base_diaria' => $data['valor_base_diaria'],
                'status'=> 'ativo',
                'idade' => $data['idade'],
                'orientacoes' => $data['orientacoes'],
                'peso_maximo' => $data['peso_maximo'],
                'id_produto_recomendado' => $data['id_produto_recomendado'] ?? null,
                'slug'=> "$slug-$id",
                'tipo'=> "trip",
            ]);
        }
        else if ($data['tipo'] == 'toy'){
            $produto->update([
                'nome' => $data['nome'],
                'descricao' => $data['descricao'],
                'id_franquia' => Auth::user()->id_franquia,
                'id_categoria' => $data['id_categoria'],
                'tipo' => 'toy',
                'modalidade' => $data['modalidade'],
                'marca' => $data['marca'],
                'status'=> 'ativo',
                'idade' => $data['idade'],
                'orientacoes' => $data['orientacoes'],
                'peso_maximo' => $data['peso_maximo'],
                'id_produto_recomendado' => $data['id_produto_recomendado'] ?? null,
                'slug'=> "$slug-$id",
            ]);

            $produto->valores_periodos()->delete();

            if($produto->modalidade == 'vender' || $produto->modalidade == 'alugar_vender'){
                $data['valor_base_diaria'] = str_replace(',', '.', str_replace('.', '', $data['valor_base_diaria']));
                $produto->update([
                    'valor_base_diaria' => $data['valor_base_diaria'],
                ]);

            }
            if ($produto->modalidade == 'alugar' || $produto->modalidade == 'alugar_vender'){

                $valores_peridos = $request->input('valores_periodos');

                if($valores_peridos){
                    foreach ($valores_peridos['id_periodo'] as $index => $id_periodo) {
                        $valor = new PeriodosValores();
                        $valores_peridos['valor'][$index] = str_replace(',', '.', str_replace('.', '', $valores_peridos['valor'][$index]));
                        $valor->id_produto = $produto->id;
                        $valor->id_periodo = $id_periodo;
                        $valor->valor_periodo = $valores_peridos['valor'][$index];
                        $valor->save();
                    }
                }
            }
        }

        $produto->caracteristica()->delete();
        $produto->foto()->delete();
        $produto->video()->delete();
        $produto->promocoes()->delete();
        
        $caracteristicas = $request->input('caracteristicas');

        if ($caracteristicas){

            foreach ($caracteristicas['titulo'] as $index => $titulo) {
                $caracteristica = new ProdutosCaracteristicas();
                $caracteristica->id_produto = $produto->id;
                $caracteristica->titulo = $titulo;
                $caracteristica->descricao = $caracteristicas['descricao'][$index];
                $caracteristica->status = 'ativo';
                $caracteristica->save();
            }
        }

        // $fotos = $request->input('fotos');

        // if($fotos){

        //     foreach ($fotos['ordem'] as $index => $ordem) {
        //         $foto = new ProdutosFotos();
        //         $foto->id_produto = $produto->id;
        //         $foto->ordem = $ordem;
        //         $foto->id_media = $fotos['id_media'][$index];
        //         $foto->status = 'ativo';
        //         $foto->save();
        //     }
        // }

        $ordem = $request->input('ordem');
        $id_media = $request->input('id_media');

        $cont = 0;

        if($ordem){
            foreach ($ordem as $index => $ordemItem) {
                $foto = new ProdutosFotos();
                $foto->id_produto = $produto->id;
                $foto->ordem = $cont;
                $foto->id_media = $id_media[$index];
                $foto->status = 'ativo';
                $foto->save();
    
                $cont++;
            }
        }
    
        

        $videos = $request->input('videos');

        if($videos){

            foreach ($videos['ordem'] as $index => $ordem) {
                $video = new ProdutosVideos();
                $video->id_produto = $produto->id;
                $video->ordem = $ordem;
                $video->url = $videos['url'][$index];
                $video->status = 'ativo';
                $video->save();
            }
        }
        $promocoes = $request->input('promocoes');

        if($promocoes){

            foreach ($promocoes['desconto'] as $index => $desconto) {
                $promocao = new Promocoes();
                $promocao->id_produto = $produto->id;
                $promocao->desconto = $desconto;
                $promocao->de = $promocoes['de'][$index];
                $promocao->ate = $promocoes['ate'][$index];
                $promocao->tipo = $promocoes['tipo'][$index];
                $promocao->save();
            }
        }

        // $produtos_relac = $request->input('prod_relac');

        // if($produtos_relac){

        //     foreach ($produtos_relac['nome'] as $index => $nome) {
        //         $prod_relac = new Produtos();
        //         $produtos_relac['valor_base_diaria'][$index] = str_replace(',', '.', str_replace('.', '', $produtos_relac['valor_base_diaria'][$index]));
        //         $prod_relac->id_produto_relacionado = $produto->id;
        //         $prod_relac->nome = $nome;
        //         $prod_relac->marca = $produtos_relac['marca'][$index];
        //         $prod_relac->descricao = $produtos_relac['descricao'][$index];
        //         $prod_relac->valor_base_diaria = $produtos_relac['valor_base_diaria'][$index];
        //         $prod_relac->tipo = 'venda';
        //         $prod_relac->status = 'ativo';
        //         $prod_relac->save();
        //     }
        // }

        return response()->json(['status' => 'ok'], 200);
    }

    public function mudarStatus($id = null){
        $produto = Produtos::find($id);
        if ($produto->status == 'ativo'){
            $produto->status = 'inativo';
        }
        else{
            $produto->status = 'ativo';
        }

        $produto->save();

        return response()->json(['status'=>'ok']);
    }

    public function mudarStatusDetalhes($id = null){
        $produtodetalhes = ProdutosCaracteristicas::find($id);

        if (!$produtodetalhes){
            $produtodetalhes = ProdutosFotos::find($id); 
            if(!$produtodetalhes){
                $produtodetalhes = ProdutosVideos::find($id); 
            }
        }
        if ($produtodetalhes->status == 'ativo'){
            $produtodetalhes->status = 'inativo';
        }
        else{
            $produtodetalhes->status = 'ativo';
        }

        $produtodetalhes->save();

        return response()->json(['status'=>'ok']);
    }
    public function delete(Request $request,$id)   {

        $produto = Produtos::find($id);

        $produto->valores_periodos()->delete();

        $produto->caracteristica()->delete();
        $produto->foto()->delete();
        $produto->video()->delete();
        $produto->promocoes()->delete();

        $produto-> delete();

        return response()->json(['status'=>'ok']);
    }
    public function deleteDetalhes(Request $request,$id)   {
        $produtodetalhes = ProdutosCaracteristicas::find($id);

        if (!$produtodetalhes){
            $produtodetalhes = ProdutosFotos::find($id); 
            if(!$produtodetalhes){
                $produtodetalhes = ProdutosVideos::find($id); 
            }
        }
        $produtodetalhes-> delete();

        return response()->json(['status'=>'ok']);
    }

}
