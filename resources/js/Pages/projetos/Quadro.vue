<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50/30 flex">
    <!-- SIDEBAR (estável + scroll próprio) -->
    <aside v-if="sidebarOpen" class="w-80 shrink-0 flex-none bg-white/70 backdrop-blur border-r flex flex-col">
      <div class="px-6 py-4 border-b">
        <h2 class="text-lg font-semibold text-gray-900">Painel</h2>
      </div>

      <div class="flex-1 overflow-y-auto p-6">
        <!-- KPIs (respeitam filtros/busca) -->
        <div class="grid grid-cols-2 gap-3">
          <div class="stats-card p-3 rounded-lg">
            <div class="text-xs text-gray-500">Total</div>
            <div class="text-xl font-bold">{{ stats.total }}</div>
          </div>
          <div class="stats-card p-3 rounded-lg">
            <div class="text-xs text-gray-500">Concluídos</div>
            <div class="text-xl font-bold text-emerald-600">{{ stats.concluidos }}</div>
          </div>
          <div class="stats-card p-3 rounded-lg">
            <div class="text-xs text-gray-500">Pendentes</div>
            <div class="text-xl font-bold text-amber-600">{{ stats.pendentes }}</div>
          </div>
          <div class="stats-card p-3 rounded-lg">
            <div class="text-xs text-gray-500">Progresso</div>
            <div class="text-xl font-bold">{{ stats.progresso }}%</div>
          </div>
        </div>

        <!-- Barra de progresso -->
        <div class="mt-4">
          <div class="flex justify-between text-sm text-gray-600 mb-1">
            <span>Progresso do Projeto</span>
            <span>{{ stats.progresso }}%</span>
          </div>
          <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
            <div
              class="h-full bg-gradient-to-r from-emerald-400 to-blue-500 rounded-full transition-all duration-500"
              :style="{ width: stats.progresso + '%' }"
            ></div>
          </div>
        </div>

        <!-- Busca -->
        <div class="mt-6 relative">
          <input
            v-model="searchTerm"
            placeholder="Buscar cards..."
            class="w-full pl-9 pr-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-blue-400 bg-white/80"
          >
          <svg
            class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"
            fill="none" stroke="currentColor" viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </div>

        <!-- Filtros -->
        <div class="mt-3 grid grid-cols-3 gap-2 text-sm">
          <button
            class="px-2 py-1 rounded border"
            :class="filtroStatus==='todos' ? 'bg-blue-600 text-white border-blue-600' : 'hover:bg-gray-50'"
            @click="filtroStatus='todos'"
          >Todos</button>
          <button
            class="px-2 py-1 rounded border"
            :class="filtroStatus==='pendentes' ? 'bg-blue-600 text-white border-blue-600' : 'hover:bg-gray-50'"
            @click="filtroStatus='pendentes'"
          >Pendentes</button>
          <button
            class="px-2 py-1 rounded border"
            :class="filtroStatus==='concluidos' ? 'bg-blue-600 text-white border-blue-600' : 'hover:bg-gray-50'"
            @click="filtroStatus='concluidos'"
          >Concluídos</button>
        </div>
      </div>
    </aside>

    <!-- CONTEÚDO -->
    <div class="flex-1 min-w-0 flex flex-col">
      <!-- Header -->
      <header class="sticky top-0 z-40 bg-white/80 backdrop-blur border-b">
        <div class="mx-auto max-w-[1600px] px-6 h-16 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <button
              class="h-10 w-10 rounded-lg border flex items-center justify-center hover:bg-gray-50"
              title="Mostrar/ocultar painel"
              @click="sidebarOpen = !sidebarOpen"
            >
              <svg class="w-4 h-4 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h10M4 18h16"/>
              </svg>
            </button>

            <a href="/dashboard" class="text-sm bg-blue-700 hover:bg-blue-800 text-white px-3 py-1.5 rounded shadow">
              ← Meus Projetos
            </a>

            <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-[#00FFB2] to-[#B12EFF]">
              🧩 {{ projeto.nome }}
            </h1>
          </div>

          <div class="flex items-center gap-4">
            <div class="text-sm text-gray-600">
              {{ stats.concluidos }}/{{ stats.total }} concluídos
            </div>
            <button class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 text-white font-semibold ring-2 ring-blue-300">
              {{ iniciais }}
            </button>
            <button @click="abrirModalMembros" class="ml-2 px-3 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
              Gerenciar Membros
            </button>
          </div>
        </div>
      </header>

      <!-- BOARD -->
      <main class="mx-auto max-w-[1600px] px-6 py-6">
        <div class="flex items-start gap-6 overflow-x-auto pb-6">
          <!-- Colunas -->
          <section
          v-for="lista in listasOrdenadas"
          :key="lista.id"
          class="rounded-2xl shadow p-4 w-80 min-w-[20rem] shrink-0 bg-white/80 backdrop-blur border"
        >
            <!-- Título + ações -->
            <div class="flex justify-between items-center mb-3 group">
              <div class="flex items-center gap-2">
                <h2
                  v-if="!lista._editando"
                  class="text-md font-semibold text-gray-900 cursor-pointer"
                  @dblclick="iniciarEdicaoLista(lista)"
                >
                  {{ lista.nome }}
                </h2>
                <input
                  v-else v-model="lista._novoNome" maxlength="255" autofocus
                  @keyup.enter="salvarEdicaoLista(lista)" @blur="salvarEdicaoLista(lista)"
                  class="text-md font-semibold w-full border-b focus:ring-2 focus:ring-blue-400 bg-transparent"
                />
                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">
                  {{ cardsFiltrados(lista).length }}
                </span>
              </div>

              <div class="opacity-0 group-hover:opacity-100 transition flex gap-2">
                <button title="Renomear" @click="iniciarEdicaoLista(lista)" class="text-blue-600 hover:text-blue-800 p-1">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15.232 5.232l3.536 3.536M4 20h4l10-10a2.828 2.828 0 10-4-4L4 16v4z"/>
                  </svg>
                </button>
                <button title="Excluir" @click="confirmExcluirLista(lista)" class="text-red-600 hover:text-red-800 p-1">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-3h4"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- Cards (transition-group + SortableJS) -->
            <transition-group
              name="cardlist"
              tag="div"
              class="space-y-2 min-h-[1rem] cards-container"
              :data-lista-id="lista.id"
              :ref="el => setListaRef(el, lista.id)"
            >
              <article
                v-for="card in cardsFiltrados(lista)"
                :key="card.id"
                :data-id="card.id"
                :class="[
                  'p-3 rounded-xl border shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer group',
                  'hover:translate-y-[1px] active:scale-[0.99]',
                  card.concluido
                    ? 'bg-gradient-to-r from-emerald-100 to-blue-100 border-emerald-200 line-through'
                    : 'bg-white hover:bg-gradient-to-r hover:from-slate-50 hover:to-blue-50 border-gray-200 hover:border-blue-300'
                ]"
                @click="abrirCard(lista, card)"
              >
                <div class="flex items-start justify-between gap-2">
                  <div class="font-medium text-gray-800 line-clamp-3">{{ card.titulo }}</div>
                  <div v-if="card.concluido" class="text-emerald-600 pop">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                  </div>
                </div>

                <!-- Indicadores -->
                <div class="mt-2 text-xs text-gray-500 flex items-center gap-3">
                  <div class="flex items-center gap-1" v-if="card.data_inicio || card.data_fim">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                    </svg>
                    <span>{{ card.data_inicio || '—' }}</span>
                    <span v-if="card.data_fim">→ {{ card.data_fim }}</span>
                  </div>

                  <div class="ml-auto opacity-0 group-hover:opacity-100 transition">
                    <div class="w-2 h-2 rounded-full bg-blue-600 pulse-animation"></div>
                  </div>
                </div>
              </article>
            </transition-group>

            <!-- Novo card -->
            <form class="mt-4 space-y-2" @submit.prevent="criarCard(lista)">
              <input
                v-model="lista._novoTitulo" maxlength="255" placeholder="Título do cartão"
                class="w-full border p-2 rounded text-sm focus:ring-2 focus:ring-blue-400 bg-white/80"
              />
              <textarea
                v-model="lista._novaDescricao" rows="2" placeholder="Descrição (opcional)"
                class="w-full border p-2 rounded text-sm resize-none focus:ring-2 focus:ring-blue-400 bg-white/80"
              />
              <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm py-2 rounded-xl w-full transition disabled:opacity-60"
                :disabled="!lista._novoTitulo?.trim() || salvando"
              >
                + Cartão Associado
              </button>
            </form>
          </section>

          <!-- Nova lista -->
          <section class="flex items-start">
  <div
    v-if="!criandoLista"
    class="border-2 border-dashed border-blue-400 hover:border-blue-600 bg-white rounded-2xl w-64 p-4 text-blue-600 font-medium flex justify-center items-center hover:bg-blue-50 transition cursor-pointer shrink-0"
    @click="criandoLista = true"
  >
              + Adicionar Lista
            </div>

            <form
              v-else
              class="bg-white/80 backdrop-blur border border-blue-300 rounded-2xl p-4 w-64 flex flex-col gap-2 shadow"
              @submit.prevent="salvarLista"
            >
              <input
                v-model="novaLista.nome" maxlength="255" placeholder="Nome da lista"
                class="p-2 border rounded text-sm focus:ring-2 focus:ring-blue-400 bg-white" autofocus
              />
              <div class="flex justify-end gap-2">
                <button type="button" class="text-red-500 text-sm hover:underline" @click="cancelarLista">Cancelar</button>
                <button
                  type="submit"
                  class="bg-blue-600 text-white px-4 py-1 rounded hover:bg-blue-700 text-sm disabled:opacity-60"
                  :disabled="!novaLista.nome?.trim() || salvando"
                >Salvar</button>
              </div>
            </form>
          </section>
        </div>
      </main>

      <!-- MODAL -->
      <div
        v-if="cardModal.aberto"
        class="fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center p-4"
      >
        <div
          :class="[
            'bg-white rounded-xl shadow-2xl w-full max-w-7xl h-[90vh] flex flex-col overflow-hidden border',
            cardModal.form.concluido ? 'ring-4 ring-emerald-400' : ''
          ]"
        >
          <!-- Topbar -->
          <header class="flex items-center justify-between px-6 py-4 border-b bg-gradient-to-r from-blue-50 to-purple-50">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                <svg class="w-4 h-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4M7.5 19A7.5 7.5 0 107.5 4a7.5 7.5 0 000 15z"/>
                </svg>
              </div>
              <h1 class="text-xl font-semibold">Detalhes do Cartão</h1>
            </div>
            <div class="flex items-center gap-2">
              <button
                @click="salvarEFechar"
                class="px-4 py-2 rounded-lg text-white font-medium shadow
                       bg-gradient-to-r from-[#7C3AED] to-[#06B6D4] hover:opacity-95"
              >
                Salvar e fechar
              </button>
              <button @click="fecharCard" class="px-3 py-2 rounded-lg border hover:bg-gray-100">Fechar</button>
            </div>
          </header>

          <!-- Corpo -->
          <div class="flex-1 flex overflow-hidden">
            <!-- Coluna principal -->
            <main class="flex-1 p-6 overflow-y-auto space-y-6">
              <!-- Título -->
              <section>
                <input
                  v-model="cardModal.form.titulo" @input="refletirTituloNoTile"
                  class="w-full text-2xl font-bold border-0 px-0 focus:ring-0 bg-transparent
                         text-transparent bg-clip-text bg-gradient-to-r from-[#7C3AED] to-[#06B6D4]"
                  placeholder="Título do card"
                />
              </section>

              <!-- Descrição -->
              <section class="space-y-2">
                <div class="flex items-center gap-2">
                  <div class="w-6 h-6 rounded bg-gray-100 flex items-center justify-center">
                    <svg class="w-3 h-3 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 10h8M8 14h6M5 7h14M5 17h14"/>
                    </svg>
                  </div>
                  <h3 class="font-medium">Descrição</h3>
                </div>
                <textarea
                  v-model="cardModal.form.descricao"
                  class="w-full min-h-[100px] resize-y border rounded-xl p-3"
                  placeholder="Adicione uma descrição mais detalhada..."
                ></textarea>
              </section>

              <!-- Datas -->
              <section class="space-y-2">
                <div class="flex items-center gap-2">
                  <div class="w-6 h-6 rounded bg-gray-100 flex items-center justify-center">
                    <svg class="w-3 h-3 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                    </svg>
                  </div>
                  <h3 class="font-medium">Datas</h3>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="text-sm font-medium text-gray-600">Data de início</label>
                    <input type="date" v-model="cardModal.form.data_inicio" class="border p-2 rounded w-full"/>
                  </div>
                  <div>
                    <label class="text-sm font-medium text-gray-600">Data de término</label>
                    <input type="date" v-model="cardModal.form.data_fim" class="border p-2 rounded w-full"/>
                  </div>
                </div>
              </section>

              <!-- Concluído -->
              <section>
                <label class="flex items-center gap-3 p-4 bg-gradient-to-r from-emerald-50 to-blue-50 rounded-lg border">
                  <input type="checkbox" v-model="cardModal.form.concluido" @change="toggleConcluir"
                         class="h-4 w-4 accent-emerald-600"/>
                  <span class="text-sm font-medium">Marcar como concluído</span>
                </label>
              </section>

              <!-- Checklist -->
              <section class="space-y-4">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded bg-gray-100 flex items-center justify-center">
                      <svg class="w-3 h-3 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                      </svg>
                    </div>
                    <h3 class="font-medium">Lista de verificação</h3>
                  </div>
                  <div class="flex items-center gap-3 text-sm">
                    <span class="text-gray-600">{{ feitos }}/{{ totalChecklist }}</span>
                    <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                      <div
                        class="h-full bg-gradient-to-r from-emerald-400 to-fuchsia-500 transition-all duration-300"
                        :style="{ width: progressAnim + '%' }"
                      ></div>
                    </div>
                    <span class="font-medium">{{ Math.round(progressAnim) }}%</span>
                  </div>
                </div>

                <div class="space-y-2 max-h-[40vh] overflow-auto pr-1">
                  <div
                    v-for="item in cardModal.checklist" :key="item.id || item._tmp"
                    class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border group"
                  >
                    <input type="checkbox" v-model="item.feito" @change="salvarChecklist(item)" class="h-4 w-4 accent-emerald-600"/>
                    <input
                      v-model="item.texto" @blur="salvarChecklist(item)"
                      class="flex-1 border-0 bg-transparent focus:ring-0 px-0"
                      placeholder="Item da checklist..."
                    />
                    <button
                      class="opacity-0 group-hover:opacity-100 text-gray-500 hover:text-red-600"
                      @click="removerChecklist(item)"
                    >×</button>
                  </div>
                </div>

                <div class="flex gap-2">
                  <input
                    v-model="novoChecklist" placeholder="Adicionar item..." class="border rounded p-2 flex-1"
                    @keyup.enter="adicionarChecklist"
                  />
                  <button class="px-3 rounded bg-emerald-600 text-white hover:bg-emerald-700" @click="adicionarChecklist">+</button>
                </div>
              </section>

              <!-- Anexos -->
              <section class="space-y-3">
                <div class="flex items-center justify-between">
                  <h3 class="font-medium">Anexos</h3>
                  <label
                    class="cursor-pointer bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white px-4 py-2 rounded-lg text-sm transition shadow"
                  >
                    <input
                      type="file" class="hidden" multiple
                      accept="image/*,application/pdf,.doc,.docx,.xls,.xlsx,.csv,.ppt,.pptx,.txt"
                      @change="uploadAnexos"
                    >
                    Anexar Arquivo
                  </label>
                </div>

                <div v-if="cardModal.anexos.length" class="grid gap-2">
                  <div
                    v-for="anexo in cardModal.anexos" :key="anexo.id || anexo._tmp"
                    class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border"
                  >
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                        </svg>
                      </div>
                      <div>
                        <p class="text-sm font-medium text-gray-800">{{ anexo.nome }}</p>
                        <p class="text-xs text-gray-500">
                          {{ formatBytes(anexo.tamanho) }} • {{ formatDate(anexo.created_at) }}
                        </p>
                      </div>
                    </div>
                    <div class="flex gap-2">
                      <button
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium px-3 py-1 rounded-lg hover:bg-blue-50"
                        @click="baixarAnexo(anexo)"
                      >Baixar</button>
                      <button
                        class="text-red-600 hover:text-red-800 text-sm font-medium px-3 py-1 rounded-lg hover:bg-red-50"
                        @click="removerAnexo(anexo)"
                      >Remover</button>
                    </div>
                  </div>
                </div>
              </section>

              <!-- Ações secundárias -->
              <section class="pt-4 border-t">
                <button @click="excluirCard" class="px-3 py-2 rounded border hover:border-red-400 hover:text-red-600">
                  Excluir card
                </button>
              </section>
            </main>

            <!-- Chat -->
            <aside class="w-96 border-l bg-gray-50 flex flex-col">
              <div class="p-4 border-b">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded bg-emerald-500/10 flex items-center justify-center">
                      <svg class="w-3 h-3 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 10h8M8 14h6M5 7h14M5 17h14"/>
                      </svg>
                    </div>
                    <h3 class="font-medium">Discussão</h3>
                  </div>
                  <button class="text-sm text-blue-600 hover:underline" @click="carregarMensagens">Atualizar</button>
                </div>

                <!-- Toolbar -->
                <div class="flex items-center gap-1 mt-3">
                  <button class="h-8 px-2 rounded border" @click="wrapSelection('**','**')"><b>B</b></button>
                  <button class="h-8 px-2 rounded border italic" @click="wrapSelection('*','*')">I</button>
                  <button class="h-8 px-2 rounded border" @click="wrapSelection('`','`')">código</button>
                  <button class="h-8 px-2 rounded border" @click="insertAt('@')">@menção</button>
                </div>
              </div>

              <div ref="chatBox" class="flex-1 overflow-y-auto p-4 space-y-3">
                <div
                  v-for="(m, i) in cardModal.mensagens" :key="i"
                  class="bg-white p-2 rounded shadow text-sm border"
                >
                  <div class="font-medium">{{ m.nome }}</div>
                  <div class="whitespace-pre-wrap">{{ m.mensagem }}</div>
                  <div class="text-xs text-gray-500">{{ m.criado_em }}</div>
                </div>
              </div>

              <!-- Input -->
              <div class="p-4 border-t">
                <div class="flex gap-2">
                  <textarea
                    ref="chatInputRef" v-model="chatTexto"
                    @keyup.enter.exact="enviarMensagem" @keydown.enter.shift.stop
                    placeholder="Digite uma mensagem... (Enter envia, Shift+Enter quebra linha)"
                    class="flex-1 p-2 rounded border min-h-[46px] max-h-40"
                  ></textarea>
                  <button
                    @click="enviarMensagem"
                    class="px-4 rounded bg-gradient-to-r from-[#7C3AED] to-[#06B6D4] text-white hover:opacity-95"
                  >
                    Enviar
                  </button>
                </div>
              </div>
            </aside>
          </div>

          <!-- Overlay de sucesso -->
          <transition name="fade">
            <div v-if="overlayOk" class="fixed inset-0 bg-black/60 flex items-center justify-center z-50">
              <div class="bg-white/95 rounded-2xl px-8 py-6 text-center shadow-2xl">
                <h2 class="text-2xl font-bold text-emerald-600 mb-2">✅ Tarefa concluída!</h2>
                <p class="text-gray-600">Bom trabalho 🎉</p>
              </div>
            </div>
          </transition>
        </div>

        <audio ref="audioRef" src="/audios/success.mp3" preload="auto"></audio>
      </div>

      <!-- Modal de confirmação -->
      <div v-if="confirm.aberto" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-sm">
          <h3 class="text-lg font-semibold mb-3">{{ confirm.titulo }}</h3>
          <p class="text-sm text-gray-600 mb-4">{{ confirm.texto }}</p>
          <div class="flex justify-end gap-2">
            <button class="px-4 py-2 border rounded-lg" @click="confirm.aberto=false">Cancelar</button>
            <button class="px-4 py-2 bg-red-600 text-white rounded-lg" @click="confirm.onConfirm()">Confirmar</button>
          </div>
        </div>
      </div>

      <!-- MODAL DE MEMBROS -->
      <div v-if="membersModalOpen" class="fixed inset-0 hidden z-[70] items-center justify-center bg-black/40 backdrop-blur-sm" :class="{ 'flex': membersModalOpen }">
        <div class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl w-full max-w-lg p-6 anim-pop">
          <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-semibold">Membros do Projeto</h3>
            <button @click="membersModalOpen = false" class="h-9 px-3 rounded-lg border border-[var(--border)] hover:bg-black/5 dark:hover:bg-white/5">Fechar</button>
          </div>
          <div class="space-y-2 max-h-72 overflow-auto mb-4">
            <div v-for="(m, i) in members" :key="i" class="time-item flex items-center justify-between gap-3 p-2 rounded-xl border border-[var(--border)]">
              <div class="flex items-center gap-2">
                <div class="avatar-pill" :style="getAvatarStyle(m)">{{ initials(m.name || m.email) }}</div>
                <div>
                  <div class="font-medium">{{ m.name || m.email }}</div>
                  <div class="text-xs text-[var(--muted)]">{{ m.email || '' }}</div>
                </div>
              </div>
              <div class="flex items-center gap-2">
                <select v-model="m.role" class="h-8 px-2 rounded-lg border border-[var(--border)] bg-[var(--surface)]">
                  <option value="editor">Editor</option>
                  <option value="viewer">Leitor</option>
                  <option value="owner">Owner</option>
                </select>
                <button @click="removeMember(i)" class="h-8 px-2 rounded-lg border border-[var(--border)] hover:bg-red-50 text-red-600">Remover</button>
              </div>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <input v-model="newMember.name" placeholder="Nome" class="h-10 px-3 rounded-xl border border-[var(--border)] bg-[var(--surface)] flex-1">
            <input v-model="newMember.email" placeholder="email@empresa.com" class="h-10 px-3 rounded-xl border border-[var(--border)] bg-[var(--surface)] flex-1">
            <select v-model="newMember.role" class="h-10 px-3 rounded-xl border border-[var(--border)] bg-[var(--surface)]">
              <option value="editor">Editor</option>
              <option value="viewer">Leitor</option>
              <option value="owner">Owner</option>
            </select>
            <button @click="addMember" class="h-10 px-3 rounded-xl bg-gray-900 text-white hover:bg-black/90">Adicionar</button>
          </div>
          <p class="text-xs text-[var(--muted)] mt-3">* Protótipo local. No real, persistiremos em <code>projeto_membros</code> e convites.</p>
        </div>
      </div>

      <!-- Toast -->
      <transition name="fade">
        <div
          v-if="toast.mostrar"
          class="fixed bottom-6 right-6 bg-black text-white/90 px-4 py-2 rounded-lg shadow-lg text-sm z-50"
        >
          {{ toast.texto }}
        </div>
      </transition>
    </div>
  </div>
</template>

<script>
import axios from 'axios'
import Sortable from 'sortablejs'

export default {
  props: { projeto: { type: Object, required: true } },
  data () {
    return {
      // UI/UX
      sidebarOpen: true,
      filtroStatus: 'todos', // 'todos' | 'pendentes' | 'concluidos'
      searchTerm: '',

      // board
      listas: [], listaRefs: {}, criandoLista: false,
      novaLista: { nome: '' }, salvando: false,

      // modal
      cardModal: {
        aberto: false, listaId: null, cardId: null,
        form: { titulo: '', descricao: '', data_inicio: null, data_fim: null, concluido: false },
        checklist: [], mensagens: [], anexos: []
      },
      progressAnim: 0,
      novoChecklist: '',
      chatTexto: '',
      overlayOk: false,

      confirm: { aberto: false, titulo: '', texto: '', onConfirm: () => {} },
      toast: { mostrar: false, texto: '' },

      // membros
      membersModalOpen: false,
      members: [],
      newMember: { name: '', email: '', role: 'editor' },
    }
  },
  computed: {
    iniciais () {
      const n = (this.$page?.props?.auth?.user?.name || 'EU').trim().split(/\s+/).map(p => p[0] || '').join('').toUpperCase()
      return (n || 'EU').slice(0, 2)
    },
    listasOrdenadas () { return [...(this.listas || [])].sort((a,b)=> (a.ordem??0)-(b.ordem??0)) },

    // KPIs respeitando filtros/busca
    stats () {
      const termo = (this.searchTerm || '').toLowerCase()
      let total = 0, concluidos = 0

      for (const l of (this.listas || [])) {
        let cards = (l.cards || [])
        if (this.filtroStatus === 'pendentes') cards = cards.filter(c => !c.concluido)
        if (this.filtroStatus === 'concluidos') cards = cards.filter(c => !!c.concluido)
        if (termo) {
          cards = cards.filter(c =>
            (c.titulo || '').toLowerCase().includes(termo) ||
            (c.descricao || '').toLowerCase().includes(termo)
          )
        }
        total += cards.length
        concluidos += cards.filter(c => !!c.concluido).length
      }
      const pendentes = total - concluidos
      const progresso = total ? Math.round((concluidos / total) * 100) : 0
      return { total, concluidos, pendentes, progresso }
    },

    checklistPercent () {
      const t = this.cardModal.checklist.length; if (!t) return 0
      const f = this.cardModal.checklist.filter(i => !!i.feito).length
      return Math.round((f / t) * 100)
    },
    feitos () { return this.cardModal.checklist.filter(i => i.feito).length },
    totalChecklist () { return this.cardModal.checklist.length }
  },
  watch: { checklistPercent (p){ this.progressAnim = p } },
  mounted () {
    // Se vier via Inertia, usa direto; senão, busca do backend
    if (Array.isArray(this.projeto?.listas) && this.projeto.listas.length) {
      this.listas = this.projeto.listas.map(l => ({
        ...l, _novoTitulo:'', _novaDescricao:'', _editando:false, _novoNome:l.nome
      }))
      this.$nextTick(this.initDrag)
    } else {
      this.fetchProjeto()
    }

    if (!window.confetti) {
      const s = document.createElement('script')
      s.src = 'https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js'
      document.head.appendChild(s)
    }
  },
  beforeUnmount () {
    // destrói quaisquer instâncias remanescentes de Sortable
    Object.values(this.listaRefs || {}).forEach(node => {
      const el = node?.$el ? node.$el : node
      if (el && el._sortable) {
        try { el._sortable.destroy() } catch {}
        el._sortable = null
      }
    })
  },
  methods: {
    async fetchProjeto () {
      try {
        const { data } = await axios.get(`/api/projetos/${this.projeto.id}`)
        const raw = data?.projeto?.listas || data?.listas || []
        this.listas = (raw || []).map(l => ({
          ...l, _novoTitulo:'', _novaDescricao:'', _editando:false, _novoNome:l.nome
        }))
        this.$nextTick(this.initDrag)
      } catch (e) { console.error('Falha ao carregar projeto', e) }
    },

    showToast (texto, ms=1800){ this.toast.texto = texto; this.toast.mostrar = true; setTimeout(()=>this.toast.mostrar=false, ms) },

    // Filtro (status + busca) aplicado por lista
    cardsFiltrados (lista) {
      const termo = (this.searchTerm || '').toLowerCase()
      return (lista.cards || [])
        .filter(card => {
          if (this.filtroStatus === 'pendentes') return !card.concluido
          if (this.filtroStatus === 'concluidos') return !!card.concluido
          return true
        })
        .filter(card => {
          if (!termo) return true
          return (card.titulo || '').toLowerCase().includes(termo) ||
                 (card.descricao || '').toLowerCase().includes(termo)
        })
    },

    // DnD — com TransitionGroup: desembrulha $el, recria Sortable com segurança
    setListaRef (el, id){
      if (!el) return
      const node = el.$el ? el.$el : el
      if (!node || node.nodeType !== 1) return

      node.dataset.listaId = id
      this.listaRefs[id] = node

      // destrói sortable anterior (se houver)
      if (node._sortable) { try { node._sortable.destroy() } catch {} }

      // cria novo
      node._sortable = new Sortable(node,{
        group:'kanban',
        animation:150,
        ghostClass: 'drag-ghost',
        chosenClass: 'drag-chosen',
        forceFallback: false,
        onEnd: (evt)=>{
          const cardId = Number(evt.item?.dataset?.id)
          const novaListaId = Number(evt.to?.dataset?.listaId)
          // ignora nós do transition-group; considera só elementos com data-id
          const filhos = Array.from(evt.to.children).filter(n => n.nodeType === 1 && n.hasAttribute('data-id'))
          const novaOrdem = filhos.indexOf(evt.item)
          if (!cardId || !novaListaId || novaOrdem < 0) return
          this.persistirMovimento(cardId, novaListaId, novaOrdem, evt)
        }
      })
    },
    initDrag () {
      // reata o Sortable nos nós já montados (útil após criar/excluir listas)
      Object.entries(this.listaRefs || {}).forEach(([id, node]) => {
        const el = node?.$el ? node.$el : node
        if (!el || el.nodeType !== 1) return
        el.dataset.listaId = id
        if (!el._sortable) this.setListaRef(el, Number(id))
      })
    },
    async persistirMovimento (cardId, novaListaId, novaOrdem, evt){
      try{
        await axios.post(`/api/cards/${cardId}/mover`, {
          lista_id: novaListaId,
          ordem:    novaOrdem     // <= nome correto
        })
        const origemId = Number(evt.from.dataset.listaId)
        const destinoId= Number(evt.to.dataset.listaId)
        const origem = this.listas.find(l=>l.id===origemId)
        const destino= this.listas.find(l=>l.id===destinoId)
        const idx = origem.cards.findIndex(c=>c.id===cardId)
        const [card] = origem.cards.splice(idx,1)
        destino.cards.splice(novaOrdem,0,card)
      }catch(e){ console.error(e); this.showToast('Não foi possível mover o card') }
    },

    // Listas
    cancelarLista(){ this.criandoLista=false; this.novaLista={nome:''} },
    async salvarLista(){
      if(!this.novaLista.nome?.trim()) return
      this.salvando=true
      try{
        const {data} = await axios.post('/api/listas',{ projeto_id:this.projeto.id, nome:this.novaLista.nome.trim() })
        this.listas.push({...data, cards:[], _novoTitulo:'', _novaDescricao:'', _editando:false, _novoNome:data.nome})
        this.cancelarLista(); this.$nextTick(this.initDrag); this.showToast('Lista criada!')
      }catch(e){ console.error(e); this.showToast('Erro ao criar lista') }
      finally{ this.salvando=false }
    },
    iniciarEdicaoLista(l){ l._editando=true; l._novoNome=l.nome },
    async salvarEdicaoLista(l){
      if(!l._editando) return
      const nome=(l._novoNome||'').trim(); l._editando=false; if(!nome||nome===l.nome) return
      try{ await axios.put(`/api/listas/${l.id}`,{nome}); l.nome=nome; this.showToast('Lista renomeada!') }
      catch(e){ console.error(e); this.showToast('Erro ao renomear lista') }
    },
    confirmExcluirLista(l){
      this.confirm = {
        aberto:true, titulo:'Excluir lista', texto:'Excluir esta lista e seus cards?',
        onConfirm: async ()=>{
          this.confirm.aberto=false
          try{
            await axios.delete(`/api/listas/${l.id}`)
            this.listas=this.listas.filter(x=>x.id!==l.id)
            this.$nextTick(this.initDrag)
            this.showToast('Lista excluída')
          }catch{ this.showToast('Não foi possível excluir a lista') }
        }
      }
    },
    

    // Cards
    async criarCard(l){
      const titulo=(l._novoTitulo||'').trim(); if(!titulo) return
      this.salvando=true
      try{
        const {data}=await axios.post('/api/cards',{ lista_id:l.id, titulo, descricao:(l._novaDescricao||'').trim()||null })
        l.cards.push(data); l._novoTitulo=''; l._novaDescricao=''; this.showToast('Card criado!')
      }catch(e){ console.error(e); this.showToast('Erro ao criar card') }
      finally{ this.salvando=false }
    },

    async addMember() {
  if (!this.newMember.name?.trim() || !this.newMember.email?.trim()) return
  try {
    const { data } = await axios.post(`/api/projetos/${this.projeto.id}/membros`, this.newMember)
    this.members.push(data)
    this.newMember = { name: '', email: '', role: 'editor' }
    this.showToast('Membro adicionado!')
  } catch (e) {
    this.showToast('Erro ao adicionar membro')
  }
},

async removeMember(i) {
  const membro = this.members[i]
  try {
    await axios.delete(`/api/projetos/${this.projeto.id}/membros/${membro.id}`)
    this.members.splice(i, 1)
    this.showToast('Membro removido!')
  } catch (e) {
    this.showToast('Erro ao remover membro')
  }
},

async alterarRole(membro) {
  try {
    await axios.put(`/api/projetos/${this.projeto.id}/membros/${membro.id}`, { role: membro.role })
    this.showToast('Papel alterado!')
  } catch (e) {
    this.showToast('Erro ao alterar papel')
  }
},
    abrirCard(lista, card){
      this.cardModal.aberto=true
      this.cardModal.listaId=lista.id
      this.cardModal.cardId=card.id
      this.cardModal.form={
        titulo:card.titulo, descricao:card.descricao||'',
        data_inicio:card.data_inicio||null, data_fim:card.data_fim||null, concluido:!!card.concluido
      }
      this.cardModal.checklist=[]; this.cardModal.mensagens=[]; this.cardModal.anexos=[]
      this.novoChecklist=''; this.chatTexto=''
      this.carregarChecklist(); this.carregarMensagens(); this.carregarAnexos()
      this.$nextTick(()=> this.progressAnim=this.checklistPercent)
    },
    fecharCard(){ this.cardModal.aberto=false },
    async salvarEFechar(){ await this.salvarCard(); this.fecharCard() },
    refletirTituloNoTile(){
      const l=this.listas.find(x=>x.id===this.cardModal.listaId)
      const c=l?.cards.find(x=>x.id===this.cardModal.cardId)
      if(c) c.titulo = this.cardModal.form.titulo
    },
    async salvarCard(){
      try{
        await axios.put(`/api/cards/${this.cardModal.cardId}`,{
          titulo:this.cardModal.form.titulo?.trim(),
          descricao:this.cardModal.form.descricao?.trim()||null,
          data_inicio:this.cardModal.form.data_inicio||null,
          data_fim:this.cardModal.form.data_fim||null,
          concluido:this.cardModal.form.concluido?1:0
        })
        this.showToast('Card salvo!')
      }catch(e){ console.error(e); this.showToast('Erro ao salvar card') }
    },
    async toggleConcluir(){
      await this.salvarCard()
      if(this.cardModal.form.concluido){
        try{ this.$refs.audioRef?.play?.().catch(()=>{}) }catch{}
        this.overlayOk=true
        const end=Date.now()+1200
        const frame=()=>{ if(window.confetti){ window.confetti({particleCount:5,angle:60,spread:55,origin:{x:0}})
                          window.confetti({particleCount:5,angle:120,spread:55,origin:{x:1}}) }
                          if(Date.now()<end) requestAnimationFrame(frame) }
        frame()
        setTimeout(()=> this.overlayOk=false, 900)
        const l=this.listas.find(x=>x.id===this.cardModal.listaId)
        const c=l?.cards.find(x=>x.id===this.cardModal.cardId)
        if(c) c.concluido = 1
      }
    },
    excluirCard(){
      this.confirm = {
        aberto:true, titulo:'Excluir card', texto:'Tem certeza que deseja excluir este card?',
        onConfirm: async ()=>{
          this.confirm.aberto=false
          try{
            await axios.delete(`/api/cards/${this.cardModal.cardId}`)
            const l=this.listas.find(x=>x.id===this.cardModal.listaId)
            if(l) l.cards=l.cards.filter(c=>c.id!==this.cardModal.cardId)
            this.fecharCard(); this.showToast('Card excluído')
          }catch{ this.showToast('Não foi possível excluir o card') }
        }
      }
    },

    // Checklist
    async carregarChecklist(){
      try{
        const {data}=await axios.get(`/api/cards/${this.cardModal.cardId}/checklist`)
        this.cardModal.checklist=(data||[]).map(i=>({ id:i.id, texto:i.texto, feito: !!(i.feito ?? i.concluido) }))
        this.progressAnim=this.checklistPercent
      }catch(e){ console.error(e) }
    },
    async adicionarChecklist(){
      const texto=(this.novoChecklist||'').trim(); if(!texto) return
      try{
        const {data}=await axios.post(`/api/cards/${this.cardModal.cardId}/checklist`,{ texto })
        this.cardModal.checklist.push({ id:data.id, texto:data.texto, feito: !!(data.feito ?? data.concluido) })
        this.novoChecklist=''; this.progressAnim=this.checklistPercent; this.showToast('Item adicionado')
      }catch(e){ console.error(e); this.showToast('Erro ao adicionar item') }
    },
    async salvarChecklist(item){
      if(!item.id) return
      try{
        await axios.put(`/api/checklist/${item.id}`,{
          texto:item.texto?.trim()||'',
          concluido: item.feito ? 1 : 0
        })
        this.progressAnim=this.checklistPercent
      }catch(e){ console.error(e) }
    },
    async removerChecklist(item){
      if(!item.id){ this.cardModal.checklist=this.cardModal.checklist.filter(i=>i!==item); return }
      try{
        await axios.delete(`/api/checklist/${item.id}`)
        this.cardModal.checklist=this.cardModal.checklist.filter(i=>i.id!==item.id)
        this.progressAnim=this.checklistPercent
      }catch(e){ console.error(e) }
    },

    // Chat
    async carregarMensagens(){
      try{
        const {data}=await axios.get(`/api/cards/${this.cardModal.cardId}/mensagens`)
        this.cardModal.mensagens=Array.isArray(data)?data:[]
        this.$nextTick(()=>{ const b=this.$refs.chatBox; if(b) b.scrollTop=b.scrollHeight })
      }catch(e){ console.error(e) }
    },
    async enviarMensagem(){
      const txt=(this.chatTexto||'').trim(); if(!txt) return
      try{
        await axios.post(`/api/cards/${this.cardModal.cardId}/mensagens`,{ mensagem: txt })
        this.chatTexto=''; this.carregarMensagens()
      }catch(e){ console.error(e); this.showToast('Não foi possível enviar a mensagem') }
    },

    // Anexos
    async carregarAnexos(){
      try{
        const {data}=await axios.get(`/api/cards/${this.cardModal.cardId}/anexos`)
        this.cardModal.anexos = Array.isArray(data) ? data : []
      }catch(e){ console.error(e) }
    },
    async uploadAnexos(e){
      const files = Array.from(e.target.files || [])
      if (!files.length) return
      const fd = new FormData()
      files.forEach(f => fd.append('arquivos[]', f))
      try{
        const {data}=await axios.post(`/api/cards/${this.cardModal.cardId}/anexos`, fd, {
          headers:{ 'Content-Type':'multipart/form-data' }
        })
        const novos = Array.isArray(data) ? data : [data]
        this.cardModal.anexos = [...this.cardModal.anexos, ...novos]
        this.showToast('Anexo(s) enviado(s)!')
        e.target.value = '' // reset input
      }catch(err){
        console.error(err); this.showToast('Falha ao anexar arquivo(s)')
      }
    },
    async removerAnexo(anexo){
      try{
        await axios.delete(`/api/anexos/${anexo.id}`)
        this.cardModal.anexos = this.cardModal.anexos.filter(a => a.id !== anexo.id)
      }catch(e){ console.error(e); this.showToast('Não foi possível remover o anexo') }
    },
    baixarAnexo(anexo){
      const url = anexo.url || anexo.link || anexo.download_url
      if (url) window.open(url, '_blank')
      else this.showToast('URL de download indisponível')
    },

    // Toolbar do chat
    wrapSelection (pre, pos){
      const ta = this.$refs.chatInputRef; if(!ta) return
      const start = ta.selectionStart ?? 0, end = ta.selectionEnd ?? 0
      const val = this.chatTexto || ''
      this.chatTexto = val.slice(0,start) + pre + val.slice(start,end) + pos + val.slice(end)
      this.$nextTick(()=>{ ta.focus(); ta.selectionStart = start+pre.length; ta.selectionEnd = end+pre.length })
    },
    insertAt (txt){
      const ta = this.$refs.chatInputRef; if(!ta) return
      const pos = ta.selectionStart ?? (this.chatTexto||'').length
      const v = this.chatTexto || ''
      this.chatTexto = v.slice(0,pos) + txt + v.slice(pos)
      this.$nextTick(()=>{ ta.focus(); ta.selectionStart = ta.selectionEnd = pos + txt.length })
    },

    // Utils
    formatBytes (bytes){
      if (bytes === undefined || bytes === null) return ''
      const sizes = ['B','KB','MB','GB','TB']
      const i = Math.max(0, Math.floor(Math.log(bytes || 1) / Math.log(1024)))
      return `${(bytes / Math.pow(1024, i)).toFixed(i ? 1 : 0)} ${sizes[i]}`
    },
    formatDate (d){
      if (!d) return ''
      try { return new Date(d).toLocaleString() } catch { return d }
    },
    async carregarMembros() {
      try {
        const { data } = await axios.get(`/api/projetos/${this.projeto.id}/membros`)
        this.members = Array.isArray(data) ? data : []
      } catch (e) {
        this.showToast('Erro ao carregar membros')
      }
    },
    abrirModalMembros() {
      this.membersModalOpen = true
      this.carregarMembros()
    }
  }
  
}
  </script>

<style scoped>
/* clamp + fades */
.line-clamp-3{-webkit-line-clamp:3;-webkit-box-orient:vertical;display:-webkit-box;overflow:hidden}
.fade-enter-active,.fade-leave-active{transition:opacity .2s ease}
.fade-enter-from,.fade-leave-to{opacity:0}

/* KPIs */
.stats-card{
  background: linear-gradient(135deg, rgba(8,145,178,.06) 0%, rgba(177,46,255,.06) 100%);
  border: 1px solid rgba(8,145,178,.12);
}
.stats-card:hover{
  background: linear-gradient(135deg, rgba(8,145,178,.12) 0%, rgba(177,46,255,.12) 100%);
  border-color: rgba(8,145,178,.25);
}

/* Animações dos cards */
.cardlist-enter-active, .cardlist-leave-active { transition: all .18s ease; }
.cardlist-enter-from, .cardlist-leave-to { opacity: 0; transform: translateY(4px); }
.cardlist-move { transition: transform .18s ease; }

/* feedback do drag */
.drag-ghost { opacity:.5; }
.drag-chosen { transform: rotate(1deg); }

/* pulsar do indicador e pop do check */
.pulse-animation { animation: pulse 2s cubic-bezier(.4,0,.6,1) infinite; }
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
.pop { animation: pop .22s ease; }
@keyframes pop { 0%{transform:scale(.7);opacity:.4} 100%{transform:scale(1);opacity:1} }

</style>
