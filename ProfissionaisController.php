<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CadastroCV;
use App\Models\InfoAutonomos;
use App\Models\InfoEmpresas;
use App\Models\InfoMentor;
use App\Models\InfoPessoais;
use App\Models\InteresseAprender;
use App\Models\Logotipo;
use App\Models\PesquisaInicial;
use App\Models\Principal;
use App\Models\User;
use App\Models\VidaProfissional;
use App\Models\Tools;
use App\Models\Interesses;

use App\Models\Vagas;
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
use Illuminate\Support\Str;
use DB;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class ProfissionaisController extends Controller
{
    public function index(){

        $logotipo = Logotipo::all();
        $principal = Principal::all();
        
        $vagasAtivas = Vagas::where('status',"=",'ativo')->where('info_empresas_id',confEmpresa()->id_empresa)->get();

        return view('site.home',compact('vagasAtivas', 'logotipo','principal'));     
    }
    public function getVaga(Request $request, $id){
        $vaga = Vagas::find($id);
        return view('site._vaga',compact('vaga'));
    }
    public function cadastroUsuario(){

        $id = confEmpresa()->id_empresa;

        $cadastroCV = CadastroCV::where('id_empresa', $id)->first();
        $logotipo = Logotipo::all();
        session(['emailBoasVindas'=>0]);

        $interesses = [
            'Vendas',
            'Marketing',
            'Tecnologia',
            'Liderança',
            'Empreendedorismo',
            'Engenharia',
            'Produção',
            'Qualidade',
            'Projeto / Design',
            'Finanças',
            'Administrativo',
            'Consultoria',
            'Gestão de Projetos',
            'Novos negócios',
            'Inovação',
            'I.A.',
            "Claud",
            'DEVOPS',
            'Outros Interesses',   
        ];

        $interesses_cadastrados = Interesses::where('id_empresa',confEmpresa()->id_empresa)->get();

        return view('site.profissionais.cadastro-user', compact('logotipo', 'cadastroCV','interesses', 'interesses_cadastrados'));
    }
    public function cadastroEmpresa(){
        session(['emailBoasVindas'=>0]);
        return view('site.profissionais.cadastro-empresa');
    }
    public function cadastroAutonomo(){
        session(['emailBoasVindas'=>0]);
        return view('site.profissionais.cadastro-autonomo');
    }
    public function cadastroMentor(){
        session(['emailBoasVindas'=>0]);
        return view('site.profissionais.cadastro-mentor');
    }

    public function uploadProfile(Request $request){
        $arrayFile = array();
       
        $data = $request->all();
        $file = $request->file;
      
      
		$imageExtensions = ['jpg', 'jpeg', 'gif', 'png', 'bmp', 'svg', 'svgz', 'cgm', 'djv', 'djvu', 'ico', 'ief','jpe', 'pbm', 'pgm', 'pnm', 'ppm', 'ras', 'rgb', 'tif', 'tiff', 'wbmp', 'xbm', 'xpm', 'xwd'];


            $e = explode(".",$file->getClientOriginalName());
            $n = str_replace(end($e), "", $file->getClientOriginalName());
            $newName =  session()->getId() . ".".end($e) ;
            $request->session()->put('foto', $newName);
			$extension = strtolower(end($e));
            $fileName =  $newName;
            $arrayFile[] = $fileName;
            $file->move("storage/profiles/",$fileName);

			if(in_array($extension, $imageExtensions))
			{
            if(@is_array(getimagesize("storage/profiles/".$fileName))){
	            Image::configure(array('driver' => 'imagick'));
	            $width = Image::make("storage/profiles/".$fileName)->width();
				if($width > 512){
		            $image = Image::make("storage/profiles/".$fileName)->resize(512, null,function ($constraint) {
		                $constraint->aspectRatio();
		            });
	           		$image->save("storage/profiles/".$fileName,85);
	             }
	            
        	}
			}
        
        return response()->json($arrayFile);
    }

// STORE CADASTRO
    public function storeCadastro(Request $request,$type){

        $data = $request->except('_token');
        if($data['id_cadastro'] == ""){
            $validated = User::where('email',$data['email'])->count();
        }else{
            $validated = 1;
        }
        if($type == 'candidato'){

            if($validated != 0 && $data['id_cadastro'] == ''){
                    return response()->json([
                        'status'    => 'error',
                        'msg'       => 'Este e-mail já consta em nossa base de dados',
                    ]);
            }
            $data['id_empresa'] = 2;
            $data['role'] = 'user';
           return  $this->storeCandidato($data,$request);
        }

        if($type == 'empresa'){
            $data['role'] = 'business';
            if($validated != 0){
                return response()->json([
                    'status'    => 'error',
                    'msg'       => 'Este e-mail já consta em nossa base de dados',
                ]);
        }

           return  $this->storeEmpresa($data,$request);
        }

     if($type == 'autonomo'){
            $data['role'] = 'autonomo';
            if($validated != 0){
                return response()->json([
                    'status'    => 'error',
                    'msg'       => 'Este e-mail já consta em nossa base de dados',
                ]);
        }

           return  $this->storeAutonomo($data,$request);
        }
        if($type == 'mentor'){
            $data['role'] = 'mentor';
            if($validated != 0 && $data['id_cadastro'] == ''){
                return response()->json([
                    'status'    => 'error',
                    'msg'       => 'Este e-mail já consta em nossa base de dados',
                ]);
        }

           return  $this->storeMentor($data,$request);
        }

    }

    public function storeMentor($data,$request){
     
        if($data['id_cadastro'] == ''){
            $senha = Str::random(8);
            $request->session()->put('senha',$senha);
              $user = User::create([
                    'name'=>$data['name'],
                    'email'=>$data['email'],
                    'password'=>Hash::make($senha),
                    'role'=>$data['role'],
                    'status'=>'pending',
                ]);
                InfoMentor::create([
                    'user_id'=>$user->id,
                    'data_nascimento'=>$data['data_aniversario'],
                    'celular'=>$data['celular'],
                    'foto'=>base64_encode($data['foto-user']),
                ]);
                return response()->json(['status'=>'ok','id'=>$user->id]);
        }else{
            InfoMentor::where('user_id',$data['id_cadastro'])->update([   
                
                'forma_mentoria'=>@$data['forma_mentoria'],
            ]);
          
          
                
                            VidaProfissional::updateOrCreate([
                                'user_id'=>$data['id_cadastro']
                            ],[ 
                                'sobre_vida'       => @$data['vida_profissional']['vida'],
                                'historico'        => @$data['vida_profissional']['historico'],
                                'linkedin'          => @$data['linkedin'],
                            ]);
                
                if(@$data['interesse']!== null){
                    InteresseAprender::where(['user_id'=>$data['id_cadastro']])->delete();
                    foreach($data['interesse'] as $k => $v){
                        InteresseAprender::create([
                            'user_id'       => $data['id_cadastro'],
                            'interesse'     => $v
                        ]);
                    }


                }
                if($data['stepsControll'] == 1){
                    $email =  Tools::where('param','email-profissionais')->first()->value;
                    $dataSender['sendMail'] = strtolower($email);
                   
                    $dataSender['sendName'] = 'Sistema de Vagas';
                    $dataSender['mentor'] = $data['name'];
                    $dataSender['url']  = 'https://profissional.apve.com.br';
                    @unlink('./storage/profiles/'.$request->session()->get('foto'));
                    try{

                     Mail::send('emails.mentor', $dataSender, function ($m) use ($dataSender){
                        $m->from('send@dvelopers.com.br', 'Sistema de Vagas');
                        $m->to($dataSender['sendMail'], $dataSender['sendName'])->subject('Novo Cadastro Mentor');
                        $m->cc('rafaw940@yahoo.com.br', 'Apve')->subject('Novo Cadastro Mentor');

                    });}
                    catch(Exception $e){
                        dump($e);
                        dump($dataSender);
                    }
                    
                }
                return response()->json([
                    'status'=>'ok',
                    'id'=>$data['id_cadastro']
                ]);
        }
       
    }

// CANDIDATO    
    public function storeCandidato($data,$request){
        
        

        if($data['id_cadastro'] == ''){
            $senha = Str::random(8);
            $request->session()->put('senha',$senha);
              $user = User::create([
                    'name'=>$data['name'],
                    'email'=>$data['email'],
                    'password'=>Hash::make($senha),
                    'role'=>$data['role'],
                    'id_empresa'=>$data['id_empresa'],
                    'status'=>'active',
                    
                ]);
                InfoPessoais::create([
                    'user_id'=>$user->id,
                    'data_nascimento'=>$data['data_aniversario'],
                    'celular'=>$data['celular'],
                    'foto'=>base64_encode($data['foto-user']),
                ]);
// AQUI
                VidaProfissional::Create([
                    'user_id'=>$user->id,
                ]);

                return response()->json(['status'=>'ok','id'=>$user->id]);
        }else{
            InfoPessoais::where('user_id',$data['id_cadastro'])->update([   
                'cidade'=>@$data['cidade'],
                'estado'=>@$data['estado'],
            ]);
            if($data['pesquisa']['ficou_sabendo'] == 'Outro'){
                $data['pesquisa']['ficou_sabendo'] = $data['pesquisa']['outro'];
            }
            PesquisaInicial::updateOrCreate([
                'user_id'=>$data['id_cadastro']
                ],[ 
                    'ficou_sabendo'=>@$data['pesquisa']['ficou_sabendo'],
                    //'expectativa'=>@$data['pesquisa']['expectativa'],
                ]);
               
                            VidaProfissional::updateOrCreate([
                                'user_id'=>$data['id_cadastro']
                            ],[ 
                                'sobre_vida'       => @$data['vida_profissional']['vida'],
                                'historico'        => @$data['vida_profissional']['historico'],
                                'situacao_atual'   => @$data['vida_profissional']['situacao_atual'],
                                'escolaridade'     => @$data['vida_profissional']['escolaridade'],
                                'curso'            => @$data['vida_profissional']['curso'],
                                'linkedin'         => @$data['linkedin'],
                            ]);
                
                if(@$data['interesse'] !== null && count($data['interesse']) > 0){
                   
                    InteresseAprender::where(['user_id'=>$data['id_cadastro']])->delete();
                    foreach(array_filter($data['interesse']) as $k => $v){
                        InteresseAprender::create([
                            'user_id'       => $data['id_cadastro'],
                            'interesse'     => $v
                        ]);
                    }


                }
                
                return response()->json([
                    'status'=>'ok',
                    'id'=>$data['id_cadastro']
                ]);
        }
       
    }
    public function storeEmpresa($data,$request){
        $senha = Str::random(8);
        
            $user = User::create([
                'name'=>$data['name'],
                'email'=>$data['email'],
                'password'=>Hash::make($senha),
                'role'=>$data['role'],
                'status'=>'active',
            ]);

        
      

            
            InfoEmpresas::create([
                'user_id'=>$user->id,
                'empresa'=>$data['empresa']['nome'],
                'cnpj'=>$data['empresa']['cnpj'],
                'nome_responsavel'=>$data['name'],
                'cargo'=>$data['empresa']['cargo'],
                'telefone'=>$data['empresa']['telefone'],
                'celular'=>$data['empresa']['celular'],
                'cep'=>$data['empresa']['cep'],
                'endereco'=>$data['empresa']['rua'],
                'numero'=>$data['empresa']['numero'],
                'complemento'=>$data['empresa']['complemento'],
                'bairro'=>$data['empresa']['bairro'],
                'cidade'=>$data['empresa']['cidade'],
                'estado'=>$data['empresa']['estado'],
                'site'=>$data['empresa']['site'],
                'linkedin'=>$data['empresa']['linkedin'],
                'descricao'=>$data['empresa']['descricao'],
                'logo'=>base64_encode($data['logo_empresa']),
                'status'=>'pendente',
            ]);
            if($data['pesquisa']['ficou_sabendo'] == 'Outro'){
                $data['pesquisa']['ficou_sabendo'] = $data['pesquisa']['outro'];
            }

            $pesquisa = $data['pesquisa'];
            $pesquisa['user_id'] = $user->id;
            PesquisaInicial::create($pesquisa);
            @unlink('./storage/profiles/'.$data['logo_empresa']);

            $email =  Tools::where('param','email-profissionais')->first()->value;
            $dataSender['sendMail'] = strtolower($email);
            $dataSender['empresa'] = $data['empresa']['nome'];
    
            //Contato::create($data);
            //dd($data);
            Mail::send('emails.nova-empresa', $dataSender, function ($m) use ($dataSender){
               
                $m->from('send@dvelopers.com.br', 'Sistema de Vagas');
                $m->to($dataSender['sendMail'], 'Apve')->subject('Cadastro - Profissionais Experiente');
                $m->cc('rafaw940@yahoo.com.br', 'Apve')->subject('Cadastro - Profissionais Experiente');
            });


            return response()->json([
                'status'=>'ok',
            ]);
    }
    public function storeAutonomo($data,$request){
        $senha = Str::random(8);
        
            $user = User::create([
                'name'=>$data['name'],
                'email'=>$data['email'],
                'password'=>Hash::make($senha),
                'role'=>$data['role'],
                'status'=>'active',
            ]);

        
      

            
            InfoAutonomos::create([
                'user_id'=>$user->id,
                'empresa'=>$data['empresa']['nome'],
                'cnpj'=>$data['empresa']['cnpj'],
                'nome_responsavel'=>$data['name'],
                'cargo'=>$data['empresa']['cargo'],
                'telefone'=>$data['empresa']['telefone'],
                'celular'=>$data['empresa']['celular'],
                'cep'=>$data['empresa']['cep'],
                'endereco'=>$data['empresa']['rua'],
                'numero'=>$data['empresa']['numero'],
                'complemento'=>$data['empresa']['complemento'],
                'bairro'=>$data['empresa']['bairro'],
                'cidade'=>$data['empresa']['cidade'],
                'estado'=>$data['empresa']['estado'],
                'site'=>$data['empresa']['site'],
                'linkedin'=>$data['empresa']['linkedin'],
                'descricao'=>$data['empresa']['descricao'],
                'logo'=>base64_encode($data['logo_empresa']),
                'status'=>'pendente',
            ]);
            if($data['pesquisa']['ficou_sabendo'] == 'Outro'){
                $data['pesquisa']['ficou_sabendo'] = $data['pesquisa']['outro'];
            }

            $pesquisa = $data['pesquisa'];
            $pesquisa['user_id'] = $user->id;
            PesquisaInicial::create($pesquisa);
            @unlink('./storage/profiles/'.$data['logo_empresa']);

            $email =  Tools::where('param','email-profissionais')->first()->value;
            $dataSender['sendMail'] = strtolower($email);
            $dataSender['empresa'] = $data['empresa']['nome'];
    
            //Contato::create($data);
            //dd($data);
            Mail::send('emails.nova-empresa', $dataSender, function ($m) use ($dataSender){
               
                $m->from('send@dvelopers.com.br', 'Sistema de Vagas');
                $m->to($dataSender['sendMail'], 'Apve')->subject('Cadastro - Profissionais Experiente');
                $m->cc('rafaw940@yahoo.com.br', 'Apve')->subject('Cadastro - Profissionais Experiente');
            });


            return response()->json([
                'status'=>'ok',
            ]);
    }
}
