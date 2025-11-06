<?php

namespace App\View\Components;

use App\Models\Franquias;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Session;

class popupfranquia extends Component
{
    public $franquias;
    public $setFranquia ;
    public $session;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $localizacao = localizacao();
        $this->session = Session::getId();
        if(request()->subdomain){
            
        }
        $this->setFranquia = $localizacao->franquia_id ?? null;

        $this->franquias = $this->getFranquias();
        // dd($this->franquias,request()->subdomain);
    }
    public function getFranquias(){
        $franquias = Franquias::where('tipo_franqueado','toy')->where('status','ativo')->get()->groupBy('estado');
        return $franquias;
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $franquias = '$this->franquias';
        return view('components.popupfranquia', compact('franquias'));
    }
}
