<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Favoritos;
use App\Models\Produtos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoritosController extends Controller
{
   public function index(){
        
        return view('site.conta.favoritos');
   }
    public function store(Request $request){

        $data = $request->all();

        $produto = Produtos::find($data['id']);
    
        $user = Auth::user();
        $contFav = Favoritos::whereHas('produto',function($q){
            return $q->where('tipo','toy')->where('status','ativo');
        })->where([
            
            'id_produto' => $produto->id,
            'id_user' => $user->id

        ])->count();
        if($contFav > 0){
            Favoritos::where([   
                'id_produto' => $produto->id,
                'id_user' => $user->id
            ])->delete();
        }else{
            Favoritos::create([   
                'id_produto' => $produto->id,
                'id_user' => $user->id
            ]);
        }

        
        return response()->json([ 'Status' => 'ok']);

    }

    public function delete(Request $request){

        $data = $request->all();
       
        $user = Auth::user();

        $favorito = Favoritos::where('id_produto', $data['id'])
                             ->where('id_user',$user->id)
                             ->first();
                             
        $favorito->delete();

        return response()->json([ 'Status' => 'Removido favorito']);
    }

    public function lista()    {
    
        $user = Auth::user();
        $favoritos = Favoritos::where('id_user', $user->id)->whereHas('produto',function($q){
            return $q->where('tipo','toy');
        })->get()->pluck('id_produto')->toArray();
        $produtos = Produtos::whereIn('id',$favoritos)->paginate(12);
        return view('site.produtos._lista', compact('produtos'));
        
    }
}
