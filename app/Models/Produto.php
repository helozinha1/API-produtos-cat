<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    // Avisa o Laravel para preencher os campos nome, preco, estoque e categoria_id
    protected $fillable = ['nome', 'preco', 'estoque', 'categoria_id'];

    // Faz a relacao de muitos para um, sendo o inverso de HasMany
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}