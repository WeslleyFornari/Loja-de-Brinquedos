<?php

namespace App\Http\Controllers\Facilitrip;
use App\Models\DadosClientes;
use App\Models\Enderecos;
use App\Models\Localizacao;
use App\Models\User;
use App\Models\Carrinhos;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function login()
    {
        return view('facilitrip.auth.login');
    }
    public function criar()
    {
    
        return view('facilitrip.auth.criar-conta');
        
    }

    public function store(Request $request)
{
    $data = $request->except('_token');

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|',
        'cpf' => 'required|min:14',
        'celular' => 'required|min:14',
        // 'cep' => 'required',
        // 'endereco' => 'required',
        // 'bairro' => 'required',
        // 'numero' => 'required',
        // 'cidade' => 'required',
        // 'estado' => 'required',
        // 'pais' => 'required'
    ]);

    if ($request->filled('cpf')) {
        $request->validate([
            'cpf' => 'required|string|min:14|unique:dados_clientes',
        ]);
    }

    if ($request->filled('cnpj')) {
        $request->validate([
            'cnpj' => 'required|string|min:18|unique:dados_clientes',
        ]);
    }

    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => bcrypt($data['password']),
        'role' => 'user',
        'status' => 'ativo',
    ]);

    DadosClientes::create([
        'id_user' => $user->id,
        'cpf' => $data['cpf'] ?? null,
        'cnpj' => $data['cnpj'] ?? null,
        'celular' => $data['celular'] ?? null,
        'telefone' => $data['telefone'] ?? null,
        'data_nascimento' => $data['data_nascimento'] ?? null,
        // 'cep' => $data['cep'],
        // 'endereco' => $data['endereco'],
        // 'numero' => $data['numero'],
        // 'complemento' => $data['complemento'] ?? null,
        // 'bairro' => $data['bairro'],
        // 'cidade' => $data['cidade'],
        // 'estado' => $data['estado'],
        // 'pais' => $data['pais'],
        'status' => 'ativo',
    ]);

    $sessionId = Session::getId();
    $carrinhos = Carrinhos::where('session_id', $sessionId);
    $endereco = Enderecos::where('session_id', $sessionId)->first();
    $localizacao = Localizacao::where('session_id', $sessionId)->first();

    Auth::login($user);

    if (Auth::check()){
        $sessionId = Session::getId();
        if($carrinhos){
            $carrinhos->update(['id_cliente' => auth()->user()->id, 'session_id' => $sessionId]);
        }
        if($endereco){
            $endereco->update(['session_id' => $sessionId]);
        }
        if($localizacao){
            $localizacao->update(['session_id' => $sessionId]);
        }
    }

    return response()->json(['status' => 'ok']);
}
    public function update(Request $request)
{
    $data = $request->except('_token');
    $user = User::find(Auth::user()->id);
    if ($user->email != $data['email']){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'cpf' => 'required|min:14',
            'celular' => 'required|min:14',
            // 'cep' => 'required',
            // 'endereco' => 'required',
            // 'bairro' => 'required',
            // 'numero' => 'required',
            // 'cidade' => 'required',
            // 'estado' => 'required',
            // 'pais' => 'required'
        ]);
    }
    else{
        $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|min:14',
            'celular' => 'required|min:14',
        ]);
    }

    if ($request->filled('cpf')) {
        if ($user->dados->cpf != $data['cpf']){
            $request->validate([
                'cpf' => 'required|string|min:14|unique:dados_clientes',
            ]);
        }
    }

    if ($request->filled('cnpj')) {
        $request->validate([
            'cnpj' => 'required|string|min:18|unique:dados_clientes',
        ]);
    }

    $user->update([
        'name' => $data['name'],
        'email' => $data['email']
    ]);

    $dados_clientes = DadosClientes::where('id_user', $user->id)->first();

    $dados_clientes->update([
        'id_user' => $user->id,
        'cpf' => $data['cpf'] ?? null,
        'cnpj' => $data['cnpj'] ?? null,
        'celular' => $data['celular'] ?? null,
        'telefone' => $data['telefone'] ?? null,
        'data_nascimento' => $data['data_nascimento'] ?? null,
        // 'cep' => $data['cep'],
        // 'endereco' => $data['endereco'],
        // 'numero' => $data['numero'],
        // 'complemento' => $data['complemento'] ?? null,
        // 'bairro' => $data['bairro'],
        // 'cidade' => $data['cidade'],
        // 'estado' => $data['estado'],
        // 'pais' => $data['pais'],
    ]);
    return response()->json(['status' => 'ok']);
}

    public function recuperarSenha()
    {
    
        return view('facilitrip.auth.recuperar-senha');
        
    }

    public function storeLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $sessionId = Session::getId();
        $carrinhos = Carrinhos::where('session_id', $sessionId);
        $endereco = Enderecos::where('session_id', $sessionId)->first();
        $localizacao = Localizacao::where('session_id', $sessionId)->first();

        

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            if (auth()->user()->role === 'user') {
                $sessionId = Session::getId();
                if($carrinhos){
                    $carrinhos->update(['id_cliente' => auth()->user()->id, 'session_id' => $sessionId]);
                }
                if($endereco){
                    $endereco->update(['session_id' => $sessionId]);
                }
                if($localizacao){
                    $localizacao->update(['session_id' => $sessionId]);
                }
                return response()->json(['status' => 'ok']);
            } else {
                return response()->json(['error' => 'Você não tem permissão para acessar.'], 403);
            }
        } else {
            $user = User::where('email', $request->email)->first();
            
            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json(['error' => 'E-mail ou senha inválidos'], 422);
            }

            return response()->json(['error' => 'Credenciais inválidas'], 422);
        }
    }

    public function deleteEndereco ($id = null){
       
        Enderecos::find($id)->delete();

       return response()->json(['status'=>'ok']);
   }
    public function delete ($id){
       
        User::find($id)->delete();

       return response()->json(['status'=>'ok']);
   }

   public function storeEnderecos(Request $request)
   {
       $data = $request->except('_token');

       $request->validate([
           'apelido' => 'required|string|max:255',
           'cep' => 'required',
           'endereco' => 'required',
           'bairro' => 'required',
           'numero' => 'required',
           'cidade' => 'required',
           'estado' => 'required',
           'pais' => 'required'
       ]);

       $endereco = Enderecos::create([
           'id_user' => Auth::user()->id,
           'apelido' => $data['apelido'],
           'cep' => $data['cep'],
           'endereco' => $data['endereco'],
           'numero' => $data['numero'],
           'complemento' => $data['complemento'] ?? null,
           'bairro' => $data['bairro'],
           'cidade' => $data['cidade'],
           'estado' => $data['estado'],
           'pais' => 'BR',
           'status' => 'ativo',
       ]);

       return response()->json($endereco);
   }

   public function editEndereco ($id){
        $endereco = Enderecos::find($id);
        return response()->json($endereco);
   }
   public function updateEnderecos($id= null, Request $request)
   {
       $data = $request->except('_token');

       $request->validate([
           'apelido' => 'required|string|max:255',
           'cep' => 'required',
           'endereco' => 'required',
           'bairro' => 'required',
           'numero' => 'required',
           'cidade' => 'required',
           'estado' => 'required',
           'pais' => 'required'
       ]);

       $endereco = Enderecos::find($id);

       $endereco->update([
           'apelido' => $data['apelido'],
           'cep' => $data['cep'],
           'endereco' => $data['endereco'],
           'numero' => $data['numero'],
           'complemento' => $data['complemento'] ?? null,
           'bairro' => $data['bairro'],
           'cidade' => $data['cidade'],
           'estado' => $data['estado'],
           'pais' => 'BR',
       ]);

       return response()->json($endereco);
   }
}
