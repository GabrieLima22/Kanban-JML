<template>
  <div class="w-80 bg-white rounded-lg p-4 shadow">
    <h2 class="font-semibold mb-2">{{ lista.nome }}</h2>
    <ul class="space-y-2 mb-4">
      <li v-for="card in lista.cards" :key="card.id"
          class="p-2 bg-gray-100 rounded">{{ card.titulo }}</li>
    </ul>
    <!-- Só para teste, ainda sem lógica de adicionar -->
  </div>
</template>

<script>
export default {
  props: {
    lista: Object
  }
}
</script>
