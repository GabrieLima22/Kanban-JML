<template>
  <transition name="fade">
    <div class="fixed inset-0 bg-black/60 flex items-center justify-center z-50">
      <div class="bg-white/95 rounded-2xl px-8 py-6 text-center shadow-2xl">
        <h2 class="text-2xl font-bold text-emerald-600 mb-2">✅ Tarefa concluída!</h2>
        <p class="text-gray-600">Bom trabalho 🎉</p>
      </div>
    </div>
  </transition>
</template>

<script>
export default {
  name: 'SuccessOverlay',
  emits: ['fechar']
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity .3s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
