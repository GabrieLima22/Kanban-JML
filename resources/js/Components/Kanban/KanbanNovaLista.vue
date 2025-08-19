<template>
  <section class="flex items-start">
    <div
      v-if="!criando"
      class="border-2 border-dashed border-blue-400 hover:border-blue-600 bg-white rounded-2xl w-64 p-4 text-blue-600 font-medium flex justify-center items-center hover:bg-blue-50 transition cursor-pointer"
      @click="iniciarCriacao"
    >
      + Adicionar Lista
    </div>

    <form
      v-else
      class="bg-white/80 backdrop-blur border border-blue-300 rounded-2xl p-4 w-64 flex flex-col gap-2 shadow"
      @submit.prevent="salvarLista"
    >
      <input
        v-model="novaLista.nome"
        maxlength="255"
        placeholder="Nome da lista"
        class="p-2 border rounded text-sm focus:ring-2 focus:ring-blue-400 bg-white"
        autofocus
      />
      <div class="flex justify-end gap-2">
        <button
          type="button"
          class="text-red-500 text-sm hover:underline"
          @click="cancelarCriacao"
        >
          Cancelar
        </button>
        <button
          type="submit"
          class="bg-blue-600 text-white px-4 py-1 rounded hover:bg-blue-700 text-sm disabled:opacity-60"
          :disabled="!novaLista.nome?.trim() || salvando"
        >
          Salvar
        </button>
      </div>
    </form>
  </section>
</template>

<script>
export default {
  name: 'KanbanNovaLista',
  props: {
    salvando: {
      type: Boolean,
      default: false
    }
  },
  emits: ['criarLista'],
  
  data() {
    return {
      criando: false,
      novaLista: { nome: '' }
    }
  },
  
  methods: {
    iniciarCriacao() {
      this.criando = true
      this.novaLista.nome = ''
    },
    
    cancelarCriacao() {
      this.criando = false
      this.novaLista.nome = ''
    },
    
    async salvarLista() {
      const nome = (this.novaLista.nome || '').trim()
      if (!nome) return
      
      this.$emit('criarLista', nome)
      this.cancelarCriacao()
    }
  }
}
</script>
