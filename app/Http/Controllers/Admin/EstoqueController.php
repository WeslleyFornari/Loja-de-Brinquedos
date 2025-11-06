<?php

namespace App\Http\Controllers\Admin;

use App\Models\Estoque;
use App\Models\Franquias;
use App\Models\Produtos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EstoqueController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role == 'franqueado'){
            $estoques = Estoque::where('id_franqueado', Auth::user()->id_franquia)->paginate();
        }
        else{
            $estoques = Estoque::paginate();
        }
        $selecioneProdutos = Produtos::select()->distinct()->get();
        $selecionarFranquia = Franquias::select()->distinct()->get();
        return view('admin.estoque.index', compact('estoques', 'selecioneProdutos', 'selecionarFranquia'));
    }

    public function store(Request $request){

            $data = $request->except('_token');

            if (Auth::user()->role == 'franqueado') {
                $id_franqueado = Auth::user()->id_franquia;
            } else {
                $id_franqueado = $data['id_franqueado'];
            }

            $codigo_base = strtoupper($data['codigo']);
            $qtd = $data['qtd'];

            // Gerar todos os códigos
            $codigos = [];
            for ($i = 1; $i <= $qtd; $i++) {
                $codigos[] = $codigo_base . '_' . str_pad($i, 3, '0', STR_PAD_LEFT);
            }

            // Verificar se algum código já existe
            $existing_codes = Estoque::whereIn('codigo', $codigos)->pluck('codigo')->toArray();

            if (!empty($existing_codes)) {
                return response()->json(['error' => 'codigo','msg'=>'Um ou mais código já existem'], 422);
            }

            // Inserir os registros em lote
            $estoques = [];
            for ($i = 1; $i <= $qtd; $i++) {
                $estoques[] = [
                    'id_franqueado' => $id_franqueado,
                    'id_produto' => $data['id_produto'],
                    'codigo' => $codigo_base . '_' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'status' => 'Disponível',
                ];
            }

            Estoque::insert($estoques);
   }

   
   public function edit($id)
    {
        $estoque = Estoque::find($id);
       
        return response()->json($estoque);
    }

    public function update(Request $request)   {
            
        $data = $request->except('_token');

        if (Auth::user()->role == 'franqueado'){
            $id_franqueado = Auth::user()->id_franquia;
        }
        else{
            $id_franqueado = $data['id_franqueado'];
        }

        $estoque = Estoque::where('id',$data['id'])->update([
            'id_franqueado' => $id_franqueado,
            'id_produto' => $data['id_produto'],
            'codigo' => strtoupper($data['codigo']),
        ]);
    
        return response()->json('editado');
    }

    public function delete(Request $request,$id)   {

        $estoque = Estoque::find($id);
        $estoque-> delete();

        return response()->json(['status'=>'ok']);
    }
}