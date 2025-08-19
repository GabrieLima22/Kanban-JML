<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Projeto extends Model
{
    use HasFactory;

    protected $table = 'projetos';
    public $timestamps = false;

    protected $fillable = [
        'id_usuario', 'nome', 'descricao', 'capa', 'favorito', 'arquivado',
    ];

    protected $casts = [
        'favorito'  => 'boolean',
        'arquivado' => 'boolean',
    ];

    // 👉 garante que venha no JSON
    protected $appends = ['capa_url'];

    public function getCapaUrlAttribute()
    {
        if (!$this->capa) return null;
        // Se já for URL absoluta, retorna como está
        if (preg_match('~^https?://~', $this->capa)) {
            return $this->capa;
        }
        return Storage::disk('public')->url($this->capa);
    }

    public function listas()
    {
        return $this->hasMany(Lista::class, 'projeto_id');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\User::class, 'id_usuario');
    }
}
