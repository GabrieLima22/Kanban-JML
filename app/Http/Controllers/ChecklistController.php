<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\ChecklistItem;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // GET /api/cards/{card_id}/checklist
    public function index($card_id)
    {
        $card = Card::where('id', $card_id)
            ->whereHas('lista.projeto', fn($q) => $q->where('id_usuario', auth()->id()))
            ->firstOrFail();

        return ChecklistItem::where('id_card', $card->id)
            ->orderBy('id')
            ->get(['id', 'texto', 'feito']);
    }

    // POST /api/cards/{card_id}/checklist
    public function store(Request $request, $card_id)
    {
        $request->validate(['texto' => 'required|string|max:255']);

        $card = Card::where('id', $card_id)
            ->whereHas('lista.projeto', fn($q) => $q->where('id_usuario', auth()->id()))
            ->firstOrFail();

        $item = ChecklistItem::create([
            'id_card' => $card->id,
            'texto'   => $request->input('texto'),
            'feito'   => false,
        ]);

        return response()->json($item, 201);
    }

    // PUT /api/checklist/{id}
    public function update(Request $request, $id)
    {
        $request->validate([
            'texto' => 'nullable|string|max:255',
            'feito' => 'nullable|boolean',
        ]);

        $item = ChecklistItem::where('id', $id)
            ->whereHas('card.lista.projeto', fn($q) => $q->where('id_usuario', auth()->id()))
            ->firstOrFail();

        $dados = [];
        if ($request->has('texto')) $dados['texto'] = $request->input('texto');
        if ($request->has('feito')) $dados['feito'] = (bool) $request->input('feito');

        $item->update($dados);

        return response()->json($item->fresh());
    }

    public function destroy($itemId) {
    \DB::table('checklist')->where('id', $itemId)->delete();
    return response()->json(['ok'=>true]);
}

}
