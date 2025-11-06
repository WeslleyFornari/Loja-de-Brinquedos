<?php

namespace App\Http\Controllers\Admin;


use App\Models\Periodos;
use Illuminate\Http\Request;
use App\Models\Franquias;
use App\Models\User;
use Auth;

class FranquiasController extends Controller
{

    public function index(){

        $franquias = Franquias::paginate(5);

        
        return view('admin.franquias.index',compact('franquias'));
    }

    public function new(){
   
        return view('admin.franquias.new');
    }

    public function store(Request $request){

      $data =  $request->except('_token');

        $request->validate([
           
            'nome_responsavel' => 'required|string|max:255',
            'nome_franquia' => 'required|string|max:255',
            'cnpj' => 'required|string|unique:franquias|min:18',
            'cpf' => 'required|min:14',
            'celular' => 'required|min:14',
          
            'cep' => 'required',
            'endereco' => 'required',
            'numero' => 'required',
            'cidade' => 'required',
            'estado' => 'required',
            'pais' => 'required'
        ],[
            'cpf'=>'CPF não confere',
            'cnpj'=>'CNPJ não confere',
            'celular'=>'Tel 1 confere',
           
        ]);
      //  dd($data);
        $franquia = new Franquias;

        $franquia->status = $request->input('status');
        $franquia->tipo_franqueado = $request->input('tipo_franqueado');
        $franquia->nome_franquia = $request->input('nome_franquia');
        $franquia->nome_responsavel = $request->input('nome_responsavel');
        $franquia->cnpj = $request->input('cnpj');
        $franquia->cpf = $request->input('cpf');
        $franquia->celular = $request->input('celular');
        $franquia->telefone = $request->input('telefone');
        $franquia->prefix = $request->input('prefix');
      
        $franquia->cep = $request->input('cep');
        $franquia->endereco = $request->input('endereco');
        $franquia->numero = $request->input('numero');
        $franquia->bairro = $request->input('bairro');
        $franquia->cidade = $request->input('cidade');
        $franquia->estado = $request->input('estado');
        $franquia->pais = $request->input('pais');
        $franquia->retirada_balcao = $request->input('retirada_balcao');
        $franquia->frete_expresso = $request->input('frete_expresso');
        $franquia->frete_economico = $request->input('frete_economico');
        $franquia->status = 'ativo';

        $franquia->save();
       

      if ($request->filled('complemento')) {
            $franquia->complemento = $request->input('complemento');
        }

        if ($request->filled('cod_franqueado')) {
            $franquia->cod_franqueado = $request->input('cod_franqueado');
        }
        if ($request->filled('percentual_automatico_franqueado')) {
            $franquia->percentual_automatico_franqueado = $request->input('percentual_automatico_franqueado');
        }
        if ($request->filled('percentual_manual_franqueado')) {
            $franquia->percentual_manual_franqueado = $request->input('percentual_manual_franqueado');
        }

        $periodos = $request->input('periodos');

        if($periodos){
            foreach ($periodos['dias'] as $index => $dias) {
                $periodo = new Periodos();
                $periodo->id_franquia = $franquia->id;
                $periodo->dias = $dias;
                $periodo->save();
            }
        }

        return response()->json([
            'status'=>'ok',
        ]);
    }


    public function edit(Request $require,$id){

        $franquia = Franquias::find($id);

        // $periodos = explode('-', $franquia->periodo_aluguel);

        $periodos = $franquia->periodos();
        
        return view('admin.franquias.edit',compact('franquia', 'periodos'));
    }

    public function update(Request $request,$id){
        
        $franquia = Franquias::find($id);

        $request->except('_token');

        $request->validate([
           
            'nome_responsavel' => 'required|string|max:255',
            'nome_franquia' => 'required|string|max:255',
            'cnpj' => 'required|string|min:18',
            'cpf' => 'required|min:14',
            'celular' => 'required|min:13',
          
            'cep' => 'required',
            'endereco' => 'required',
            'numero' => 'required',
            'cidade' => 'required',
            'estado' => 'required',
            'pais' => 'required'
        ],[
            'cpf'=>'CPF não confere',
            'cnpj'=>'CNPJ não confere',
            'celular'=>'Telefone 1 não confere',
           
        ]);
        
        $franquia->tipo_franqueado = $request->input('tipo_franqueado');
        $franquia->nome_franquia = $request->input('nome_franquia');
        $franquia->nome_responsavel = $request->input('nome_responsavel');
        $franquia->cnpj = $request->input('cnpj');
        $franquia->cpf = $request->input('cpf');
        $franquia->celular = $request->input('celular');
        $franquia->telefone = $request->input('telefone');
        $franquia->prefix = $request->input('prefix');
      
        $franquia->cep = $request->input('cep');
        $franquia->endereco = $request->input('endereco');
        $franquia->numero = $request->input('numero');
        $franquia->complemento = $request->input('complemento');
        $franquia->bairro = $request->input('bairro');
        $franquia->cidade = $request->input('cidade');
        $franquia->estado = $request->input('estado');
        $franquia->pais = $request->input('pais');
        $franquia->retirada_balcao = $request->input('retirada_balcao');
        $franquia->frete_expresso = $request->input('frete_expresso');
        $franquia->frete_economico = $request->input('frete_economico');
        

        if ($request->filled('complemento')) {
            $franquia->complemento = $request->input('complemento');
        }

        if ($request->filled('cod_franqueado')) {
            $franquia->cod_franqueado = $request->input('cod_franqueado');
        }
        if ($request->filled('percentual_automatico_franqueado')) {
            $franquia->percentual_automatico_franqueado = $request->input('percentual_automatico_franqueado');
        }
        if ($request->filled('percentual_manual_franqueado')) {
            $franquia->percentual_manual_franqueado = $request->input('percentual_manual_franqueado');
        }

        if ($franquia->cnpj != $request->input('cnpj')){
            $request->validate([
                'cnpj' => 'required|string|unique:franquias',
            ]);
            $franquia->cnpj = $request->input('cnpj');
        }

        $franquia->save();

        $franquia->periodos()->delete();

        $periodos = $request->input('periodos');

        if($periodos){
            foreach ($periodos['dias'] as $index => $dias) {
                $periodo = new Periodos();
                $periodo->id_franquia = $franquia->id;
                $periodo->dias = $dias;
                $periodo->save();
            }
        }

        return response()->json([
            'status'=>'ok',
            
        ]);
    }

    public function delete(Request $request,$id)   {

        $franquia = Franquias::find($id);
        if(Auth::user()->role == 'admin'){
            $franquia = Franquias::find(Auth::user()->id_franquia);
        }
        $franquia->delete();

        return response(200);
    }


//TOGGLE SWITCH
    // public function status(Request $request){

    //     $data = $request->all();
    
    //     Franquias::where('id',$data['id'])->update(['status'=> $data['status']]);

    //     if(Auth::User()->role == "master"){

    //         $usuarios = User::all();
    //     }

    //     if(Auth::User()->role == "admin"){

    //         $id_franquia = Auth::User()->id_franquia;
    //         $usuarios = User::where('id_empresa', $id_franquia)->get();
    //     }
        
    //     return response()->json(['Status' => 'Alterado status']);
    // }

    public function mudarStatus($id = null){
        $franquia = Franquias::find($id);

        if ($franquia->status == 'ativo'){
            $franquia->status = 'inativo';
        }
        else{
            $franquia->status = 'ativo';
        }

        $franquia->save();

        return response()->json(['status'=>'ok']);
    }

//Preview
    public function preview (Request $request, $id){
       
        $franquia = Franquias::find($id);

        return view('admin.franquias.preview', compact('franquia'));
    }
}
