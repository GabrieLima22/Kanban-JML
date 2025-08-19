<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Lista;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // POST /api/cards
    public function store(Request $request)
    {
        $data = $request->validate([
            'lista_id'  => 'required|integer',
            'titulo'    => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        // autoriza lista pelo dono do projeto
        $lista = Lista::where('id', $data['lista_id'])
            ->whereHas('projeto', fn($q) => $q->where('id_usuario', auth()->id()))
            ->firstOrFail();

        $ordem = (int) Card::where('lista_id', $lista->id)->max('ordem');
        $ordem = is_null($ordem) ? 0 : $ordem + 1;

        $card = Card::create([
            'lista_id'  => $lista->id,
            'titulo'    => $data['titulo'],
            'descricao' => $data['descricao'] ?? null,
            'ordem'     => $ordem,
            'concluido' => 0,
        ]);

        return response()->json($card, 201);
    }

    // PUT /api/cards/{id}
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'titulo'      => 'nullable|string|max:255',
            'descricao'   => 'nullable|string',
            'data_inicio' => 'nullable|date',
            'data_fim'    => 'nullable|date|after_or_equal:data_inicio',
            'concluido'   => 'nullable|boolean',
        ]);

        $card = Card::where('id', $id)
            ->whereHas('lista.projeto', fn($q) => $q->where('id_usuario', auth()->id()))
            ->firstOrFail();

        $card->fill($data)->save();

        return response()->json($card->fresh());
    }

    // POST /api/cards/{id}/mover
    public function mover(Request $request, $id)
    {
        $data = $request->validate([
            'lista_id'   => 'required|integer',
            'nova_ordem' => 'required|integer|min:0',
        ]);

        $card = Card::where('id', $id)
            ->whereHas('lista.projeto', fn($q) => $q->where('id_usuario', auth()->id()))
            ->firstOrFail();

        $listaDestino = Lista::where('id', $data['lista_id'])
            ->whereHas('projeto', fn($q) => $q->where('id_usuario', auth()->id()))
            ->firstOrFail();

        DB::transaction(function () use ($card, $listaDestino, $data) {
            // normaliza ordens na lista destino
            $cards = Card::where('lista_id', $listaDestino->id)->orderBy('ordem')->get();

            // remove o card corrente da coleção (caso seja mover na mesma lista)
            if ($card->lista_id == $listaDestino->id) {
                $cards = $cards->reject(fn($c) => $c->id === $card->id)->values();
            }

            // insere no índice desejado
            $pos = min($data['nova_ordem'], $cards->count());
            $cards->splice($pos, 0, [$card]);

            // aplica lista e reindexa ordens
            foreach ($cards as $i => $c) {
                $c->lista_id = $listaDestino->id;
                $c->ordem    = $i;
                $c->save();
            }
        });

        return response()->json(['success' => true]);
    }

    // DELETE /api/cards/{id}
    public function destroy($id)
    {
        $card = Card::where('id', $id)
            ->whereHas('lista.projeto', fn($q) => $q->where('id_usuario', auth()->id()))
            ->firstOrFail();

        $card->delete();

        return response()->json(['success' => true]);
    }
}
