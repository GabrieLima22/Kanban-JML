<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Card extends Model
{
    use HasFactory;

    protected $table = 'cards';
    public $timestamps = false;

    protected $fillable = [
        'lista_id', 'titulo', 'descricao', 'ordem',
        'data_inicio', 'data_fim', 'concluido', 'anexo',
    ];

    protected $casts = [
        'concluido'   => 'boolean',
        'data_inicio' => 'date',
        'data_fim'    => 'date',
    ];

    public function lista()
    {
        return $this->belongsTo(Lista::class, 'lista_id');
    }
}
