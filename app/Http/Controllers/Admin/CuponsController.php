<?php

namespace App\Http\Controllers\Admin;

use App\Models\Cupons;
use App\Models\Grupos;
use App\Models\Produtos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CuponsController extends Controller
{

// LISTA
    public function index(Request $request){
    
        $cupons = Cupons::paginate(5);
        return view('admin.cupons.index', compact('cupons'));
    }

// STORE
    public function store(Request $request){

        $data = $request->all();

        $data['valor'] = saveMoney($data['valor']);
        $data['valor_minimo'] = saveMoney($data['valor_minimo']);
        
        Cupons::create($data);

        $cupons = Cupons::paginate(5);

        return view('admin.cupons._list-cupons', compact('cupons'));
    }

// EDIT
    public function edit(Request $request, $id){
                
        $cupom = Cupons::find($id);
       
        return view('admin.cupons.cadastrar', compact('cupom'));

    }

//UPDATE   
public function update(Request $request,$id)   {
            
    $data=$request->except('_token'); //recebe as informações no objeto.

    Cupons::where('id',$id)->update($data);

    $cupons = Cupons::paginate(5);
   
    return view('admin.cupons._list-cupons', compact('cupons'));
}

// DELETAR
    public function delete(Request $request,$id)   {

        $cupom = Cupons::find($id);
        $cupom-> delete();

        $cupons = Cupons::paginate(5);
        
        return view('admin.cupons._list-cupons', compact('cupons'));
    }

// // SELECT STATUS
// public function status(Request $request){

//     $data = $request->all();
    
//     Cupons::where('id',$data['id'])->update(['status'=> $data['status']]);

//     return response()->json([
//         'Status' => 'Alterado com sucesso.'
//     ]);
    
//     //return view('admin.cupons._list-cupons', compact('cupons'));
// }

public function mudarStatus($id = null){
    $cupom = Cupons::find($id);

    if ($cupom->status == 'ativo'){
        $cupom->status = 'inativo';
    }
    else{
        $cupom->status = 'ativo';
    }

    $cupom->save();

    return response()->json(['status'=>'ok']);
}
}
