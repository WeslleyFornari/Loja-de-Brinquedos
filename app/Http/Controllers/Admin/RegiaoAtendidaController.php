<?php

namespace App\Http\Controllers\Admin;

use App\Models\BaseConhecimento;
use App\Models\BaseConhecimentoCategorias;
use App\Models\Franquias;
use App\Models\RegiaoAtendida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegiaoAtendidaController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role == 'franqueado'){
            $dadosPaginados = RegiaoAtendida::where('id_franqueado', Auth::user()->id_franquia)->paginate(5);
        }
        else{
            $dadosPaginados = RegiaoAtendida::paginate(5);
        }
        return view('admin.regiao_atendida.index', ['regioes' => $dadosPaginados]);
    }


    public function cadastro(Request $request)
    {
        $selecionarFranquia = Franquias::select()->distinct()->get();
        return view('admin.regiao_atendida.cadastro', compact('selecionarFranquia'));
    }


    public function store(Request $request){

         $data =  $request->except('_token');

         $endereco = explode(",", $data['bairro']);

         $endereco2 = explode("-", $endereco[1]);

         $data['valor_entrega_expresso'] = str_replace(',', '.', str_replace('.', '', $data['valor_entrega_expresso']));
         $data['valor_entrega_economico'] = str_replace(',', '.', str_replace('.', '', $data['valor_entrega_economico']));

         if (Auth::user()->role == 'franqueado'){
            $id_franqueado = Auth::user()->id_franquia;
        }
        else{
            $id_franqueado = $data['id_franqueado'];
        }

         $regiao_atendida = RegiaoAtendida::create([
             'id_franqueado' => $id_franqueado,
             'bairro' => $endereco[0],
             'cidade' => $endereco2[0],
             'estado' => $endereco2[1]?? null,
             'valor_entrega_expresso' => $data['valor_entrega_expresso'],
             'valor_entrega_economico' => $data['valor_entrega_economico'],
             'tempo_entrega' => $data['tempo_entrega'],
             'status'=> 'ativo',
         ]);
 
       return response()->json(['status'=>'ok'],200);
    }



    public function edit($id)
    {
        $regiao_atendida = RegiaoAtendida::find($id);
        $selecionarFranquia = Franquias::select()->distinct()->get();
        return view('admin.regiao_atendida.editar', compact('regiao_atendida','selecionarFranquia'));
    }



     public function update(Request $request, $id)   {
            
        $data = $request->except('_token');
        $endereco = explode(",", $data['bairro']);
        $endereco2 = explode("-", $endereco[1]);
        $data['valor_entrega_expresso'] = str_replace(',', '.', str_replace('.', '', $data['valor_entrega_expresso']));
        $data['valor_entrega_economico'] = str_replace(',', '.', str_replace('.', '', $data['valor_entrega_economico']));

        if (Auth::user()->role == 'franqueado'){
            $id_franqueado = Auth::user()->id_franquia;
        }
        else{
            $id_franqueado = $data['id_franqueado'];
        }
    
        $regiao_atendida = RegiaoAtendida::where('id',$id)->update([
             'id_franqueado' => $id_franqueado,
             'bairro' => $endereco[0],
             'cidade' => $endereco2[0],
             'estado' => $endereco2[1]?? null,
             'valor_entrega_expresso' => $data['valor_entrega_expresso'],
             'valor_entrega_economico' => $data['valor_entrega_economico'],
             'tempo_entrega' => $data['tempo_entrega'],
             'status'=> 'ativo',
         ]);
    
         return response()->json(['status'=>'ok']);
    }



     public function delete(Request $request,$id)   {

        $regiao_atendida = RegiaoAtendida::find($id);
        $regiao_atendida-> delete();

        return response()->json(['status'=>'ok']);
    }



    public function mudarStatus($id = null){
        $regiao_atendida = RegiaoAtendida::find($id);

        if ($regiao_atendida->status == 'ativo'){
            $regiao_atendida->status = 'inativo';
        }
        else{
            $regiao_atendida->status = 'ativo';
        }

        $regiao_atendida->save();

        return response()->json(['status'=>'ok']);
    }
}
