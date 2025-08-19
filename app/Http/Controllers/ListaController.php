<?php

namespace App\Http\Controllers;

use App\Models\Lista;
use App\Models\Projeto;
use Illuminate\Http\Request;

class ListaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // POST /api/listas
    public function store(Request $request)
    {
        $data = $request->validate([
            'projeto_id' => 'required|integer',
            'nome'       => 'required|string|max:255',
        ]);

        // autoriza pelo dono do projeto
        $projeto = Projeto::where('id', $data['projeto_id'])
            ->where('id_usuario', auth()->id())
            ->firstOrFail();

        $ordem = (int) Lista::where('projeto_id', $projeto->id)->max('ordem');
        $ordem = is_null($ordem) ? 0 : $ordem + 1;

        $lista = Lista::create([
            'projeto_id' => $projeto->id,
            'nome'       => $data['nome'],
            'ordem'      => $ordem, // garante aparecer À DIREITA
        ]);

        // retorna já com array vazio de cards (UX no Vue)
        $lista->setRelation('cards', collect());
        return response()->json($lista, 201);
    }

    // PUT /api/listas/{id}
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $lista = Lista::where('id', $id)
            ->whereHas('projeto', fn($q) => $q->where('id_usuario', auth()->id()))
            ->firstOrFail();

        $lista->update(['nome' => $data['nome']]);

        return response()->json($lista->fresh());
    }

    // DELETE /api/listas/{id}
    public function destroy($id)
    {
        $lista = Lista::where('id', $id)
            ->whereHas('projeto', fn($q) => $q->where('id_usuario', auth()->id()))
            ->firstOrFail();

        // Se o FK não tiver ON DELETE CASCADE, apague manualmente:
        // $lista->cards()->delete();

        $lista->delete();

        return response()->json(['success' => true]);
    }
}
