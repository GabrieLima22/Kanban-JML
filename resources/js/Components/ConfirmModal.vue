<template>
  <div class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-[var(--surface)] border border-[var(--border)] rounded-2xl p-6 w-full max-w-sm shadow-2xl">
      <h3 class="text-lg font-semibold mb-3 text-[var(--fg)]">{{ titulo }}</h3>
      <p class="text-sm text-[var(--muted)] mb-6">{{ texto }}</p>
      <div class="flex justify-end gap-3">
        <button 
          class="px-4 py-2.5 border border-[var(--border)] rounded-xl text-[var(--fg)] hover:bg-[var(--hover)] transition-colors"
          @click="$emit('cancelar')"
        >
          Cancelar
        </button>
        <button 
          class="px-4 py-2.5 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl font-medium hover:from-red-600 hover:to-red-700 transition-all shadow-lg hover:shadow-xl"
          @click="$emit('confirmar')"
        >
          Confirmar
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ConfirmModal',
  props: {
    titulo: {
      type: String,
      required: true
    },
    texto: {
      type: String,
      required: true
    }
  },
  emits: ['confirmar', 'cancelar']
}
</script>
