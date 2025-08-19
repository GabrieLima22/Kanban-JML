<?php

namespace App\Http\Controllers;

use App\Models\Projeto;
use App\Models\Lista;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProjetoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // POST /projetos (criar projeto com upload de capa e listas padrão)
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome'      => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'capa'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $path = null;
        if ($request->hasFile('capa')) {
            // storage/app/public/projetos/capas
            $path = $request->file('capa')->store('projetos/capas', 'public');
        }

        $projeto = Projeto::create([
            'id_usuario' => auth()->id(),
            'nome'       => $data['nome'],
            'descricao'  => $data['descricao'] ?? null,
            'capa'       => $path,
            'favorito'   => 0,
            'arquivado'  => 0,
        ]);

        // ⚡ cria 3 listas padrão
        $defaults = ['A Fazer', 'Em Progresso', 'Concluído'];
        foreach ($defaults as $i => $nomeLista) {
            Lista::create([
                'projeto_id' => $projeto->id,
                'nome'       => $nomeLista,
                'ordem'      => $i + 1,
            ]);
        }

        // garante atributos appends (capa_url)
        $projeto->refresh();

        return response()->json($projeto, 201);
    }

    // GET /api/projetos
    public function index(Request $request)
    {
        $arquivados = (bool) $request->query('arquivados', 0);

        $projetos = Projeto::where('id_usuario', auth()->id())
            ->when($arquivados, fn ($q) => $q->where('arquivado', 1),
                              fn ($q) => $q->where('arquivado', 0))
            ->orderByDesc('favorito')
            ->orderByDesc('id')
            ->get();

        return response()->json($projetos);
    }

    // GET /api/projetos/{id}
    public function show($id)
    {
        $projeto = Projeto::with(['listas.cards'])
            ->where('id_usuario', auth()->id())
            ->findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json($projeto);
        }

        // (fallback de render legado; nossa página é a 'projetos/Quadro' no método pagina)
        return Inertia::render('Projetos/Show', ['projeto' => $projeto]);
    }

    // PUT|PATCH /api/projetos/{id}
    public function update(Request $request, $id)
    {
        $projeto = Projeto::where('id', $id)
            ->where('id_usuario', auth()->id())
            ->firstOrFail();

        $data = $request->validate([
            'nome'      => 'nullable|string|max:255',
            'descricao' => 'nullable|string',
            // compat: atualizações simples de string no campo capa
            'capa'      => 'nullable|string',
        ]);

        if (array_key_exists('nome', $data))      $projeto->nome = $data['nome'];
        if (array_key_exists('descricao', $data)) $projeto->descricao = $data['descricao'];
        if (array_key_exists('capa', $data))      $projeto->capa = $data['capa'];

        $projeto->save();

        return response()->json($projeto->fresh());
    }

    // PATCH /api/projetos/{id}/favoritar
    public function favoritar($id)
    {
        $p = Projeto::where('id', $id)->where('id_usuario', auth()->id())->firstOrFail();
        $p->favorito = !$p->favorito;
        $p->save();
        return response()->json(['favorito' => $p->favorito]);
    }

    // PATCH /api/projetos/{id}/arquivar
    public function arquivar($id)
    {
        $p = Projeto::where('id', $id)->where('id_usuario', auth()->id())->firstOrFail();
        $p->arquivado = 1; $p->save();
        return response()->json(['arquivado' => true]);
    }

    // PATCH /api/projetos/{id}/desarquivar
    public function desarquivar($id)
    {
        $p = Projeto::where('id', $id)->where('id_usuario', auth()->id())->firstOrFail();
        $p->arquivado = 0; $p->save();
        return response()->json(['arquivado' => false]);
    }

    // DELETE /api/projetos/{id}
    public function destroy($id)
    {
        $p = Projeto::where('id', $id)->where('id_usuario', auth()->id())->firstOrFail();

        // apaga capa no disco (se houver)
        if ($p->capa) {
            Storage::disk('public')->delete($p->capa);
        }

        $p->delete();
        return response()->json(['success' => true]);
    }

    // PATCH /api/projetos/{id}/nome (rota legada)
    public function editarNome(Request $request, $id)
    {
        $request->validate(['nome' => 'required|string|max:255']);
        $p = Projeto::where('id', $id)->where('id_usuario', auth()->id())->firstOrFail();
        $p->nome = $request->nome; $p->save();
        return response()->json($p);
    }

    // POST /projetos/{projeto}/capa (upload/troca de capa)
    public function updateCapa(Request $request, Projeto $projeto)
    {
        abort_unless($projeto->id_usuario === auth()->id(), 403);

        $request->validate([
            'capa' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($projeto->capa) {
            Storage::disk('public')->delete($projeto->capa);
        }

        $path = $request->file('capa')->store('projetos/capas', 'public');
        $projeto->update(['capa' => $path]);

        return response()->json([
            'capa_url' => Storage::disk('public')->url($path),
        ]);
    }

    // Página Inertia do quadro
    public function pagina(Projeto $projeto)
    {
        // Fallback: se não houver listas (ex: projeto antigo), cria padrão
        if (!$projeto->listas()->exists()) {
            $defaults = ['A Fazer', 'Em Progresso', 'Concluído'];
            foreach ($defaults as $i => $nomeLista) {
                Lista::create([
                    'projeto_id' => $projeto->id,
                    'nome'       => $nomeLista,
                    'ordem'      => $i + 1,
                ]);
            }
        }

        $projeto->load([
            'listas' => fn ($q) => $q->orderBy('ordem'),
            'listas.cards' => fn ($q) => $q->orderBy('ordem'),
        ]);

        // 👇 sua página Vue está em resources/js/Pages/projetos/Quadro.vue
        return Inertia::render('projetos/Quadro', [
            'projeto' => $projeto,
        ]);
    }
}
