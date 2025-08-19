<template>
  <section
    class="rounded-2xl shadow p-4 w-80 min-w-[20rem] bg-white/80 backdrop-blur border"
  >
    <!-- Título + ações -->
    <div class="flex justify-between items-center mb-3 group">
      <div class="flex items-center gap-2">
        <h2
          v-if="!lista._editando"
          class="text-md font-semibold text-gray-900 cursor-pointer"
          @dblclick="iniciarEdicao"
        >
          {{ lista.nome }}
        </h2>
        <input
          v-else
          v-model="lista._novoNome"
          maxlength="255"
          autofocus
          @keyup.enter="salvarEdicao"
          @blur="salvarEdicao"
          class="text-md font-semibold w-full border-b focus:ring-2 focus:ring-blue-400 bg-transparent"
        />
        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">
          {{ cardsFiltrados.length }}
        </span>
      </div>

      <div class="opacity-0 group-hover:opacity-100 transition flex gap-2">
        <button
          title="Renomear"
          @click="iniciarEdicao"
          class="text-blue-600 hover:text-blue-800 p-1"
        >
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15.232 5.232l3.536 3.536M4 20h4l10-10a2.828 2.828 0 10-4-4L4 16v4z"/>
          </svg>
        </button>
        <button
          title="Excluir"
          @click="confirmarExclusao"
          class="text-red-600 hover:text-red-800 p-1"
        >
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-3h4"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Cards -->
    <transition-group
      name="cardlist"
      tag="div"
      class="space-y-2 min-h-[1rem] cards-container"
      :data-lista-id="lista.id"
      :ref="el => setListaRef(el, lista.id)"
    >
      <article
        v-for="card in cardsFiltrados"
        :key="card.id"
        :data-id="card.id"
        :class="[
          'p-3 rounded-xl border shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer group',
          'hover:translate-y-[1px] active:scale-[0.99]',
          card.concluido
            ? 'bg-gradient-to-r from-emerald-100 to-blue-100 border-emerald-200 line-through'
            : 'bg-white hover:bg-gradient-to-r hover:from-slate-50 hover:to-blue-50 border-gray-200 hover:border-blue-300'
        ]"
        @click="$emit('abrirCard', lista, card)"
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
    <form class="mt-4 space-y-2" @submit.prevent="criarCard">
      <input
        v-model="lista._novoTitulo"
        maxlength="255"
        placeholder="Título do cartão"
        class="w-full border p-2 rounded text-sm focus:ring-2 focus:ring-blue-400 bg-white/80"
      />
      <textarea
        v-model="lista._novaDescricao"
        rows="2"
        placeholder="Descrição (opcional)"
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
</template>

<script>
export default {
  name: 'KanbanLista',
  props: {
    lista: {
      type: Object,
      required: true
    },
    cardsFiltrados: {
      type: Array,
      required: true
    },
    salvando: {
      type: Boolean,
      default: false
    }
  },
  emits: ['abrirCard', 'atualizarLista', 'excluirLista', 'criarCard', 'setListaRef'],
  
  methods: {
    iniciarEdicao() {
      this.lista._editando = true
      this.lista._novoNome = this.lista.nome
    },

    async salvarEdicao() {
      if (!this.lista._editando) return
      
      const nome = (this.lista._novoNome || '').trim()
      this.lista._editando = false
      
      if (!nome || nome === this.lista.nome) return
      
      this.$emit('atualizarLista', this.lista.id, { nome })
    },

    confirmarExclusao() {
      this.$emit('excluirLista', this.lista)
    },

    async criarCard() {
      const titulo = (this.lista._novoTitulo || '').trim()
      if (!titulo) return
      
      const dados = {
        titulo,
        descricao: (this.lista._novaDescricao || '').trim() || null
      }
      
      this.$emit('criarCard', this.lista.id, dados)
      
      // Limpa os campos
      this.lista._novoTitulo = ''
      this.lista._novaDescricao = ''
    },

    setListaRef(el, listaId) {
      this.$emit('setListaRef', el, listaId)
    }
  }
}
</script>

<style scoped>
.line-clamp-3 {
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  display: -webkit-box;
  overflow: hidden;
}

.cardlist-enter-active, .cardlist-leave-active {
  transition: all .18s ease;
}

.cardlist-enter-from, .cardlist-leave-to {
  opacity: 0;
  transform: translateY(4px);
}

.cardlist-move {
  transition: transform .18s ease;
}

.pulse-animation {
  animation: pulse 2s cubic-bezier(.4,0,.6,1) infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1 }
  50% { opacity: .5 }
}

.pop {
  animation: pop .22s ease;
}

@keyframes pop {
  0% { transform: scale(.7); opacity: .4 }
  100% { transform: scale(1); opacity: 1 }
}
</style>
