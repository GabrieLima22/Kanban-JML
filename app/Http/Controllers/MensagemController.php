<?php

namespace App\Http\Controllers;

use App\Models\Mensagem;
use Illuminate\Http\Request;

class MensagemController extends Controller
{
    public function index($cardId) {
        $msgs = Mensagem::query()
            ->where('card_id', $cardId)
            ->orderBy('criado_em')
            ->get(['mensagem','criado_em'])
            ->map(function($m){
                return [
                    'mensagem'  => $m->mensagem,
                    'criado_em' => $m->criado_em,
                    'nome'      => auth()->user()->name ?? '—' // simples; se quiser o nome de quem enviou, guarde junto
                ];
            });

        return response()->json($msgs);
    }

    public function store(Request $req, $cardId) {
        $data = $req->validate(['conteudo' => 'required|string']);
        Mensagem::create([
            'card_id'    => $cardId,
            'usuario_id' => auth()->id(),
            'mensagem'   => $data['conteudo'],
        ]);
        return response()->json(['ok' => true], 201);
    }
}
