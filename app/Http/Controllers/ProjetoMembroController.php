<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjetoMembro;

class ProjetoMembroController extends Controller
{
    public function index($projetoId)
    {
        return ProjetoMembro::where('projeto_id', $projetoId)->get();
    }
    // ...implemente os outros métodos conforme necessário...
}