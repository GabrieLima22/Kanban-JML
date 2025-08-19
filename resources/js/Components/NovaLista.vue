<template>
  <div class="w-80 p-4 flex items-center justify-center border-2 border-dashed rounded-lg cursor-pointer"
       @click="criarLista">
    + Nova Lista
  </div>
</template>

<script>
import axios from 'axios'
import { Inertia } from '@inertiajs/inertia'

export default {
  props: { projetoId: Number },
  methods: {
    async criarLista() {
      const nome = prompt('Nome da nova lista:')
      if (!nome) return
      await axios.post('/api/listas', {
        projeto_id: this.projetoId,
        nome
      })
      // recarrega via Inertia
      Inertia.reload()
    }
  }
}
</script>
