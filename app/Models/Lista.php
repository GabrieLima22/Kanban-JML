<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lista extends Model
{
    use HasFactory;

    protected $table = 'listas';
    public $timestamps = false;

    protected $fillable = ['projeto_id', 'nome', 'ordem'];

    public function projeto()
    {
        return $this->belongsTo(Projeto::class, 'projeto_id');
    }

    public function cards()
    {
        return $this->hasMany(Card::class, 'lista_id')->orderBy('ordem');
    }
}
