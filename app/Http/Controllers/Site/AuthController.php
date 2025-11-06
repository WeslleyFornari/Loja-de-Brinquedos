<?php

namespace App\Http\Controllers\Site;
use App\Models\DadosClientes;
use App\Models\Enderecos;
use App\Models\Localizacao;
use App\Models\User;
use App\Models\Carrinhos;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\BoasVindas;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }
    public function criar()
    {
    
        return view('auth.criar-conta');
        
    }

public function store(Request $request)
{
    $data = $request->except('_token');

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'confirmar_email' => 'required|string|email|max:255|same:email',
        'password' => 'required|string|min:8|',
        'confirmar_senha' => 'required|string|min:8|same:password',
        'celular' => 'required|min:14',
        'data_nascimento' => 'required',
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

    $user->refresh();

//ENvio de Email
    Mail::to($user->email)->send(
        (new BoasVindas())->with(['clienteName' => $user->name])
        ); 

    $sessionId = Session::getId();
    $carrinhos = Carrinhos::where('session_id', $sessionId)->where('tipo', 'toy');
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

    // Mail::send('emails.bem-vindo', ['user' => $user], function ($m) use ($user) {
    //     $m->from('send@dvelopers.com.br', 'Facilitrip')
    //         ->to($user->email, $user->name)
    //         ->subject('Bem Vindo ao Facilitrip');
    // });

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
    return view('auth.recuperar-senha');
}

public function enviarLinkRecuperacao(Request $request)
{
    // Valida o email
    $request->validate(['email' => 'required|email']);

    // Verifica se o email existe
    $user = User::where('email', $request->email)->first();
    
    if (!$user) {
        return back()->withErrors(['email' => __('O email fornecido não está cadastrado.')]);
    }
    $user->status = 'ativo';
    $user->save();

    // Envia o link de redefinição de senha
    $response = Password::sendResetLink($request->only('email'));

    if ($response === Password::RESET_LINK_SENT) {
        return back()->with('status', __('Um link para redefinir sua senha foi enviado para o seu e-mail.'));
    }

    return back()->withErrors(['email' => __('Ocorreu um erro ao enviar o link de redefinição de senha.')]);
}

public function mostrarFormularioRedefinicao($token)
{
    return view('auth.resetar-senha', ['token' => $token]);
}

public function resetarSenha(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'password' => 'required|min:8|confirmed',
        'token' => 'required'
    ]);

    $response = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->password = Hash::make($password);
            $user->save();
            event(new PasswordReset($user));
        }
    );

    if ($response === Password::PASSWORD_RESET) {
        return redirect()->route('auth.login')->with('status', 'Senha redefinida com sucesso. Você pode fazer login agora.');
    }

    return back()->withErrors(['email' => 'Ocorreu um erro ao redefinir a senha.']);
}

    public function storeLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $sessionId = Session::getId();
        $carrinhos = Carrinhos::where('session_id', $sessionId)->where('tipo', 'toy');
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
    public function deleteEnderecos ($idUser = null){
       
        Enderecos::where('id_user', $idUser)->delete();

       return response()->json(['status'=>'ok']);
   }
    public function deleteDadosClientes ($idUser = null){
       
        DadosClientes::where('id_user', $idUser)->delete();

       return response()->json(['status'=>'ok']);
   }
    public function delete ($id){
       
       $user = User::find($id);
       $datetime = now()->format('YmdHis');
       if($user->pedidos()->exists()){
        $user->update([
            'name' => 'usuário deletado - ' . $user->id, 
            'email' => $datetime . '@email.com', 
            'password' => null,
            'status' => 'inativo'
        ]);

        if ($user->dados()->exists()) {
            $user->dados()->update([
                'cpf' => null,
                'cnpj' => null,
                'data_nascimento' => null,
                'celular' => '',
                'telefone' => '',
                'cep' => '',
                'endereco' => '',
                'numero' => 0,
                'complemento' => '', 
                'bairro' => '',
                'cidade' => '',
                'estado' => '',
                'pais' => '',
                'status' => 'inativo',
                'id_gateway' => null,
            ]);
        }
        if ($user->enderecos()->exists()) {
            $user->enderecos()->update([
                'apelido' => null,
                'cep' => null,
                'endereco' => null,
                'numero' => null,
                'complemento' => null,
                'bairro' => null,
                'cidade' => null,
                'estado' => null,
                'pais' => null,
                'tipo' => null,
                'status' => 'inativo'
            ]);
        }

       }else{
        if ($user->dados()->exists()) {
            $user->dados()->forceDelete();
        }
        if ($user->enderecos()->exists()) {
            $user->enderecos()->forceDelete();
        }
        $user->forceDelete();
       }
       Auth::logout();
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
           'numero' => 'required|numeric',
           'cidade' => 'required',
           'estado' => 'required',
           'pais' => 'required'
       ]);
       $cep = $data['cep'];
       $response = Http::get("https://viacep.com.br/ws/{$cep}/json/");

        if ($response->failed() || isset($response['erro'])) {
            return response()->json(['error' => 'cep', 'msg' => 'CEP não encontrado ou inválido.'], 422);
        }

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
