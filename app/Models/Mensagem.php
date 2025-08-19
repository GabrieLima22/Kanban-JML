<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mensagem extends Model
{
    protected $table = 'mensagens';
    public $timestamps = false; // usa coluna criado_em

    protected $fillable = ['card_id', 'usuario_id', 'mensagem'];

    // mapeia created_at (opcional, só se quiser usar $casts)
    const CREATED_AT = 'criado_em';
    const UPDATED_AT = null;

    public function card()
    {
        return $this->belongsTo(Card::class, 'card_id');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\User::class, 'usuario_id');
    }
}
