<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    //Avisa o Laravel para preencher o campo nome
    protected $fillable = ['nome'];

    //Faz a relacao de um para muitos, sendo o inverso de BelonsTo
    public function produtos()
    {
        return $this->hasMany(Produto::class);
    }
}