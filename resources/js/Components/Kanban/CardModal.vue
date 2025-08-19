<template>
  <div class="fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div
      :class="[
        'bg-white rounded-xl shadow-2xl w-full max-w-7xl h-[90vh] flex flex-col overflow-hidden border',
        modal.form.concluido ? 'ring-4 ring-emerald-400' : ''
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
            @click="$emit('salvar-e-fechar')"
            class="px-4 py-2 rounded-lg text-white font-medium shadow
                   bg-gradient-to-r from-[#7C3AED] to-[#06B6D4] hover:opacity-95"
          >
            Salvar e fechar
          </button>
          <button @click="$emit('fechar')" class="px-3 py-2 rounded-lg border hover:bg-gray-100">Fechar</button>
        </div>
      </header>

      <!-- Corpo -->
      <div class="flex-1 flex overflow-hidden">
        <!-- Coluna principal -->
        <main class="flex-1 p-6 overflow-y-auto space-y-6">
          <!-- Título -->
          <section>
            <input
              v-model="modal.form.titulo"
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
              v-model="modal.form.descricao"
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
                <input type="date" v-model="modal.form.data_inicio" class="border p-2 rounded w-full"/>
              </div>
              <div>
                <label class="text-sm font-medium text-gray-600">Data de término</label>
                <input type="date" v-model="modal.form.data_fim" class="border p-2 rounded w-full"/>
              </div>
            </div>
          </section>

          <!-- Concluído -->
          <section>
            <label class="flex items-center gap-3 p-4 bg-gradient-to-r from-emerald-50 to-blue-50 rounded-lg border">
              <input type="checkbox" v-model="modal.form.concluido" class="h-4 w-4 accent-emerald-600"/>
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
                v-for="item in modal.checklist" :key="item.id || item._tmp"
                class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border group"
              >
                <input type="checkbox" v-model="item.feito" @change="$emit('salvar-checklist', item)" class="h-4 w-4 accent-emerald-600"/>
                <input
                  v-model="item.texto" @blur="$emit('salvar-checklist', item)"
                  class="flex-1 border-0 bg-transparent focus:ring-0 px-0"
                  placeholder="Item da checklist..."
                />
                <button
                  class="opacity-0 group-hover:opacity-100 text-gray-500 hover:text-red-600"
                  @click="$emit('remover-checklist', item)"
                >×</button>
              </div>
            </div>

            <div class="flex gap-2">
              <input
                :value="novoChecklist"
                @input="$emit('update:novo-checklist', $event.target.value)"
                placeholder="Adicionar item..."
                class="border rounded p-2 flex-1"
                @keyup.enter="$emit('adicionar-checklist')"
              />
              <button class="px-3 rounded bg-emerald-600 text-white hover:bg-emerald-700" @click="$emit('adicionar-checklist')">+</button>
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
                  @change="handleFileUpload"
                >
                Anexar Arquivo
              </label>
            </div>

            <div v-if="modal.anexos.length" class="grid gap-2">
              <div
                v-for="anexo in modal.anexos" :key="anexo.id || anexo._tmp"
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
                    @click="$emit('baixar-anexo', anexo)"
                  >Baixar</button>
                  <button
                    class="text-red-600 hover:text-red-800 text-sm font-medium px-3 py-1 rounded-lg hover:bg-red-50"
                    @click="$emit('remover-anexo', anexo)"
                  >Remover</button>
                </div>
              </div>
            </div>
          </section>

          <!-- Ações secundárias -->
          <section class="pt-4 border-t">
            <button @click="$emit('excluir')" class="px-3 py-2 rounded border hover:border-red-400 hover:text-red-600">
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
              <button class="text-sm text-blue-600 hover:underline" @click="$emit('atualizar-mensagens')">Atualizar</button>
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
              v-for="(m, i) in modal.mensagens" :key="i"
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
                ref="chatInputRef"
                :value="chatTexto"
                @input="$emit('update:chat-texto', $event.target.value)"
                @keyup.enter.exact="$emit('enviar-mensagem')"
                @keydown.enter.shift.stop
                placeholder="Digite uma mensagem... (Enter envia, Shift+Enter quebra linha)"
                class="flex-1 p-2 rounded border min-h-[46px] max-h-40"
              ></textarea>
              <button
                @click="$emit('enviar-mensagem')"
                class="px-4 rounded bg-gradient-to-r from-[#7C3AED] to-[#06B6D4] text-white hover:opacity-95"
              >
                Enviar
              </button>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CardModal',
  props: {
    modal: {
      type: Object,
      required: true
    },
    progressAnim: {
      type: Number,
      default: 0
    },
    novoChecklist: {
      type: String,
      default: ''
    },
    chatTexto: {
      type: String,
      default: ''
    },
    feitos: {
      type: Number,
      default: 0
    },
    totalChecklist: {
      type: Number,
      default: 0
    }
  },
  emits: [
    'fechar', 'salvar', 'salvar-e-fechar', 'excluir',
    'adicionar-checklist', 'salvar-checklist', 'remover-checklist',
    'enviar-mensagem', 'upload-anexos', 'remover-anexo', 'baixar-anexo',
    'update:novo-checklist', 'update:chat-texto', 'atualizar-mensagens'
  ],
  
  data() {
    return {
      chatBox: null,
      chatInputRef: null
    }
  },
  
  methods: {
    handleFileUpload(event) {
      const files = Array.from(event.target.files || [])
      if (files.length) {
        this.$emit('upload-anexos', files)
        event.target.value = '' // reset input
      }
    },
    
    wrapSelection(pre, pos) {
      const ta = this.$refs.chatInputRef
      if (!ta) return
      
      const start = ta.selectionStart ?? 0
      const end = ta.selectionEnd ?? 0
      const val = this.chatTexto || ''
      
      this.$emit('update:chat-texto', 
        val.slice(0, start) + pre + val.slice(start, end) + pos + val.slice(end)
      )
      
      this.$nextTick(() => {
        ta.focus()
        ta.selectionStart = start + pre.length
        ta.selectionEnd = end + pre.length
      })
    },
    
    insertAt(txt) {
      const ta = this.$refs.chatInputRef
      if (!ta) return
      
      const pos = ta.selectionStart ?? (this.chatTexto || '').length
      const v = this.chatTexto || ''
      
      this.$emit('update:chat-texto', v.slice(0, pos) + txt + v.slice(pos))
      
      this.$nextTick(() => {
        ta.focus()
        ta.selectionStart = ta.selectionEnd = pos + txt.length
      })
    },
    
    formatBytes(bytes) {
      if (bytes === undefined || bytes === null) return ''
      const sizes = ['B', 'KB', 'MB', 'GB', 'TB']
      const i = Math.max(0, Math.floor(Math.log(bytes || 1) / Math.log(1024)))
      return `${(bytes / Math.pow(1024, i)).toFixed(i ? 1 : 0)} ${sizes[i]}`
    },
    
    formatDate(date) {
      if (!date) return ''
      try {
        return new Date(date).toLocaleString()
      } catch {
        return date
      }
    }
  }
}
</script>
