<template>
  <div class="min-h-screen bg-[var(--bg)] text-[var(--fg)] liquid-page transition-colors">
    <!-- Topbar -->
    <header class="sticky top-0 z-40 border-b border-[var(--border)]/80 bg-[var(--surface)]/70 backdrop-blur-xl">
      <div class="mx-auto max-w-7xl px-6 py-3 flex items-center justify-between gap-4">
        <!-- Brand + Busca -->
        <div class="flex items-center gap-3 min-w-0">
          <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#7C3AED] to-[#B12EFF] grid place-items-center shadow-sm">
            <span class="text-white text-sm font-bold">JML</span>
          </div>
          <h1 class="text-sm sm:text-base font-semibold tracking-tight shrink-0">KANBAN JML</h1>

          <div class="relative hidden sm:block ml-3">
            <input
              v-model="searchTerm"
              type="search"
              placeholder="      Pesquisar projetos… "
              class="input pl-9 w-[22rem]"
            />
            <svg class="abs-l icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-5.2-5.2m1.2-3a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <button
              v-if="searchTerm"
              class="abs-r text-[var(--muted)] hover:text-[var(--fg)]"
              @click="searchTerm = ''"
              aria-label="Limpar busca"
            >×</button>
          </div>
        </div>

        <!-- Ações principais -->
        <div class="flex items-center gap-2">
          <button class="btn-purple" @click="mostrarModal = true">+ Novo Projeto</button>

          <!-- Estado (Ativos/Arquivados) -->
          <div class="segmented hidden md:inline-flex">
            <button :class="segBtn(false)" @click="mostrarArquivados = false">Ativos</button>
            <button :class="segBtn(true)"  @click="mostrarArquivados = true">Arquivados</button>
          </div>

          <!-- Menu do usuário (apenas 1 avatar) -->
          <div class="relative">
            <button
              @click.stop="menuAberto = !menuAberto"
              class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-blue-400/40 hover:brightness-105 bg-blue-600 text-white font-semibold grid place-items-center"
              aria-label="Abrir menu do usuário"
            >
              <img v-if="avatarUrl" :src="avatarUrl" alt="avatar" class="w-full h-full object-cover"/>
              <span v-else>{{ iniciais }}</span>
            </button>

            <div
              v-if="menuAberto"
              class="menu-fly absolute right-0 mt-2 w-60 rounded-2xl bg-[var(--surface)] border border-[var(--border)] shadow-xl z-50"
              @click.stop
            >
              <div class="px-4 py-3 border-b border-[var(--border)] text-sm">
                <div class="font-medium truncate">{{ nomeUsuario }}</div>
                <div class="text-[var(--muted)] truncate">{{ avatarUrl ? 'Conta conectada' : 'Sem foto' }}</div>
              </div>
              <button class="menu-item" @click="abrirPalette">Comandos</button>
              <button class="menu-item" @click="abrirPreferencias = true">Preferências</button>
              <div class="px-3 py-2 flex items-center justify-between">
                <span class="text-sm">Tema</span>
                <button
                  class="h-9 px-3 rounded-xl border border-[var(--border)] hover:bg-[var(--hover)]"
                  @click="toggleTheme"
                >
                  {{ theme === 'dark' ? 'Claro' : 'Escuro' }}
                </button>
              </div>
              <a href="/profile" class="menu-item">Editar perfil</a>
              <button class="menu-item text-red-600 hover:bg-red-500/10" @click="logout">Sair</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Barra de controles (liquid glass) -->
      <div class="mx-auto max-w-7xl px-6 pb-4">
        <div class="glass controls-row">
          <div class="flex items-center gap-3 flex-wrap">
            <div class="sm:hidden grow">
              <input v-model="searchTerm" type="search" placeholder="Pesquisar projetos…" class="input w-full pl-3"/>
            </div>

            <select v-model="sortBy" class="select">
              <option value="favorite">Favoritos primeiro</option>
              <option value="recent">Mais recentes</option>
              <option value="alpha">A–Z</option>
            </select>

            <select v-model="viewMode" class="select">
              <option value="grid">Grade</option>
              <option value="list">Lista</option>
              <option value="compact">Compacto</option>
            </select>

            <select v-model="tagFilter" class="select">
              <option value="">Todas as tags</option>
              <option v-for="t in tagOptions" :key="t" :value="t">#{{ t }}</option>
            </select>

            <div class="segmented md:hidden ml-auto">
              <button :class="segBtn(false)" @click="mostrarArquivados = false">Ativos</button>
              <button :class="segBtn(true)"  @click="mostrarArquivados = true">Arquivados</button>
            </div>

            <button class="btn-ghost ml-auto" @click="toggleBulkMode">
              {{ bulkMode ? 'Concluir seleção' : 'Selecionar' }}
            </button>
          </div>

          <div class="stats">
            <span>Total: <strong>{{ projetosVisiveis.length }}</strong></span>
            <span>Favoritos: <strong>{{ projetosVisiveis.filter(p => p.favorito).length }}</strong></span>
            <span v-if="mostrarArquivados" class="pill amber">Exibindo Arquivados</span>
            <span v-else class="pill green">Exibindo Ativos</span>
          </div>
        </div>
      </div>
    </header>

    <!-- GRID ÚNICO -->
    <main class="mx-auto max-w-7xl px-6 py-8">
      <section :class="wrapClass">
        <article
          v-for="projeto in projetosFiltrados"
          :key="projeto.id"
          class="project-card group relative overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--surface)] shadow-sm"
          :class="cardLayoutClass"
          @mousemove="tilt($event)"
          @mouseleave="unTilt($event)"
        >
          <!-- bulk -->
          <label v-if="bulkMode" class="absolute left-3 top-3 z-20">
            <input
              type="checkbox"
              class="w-5 h-5"
              :checked="bulkSelected.has(projeto.id)"
              @change="onBulkToggle(projeto.id, $event.target.checked)"
            >
          </label>

          <!-- Menu -->
          <button @click.stop="abrirMenuProjeto(projeto.id)" class="abs-menu" aria-label="Abrir menu do projeto">⋮</button>

          <!-- Banner -->
          <div
            v-if="viewMode === 'grid'"
            class="h-28 relative cursor-pointer"
            :class="gradientClass(projeto)"
            @click="abrirProjeto(projeto.id)"
          >
            <div v-if="bgUrl(projeto)" class="absolute inset-0" :style="bgStyle(projeto)"></div>
            <div class="liquid-sheen"></div>
            <div class="abs-inicial">{{ primeiraLetra(projeto.nome) }}</div>
          </div>

          <!-- Conteúdo -->
          <div class="p-4" :class="contentWrapClass" @click.stop>
            <div v-if="viewMode !== 'grid'" class="avatar-grad">{{ primeiraLetra(projeto.nome) }}</div>

            <div class="min-w-0 flex-1">
              <div class="flex items-start gap-2 flex-wrap">
                <button class="title" :title="projeto.nome" @click="abrirModalEditarProjeto(projeto)">
                  {{ projeto.nome }}
                </button>

                <span class="chip" :class="projeto.arquivado ? 'chip-arch' : 'chip-act'">
                  {{ projeto.arquivado ? 'arquivado' : 'ativo' }}
                </span>

                <!-- chip favorito -->
                <button
                  v-if="projeto.favorito"
                  class="chip chip-fav"
                  title="Remover dos favoritos"
                  @click.stop="toggleFavorito(projeto)"
                >
                  <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.802 2.036a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.802-2.036a1 1 0 00-1.175 0l-2.802 2.036c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                  </svg>
                  favorito
                </button>
              </div>

              <p v-if="projeto.descricao" :class="['desc', descClampClass]">{{ projeto.descricao }}</p>

              <!-- TAGS -->
              <div class="mt-3 flex items-center gap-2 flex-wrap">
                <span
                  v-for="t in tagsByProjeto(projeto.id)"
                  :key="t.name"
                  class="tag-pill"
                  :style="tagPillStyle(t)"
                >#{{ t.name }}</span>
              </div>

              <!-- META -->
              <div class="meta">
                <span>Identificação: <strong>#{{ projeto.id }}</strong></span>
                <span v-if="createdAtLabel(projeto)">Criado em: <strong>{{ createdAtLabel(projeto) }}</strong></span>
              </div>

              <!-- PROGRESSO -->
              <div v-if="progressFor(projeto) !== null" class="progress-wrap">
                <div class="progress-track">
                  <div class="progress-bar" :style="{ width: progressFor(projeto) + '%' }"></div>
                </div>
                <span class="progress-label">{{ progressFor(projeto) }}%</span>
              </div>
            </div>
          </div>

          <!-- Dropdown -->
          <div v-if="menuProjetoAberto === projeto.id" class="dropdown" @click.stop>
            <button class="menu-item" @click="abrirModalEditarProjeto(projeto)">Editar projeto</button>
            <button class="menu-item" @click="abrirModalTags(projeto)">Gerenciar tags</button>
            <button class="menu-item" @click="toggleFavorito(projeto)">
              {{ projeto.favorito ? 'Remover dos favoritos' : 'Favoritar' }}
            </button>
            <button v-if="!projeto.arquivado" class="menu-item" @click="arquivarProjeto(projeto)">Arquivar</button>
            <button v-else class="menu-item" @click="desarquivarProjeto(projeto)">Desarquivar</button>
            <button class="menu-item danger" @click="pedirExclusaoProjeto(projeto)">Excluir</button>
          </div>
        </article>
      </section>
    </main>

    <!-- MODAIS (novo, editar, tags, confirmar) -->
    <div v-if="mostrarModal" class="modal" @click.self="mostrarModal = false">
      <div class="modal-card">
        <h3 class="modal-title">Novo Projeto</h3>
        <div class="space-y-3">
          <input v-model="novoProjeto.nome" class="input" placeholder="Nome"/>
          <textarea v-model="novoProjeto.descricao" class="input min-h-[96px]" placeholder="Descrição (opcional)"></textarea>
          <div>
            <label class="block text-sm mb-1">Capa (opcional)</label>
            <input
              type="file"
              accept="image/*"
              @change="onFileChange"
              class="w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-[#7C3AED] file:px-3 file:py-2 file:text-white hover:file:bg-[#6D28D9]"
            />
            <div v-if="capaPreview" class="mt-3">
              <img :src="capaPreview" class="max-h-40 rounded-lg border border-[var(--border)]" alt="preview"/>
            </div>
          </div>
        </div>
        <div class="mt-6 flex justify-end gap-2">
          <button class="btn-ghost" @click="mostrarModal = false">Cancelar</button>
          <button class="btn-purple disabled:opacity-60" :disabled="salvando" @click="criarProjeto">
            {{ salvando ? 'Salvando…' : 'Salvar' }}
          </button>
        </div>
      </div>
    </div>

    <div v-if="editProjetoModal.aberto" class="modal" @click.self="fecharModalEditarProjeto">
      <div class="modal-card">
        <h3 class="modal-title">Editar projeto</h3>
        <div class="space-y-3">
          <div>
            <label class="block text-sm mb-1">Nome</label>
            <input v-model="editProjetoModal.form.nome" class="input" maxlength="255" autofocus/>
          </div>
          <div>
            <label class="block text-sm mb-1">Descrição</label>
            <textarea v-model="editProjetoModal.form.descricao" class="input min-h-[120px]"></textarea>
          </div>
        </div>

        <!-- rodapé com excluir vermelho -->
        <div class="mt-6 flex items-center justify-between">
          <button
            class="btn-danger"
            @click="pedirExclusaoProjeto(editProjetoModal.projeto)"
            title="Excluir projeto"
          >
            Excluir projeto
          </button>

          <div class="flex gap-2">
            <button class="btn-ghost" @click="fecharModalEditarProjeto">Cancelar</button>
            <button
              class="btn-purple disabled:opacity-60"
              :disabled="salvando || !editProjetoModal.form.nome?.trim()"
              @click="salvarProjetoModal"
            >
              {{ salvando ? 'Salvando…' : 'Salvar' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-if="tagsModal.aberto" class="modal" @click.self="fecharModalTags">
      <div class="modal-card max-w-md">
        <h3 class="modal-title">Tags do Projeto</h3>
        <div class="min-h-[48px] p-3 rounded-xl border border-[var(--border)] bg-[var(--hover)] flex items-center gap-2 flex-wrap">
          <span
            v-for="t in tagsByProjeto(tagsModal.id)"
            :key="t.name"
            class="tag-pill"
            :style="tagPillStyle(t)"
          >
            #{{ t.name }}
            <button class="text-[var(--muted)] ml-1" @click="removerTag(t.name)">×</button>
          </span>
          <span v-if="!tagsByProjeto(tagsModal.id).length" class="text-xs text-[var(--muted)]">Sem tags…</span>
        </div>
        <div class="mt-3 flex items-center gap-2">
          <input v-model="novoTag.nome" class="input flex-1" placeholder="Nome da tag"/>
          <input v-model="novoTag.cor" type="color" class="h-10 w-12 rounded border border-[var(--border)]"/>
          <button class="btn-dark" @click="adicionarTag">Adicionar</button>
        </div>
        <div class="mt-4 text-right">
          <button class="btn-ghost" @click="fecharModalTags">Concluir</button>
        </div>
      </div>
    </div>

    <ConfirmModal
      v-if="modalExcluir.aberto"
      titulo="Excluir projeto"
      :texto="`Deseja realmente excluir o projeto '${modalExcluir.projeto?.nome || ''}'?`"
      @cancelar="modalExcluir.aberto = false"
      @confirmar="excluirProjetoDeVez"
    />

    <!-- Palette -->
    <div v-if="palette.aberto" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-start justify-center pt-24" @click.self="fecharPalette">
      <div class="bg-[var(--surface)] rounded-2xl shadow-2xl border border-[var(--border)] w-full max-w-2xl overflow-hidden">
        <input v-model="palette.q" placeholder="Buscar projeto ou comando…" class="w-full h-12 px-4 outline-none bg-transparent border-b border-[var(--border)]"/>
        <div class="max-h-80 overflow-auto divide-y divide-[var(--border)]">
          <div class="px-4 py-2 text-xs text-[var(--muted)]">Comandos</div>
          <button class="menu-item" @click="mostrarModal = true; fecharPalette()">Novo projeto</button>
          <button class="menu-item" @click="toggleBulkMode(); fecharPalette()">
            {{ bulkMode ? 'Concluir seleção' : 'Selecionar em massa' }}
          </button>
          <button class="menu-item" @click="toggleTheme(); fecharPalette()">Alternar tema</button>

          <div class="px-4 py-2 text-xs text-[var(--muted)]">Projetos</div>
          <button
            v-for="p in paletteProjetos"
            :key="p.id"
            class="menu-item flex items-center justify-between"
            @click="abrirProjeto(p.id); fecharPalette()"
          >
            <span class="truncate">{{ p.nome }}</span>
            <span class="text-xs text-[var(--muted)]">abrir</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Preferências -->
    <div v-if="abrirPreferencias" class="modal" @click.self="abrirPreferencias = false">
      <div class="modal-card max-w-md">
        <h3 class="modal-title">Preferências</h3>
        <div class="space-y-3 text-sm text-[var(--muted)]">
          <p>Exporte/importe as suas tags e preferências locais.</p>
          <div class="flex gap-2">
            <button class="btn-ghost" @click="exportMeta">Exportar</button>
            <label class="btn-ghost cursor-pointer">
              Importar<input type="file" accept="application/json" class="hidden" @change="importMeta">
            </label>
          </div>
        </div>
        <div class="mt-4 text-right">
          <button class="btn-purple" @click="abrirPreferencias = false">Fechar</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '../axios'
import ConfirmModal from '@/Components/ConfirmModal.vue'

const META_KEY = 'projMeta_v1'

export default {
  components: { ConfirmModal },

  data () {
    return {
      // sessão
      nomeUsuario: this.$page?.props?.auth?.user?.name || 'Usuário',
      menuAberto: false,
      abrirPreferencias: false,

      // filtros
      mostrarModal: false,
      mostrarArquivados: false,
      searchTerm: '',
      sortBy: 'favorite',
      viewMode: 'grid',
      tagFilter: '',

      // dados
      projetos: [],
      novoProjeto: { nome: '', descricao: '', capaFile: null },
      capaPreview: null,

      // menus
      menuProjetoAberto: null,

      // editar
      editProjetoModal: { aberto: false, projeto: null, form: { nome: '', descricao: '' } },

      // excluir
      modalExcluir: { aberto: false, projeto: null },
      salvando: false,

      // tags (localStorage)
      meta: { tags: {}, view: 'grid', sort: 'favorite' },
      tagsModal: { aberto: false, id: null },
      novoTag: { nome: '', cor: '#0891b2' },

      // bulk
      bulkMode: false,
      bulkSelected: new Set(),

      // palette
      palette: { aberto: false, q: '' },

      // tema
      theme: localStorage.getItem('themeMode') || 'light'
    }
  },

  computed: {
    avatarUrl () {
      const u = this.$page?.props?.auth?.user || {}
      return u.avatar_url || u.photo_url || ''
    },
    iniciais () {
      const n = (this.nomeUsuario || 'EU').trim().split(/\s+/).map(p => p[0] || '').join('').toUpperCase()
      return (n || 'EU').slice(0, 2)
    },
    tagOptions () {
      const set = new Set()
      Object.values(this.meta.tags || {}).forEach(arr => (arr || []).forEach(t => set.add(t.name)))
      return Array.from(set).sort()
    },
    wrapClass () {
      if (this.viewMode === 'grid') return 'grid gap-6 sm:grid-cols-2 lg:grid-cols-3'
      if (this.viewMode === 'list') return 'grid grid-cols-1 gap-4'
      return 'grid grid-cols-1 sm:grid-cols-2 gap-4'
    },
    cardLayoutClass () { return this.viewMode === 'grid' ? '' : 'p-2 flex items-center gap-3' },
    contentWrapClass () { return this.viewMode === 'grid' ? '' : 'flex items-center gap-3' },
    descClampClass () { return this.viewMode === 'grid' ? 'line-clamp-2' : 'line-clamp-1' },

    projetosVisiveis () {
      const q = (this.searchTerm || '').toLowerCase().trim()
      const tag = this.tagFilter
      return (this.projetos || []).filter(p =>
        (this.mostrarArquivados ? p.arquivado : !p.arquivado) &&
        (!q || ((p.nome || '') + ' ' + (p.descricao || '')).toLowerCase().includes(q)) &&
        (!tag || (this.meta.tags[p.id] || []).some(t => t.name === tag))
      )
    },
    projetosFiltrados () {
      const arr = [...this.projetosVisiveis]
      if (this.sortBy === 'alpha') arr.sort((a, b) => (a.nome || '').localeCompare(b.nome || '', 'pt', { sensitivity: 'base' }))
      else if (this.sortBy === 'favorite') arr.sort((a, b) => (b.favorito - a.favorito) || (b.id - a.id))
      else arr.sort((a, b) => (b.id - a.id))
      return arr
    },
    paletteProjetos () {
      const q = (this.palette.q || '').toLowerCase()
      return this.projetosFiltrados.filter(p => (p.nome || '').toLowerCase().includes(q)).slice(0, 30)
    }
  },

  watch: {
    async mostrarArquivados () { await this.buscarProjetos() },
    sortBy (v) { this.meta.sort = v; this.saveMeta() },
    viewMode (v) { this.meta.view = v; this.saveMeta() }
  },

  mounted () {
    // tema
    document.documentElement.classList.toggle('dark', this.theme === 'dark')
    this.installCSSVariables()

    // prefs
    this.loadMeta(); this.viewMode = this.meta.view || this.viewMode; this.sortBy = this.meta.sort || this.sortBy

    // dados
    this.buscarProjetos()

    // listeners
    document.addEventListener('click', this.fecharMenus)
    window.addEventListener('keydown', this.keyHandler)
  },

  beforeUnmount () {
    document.removeEventListener('click', this.fecharMenus)
    window.removeEventListener('keydown', this.keyHandler)
  },

  methods: {
    // ===== Tema (liquid global) =====
    toggleTheme () {
      this.theme = this.theme === 'dark' ? 'light' : 'dark'
      document.documentElement.classList.toggle('dark', this.theme === 'dark')
      localStorage.setItem('themeMode', this.theme)
      this.installCSSVariables()
    },
    installCSSVariables () {
      const r = document.documentElement.style
      const dark = this.theme === 'dark'
      r.setProperty('--bg', dark ? '#0b1220' : '#eef2f8')
      r.setProperty('--surface', dark ? '#0f172a' : '#ffffff')
      r.setProperty('--fg', dark ? '#e2e8f0' : '#0f172a')
      r.setProperty('--muted', dark ? '#94a3b8' : '#64748b')
      r.setProperty('--border', dark ? '#1f2a44' : '#e2e8f0')
      r.setProperty('--hover', dark ? 'rgba(255,255,255,.06)' : 'rgba(2,6,23,.04)')
    },

    // ===== Prefs local =====
    loadMeta () { try { this.meta = JSON.parse(localStorage.getItem(META_KEY)) || { tags: {}, view: 'grid', sort: 'favorite' } } catch { this.meta = { tags: {}, view: 'grid', sort: 'favorite' } } },
    saveMeta () { localStorage.setItem(META_KEY, JSON.stringify(this.meta)) },
    exportMeta () {
      const blob = new Blob([JSON.stringify(this.meta, null, 2)], { type: 'application/json' })
      const url = URL.createObjectURL(blob); const a = document.createElement('a'); a.href = url; a.download = 'preferencias-kanban.json'; a.click(); URL.revokeObjectURL(url)
    },
    importMeta (e) {
      const f = e.target.files?.[0]; if (!f) return
      const r = new FileReader(); r.onload = () => { try { this.meta = JSON.parse(r.result); this.saveMeta(); location.reload() } catch { alert('Arquivo inválido') } }; r.readAsText(f)
    },

    // ===== Helpers UI =====
    segBtn (a) { return this.mostrarArquivados === a ? 'seg-active' : '' },
    gradientClass (p) {
      const grads = ['grad-1', 'grad-2', 'grad-3', 'grad-4', 'grad-5', 'grad-6']; let h = 0; const s = (p?.nome || 'x')
      for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0
      return grads[h % grads.length]
    },
    bgUrl (p) { return p.capa_url || p.capa || '' },
    bgStyle (p) { return { backgroundImage: `url(${this.bgUrl(p)})`, backgroundSize: 'cover', backgroundPosition: 'center' } },
    createdAtLabel (p) {
      const raw = p.criado_em || p.created_at || null
      if (!raw) return ''
      const d = new Date(raw); if (Number.isNaN(+d)) return ''
      return d.toLocaleDateString('pt-BR')
    },

    // tilt + lift
    tilt (e) {
      const card = e.currentTarget
      const rect = card.getBoundingClientRect()
      const x = e.clientX - rect.left
      const y = e.clientY - rect.top
      const rx = ((y / rect.height) - 0.5) * -6
      const ry = ((x / rect.width) - 0.5) * 6
      card.style.transform = `translateY(-4px) rotateX(${rx}deg) rotateY(${ry}deg)`
    },
    unTilt (e) {
      const card = e.currentTarget
      card.style.transform = ''
    },

    fecharMenus () { this.menuProjetoAberto = null; this.menuAberto = false },
    abrirMenuProjeto (id) { this.menuProjetoAberto = this.menuProjetoAberto === id ? null : id },

    keyHandler (e) {
      const cmd = e.metaKey || e.ctrlKey
      if (e.key === '/' && !cmd) { e.preventDefault(); this.searchTerm = this.searchTerm; }
      if ((e.key === 'k' || e.key === 'K') && cmd) { e.preventDefault(); this.abrirPalette() }
      if (e.key === 'Escape') { this.fecharPalette(); this.menuAberto = false }
    },

    abrirPalette () { this.palette = { aberto: true, q: '' } },
    fecharPalette () { this.palette.aberto = false },

    // ===== API =====
    async buscarProjetos () {
      try {
        const { data } = await api.get('/projetos', { params: { arquivados: this.mostrarArquivados ? 1 : 0 } })
        this.projetos = Array.isArray(data) ? data : []
      } catch (e) { console.error(e?.response?.data || e); this.projetos = []; alert('Erro ao buscar projetos') }
    },

    // ===== CRUD =====
    async criarProjeto () {
      if (!this.novoProjeto.nome?.trim()) { alert('Dê um nome ao projeto.'); return }
      this.salvando = true
      try {
        const fd = new FormData()
        fd.append('nome', this.novoProjeto.nome)
        if (this.novoProjeto.descricao) fd.append('descricao', this.novoProjeto.descricao)
        if (this.novoProjeto.capaFile) fd.append('capa', this.novoProjeto.capaFile)
        const { data } = await api.post('/projetos', fd, { headers: { 'Content-Type': 'multipart/form-data' } })
        window.location.href = `/projetos/${data.id}`
      } catch (e) { console.error(e?.response?.data || e); alert('Erro ao criar projeto') } finally { this.salvando = false }
    },
    onFileChange (e) {
      const f = e.target.files?.[0]
      if (!f) { this.novoProjeto.capaFile = null; this.capaPreview = null; return }
      this.novoProjeto.capaFile = f; this.capaPreview = URL.createObjectURL(f)
    },
    abrirProjeto (id) { window.location.href = `/projetos/${id}` },
    primeiraLetra (nome) { return (nome || '?').trim().charAt(0).toUpperCase() || '?' },

    abrirModalEditarProjeto (p) {
      this.menuProjetoAberto = null
      this.editProjetoModal = { aberto: true, projeto: p, form: { nome: p.nome || '', descricao: p.descricao || '' } }
    },
    fecharModalEditarProjeto () { this.editProjetoModal = { aberto: false, projeto: null, form: { nome: '', descricao: '' } } },
    async salvarProjetoModal () {
      const p = this.editProjetoModal.projeto; if (!p) return
      const payload = { nome: (this.editProjetoModal.form.nome || '').trim(), descricao: (this.editProjetoModal.form.descricao || '').trim() || null }
      if (!payload.nome) return
      this.salvando = true
      try {
        await api.put(`/projetos/${p.id}`, payload)
        p.nome = payload.nome; p.descricao = payload.descricao; this.projetos = [...this.projetos]
        this.fecharModalEditarProjeto()
      } catch (e) { console.error(e); alert('Erro ao salvar projeto') } finally { this.salvando = false }
    },

    async toggleFavorito (projeto) {
      try { const { data } = await api.patch(`/projetos/${projeto.id}/favoritar`); projeto.favorito = data.favorito; this.projetos = [...this.projetos] }
      catch (e) { console.error(e); alert('Erro ao favoritar') }
    },
    async arquivarProjeto (projeto) { try { await api.patch(`/projetos/${projeto.id}/arquivar`); this.buscarProjetos() } catch { alert('Erro ao arquivar') } },
    async desarquivarProjeto (projeto) { try { await api.patch(`/projetos/${projeto.id}/desarquivar`); this.buscarProjetos() } catch { alert('Erro ao desarquivar') } },
    pedirExclusaoProjeto (projeto) { this.modalExcluir = { aberto: true, projeto } },
    async excluirProjetoDeVez () {
      try {
        await api.delete(`/projetos/${this.modalExcluir.projeto.id}`)
        this.modalExcluir.aberto = false
        this.buscarProjetos()
      } catch (e) { alert('Erro ao excluir') }
    },

    // ===== Tags =====
    tagsByProjeto (id) { return this.meta.tags[id] || [] },
    abrirModalTags (p) { this.menuProjetoAberto = null; this.tagsModal = { aberto: true, id: p.id }; this.novoTag = { nome: '', cor: '#0891b2' } },
    fecharModalTags () { this.tagsModal = { aberto: false, id: null } },
    tagPillStyle (t) {
      const hex = (t.color || '#0891b2').replace('#', '')
      const v = hex.length === 3 ? hex.replace(/(.)/g, '$1$1') : hex
      const n = parseInt(v, 16); const r = n >> 16 & 255; const g = n >> 8 & 255; const b = n & 255
      return { background: `rgba(${r},${g},${b},.12)`, color: `#${v}`, borderColor: `rgba(${r},${g},${b},.35)` }
    },
    adicionarTag () {
      const id = this.tagsModal.id; if (!id) return
      const nome = (this.novoTag.nome || '').trim(); if (!nome) return
      const cor = this.novoTag.cor || '#0891b2'
      this.meta.tags[id] = this.meta.tags[id] || []
      if (!this.meta.tags[id].some(t => t.name === nome)) this.meta.tags[id].push({ name: nome, color: cor })
      this.saveMeta(); this.novoTag.nome = ''
    },
    removerTag (nome) {
      const id = this.tagsModal.id
      this.meta.tags[id] = (this.meta.tags[id] || []).filter(t => t.name !== nome)
      if (!this.meta.tags[id].length) delete this.meta.tags[id]
      this.saveMeta()
    },

    // ===== Bulk =====
    toggleBulkMode () { this.bulkMode = !this.bulkMode; if (!this.bulkMode) { this.bulkSelected = new Set() } },
    onBulkToggle (id, checked) {
      const set = new Set(this.bulkSelected)
      if (checked) set.add(id); else set.delete(id)
      this.bulkSelected = set
    },

    // ===== Progresso =====
    progressFor (p) {
      if (typeof p.progresso === 'number' && p.progresso >= 0 && p.progresso <= 100) {
        return Math.round(p.progresso)
      }
      const concl = Number(p.cards_concluidos)
      const total = Number(p.total_cards)
      if (!Number.isNaN(concl) && !Number.isNaN(total) && total > 0) {
        return Math.round((concl / total) * 100)
      }
      return null
    },

    // sessão
    logout () {
      api.post('/logout').finally(() => {
        localStorage.removeItem('api_token')
        sessionStorage.removeItem('api_token')
        window.location.href = '/login'
      })
    }
  }
}
</script>

<style scoped>
/* ========= Liquid background ========= */
.liquid-page{
  background-image:
    radial-gradient(1200px 800px at 85% 85%, rgba(124,58,237,.25), transparent 60%),
    radial-gradient(900px 700px at 10% 10%, rgba(34,211,238,.18), transparent 60%),
    linear-gradient(180deg, var(--bg), var(--bg));
  background-attachment: fixed;
}

/* ========= Inputs / Selects ========= */
.input{
  height: 40px; padding: 0 .75rem; border-radius: 1.2rem;
  border: 1px solid var(--border); background: var(--surface); color: var(--fg);
  outline: none; transition: box-shadow .15s, border-color .15s, background .15s;
  font-size: 1rem; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
}
.input:focus{ box-shadow: 0 0 0 3px rgba(124,58,237,.2); border-color: #7C3AED66; }

/* Modal Input Improvements */
.modal-card .input {
  border-radius: 1rem;
  background: linear-gradient(135deg, var(--surface), rgba(255,255,255,0.03));
  transition: all 0.3s ease;
}
.modal-card .input:focus {
  transform: scale(1.01);
  box-shadow: 0 0 10px rgba(124,58,237,0.3);
}

/* Select Styling */
.select{
  appearance: none; height: 40px; padding: 0 2.5rem 0 1rem; border-radius: 1.2rem;
  border: 1px solid var(--border); background: var(--surface); color: var(--fg);
  position: relative; outline: none; font-size: 1rem;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2364748b' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'%3E%3C/path%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 1rem center;
}
.select:focus{ box-shadow: 0 0 0 3px rgba(124,58,237,.2); border-color: #7C3AED66; }
.abs-l{ position: absolute; left: .6rem; top: 50%; transform: translateY(-50%); }
.abs-r{ position: absolute; right: .6rem; top: 50%; transform: translateY(-50%); }
.icon{ width: 18px; height: 18px; color: var(--muted); }

/* ========= Buttons ========= */
.btn-purple{
  padding: .65rem 1.2rem; border-radius: 1.2rem;
  background: linear-gradient(135deg,#7C3AED,#B12EFF);
  color: #fff; font-weight: 700; box-shadow: 0 10px 26px rgba(121,40,239,.35);
  transition: transform 0.2s ease, filter 0.2s ease;
}
.btn-purple:hover{ filter: brightness(1.1); transform: translateY(-2px); }
.btn-dark{
  padding: .65rem 1rem; border-radius: 1.2rem; background: #0f172a; color: #fff; font-weight: 600;
  transition: background 0.2s ease;
}
.btn-dark:hover{ background: #1e293b; }
.btn-ghost{
  padding: .65rem 1rem; border-radius: 1.2rem; border: 1px solid var(--border);
  background: transparent; color: var(--fg); transition: background 0.2s ease;
}
.btn-ghost:hover{ background: var(--hover); }
.btn-danger{
  padding: .65rem 1rem; border-radius: 1.2rem;
  background: linear-gradient(135deg,#ef4444,#dc2626);
  color:#fff; font-weight:600; box-shadow: 0 8px 24px rgba(220,38,38,.25);
  transition: transform 0.2s ease, filter 0.2s ease;
}
.btn-danger:hover{ filter:brightness(1.1); transform: translateY(-2px); }
.btn-danger:active{ transform: translateY(1px); }

/* ========= Segmented ========= */
.segmented{ gap:.25rem; border-radius:1.2rem; padding:.25rem; background:var(--hover); border:1px solid var(--border); }
.segmented>button{ padding:.5rem 1rem; border-radius:1rem; transition: background 0.2s ease; }
.seg-active{ background:linear-gradient(135deg,#7C3AED,#B12EFF); color:#fff; }

/* ========= Glass controls row ========= */
.glass{
  background: linear-gradient(180deg, rgba(255,255,255,.12), rgba(0,0,0,.08));
  border: 1px solid var(--border); border-radius: 1.2rem; padding: 1rem;
  backdrop-filter: blur(12px) saturate(160%); box-shadow: inset 0 1px rgba(255,255,255,.06);
}
.controls-row{ display:flex; flex-direction:column; gap:1rem; }
.stats{ display:flex; gap:1.5rem; align-items:center; font-size:.9rem; color:var(--muted); }
.pill{ padding:.25rem .75rem; border-radius:9999px; border:1px solid var(--border); font-weight: 500; }
.pill.green{ color:#10b981; border-color:#10b98155; background:#10b98118; }
.pill.amber{ color:#eab308; border-color:#eab30855; background:#eab30818; }

/* ========= Card ========= */
.project-card{ transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease; }
.project-card:hover{ transform: translateY(-4px); box-shadow: 0 18px 40px rgba(0,0,0,.30); }
.abs-menu{
  position:absolute; right:.5rem; top:.5rem; z-index:20; width:34px; height:34px;
  display:grid; place-items:center; border-radius:9999px; background:rgba(0,0,0,.25); color:#fff;
  transition: filter 0.2s ease;
}
.abs-menu:hover{ filter:brightness(1.2); }
.abs-inicial{
  position:absolute; left:12px; top:8px; color:white; font-weight:700; font-size:22px; text-shadow:0 1px 2px rgba(0,0,0,.4);
}
.avatar-grad{
  flex-shrink:0; width:40px; height:40px; border-radius:12px; display:grid; place-items:center; color:white;
  background:linear-gradient(135deg,#60a5fa,#7c3aed); font-size: 1.2rem;
}
.title{
  text-align:left; font-weight:700; color:var(--fg); font-size:1.1rem; line-height:1.3;
  text-decoration:none; background:none; border:0; padding:0; cursor:pointer; transition: color 0.2s ease;
}
.title:hover{ text-decoration: underline; color: #7C3AED; }
.desc{ margin-top:.25rem; color:var(--muted); font-size:.95rem; }

/* gradients dos banners */
.grad-1{ background:linear-gradient(135deg,#3b82f6,#8b5cf6); }
.grad-2{ background:linear-gradient(135deg,#06b6d4,#7c3aed); }
.grad-3{ background:linear-gradient(135deg,#22c55e,#06b6d4); }
.grad-4{ background:linear-gradient(135deg,#f59e0b,#ef4444); }
.grad-5{ background:linear-gradient(135deg,#ec4899,#8b5cf6); }
.grad-6{ background:linear-gradient(135deg,#14b8a6,#60a5fa); }
.liquid-sheen{ position:absolute; inset:0; background:linear-gradient(120deg, rgba(255,255,255,.15), rgba(255,255,255,0) 30%); mix-blend-mode:overlay; }

#Chips
.chip{
  --bg: var(--hover); --fg: var(--fg);
  display:inline-flex; align-items:center; gap:.35rem;
  padding:.3rem .6rem; border-radius:9999px; border:1px solid var(--border);
  font-size: .75rem; font-weight:600; color:var(--fg); background:var(--bg);
  backdrop-filter: saturate(140%) blur(6px); transition: transform 0.2s ease;
}
.chip-act{ color:#10b981; border-color:#10b98133; background:#10b98114; }
.chip-act:hover{ transform: scale(1.05); }
.chip-arch{ color:#eab308; border-color:#eab30833; background:#eab30814; }
.chip-arch:hover{ transform: scale(1.05); }
.chip-fav{
  color:#fff; border:0; background:linear-gradient(135deg,#7C3AED 0%,#B12EFF 45%,#8B5CF6 100%);
  box-shadow: 0 6px 18px rgba(177,46,255,.25); transition: transform 0.2s ease;
}
.chip-fav:hover{ filter:brightness(1.1); transform: scale(1.05); }

/* Tag pill (liquid glass) */
.tag-pill{
  font-size:.75rem; font-weight:600; padding:.25rem .5rem; border-radius:9999px;
  border:1px solid transparent; backdrop-filter: blur(6px) saturate(140%); transition: transform 0.2s ease;
}
.tag-pill:hover{ transform: scale(1.05); }

/* Meta */
.meta{ display:flex; gap:1rem; flex-wrap:wrap; margin-top:.5rem; font-size:.85rem; color:var(--muted); }

/* Progresso */
.progress-wrap{ display:flex; align-items:center; gap:.5rem; margin-top:.6rem; }
.progress-track{
  position:relative; flex:1; height:8px; border-radius:9999px;
  background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(0,0,0,.08));
  border:1px solid var(--border); overflow:hidden;
}
.progress-bar{
  position:absolute; inset:0 auto 0 0; width:0%; border-radius:9999px;
  background: linear-gradient(90deg,#10b981,#22d3ee,#7c3aed);
  box-shadow: 0 8px 20px rgba(124,58,237,.35) inset; transition: width .35s cubic-bezier(.22,.8,.22,1);
}
.progress-label{ font-size:.75rem; color:var(--muted); }

/* Dropdown */
.dropdown{
  position:absolute; right:.5rem; top:2.4rem; z-index:30; width: 14rem;
  background: var(--surface); border:1px solid var(--border); border-radius:1.2rem; overflow:hidden;
  box-shadow: 0 18px 46px rgba(0,0,0,.35); animation: slideIn 0.2s ease-out;
}
@keyframes slideIn {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}
.menu-item{
  width:100%; text-align:left; padding:.6rem 1rem; font-size:.95rem; transition: background 0.2s ease;
}
.menu-item:hover{ background: var(--hover); }
.dropdown .menu-item.danger{ color:#ef4444; }
.dropdown .menu-item.danger:hover{ background:#ef444422; }

/* Modal */
.modal{
  position:fixed; inset:0; z-index:50; background:rgba(0,0,0,.5);
  display:flex; align-items:center; justify-content:center; padding:1rem;
  backdrop-filter: blur(5px); animation: fadeIn 0.3s ease-out;
}
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}
.modal-card{
  width:100%; max-width: 480px; background: var(--surface); color: var(--fg);
  border:1px solid var(--border); border-radius:1.5rem; padding:1.5rem;
  box-shadow: 0 30px 70px rgba(0,0,0,.45); transform: scale(0.95);
  animation: modalPop 0.3s ease-out forwards;
}
@keyframes modalPop {
  from { transform: scale(0.95); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}
.modal-title{ font-weight:700; margin-bottom:1rem; font-size: 1.2rem; color: #7C3AED; }

/* Menu flyout do usuário */
.menu-fly .menu-item{ display:block; }

#Utilitários
.line-clamp-1{
  display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:1; overflow:hidden;
}
.line-clamp-2{
  display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:2; overflow:hidden;
}
</style>
