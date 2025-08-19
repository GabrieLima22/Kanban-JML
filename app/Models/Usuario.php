<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Usuario extends Model
{
    use HasFactory;

    protected $table = 'usuarios';

    protected $fillable = ['nome', 'email', 'senha'];

    public function projetos()
    {
        return $this->hasMany(Projeto::class, 'id_usuario');
    }

    public function mensagens()
    {
        return $this->hasMany(Mensagem::class, 'usuario_id');
    }
}
