<?php

namespace App\View\Components;

use App\Models\Franquias;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Session;
class franquia extends Component
{
    public $franquias;
    public $setFranquia ;
  
    /**
     * Create a new component instance.
     */
    public function __construct($franquias,$setFranquia)
    {
     

        
        $this->setFranquia = $setFranquia;

        $this->franquias = $franquias;
        
        // dd($this->franquias,request()->subdomain);
    }
  
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.franquia');
    }
}
