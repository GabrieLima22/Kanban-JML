<template>
  <transition name="fade">
    <div
      :class="[
        'fixed bottom-6 right-6 px-4 py-2 rounded-lg shadow-lg text-sm z-50',
        tipoClasses[tipo] || tipoClasses.info
      ]"
    >
      {{ texto }}
    </div>
  </transition>
</template>

<script>
export default {
  name: 'Toast',
  props: {
    texto: {
      type: String,
      required: true
    },
    tipo: {
      type: String,
      default: 'info',
      validator: (value) => ['success', 'error', 'warning', 'info'].includes(value)
    }
  },
  
  computed: {
    tipoClasses() {
      return {
        success: 'bg-emerald-600 text-white',
        error: 'bg-red-600 text-white',
        warning: 'bg-amber-600 text-white',
        info: 'bg-blue-600 text-white'
      }
    }
  }
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity .2s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
