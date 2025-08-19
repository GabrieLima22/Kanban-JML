<template>
  <aside v-if="sidebarOpen" class="w-80 bg-white/70 backdrop-blur border-r flex flex-col">
    <div class="px-6 py-4 border-b">
      <h2 class="text-lg font-semibold text-gray-900">Painel</h2>
    </div>

    <div class="flex-1 overflow-y-auto p-6">
      <!-- KPIs -->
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
          :value="searchTerm"
          @input="$emit('update:searchTerm', $event.target.value)"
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
          :class="filtroStatus === 'todos' ? 'bg-blue-600 text-white border-blue-600' : 'hover:bg-gray-50'"
          @click="$emit('update:filtroStatus', 'todos')"
        >Todos</button>
        <button
          class="px-2 py-1 rounded border"
          :class="filtroStatus === 'pendentes' ? 'bg-blue-600 text-white border-blue-600' : 'hover:bg-gray-50'"
          @click="$emit('update:filtroStatus', 'pendentes')"
        >Pendentes</button>
        <button
          class="px-2 py-1 rounded border"
          :class="filtroStatus === 'concluidos' ? 'bg-blue-600 text-white border-blue-600' : 'hover:bg-gray-50'"
          @click="$emit('update:filtroStatus', 'concluidos')"
        >Concluídos</button>
      </div>
    </div>
  </aside>
</template>

<script>
export default {
  name: 'KanbanSidebar',
  props: {
    sidebarOpen: {
      type: Boolean,
      default: true
    },
    stats: {
      type: Object,
      required: true
    },
    searchTerm: {
      type: String,
      default: ''
    },
    filtroStatus: {
      type: String,
      default: 'todos'
    }
  },
  emits: ['update:searchTerm', 'update:filtroStatus']
}
</script>

<style scoped>
.stats-card {
  background: linear-gradient(135deg, rgba(8,145,178,.06) 0%, rgba(177,46,255,.06) 100%);
  border: 1px solid rgba(8,145,178,.12);
}

.stats-card:hover {
  background: linear-gradient(135deg, rgba(8,145,178,.12) 0%, rgba(177,46,255,.12) 100%);
  border-color: rgba(8,145,178,.25);
}
</style>
