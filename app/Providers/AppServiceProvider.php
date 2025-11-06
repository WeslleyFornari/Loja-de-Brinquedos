<?php

namespace App\Providers;

use App\Models\Configuracoes;
use App\Models\FormularioFranquia;
use App\Models\Franquias;
use App\Models\Localizacao;
use App\Models\Permissoes;
use App\Models\Produtos;
use App\Models\RegiaoAtendida;
use App\Models\ProdutoCategoria;
use App\View\Components\franquia;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Builder::macro('whereLike', function ($attributes, string $searchTerm) {
            return $this->where(function (Builder $query) use ($attributes, $searchTerm) {
                foreach (Arr::wrap($attributes) as $attribute) {
                    $query->when(
                        // Check if the attribute is not an expression and contains a dot (indicating a related model)
                        ! ($attribute instanceof \Illuminate\Contracts\Database\Query\Expression) &&
                        str_contains((string) $attribute, '.'),
                        function (Builder $query) use ($attribute, $searchTerm) {
                            // Split the attribute into a relation and related attribute
                            [$relation, $relatedAttribute] = explode('.', (string) $attribute);

                            // Perform a 'LIKE' search on the related model's attribute
                            $query->orWhereHas($relation, function (Builder $query) use ($relatedAttribute, $searchTerm) {
                                $query->where($relatedAttribute, 'LIKE', "%{$searchTerm}%");
                            });

                            // if need more deep nesting then commonet above code and 
                            // use below (which is not recommend)
                            // Split the attribute into a relation and related attribute
                            // $attrs = explode('.', (string) $attribute);
                            // $relatedAttribute = array_pop($attrs);
                            // $relation = implode('.', $attrs);

                            // Perform a 'LIKE' search on the related model's attribute
                            // $query->orWhereRelation($relation, $relatedAttribute, 'LIKE', "%{$searchTerm}%");
                        },
                        function (Builder $query) use ($attribute, $searchTerm) {
                            // Perform a 'LIKE' search on the current model's attribute
                            // also attribute can be an expression
                            $query->orWhere($attribute, 'LIKE', "%{$searchTerm}%");
                        }
                    );
                }
            });
        });

        Blade::aliasComponent('components.franquias', 'franquias');
        Paginator::useBootstrap();
        $sessionId = session()->getId();

        $localizacao = Localizacao::where([
            'session_id'=> $sessionId,
        ])->get();
        
        /*
        $empresa_id = Auth::user()->id_empresa;
        
        $produtos = Produtos::where('id_empresa', $empresa_id)->get();


        View::share('produtos',$produtos);*/
        $regioesAtendidas = RegiaoAtendida::select('cidade', 'estado', 'id_franqueado')
        ->whereHas('franquia', function ($q) {
            return $q->where('tipo_franqueado', 'toy')->where('status','ativo');
        })
        ->where('status', 'ativo')
        ->groupBy('cidade', 'estado', 'id_franqueado')
        ->get()
        ->groupBy('estado');
        
        foreach ($regioesAtendidas as $estado => $regioes) {
            $cidadesAgrupadas = [];
    
            foreach ($regioes as $regiao) {
                $cidade = $regiao->cidade;
                
                $franquia = Franquias::find($regiao->id_franqueado);
                $apelido = $franquia && !empty($franquia->apelido) ? $franquia->apelido : 'Unidade ' . ($cidadesAgrupadas[$cidade]['count'] ?? 1);
                
                if (isset($cidadesAgrupadas[$cidade])) {
                    $cidadesAgrupadas[$cidade]['count']++;
                    $regiao->cidade = $cidade . ' - ' . $apelido;
                } else {
                    $cidadesAgrupadas[$cidade] = ['count' => 1];
                    if ($franquia && !empty($franquia->apelido)) {
                        $regiao->cidade = $cidade . ' - ' . $apelido;
                    }
                }
            }
        }
    

       $cidades = RegiaoAtendida::where('status', 'ativo')->select('cidade')->distinct()->pluck('cidade')->toArray();

       $categorias = ProdutoCategoria::select()->distinct()->get();
       $franquias = Franquias::where('tipo_franqueado','toy')->where('status','ativo')->get()->groupBy('estado');
       $subdominio = $this->getSubdomain(); 
       $franquia = Franquias::where('subdominio', $subdominio)->first();

        $idades = Produtos::where('tipo', 'toy')
        ->when($franquia, function ($query) use ($franquia) {
            // Filtra por franquia, se existir
            return $query->where('id_franquia', $franquia->id);
        })
        ->select('idade')
        ->groupBy('idade') 
        ->get();

       $idades = $idades->pluck('idade')->toArray();
       $setFranquia =  null;


       View::share([
            'regioesAtendidas' => $regioesAtendidas,
            'cidades' => $cidades,
            'categorias' => $categorias,
            'franquias' => $franquias,
            'setFranquia' => $setFranquia,
            'idades' => $idades
        ]);
       
       view()->share('estados', FormularioFranquia::$estados);
    }

    function getSubdomain() {
        $host = request()->getHost(); 
        $parts = explode('.', $host); 
    
        if (count($parts) >= 2) {
            return $parts[0]; 
        }
    
        return null;
    }
}
