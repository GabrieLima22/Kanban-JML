<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChecklistItem extends Model
{
    protected $table = 'checklist'; // sua tabela já existe assim
    public $timestamps = false;

    protected $fillable = ['id_card', 'texto', 'feito'];

    protected $casts = [
        'feito' => 'boolean',
    ];

    public function card()
    {
        return $this->belongsTo(Card::class, 'id_card');
    }
}
