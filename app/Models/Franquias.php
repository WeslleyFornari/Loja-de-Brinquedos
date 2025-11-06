<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Franquias extends Model
{
    use HasFactory, SoftDeletes;                                     

    protected $table = 'franquias';
    protected $appends = ['url'];

    protected $fillable = [    

        'nome_responsavel',
        'nome_franquia',
        'prefix',
        'cpf',
        'cnpj',
        'celular',
        'telefone',
        'cep',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'pais',
        'tipo_franqueado',
        'retirada_balcao',
        'frete_economico',
        'frete_expresso',
        'status',
        'instagram',
        'facebook',
        'youtube',
        'status',
        'percentual_automatico_franqueado',
        'percentual_manual_franqueado',
        'cod_franqueado',
        'subdominio',
        'apiKey',
        'gateway',
        'apelido'
    ];
        // Accessor para montar a URL
        public function getUrlAttribute(): string
        {
           
            $protocol = request()->getScheme(); // Retorna 'http' ou 'https'
          
            //$host = str_replace($protocol.'://','',env('APP_URL'));
            $host = str_replace('http://','',env('APP_URL'));
            $host = str_replace('https://','',env('APP_URL'));

            //$baseUrl = ; // ou a URL base desejada
            return "{$protocol}://{$this->subdominio}.{$host}";

        }
    public function midiaDinamica($collum){
        return $this->hasOne(Media::class,'id',$collum)->first();
    }

    public function periodos(){
        return $this->hasMany(Periodos::class, 'id_franquia');
    }
    public function checkIntegracao($name){
       
        $check = Integracoes::where('nome',$name)->first();
        if(!$check){
            $check =  Integracoes::create([
                'id_empresa'=>$this->id,
                'nome'=>$name,
                'status'=>'inativo',
            ]);
        }
        return $check;
    }

    public function enderecoCompleto(){
        $endereco =  $this->endereco . ', nº ' . $this->numero; 
        if($this->complemento != ""){
            $endereco .= ' ' . $this->complemento;
        }
        $endereco .= ' <br>Bairro: ' . $this->bairro;
        $endereco .= '  Cidade: ' . $this->cidade;
        $endereco .= '  Estado: ' . $this->estado;
        return $endereco ;
    }

}
