<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banners extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [

        'titulo',
        'ordem',
        'id_media_desktop',
        'id_media_mobile',
        'url',
        'new_window',
        'tipo_franqueado',
        'tipo',
        'status',

    ];

    public function midiaDinamica($collum){
        return $this->hasOne(Media::class,'id',$collum)->first();
    }

    public function imgDesktop(){
        return $this->hasOne(Media::class,'id','id_media_desktop');
    }
    public function imgMobile(){
        return $this->hasOne(Media::class,'id','id_media_mobile');
    }

   
}
