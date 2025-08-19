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
              placeholder="Pesquisar projetos… ( / )"
              class="input pl-9 w-[22rem]"
            />
            <svg class="abs-l icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-5.2-5.2m1.2-3a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <button v-if="searchTerm" class="abs-r text-[var(--muted)] hover:text-[var(--fg)]" @click="searchTerm=''">×</button>
          </div>
        </div>

        <!-- Ações principais -->
        <div class="flex items-center gap-2">
          <button class="btn-purple" @click="mostrarModal=true">+ Novo Projeto</button>

          <!-- Estado (Ativos/Arquivados) -->
          <div class="segmented hidden md:inline-flex">
            <button :class="segBtn(false)" @click="mostrarArquivados=false">Ativos</button>
            <button :class="segBtn(true)"  @click="mostrarArquivados=true">Arquivados</button>
          </div>

          <!-- Menu do usuário (UMA vez, sem duplicar avatar) -->
          <div class="relative">
            <button
              @click.stop="menuAberto = !menuAberto"
              class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-blue-400/40 hover:brightness-105 bg-blue-600 text-white font-semibold grid place-items-center"
              :title="nomeUsuario"
            >
              <img v-if="avatarUrl" :src="avatarUrl" alt="avatar" class="w-full h-full object-cover"/>
              <span v-else>{{ iniciais }}</span>
            </button>

            <div v-if="menuAberto"
                 class="menu-fly absolute right-0 mt-2 w-60 rounded-2xl bg-[var(--surface)] border border-[var(--border)] shadow-xl z-50"
                 @click.stop>
              <div class="px-4 py-3 border-b border-[var(--border)] text-sm">
                <div class="font-medium truncate">{{ nomeUsuario }}</div>
                <div class="text-[var(--muted)] truncate">{{ avatarUrl ? 'Conta conectada' : 'Sem foto' }}</div>
              </div>
              <button class="menu-item" @click="abrirPalette">⌘K Comandos</button>
              <button class="menu-item" @click="abrirPreferencias = true">Preferências</button>
              <div class="px-3 py-2 flex items-center justify-between">
                <span class="text-sm">Tema</span>
                <button
                  class="h-9 px-3 rounded-xl border border-[var(--border)] hover:bg-[var(--hover)]"
                  @click="toggleTheme"
                >{{ theme==='dark' ? '☀️ Claro' : '🌙 Escuro' }}</button>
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
              <input v-model="searchTerm" type="search" placeholder="Pesquisar projetos…"
                     class="input w-full pl-3"/>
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
              <button :class="segBtn(false)" @click="mostrarArquivados=false">Ativos</button>
              <button :class="segBtn(true)"  @click="mostrarArquivados=true">Arquivados</button>
            </div>

            <button class="btn-ghost ml-auto" @click="toggleBulkMode">
              {{ bulkMode ? 'Concluir seleção' : 'Selecionar' }}
            </button>
          </div>

          <div class="stats">
            <span>Total: <strong>{{ projetosVisiveis.length }}</strong></span>
            <span>Favoritos: <strong>{{ projetosVisiveis.filter(p=>p.favorito).length }}</strong></span>
            <span v-if="mostrarArquivados" class="pill amber">Exibindo Arquivados</span>
            <span v-else class="pill green">Exibindo Ativos</span>
          </div>
        </div>
      </div>
    </header>

    <!-- LISTA (Favoritos primeiro em seção própria) -->
    <main class="mx-auto max-w-7xl px-6 py-8">
      <!-- Seção FAVORITOS -->
      <section v-if="projetosFavoritos.length" class="mb-8">
        <div class="section-head">
          <div class="flex items-center gap-2">
            <span class="fav-badge">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 17.27l6.18 3.73-1.64-7.03L21 9.24l-7.19-.62L12 2 10.19 8.62 3 9.24l4.46 4.73L5.82 21z"/>
              </svg>
            </span>
            <h2 class="section-title">Favoritos <span class="count">{{ projetosFavoritos.length }}</span></h2>
          </div>
          <button class="chip-ghost" @click="scrollToOutros" v-if="projetosOutros.length">ver demais</button>
        </div>

      <section :class="wrapClass">
        <article v-for="projeto in projetosFavoritos"
                 :key="projeto.id"
                 class="project-card group relative overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--surface)] shadow-sm"
                 :class="cardLayoutClass"
                 @mousemove="tilt($event)"
                 @mouseleave="unTilt($event)"
                 :style="tiltStyle"
        >
          <!-- Bulk -->
          <label v-if="bulkMode" class="absolute left-3 top-3 z-20">
            <input type="checkbox" class="w-5 h-5"
                   :checked="bulkSelected.has(projeto.id)"
                   @change="onBulkToggle(projeto.id, $event.target.checked)">
          </label>

          <!-- Favorite + ribbon glow -->
          <button
            @click.stop="toggleFavorito(projeto)"
            class="abs-fav fav-on"
            :class="projeto.favorito ? 'text-yellow-400' : 'text-[var(--muted)] hover:text-[var(--fg)]'"
            title="Favorito"
          >★</button>
          <div class="fav-ribbon" aria-hidden="true" />

          <!-- Menu -->
          <button @click.stop="abrirMenuProjeto(projeto.id)" class="abs-menu" title="Opções">⋮</button>

          <!-- Banner (imagem ou gradiente) -->
          <div v-if="viewMode==='grid'" class="h-28 relative cursor-pointer" :class="gradientClass(projeto)" @click="abrirProjeto(projeto.id)">
            <div v-if="bgUrl(projeto)" class="absolute inset-0" :style="bgStyle(projeto)"></div>
            <div class="liquid-sheen"></div>
            <div class="abs-inicial">{{ primeiraLetra(projeto.nome) }}</div>
          </div>

          <!-- Conteúdo -->
          <div class="p-4" :class="contentWrapClass" @click.stop>
            <div v-if="viewMode!=='grid'" class="avatar-grad">{{ primeiraLetra(projeto.nome) }}</div>

            <div class="min-w-0 flex-1">
              <div class="flex items-start gap-2">
                <button class="title" :title="projeto.nome" @click="abrirModalEditarProjeto(projeto)">
                  {{ projeto.nome }}
                </button>
                <span class="status is-fav">favorito</span>
                <span class="status" :class="projeto.arquivado ? 'is-arch' : 'is-act'">
                  {{ projeto.arquivado ? 'arquivado' : 'ativo' }}
                </span>
              </div>

              <p v-if="projeto.descricao" :class="['desc', descClampClass]">{{ projeto.descricao }}</p>

              <!-- Progresso (se existir em projeto) -->
              <div v-if="hasProgress(projeto)" class="prog-wrap mt-3">
                <div class="prog-head">
                  <span class="prog-label">Progresso</span>
                  <span class="prog-val">{{ progressOf(projeto) }}%</span>
                </div>
                <div class="prog-bar">
                  <div class="prog-fill" :style="{width: progressOf(projeto)+'%'}"></div>
                </div>
              </div>

              <!-- TAGS (local) -->
              <div class="mt-3 flex items-center gap-2 flex-wrap">
                <span v-for="t in tagsByProjeto(projeto.id)" :key="t.name"
                      class="tag" :style="tagPillStyle(t)">#{{ t.name }}</span>
              </div>

              <div class="meta">
                <span>Identificação: <strong>#{{ projeto.id }}</strong></span>
                <span v-if="createdAtLabel(projeto)">Criado em: <strong>{{ createdAtLabel(projeto) }}</strong></span>
              </div>
            </div>
          </div>

          <!-- Dropdown -->
          <div v-if="menuProjetoAberto === projeto.id" class="dropdown" @click.stop>
            <button class="menu-item" @click="abrirModalEditarProjeto(projeto)">Editar projeto</button>
            <button class="menu-item" @click="abrirModalTags(projeto)">Gerenciar tags</button>
            <button class="menu-item" @click="toggleFavorito(projeto)">{{ projeto.favorito ? 'Remover dos favoritos' : 'Favoritar' }}</button>
            <button v-if="!projeto.arquivado" class="menu-item" @click="arquivarProjeto(projeto)">Arquivar</button>
            <button v-else class="menu-item" @click="desarquivarProjeto(projeto)">Desarquivar</button>
            <button class="menu-item text-red-600 hover:bg-red-500/10" @click="pedirExclusaoProjeto(projeto)">Excluir</button>
          </div>
        </article>
      </section>
      </section>

      <!-- Seção OUTROS -->
      <section v-if="projetosOutros.length">
        <div id="outros-head" class="section-head">
          <h2 class="section-title">Projetos <span class="count">{{ projetosOutros.length }}</span></h2>
        </div>

        <section :class="wrapClass">
          <article v-for="projeto in projetosOutros"
                   :key="projeto.id"
                   class="project-card group relative overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--surface)] shadow-sm"
                   :class="cardLayoutClass"
                   @mousemove="tilt($event)"
                   @mouseleave="unTilt($event)"
                   :style="tiltStyle"
          >
            <!-- Bulk -->
            <label v-if="bulkMode" class="absolute left-3 top-3 z-20">
              <input type="checkbox" class="w-5 h-5"
                     :checked="bulkSelected.has(projeto.id)"
                     @change="onBulkToggle(projeto.id, $event.target.checked)">
            </label>

            <!-- Favorite -->
            <button
              @click.stop="toggleFavorito(projeto)"
              class="abs-fav"
              :class="projeto.favorito ? 'text-yellow-400' : 'text-[var(--muted)] hover:text-[var(--fg)]'"
              title="Favorito"
            >★</button>

            <!-- Menu -->
            <button @click.stop="abrirMenuProjeto(projeto.id)" class="abs-menu" title="Opções">⋮</button>

            <!-- Banner (imagem ou gradiente) -->
            <div v-if="viewMode==='grid'" class="h-28 relative cursor-pointer" :class="gradientClass(projeto)" @click="abrirProjeto(projeto.id)">
              <div v-if="bgUrl(projeto)" class="absolute inset-0" :style="bgStyle(projeto)"></div>
              <div class="liquid-sheen"></div>
              <div class="abs-inicial">{{ primeiraLetra(projeto.nome) }}</div>
            </div>

            <!-- Conteúdo -->
            <div class="p-4" :class="contentWrapClass" @click.stop>
              <div v-if="viewMode!=='grid'" class="avatar-grad">{{ primeiraLetra(projeto.nome) }}</div>

              <div class="min-w-0 flex-1">
                <div class="flex items-start gap-2">
                  <button class="title" :title="projeto.nome" @click="abrirModalEditarProjeto(projeto)">
                    {{ projeto.nome }}
                  </button>
                  <span class="status" :class="projeto.arquivado ? 'is-arch' : 'is-act'">
                    {{ projeto.arquivado ? 'arquivado' : 'ativo' }}
                  </span>
                </div>

                <p v-if="projeto.descricao" :class="['desc', descClampClass]">{{ projeto.descricao }}</p>

                <!-- Progresso (se existir) -->
                <div v-if="hasProgress(projeto)" class="prog-wrap mt-3">
                  <div class="prog-head">
                    <span class="prog-label">Progresso</span>
                    <span class="prog-val">{{ progressOf(projeto) }}%</span>
                  </div>
                  <div class="prog-bar">
                    <div class="prog-fill" :style="{width: progressOf(projeto)+'%'}"></div>
                  </div>
                </div>

                <!-- TAGS (local) -->
                <div class="mt-3 flex items-center gap-2 flex-wrap">
                  <span v-for="t in tagsByProjeto(projeto.id)" :key="t.name"
                        class="tag" :style="tagPillStyle(t)">#{{ t.name }}</span>
                </div>

                <div class="meta">
                  <span>Identificação: <strong>#{{ projeto.id }}</strong></span>
                  <span v-if="createdAtLabel(projeto)">Criado em: <strong>{{ createdAtLabel(projeto) }}</strong></span>
                  <span v-if="projeto.favorito" class="ml-1 text-[var(--muted)]">• favorito</span>
                </div>
              </div>
            </div>

            <!-- Dropdown -->
            <div v-if="menuProjetoAberto === projeto.id" class="dropdown" @click.stop>
              <button class="menu-item" @click="abrirModalEditarProjeto(projeto)">Editar projeto</button>
              <button class="menu-item" @click="abrirModalTags(projeto)">Gerenciar tags</button>
              <button class="menu-item" @click="toggleFavorito(projeto)">{{ projeto.favorito ? 'Remover dos favoritos' : 'Favoritar' }}</button>
              <button v-if="!projeto.arquivado" class="menu-item" @click="arquivarProjeto(projeto)">Arquivar</button>
              <button v-else class="menu-item" @click="desarquivarProjeto(projeto)">Desarquivar</button>
              <button class="menu-item text-red-600 hover:bg-red-500/10" @click="pedirExclusaoProjeto(projeto)">Excluir</button>
            </div>

            <!-- Barra flutuante para ações em massa -->
<div v-if="bulkMode" class="bulkbar">
  <div class="bulkbar__left">
    <strong>{{ bulkSelected.size }}</strong> selecionado(s)
  </div>
  <div class="bulkbar__actions">
    <button class="bb-btn" @click="bulkFavoritar" title="Favoritar selecionados">★ Favoritar</button>
    <button class="bb-btn" @click="bulkDesfavoritar" title="Remover dos favoritos">☆ Desfavoritar</button>
    <span class="bb-sep"></span>
    <button class="bb-btn" @click="bulkArquivar" title="Arquivar">Arquivar</button>
    <button class="bb-btn" @click="bulkDesarquivar" title="Desarquivar">Desarquivar</button>
    <span class="bb-sep"></span>
    <button class="bb-btn danger" @click="bulkExcluir" title="Excluir">Excluir</button>
  </div>
  <button class="bb-close" @click="toggleBulkMode">Concluir seleção</button>
</div>

          </article>
        </section>
      </section>
    </main>

    <!-- MODAIS (novo, editar, tags, confirmar) -->
    <div v-if="mostrarModal" class="modal" @click.self="mostrarModal=false">
      <div class="modal-card">
        <h3 class="modal-title">Novo Projeto</h3>
        <div class="space-y-3">
          <input v-model="novoProjeto.nome" class="input" placeholder="Nome"/>
          <textarea v-model="novoProjeto.descricao" class="input min-h-[96px]" placeholder="Descrição (opcional)"></textarea>
          <div>
            <label class="block text-sm mb-1">Capa (opcional)</label>
            <input type="file" accept="image/*" @change="onFileChange"
                   class="w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-[#7C3AED] file:px-3 file:py-2 file:text-white hover:file:bg-[#6D28D9]"/>
            <div v-if="capaPreview" class="mt-3">
              <img :src="capaPreview" class="max-h-40 rounded-lg border border-[var(--border)]" alt="preview"/>
            </div>
          </div>
        </div>
        <div class="mt-6 flex justify-end gap-2">
          <button class="btn-ghost" @click="mostrarModal=false">Cancelar</button>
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
        <div class="mt-6 flex justify-end gap-2">
          <button class="btn-ghost" @click="fecharModalEditarProjeto">Cancelar</button>
          <button class="btn-purple disabled:opacity-60"
                  :disabled="salvando || !editProjetoModal.form.nome?.trim()"
                  @click="salvarProjetoModal">{{ salvando ? 'Salvando…' : 'Salvar' }}</button>
        </div>
      </div>
    </div>

    <div v-if="tagsModal.aberto" class="modal" @click.self="fecharModalTags">
      <div class="modal-card max-w-md">
        <h3 class="modal-title">Tags do Projeto</h3>
        <div class="min-h-[48px] p-3 rounded-xl border border-[var(--border)] bg-[var(--hover)] flex items-center gap-2 flex-wrap">
          <span v-for="t in tagsByProjeto(tagsModal.id)" :key="t.name" class="tag" :style="tagPillStyle(t)">
            #{{ t.name }} <button class="text-[var(--muted)] ml-1" @click="removerTag(t.name)">×</button>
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
      :open="modalExcluir.aberto"
      title="Excluir projeto"
      :message="`Deseja realmente excluir o projeto “${modalExcluir.projeto?.nome || ''}”?`"
      @close="modalExcluir.aberto = false"
      @confirm="excluirProjetoDeVez" />

    <!-- Palette minimal -->
    <div v-if="palette.aberto" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-start justify-center pt-24" @click.self="fecharPalette">
      <div class="bg-[var(--surface)] rounded-2xl shadow-2xl border border-[var(--border)] w-full max-w-2xl overflow-hidden">
        <input v-model="palette.q" placeholder="Buscar projeto ou comando…" class="w-full h-12 px-4 outline-none bg-transparent border-b border-[var(--border)]"/>
        <div class="max-h-80 overflow-auto divide-y divide-[var(--border)]">
          <div class="px-4 py-2 text-xs text-[var(--muted)]">Comandos</div>
          <button class="menu-item" @click="mostrarModal=true; fecharPalette()">Novo projeto</button>
          <button class="menu-item" @click="toggleBulkMode(); fecharPalette()">{{ bulkMode? 'Concluir seleção' : 'Selecionar em massa' }}</button>
          <button class="menu-item" @click="toggleTheme(); fecharPalette()">Alternar tema</button>

          <div class="px-4 py-2 text-xs text-[var(--muted)]">Projetos</div>
          <button v-for="p in paletteProjetos" :key="p.id" class="menu-item flex items-center justify-between" @click="abrirProjeto(p.id); fecharPalette()">
            <span class="truncate">{{ p.nome }}</span>
            <span class="text-xs text-[var(--muted)]">abrir</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Preferências -->
    <div v-if="abrirPreferencias" class="modal" @click.self="abrirPreferencias=false">
      <div class="modal-card max-w-md">
        <h3 class="modal-title">Preferências</h3>
        <div class="space-y-3 text-sm text-[var(--muted)]">
          <p>Você pode exportar/importar suas tags e preferências locais.</p>
          <div class="flex gap-2">
            <button class="btn-ghost" @click="exportMeta">Exportar</button>
            <label class="btn-ghost cursor-pointer">
              Importar<input type="file" accept="application/json" class="hidden" @change="importMeta">
            </label>
          </div>
        </div>
        <div class="mt-4 text-right">
          <button class="btn-purple" @click="abrirPreferencias=false">Fechar</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'
import ConfirmModal from '@/Components/ConfirmModal.vue'

const META_KEY = 'projMeta_v1'

export default {
  components: { ConfirmModal },
  data(){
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
      novoProjeto: { nome:'', descricao:'', capaFile:null },
      capaPreview: null,

      // menus
      menuProjetoAberto: null,

      // editar
      editProjetoModal: { aberto:false, projeto:null, form:{ nome:'', descricao:'' } },

      // excluir
      modalExcluir: { aberto:false, projeto:null },
      salvando: false,

      // tags (localStorage)
      meta: { tags:{}, view:'grid', sort:'favorite' },
      tagsModal: { aberto:false, id:null },
      novoTag: { nome:'', cor:'#0891b2' },

      // bulk
      bulkMode: false,
      bulkSelected: new Set(),

      // palette
      palette: { aberto:false, q:'' },

      // tema
      theme: localStorage.getItem('themeMode') || 'dark',

      // tilt (3D + lift)
      tiltStyle: {'--rx':'0deg','--ry':'0deg','--tz':'0px'}
    }
  },
  computed:{
    avatarUrl(){
      const u = this.$page?.props?.auth?.user || {}
      return u.avatar_url || u.photo_url || ''
    },
    iniciais(){
      const n = (this.nomeUsuario || 'EU').trim().split(/\s+/).map(p => p[0] || '').join('').toUpperCase()
      return (n || 'EU').slice(0,2)
    },
    tagOptions(){
      const set = new Set()
      Object.values(this.meta.tags || {}).forEach(arr => (arr || []).forEach(t => set.add(t.name)))
      return Array.from(set).sort()
    },
    wrapClass(){
      if (this.viewMode === 'grid')  return 'grid gap-6 sm:grid-cols-2 lg:grid-cols-3'
      if (this.viewMode === 'list')  return 'grid grid-cols-1 gap-4'
      return 'grid grid-cols-1 sm:grid-cols-2 gap-4'
    },
    cardLayoutClass(){ return this.viewMode==='grid' ? 'will-change-transform lift-card' : 'p-2 flex items-center gap-3 will-change-transform lift-card' },
    contentWrapClass(){ return this.viewMode==='grid' ? '' : 'flex items-center gap-3' },
    descClampClass(){ return this.viewMode==='grid' ? 'line-clamp-2' : 'line-clamp-1' },

    projetosVisiveis(){
      const q = (this.searchTerm || '').toLowerCase().trim()
      const tag = this.tagFilter
      return (this.projetos || []).filter(p =>
        (this.mostrarArquivados ? p.arquivado : !p.arquivado) &&
        (!q || ((p.nome||'') + ' ' + (p.descricao||'')).toLowerCase().includes(q)) &&
        (!tag || (this.meta.tags[p.id]||[]).some(t => t.name === tag))
      )
    },
    projetosFiltrados(){
      const arr = [...this.projetosVisiveis]
      if (this.sortBy==='alpha') arr.sort((a,b)=> (a.nome||'').localeCompare(b.nome||'', 'pt', {sensitivity:'base'}))
      else if (this.sortBy==='favorite') arr.sort((a,b)=> (b.favorito - a.favorito) || (b.id - a.id))
      else arr.sort((a,b)=> (b.id - a.id))
      return arr
    },
    // grupos
    projetosFavoritos(){ return this.projetosFiltrados.filter(p => !!p.favorito) },
    projetosOutros(){ return this.projetosFiltrados.filter(p => !p.favorito) },

    paletteProjetos(){
      const q=(this.palette.q||'').toLowerCase()
      return this.projetosFiltrados.filter(p => (p.nome||'').toLowerCase().includes(q)).slice(0,30)
    }
  },
  watch:{
    async mostrarArquivados(){ await this.buscarProjetos() },
    sortBy(v){ this.meta.sort=v; this.saveMeta() },
    viewMode(v){ this.meta.view=v; this.saveMeta() },
  },
  mounted(){
    // tema
    document.documentElement.classList.toggle('dark', this.theme==='dark')
    this.installCSSVariables()

    // prefs
    this.loadMeta(); this.viewMode=this.meta.view||this.viewMode; this.sortBy=this.meta.sort||this.sortBy

    // dados
    this.buscarProjetos()

    // listeners
    document.addEventListener('click', this.fecharMenus)
    window.addEventListener('keydown', this.keyHandler)
  },
  beforeUnmount(){
    document.removeEventListener('click', this.fecharMenus)
    window.removeEventListener('keydown', this.keyHandler)
  },
  methods:{
    // ===== Tema (liquid global) =====
    toggleTheme(){
      this.theme = this.theme==='dark' ? 'light' : 'dark'
      document.documentElement.classList.toggle('dark', this.theme==='dark')
      localStorage.setItem('themeMode', this.theme)
      this.installCSSVariables()
    },
    installCSSVariables(){
      const r = document.documentElement.style
      const dark = this.theme==='dark'
      r.setProperty('--bg',      dark ? '#0b1220' : '#eef2f8')
      r.setProperty('--surface', dark ? '#0f172a' : '#ffffff')
      r.setProperty('--fg',      dark ? '#e2e8f0' : '#0f172a')
      r.setProperty('--muted',   dark ? '#94a3b8' : '#64748b')
      r.setProperty('--border',  dark ? '#1f2a44' : '#e2e8f0')
      r.setProperty('--hover',   dark ? 'rgba(255,255,255,.06)' : 'rgba(2,6,23,.04)')
    },

    // ===== Prefs local =====
    loadMeta(){ try{ this.meta = JSON.parse(localStorage.getItem(META_KEY)) || {tags:{},view:'grid',sort:'favorite'} }catch{ this.meta={tags:{},view:'grid',sort:'favorite'} } },
    saveMeta(){ localStorage.setItem(META_KEY, JSON.stringify(this.meta)) },
    exportMeta(){
      const blob=new Blob([JSON.stringify(this.meta,null,2)],{type:'application/json'})
      const url=URL.createObjectURL(blob); const a=document.createElement('a'); a.href=url; a.download='preferencias-kanban.json'; a.click(); URL.revokeObjectURL(url)
    },
    importMeta(e){
      const f=e.target.files?.[0]; if(!f) return
      const r=new FileReader(); r.onload=()=>{ try{ this.meta=JSON.parse(r.result); this.saveMeta(); location.reload() }catch{ alert('Arquivo inválido') } }; r.readAsText(f)
    },

    // ===== Helpers UI =====
    segBtn(a){ return this.mostrarArquivados===a ? 'seg-active' : '' },
    gradientClass(p){
      // Gradiente consistente por nome (usa 6 opções com nosso roxo/azul/teal)
      const grads=['grad-1','grad-2','grad-3','grad-4','grad-5','grad-6']; let h=0,s=(p?.nome||'x'); for(let i=0;i<s.length;i++) h=(h*31+s.charCodeAt(i))>>>0
      return grads[h % grads.length]
    },
    bgUrl(p){ return p.capa_url || p.capa || '' },
    bgStyle(p){ return { backgroundImage:`url(${this.bgUrl(p)})`, backgroundSize:'cover', backgroundPosition:'center' } },
    createdAtLabel(p){
      const raw = p.criado_em || p.created_at || null
      if (!raw) return ''
      const d = new Date(raw); if (Number.isNaN(+d)) return ''
      return d.toLocaleDateString('pt-BR')
    },
    // progresso (opcional, não inventa valor)
    hasProgress(p){
      const v = this.progressOf(p)
      return typeof v === 'number' && v >= 0 && v <= 100
    },
    progressOf(p){
      const cands = [p.progresso, p.progress, p.percent, p.progresso_percent]
      const v = cands.find(v => typeof v === 'number')
      if (typeof v !== 'number') return null
      return Math.max(0, Math.min(100, Math.round(v)))
    },

    // ===== Tilt + Lift =====
    tilt(e){
      const card = e.currentTarget
      const r = card.getBoundingClientRect()
      const px = (e.clientX - r.left) / r.width
      const py = (e.clientY - r.top) / r.height
      const ry = (px - .5) * 8    // rotateY
      const rx = (py - .5) * -6   // rotateX
      card.style.setProperty('--ry', `${ry}deg`)
      card.style.setProperty('--rx', `${rx}deg`)
      card.style.setProperty('--tz', `8px`)
    },
    unTilt(e){
      const card = e.currentTarget
      card.style.setProperty('--ry', `0deg`)
      card.style.setProperty('--rx', `0deg`)
      card.style.setProperty('--tz', `0px`)
    },

    scrollToOutros(){
      document.getElementById('outros-head')?.scrollIntoView({behavior:'smooth', block:'start'})
    },

    // ===== Menus =====
    fecharMenus(){ this.menuProjetoAberto=null; this.menuAberto=false },
    abrirMenuProjeto(id){ this.menuProjetoAberto = this.menuProjetoAberto===id ? null : id },

    // ===== API =====
    async buscarProjetos(){
      try{
        const { data } = await axios.get('/api/projetos', { params:{ arquivados: this.mostrarArquivados ? 1 : 0 } })
        this.projetos = Array.isArray(data) ? data : []
      }catch(e){ console.error(e?.response?.data || e); this.projetos=[]; alert('Erro ao buscar projetos') }
    },

    // ===== CRUD =====
    async criarProjeto(){
      if (!this.novoProjeto.nome?.trim()) { alert('Dê um nome ao projeto.'); return }
      this.salvando=true
      try{
        const fd=new FormData()
        fd.append('nome', this.novoProjeto.nome)
        if (this.novoProjeto.descricao) fd.append('descricao', this.novoProjeto.descricao)
        if (this.novoProjeto.capaFile) fd.append('capa', this.novoProjeto.capaFile)
        const { data } = await axios.post('/projetos', fd, { headers:{'Content-Type':'multipart/form-data'} })
        window.location.href = `/projetos/${data.id}`
      }catch(e){ console.error(e?.response?.data || e); alert('Erro ao criar projeto') }
      finally{ this.salvando=false }
    },
    onFileChange(e){ const f=e.target.files?.[0]; if(!f){ this.novoProjeto.capaFile=null; this.capaPreview=null; return } this.novoProjeto.capaFile=f; this.capaPreview=URL.createObjectURL(f) },
    abrirProjeto(id){ window.location.href = `/projetos/${id}` },
    primeiraLetra(nome){ return (nome || '?').trim().charAt(0).toUpperCase() || '?' },

    abrirModalEditarProjeto(p){
      this.menuProjetoAberto=null
      this.editProjetoModal={ aberto:true, projeto:p, form:{ nome:p.nome||'', descricao:p.descricao||'' } }
    },
    fecharModalEditarProjeto(){ this.editProjetoModal={ aberto:false, projeto:null, form:{ nome:'', descricao:'' } } },
    async salvarProjetoModal(){
      const p=this.editProjetoModal.projeto; if(!p) return
      const payload={ nome:(this.editProjetoModal.form.nome||'').trim(), descricao:(this.editProjetoModal.form.descricao||'').trim() || null }
      if(!payload.nome) return
      this.salvando=true
      try{
        await axios.put(`/api/projetos/${p.id}`, payload)
        p.nome=payload.nome; p.descricao=payload.descricao; this.projetos=[...this.projetos]
        this.fecharModalEditarProjeto()
      }catch(e){ console.error(e); alert('Erro ao salvar projeto') }
      finally{ this.salvando=false }
    },

    async toggleFavorito(projeto){
      try{ const { data } = await axios.patch(`/api/projetos/${projeto.id}/favoritar`); projeto.favorito=data.favorito; this.projetos=[...this.projetos] }
      catch(e){ console.error(e); alert('Erro ao favoritar') }
    },
    async arquivarProjeto(projeto){ try{ await axios.patch(`/api/projetos/${projeto.id}/arquivar`); this.buscarProjetos() }catch{ alert('Erro ao arquivar') } },
    async desarquivarProjeto(projeto){ try{ await axios.patch(`/api/projetos/${projeto.id}/desarquivar`); this.buscarProjetos() }catch{ alert('Erro ao desarquivar') } },
    pedirExclusaoProjeto(projeto){ this.modalExcluir={ aberto:true, projeto } },
    async excluirProjetoDeVez(){ try{ await axios.delete(`/api/projetos/${this.modalExcluir.projeto.id}`); this.modalExcluir.aberto=false; this.buscarProjetos() }catch(e){ alert('Erro ao excluir') } },

    // ===== Tags =====
    tagsByProjeto(id){ return this.meta.tags[id] || [] },
    abrirModalTags(p){ this.menuProjetoAberto=null; this.tagsModal={ aberto:true, id:p.id }; this.novoTag={ nome:'', cor:'#0891b2' } },
    fecharModalTags(){ this.tagsModal={ aberto:false, id:null } },
    tagPillStyle(t){ const hex=(t.color||'#0891b2').replace('#',''); const v=hex.length===3?hex.replace(/(.)/g,'$1$1'):hex; const n=parseInt(v,16), r=n>>16&255, g=n>>8&255, b=n&255; return { background:`rgba(${r},${g},${b},.12)`, color:`#${v}`, borderColor:`rgba(${r},${g},${b},.35)` } },
    adicionarTag(){ const id=this.tagsModal.id; if(!id) return; const nome=(this.novoTag.nome||'').trim(); if(!nome) return; const cor=this.novoTag.cor||'#0891b2'; this.meta.tags[id]=this.meta.tags[id]||[]; if(!this.meta.tags[id].some(t=>t.name===nome)) this.meta.tags[id].push({name:nome,color:cor}); this.saveMeta(); this.novoTag.nome='' },
    removerTag(nome){ const id=this.tagsModal.id; this.meta.tags[id]=(this.meta.tags[id]||[]).filter(t=> t.name!==nome); if(!this.meta.tags[id].length) delete this.meta.tags[id]; this.saveMeta() },

    // ===== Bulk =====
    toggleBulkMode(){
      this.bulkMode = !this.bulkMode
      if (!this.bulkMode) { this.bulkSelected.clear() }
    },
    onBulkToggle(id, checked){
      if (checked) this.bulkSelected.add(id)
      else this.bulkSelected.delete(id)
    },

        // ===== Bulk — ações em massa =====
    async bulkFavoritar(){
      const alvos = this.projetos.filter(p => this.bulkSelected.has(p.id) && !p.favorito)
      try{
        await Promise.all(alvos.map(p => axios.patch(`/api/projetos/${p.id}/favoritar`)))
        alvos.forEach(p => p.favorito = true)
        this.projetos = [...this.projetos]
      }catch(e){ console.error(e); alert('Falha ao favoritar em massa') }
    },
    async bulkDesfavoritar(){
      const alvos = this.projetos.filter(p => this.bulkSelected.has(p.id) && p.favorito)
      try{
        await Promise.all(alvos.map(p => axios.patch(`/api/projetos/${p.id}/favoritar`)))
        alvos.forEach(p => p.favorito = false)
        this.projetos = [...this.projetos]
      }catch(e){ console.error(e); alert('Falha ao desfavoritar em massa') }
    },
    async bulkArquivar(){
      const alvos = this.projetos.filter(p => this.bulkSelected.has(p.id) && !p.arquivado)
      try{
        await Promise.all(alvos.map(p => axios.patch(`/api/projetos/${p.id}/arquivar`)))
        await this.buscarProjetos()
      }catch(e){ console.error(e); alert('Falha ao arquivar em massa') }
    },
    async bulkDesarquivar(){
      const alvos = this.projetos.filter(p => this.bulkSelected.has(p.id) && p.arquivado)
      try{
        await Promise.all(alvos.map(p => axios.patch(`/api/projetos/${p.id}/desarquivar`)))
        await this.buscarProjetos()
      }catch(e){ console.error(e); alert('Falha ao desarquivar em massa') }
    },
    async bulkExcluir(){
      if (!this.bulkSelected.size) return
      if (!confirm(`Excluir ${this.bulkSelected.size} projeto(s)? Essa ação não pode ser desfeita.`)) return
      try{
        const ids=[...this.bulkSelected]
        await Promise.all(ids.map(id => axios.delete(`/api/projetos/${id}`)))
        this.bulkSelected.clear()
        await this.buscarProjetos()
      }catch(e){ console.error(e); alert('Falha ao excluir em massa') }
    },

    // ===== Command Palette / Atalhos =====
    abrirPalette(){ this.palette={aberto:true, q:''} },
    fecharPalette(){ this.palette={aberto:false, q:''} },

    keyHandler(e){
      // ESC fecha menus e palette
      if (e.key === 'Escape'){
        if (this.menuProjetoAberto) this.menuProjetoAberto=null
        if (this.palette.aberto) { this.fecharPalette(); return }
      }

      // "/" foca na busca quando não está digitando em inputs
      if (e.key === '/' && !e.metaKey && !e.ctrlKey){
        const tag = (document.activeElement?.tagName || '').toLowerCase()
        if (tag !== 'input' && tag !== 'textarea' && document.activeElement?.contentEditable !== 'true'){
          e.preventDefault()
          const el = document.querySelector('input[placeholder^="Pesquisar projetos"]')
          el?.focus()
        }
      }

      // ⌘K / Ctrl+K abre palette
      if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k'){
        e.preventDefault()
        this.abrirPalette()
      }

      // "n" com foco livre abre o modal de novo projeto
      if (e.key.toLowerCase() === 'n'){
        const tag = (document.activeElement?.tagName || '').toLowerCase()
        if (tag !== 'input' && tag !== 'textarea' && document.activeElement?.contentEditable !== 'true'){
          this.mostrarModal = true
        }
      }
    },

    // ===== Sessão =====
    async logout(){
      try{
        await axios.post('/logout')
        window.location.href = '/'
      }catch{ window.location.href = '/logout' }
    },


    // (continua na PARTE 2) bulk helpers, palette, keyHandler, logout etc.
  }
}
</script>

<style scoped>
/* =================== PARTE 1/2 – base, layout, cartões, favoritos, progresso =================== */

/* Liquid page bg */
.liquid-page{
  position: relative;
  overflow-x: hidden;
}
.liquid-page::before{
  content:'';
  position: fixed;
  inset: -20% -10% auto -10%;
  height: 42rem;
  pointer-events: none;
  background:
    radial-gradient(1200px 420px at 20% -10%, rgba(124,58,237,.25), transparent 40%),
    radial-gradient(900px 360px at 90% 10%, rgba(177,46,255,.18), transparent 45%),
    radial-gradient(1200px 420px at 50% 120%, rgba(0,255,178,.12), transparent 50%);
  filter: blur(12px);
  z-index: 0;
}

/* Inputs / pills */
.input{
  height: 40px; border:1px solid var(--border);
  background: color-mix(in oklab, var(--surface) 85%, transparent);
  border-radius: 12px; padding: 0 12px; color: var(--fg); outline: none;
}
.input:focus{ box-shadow: 0 0 0 2px rgba(124,58,237,.25); border-color: #a78bfa; background: var(--surface); }
.select{
  height: 40px; border:1px solid var(--border); border-radius: 12px; padding: 0 12px; background: var(--surface); color: var(--fg);
}
.btn-ghost{
  height: 40px; padding: 0 14px; border:1px solid var(--border); border-radius: 12px; background: var(--surface);
}
.btn-dark{
  height: 40px; padding: 0 14px; border-radius: 12px; background: #111827; color: #fff;
}
.btn-purple{
  height: 40px; padding: 0 14px; border-radius: 12px;
  background: linear-gradient(135deg, #7C3AED, #B12EFF);
  color: #fff; box-shadow: 0 6px 22px rgba(177,46,255,.25);
}
.btn-purple:hover{ filter: brightness(1.05); transform: translateY(-.5px); }
.segmented{ border:1px solid var(--border); border-radius: 12px; overflow: hidden;}
.segmented > button{ padding:8px 12px; font-size: 14px; color: var(--muted); }
.seg-active{ background: var(--surface); color: var(--fg); }

/* small helpers */
.abs-l{ position:absolute; left:10px; top:50%; transform:translateY(-50%); }
.abs-r{ position:absolute; right:10px; top:50%; transform:translateY(-50%); }
.icon{ width:16px; height:16px; color: var(--muted); }
.menu-fly .menu-item{ display:block; width:100%; text-align:left; padding:10px 12px; }
.menu-fly .menu-item:hover{ background: var(--hover); }

/* controls row (liquid glass) */
.glass{
  position: relative;
  border: 1px solid color-mix(in oklab, var(--border), #fff 10%);
  background: linear-gradient(180deg, color-mix(in oklab, var(--surface) 70%, transparent), color-mix(in oklab, var(--surface) 92%, transparent));
  border-radius: 16px; padding: 12px; display: grid; gap:10px;
}
.controls-row{ grid-template-columns: 1fr; }
.controls-row .stats{ display:flex; gap:16px; align-items:center; justify-content:flex-end; color: var(--muted); font-size: 12px; }
.pill{ display:inline-flex; align-items:center; padding: 3px 8px; border-radius:999px; border:1px solid var(--border); }
.pill.green{ color:#10b981; border-color: #065f46; background: rgba(16,185,129,.1); }
.pill.amber{ color:#f59e0b; border-color: #78350f; background: rgba(245,158,11,.08); }

/* section header */
.section-head{ display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; }
.section-title{ font-weight: 700; }
.section-title .count{ font-weight:600; color: var(--muted); }
.chip-ghost{ padding:6px 10px; border:1px dashed var(--border); border-radius:10px; color: var(--muted); }
.fav-badge{
  width:20px; height:20px; border-radius:8px; display:grid; place-items:center;
  background: linear-gradient(135deg, #fbbf24, #f59e0b); color:#111827;
  box-shadow: 0 8px 20px rgba(245,158,11,.25);
}

/* cards */
.project-card{
  transform: perspective(900px) rotateY(var(--ry, 0deg)) rotateX(var(--rx, 0deg)) translateZ(var(--tz, 0px));
  transition: transform .12s ease, box-shadow .12s ease, border-color .12s ease;
  will-change: transform;
}
.lift-card:hover{
  box-shadow: 0 18px 45px rgba(2,6,23,.35);
  transform: perspective(900px) rotateY(var(--ry, 0deg)) rotateX(var(--rx, 0deg)) translateZ(10px);
}
.abs-menu{
  position:absolute; right:10px; top:10px; z-index:20;
  width:32px; height:32px; display:grid; place-items:center; border-radius:999px;
  color: var(--muted); background: rgba(0,0,0,.15);
}
.abs-menu:hover{ color: var(--fg); background: rgba(0,0,0,.25); }
.abs-fav{
  position:absolute; left:10px; top:10px; z-index:20;
  width:32px; height:32px; display:grid; place-items:center; border-radius:999px;
  background: rgba(0,0,0,.15);
}
.abs-fav:hover{ background: rgba(0,0,0,.25); }
.fav-on{
  color:#fbbf24 !important;
  text-shadow: 0 0 10px rgba(251,191,36,.65);
}
.fav-ribbon{
  position:absolute; left:-40px; top:-40px; width:120px; height:120px; transform: rotate(-35deg);
  background: radial-gradient(60px 60px at 70% 70%, rgba(251,191,36,.35), transparent 60%),
              linear-gradient(135deg, rgba(234,179,8,.12), rgba(251,191,36,.06));
  pointer-events:none;
}

.liquid-sheen{
  position:absolute; inset:0;
  background: linear-gradient(120deg, rgba(255,255,255,.12), rgba(255,255,255,0) 40%);
  mix-blend-mode: overlay; opacity:.35;
}
.abs-inicial{
  position:absolute; left:12px; top:8px; color:#fff; font-weight:700; font-size:22px; text-shadow: 0 1px 3px rgba(0,0,0,.25);
}
.avatar-grad{
  width:42px; height:42px; border-radius:12px; display:grid; place-items:center; font-weight:700; color:#fff;
  background: linear-gradient(135deg, #06b6d4, #7C3AED);
}
.title{
  text-align:left; font-weight:700; color: var(--fg);
  max-width: 100%; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;
}
.title:hover{ text-decoration: underline; }
.status{ margin-left:6px; padding:3px 8px; border-radius:999px; font-size:11px; border:1px solid var(--border); color: var(--muted); }
.is-act{ color:#10b981; border-color: #065f46; background: rgba(16,185,129,.08); }
.is-arch{ color:#f59e0b; border-color: #78350f; background: rgba(245,158,11,.08); }
.is-fav{ color:#fbbf24; border-color: #92400e; background: rgba(251,191,36,.08); }

.desc{ margin-top:2px; color: var(--muted); font-size:14px; }
.meta{ margin-top:8px; display:flex; gap:14px; color: var(--muted); font-size:12px; }

/* progress */
.prog-wrap{ }
.prog-head{ display:flex; align-items:center; justify-content:space-between; color: var(--muted); font-size:12px; margin-bottom:6px; }
.prog-label{ }
.prog-val{ color: var(--fg); font-weight:600; }
.prog-bar{
  height:8px; border-radius:999px; background: rgba(148,163,184,.25); overflow:hidden; border:1px solid color-mix(in oklab, var(--border), #fff 6%);
}
.prog-fill{
  height:100%; background: linear-gradient(90deg, #06b6d4, #7C3AED 60%, #B12EFF);
  border-right: 1px solid rgba(255,255,255,.3);
}

/* tags */
.tag{
  font-size:11px; padding:3px 8px; border-radius:999px; border:1px solid;
}

/* dropdown */
.dropdown{
  position:absolute; right:10px; top:46px; z-index:30; width:240px;
  border:1px solid var(--border); background: var(--surface); border-radius:14px; overflow:hidden; box-shadow: 0 20px 40px rgba(0,0,0,.25);
}
.dropdown .menu-item{ display:block; padding:10px 12px; width:100%; text-align:left; }
.dropdown .menu-item:hover{ background: var(--hover); }

/* modais */
.modal{ position:fixed; inset:0; background: rgba(0,0,0,.45); backdrop-filter: blur(6px); display:flex; align-items:center; justify-content:center; padding:16px; z-index:50; }
.modal-card{ width:100%; max-width:640px; background: var(--surface); border:1px solid var(--border); border-radius:16px; padding:20px; }
.modal-title{ font-weight:700; margin-bottom:10px; }

/* line clamp util */
.line-clamp-1{ display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:1; overflow:hidden; }
.line-clamp-2{ display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:2; overflow:hidden; }

/* gradients para banners */
.grad-1{ background: linear-gradient(135deg, #0ea5e9, #7C3AED 70%); }
.grad-2{ background: linear-gradient(135deg, #22d3ee, #7C3AED 70%); }
.grad-3{ background: linear-gradient(135deg, #06b6d4, #B12EFF 70%); }
.grad-4{ background: linear-gradient(135deg, #14b8a6, #7C3AED 70%); }
.grad-5{ background: linear-gradient(135deg, #1d4ed8, #B12EFF 70%); }
.grad-6{ background: linear-gradient(135deg, #60a5fa, #7C3AED 70%); }
</style>

<style scoped>
/* =================== PARTE 2/2 – barra flutuante, refinamentos e micro-animações =================== */

/* Bulkbar */
.bulkbar{
  position: sticky; bottom: 16px; z-index: 45;
  display: grid; grid-template-columns: 1fr auto auto; gap: 12px; align-items: center;
  padding: 10px 12px; border-radius: 16px;
  border: 1px solid color-mix(in oklab, var(--border), #fff 8%);
  background: linear-gradient(180deg,
    color-mix(in oklab, var(--surface) 70%, transparent),
    color-mix(in oklab, var(--surface) 92%, transparent));
  backdrop-filter: blur(8px);
  box-shadow: 0 18px 40px rgba(0,0,0,.25);
}
.bulkbar__left{ font-size:14px; color: var(--muted); }
.bulkbar__left strong{ color: var(--fg); }
.bulkbar__actions{ display:flex; align-items:center; gap:8px; }
.bb-btn{
  height:36px; padding:0 12px; border-radius:10px; border:1px solid var(--border);
  background: var(--surface); color: var(--fg); font-weight:600; font-size:13px;
}
.bb-btn:hover{ background: var(--hover); }
.bb-btn.danger{ border-color:#ef4444; color:#ef4444; background: rgba(239,68,68,.08); }
.bb-sep{ width:1px; height:22px; background: var(--border); opacity:.7; }
.bb-close{
  height:36px; padding:0 12px; border-radius:10px; background: linear-gradient(135deg,#7C3AED,#B12EFF); color:#fff; font-weight:600;
  box-shadow: 0 10px 24px rgba(177,46,255,.25);
}

/* Hover lift ainda mais “gostoso” */
.lift-card{ transition: transform .12s ease, box-shadow .18s ease, border-color .12s ease; }
.lift-card:hover{ transform: perspective(900px) rotateY(var(--ry,0deg)) rotateX(var(--rx,0deg)) translateZ(12px) scale(1.01); }

/* Sheen animado levinho no banner */
.liquid-sheen{ animation: sheen 3.2s linear infinite; }
@keyframes sheen{
  0%{ opacity:.18; }
  50%{ opacity:.35; }
  100%{ opacity:.18; }
}

/* Botões/menu – touch target melhor */
.abs-menu, .abs-fav{ transition: background .15s ease, transform .15s ease; }
.abs-menu:active, .abs-fav:active{ transform: scale(.96); }

/* Vidro (glass) – leve ajuste para dark ficar mais coerente */
.glass{
  background: linear-gradient(180deg,
    color-mix(in oklab, var(--surface) 60%, transparent),
    color-mix(in oklab, var(--surface) 88%, transparent));
  border-color: color-mix(in oklab, var(--border), #fff 10%);
}

/* Responsivo */
@media (max-width: 768px){
  .controls-row{ grid-template-columns: 1fr; }
  .bulkbar{ grid-template-columns: 1fr; gap:8px; }
  .bulkbar__actions{ flex-wrap: wrap; }
}
</style>
