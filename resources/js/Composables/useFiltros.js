import { ref, computed } from 'vue'

export function useFiltros() {
  // Estado
  const filtroStatus = ref('todos') // 'todos' | 'pendentes' | 'concluidos'
  const searchTerm = ref('')

  // Métodos
  const aplicarFiltros = (listas) => {
    const termo = searchTerm.value.toLowerCase()
    const status = filtroStatus.value

    return listas.map(lista => ({
      ...lista,
      cards: (lista.cards || []).filter(card => {
        // Filtro por status
        if (status === 'pendentes' && card.concluido) return false
        if (status === 'concluidos' && !card.concluido) return false
        
        // Filtro por busca
        if (termo) {
          const titulo = (card.titulo || '').toLowerCase()
          const descricao = (card.descricao || '').toLowerCase()
          if (!titulo.includes(termo) && !descricao.includes(termo)) {
            return false
          }
        }
        
        return true
      })
    }))
  }

  const estatisticas = computed(() => {
    return (listas) => {
      const termo = searchTerm.value.toLowerCase()
      let total = 0
      let concluidos = 0

      for (const lista of listas) {
        let cards = lista.cards || []
        
        // Aplica filtro de status
        if (filtroStatus.value === 'pendentes') {
          cards = cards.filter(c => !c.concluido)
        } else if (filtroStatus.value === 'concluidos') {
          cards = cards.filter(c => c.concluido)
        }
        
        // Aplica filtro de busca
        if (termo) {
          cards = cards.filter(c =>
            (c.titulo || '').toLowerCase().includes(termo) ||
            (c.descricao || '').toLowerCase().includes(termo)
          )
        }
        
        total += cards.length
        concluidos += cards.filter(c => c.concluido).length
      }

      const pendentes = total - concluidos
      const progresso = total ? Math.round((concluidos / total) * 100) : 0

      return { total, concluidos, pendentes, progresso }
    }
  })

  const limparFiltros = () => {
    filtroStatus.value = 'todos'
    searchTerm.value = ''
  }

  const setFiltroStatus = (status) => {
    if (['todos', 'pendentes', 'concluidos'].includes(status)) {
      filtroStatus.value = status
    }
  }

  const setSearchTerm = (termo) => {
    searchTerm.value = termo || ''
  }

  // Retorno
  return {
    // Estado
    filtroStatus,
    searchTerm,
    
    // Computed
    estatisticas,
    
    // Métodos
    aplicarFiltros,
    limparFiltros,
    setFiltroStatus,
    setSearchTerm
  }
}

