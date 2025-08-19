import { ref, computed } from 'vue'
import axios from 'axios'

export function useKanban(projetoId) {
  // Estado reativo
  const listas = ref([])
  const loading = ref(false)
  const error = ref(null)

  // Computed properties
  const listasOrdenadas = computed(() => 
    [...listas.value].sort((a, b) => (a.ordem ?? 0) - (b.ordem ?? 0))
  )

  const totalCards = computed(() => 
    listas.value.reduce((total, lista) => total + (lista.cards?.length || 0), 0)
  )

  const cardsConcluidos = computed(() => 
    listas.value.reduce((total, lista) => 
      total + (lista.cards?.filter(card => card.concluido)?.length || 0), 0
    )
  )

  const progresso = computed(() => 
    totalCards.value ? Math.round((cardsConcluidos.value / totalCards.value) * 100) : 0
  )

  // Métodos para listas
  const criarLista = async (nome) => {
    try {
      loading.value = true
      const { data } = await axios.post('/api/listas', { 
        projeto_id: projetoId, 
        nome: nome.trim() 
      })
      
      const novaLista = {
        ...data,
        cards: [],
        _novoTitulo: '',
        _novaDescricao: '',
        _editando: false,
        _novoNome: data.nome
      }
      
      listas.value.push(novaLista)
      return { success: true, data: novaLista }
    } catch (err) {
      error.value = 'Erro ao criar lista'
      return { success: false, error: err.message }
    } finally {
      loading.value = false
    }
  }

  const atualizarLista = async (listaId, dados) => {
    try {
      loading.value = true
      const { data } = await axios.put(`/api/listas/${listaId}`, dados)
      
      const lista = listas.value.find(l => l.id === listaId)
      if (lista) {
        Object.assign(lista, data)
      }
      
      return { success: true, data }
    } catch (err) {
      error.value = 'Erro ao atualizar lista'
      return { success: false, error: err.message }
    } finally {
      loading.value = false
    }
  }

  const excluirLista = async (listaId) => {
    try {
      loading.value = true
      await axios.delete(`/api/listas/${listaId}`)
      
      listas.value = listas.value.filter(l => l.id !== listaId)
      return { success: true }
    } catch (err) {
      error.value = 'Erro ao excluir lista'
      return { success: false, error: err.message }
    } finally {
      loading.value = false
    }
  }

  // Métodos para cards
  const criarCard = async (listaId, dados) => {
    try {
      loading.value = true
      const { data } = await axios.post('/api/cards', {
        lista_id: listaId,
        titulo: dados.titulo?.trim(),
        descricao: dados.descricao?.trim() || null
      })
      
      const lista = listas.value.find(l => l.id === listaId)
      if (lista) {
        lista.cards.push(data)
      }
      
      return { success: true, data }
    } catch (err) {
      error.value = 'Erro ao criar card'
      return { success: false, error: err.message }
    } finally {
      loading.value = false
    }
  }

  const atualizarCard = async (cardId, dados) => {
    try {
      loading.value = true
      const { data } = await axios.put(`/api/cards/${cardId}`, dados)
      
      // Atualiza o card em todas as listas
      listas.value.forEach(lista => {
        const card = lista.cards.find(c => c.id === cardId)
        if (card) {
          Object.assign(card, data)
        }
      })
      
      return { success: true, data }
    } catch (err) {
      error.value = 'Erro ao atualizar card'
      return { success: false, error: err.message }
    } finally {
      loading.value = false
    }
  }

  const moverCard = async (cardId, novaListaId, novaOrdem) => {
    try {
      loading.value = true
      await axios.post(`/api/cards/${cardId}/mover`, {
        lista_id: novaListaId,
        nova_ordem: novaOrdem
      })
      
      // Atualiza o estado local
      const card = listas.value
        .flatMap(l => l.cards)
        .find(c => c.id === cardId)
      
      if (card) {
        // Remove da lista original
        listas.value.forEach(lista => {
          lista.cards = lista.cards.filter(c => c.id !== cardId)
        })
        
        // Adiciona na nova lista
        const novaLista = listas.value.find(l => l.id === novaListaId)
        if (novaLista) {
          novaLista.cards.splice(novaOrdem, 0, card)
          card.lista_id = novaListaId
        }
      }
      
      return { success: true }
    } catch (err) {
      error.value = 'Erro ao mover card'
      return { success: false, error: err.message }
    } finally {
      loading.value = false
    }
  }

  const excluirCard = async (cardId) => {
    try {
      loading.value = true
      await axios.delete(`/api/cards/${cardId}`)
      
      // Remove o card de todas as listas
      listas.value.forEach(lista => {
        lista.cards = lista.cards.filter(c => c.id !== cardId)
      })
      
      return { success: true }
    } catch (err) {
      error.value = 'Erro ao excluir card'
      return { success: false, error: err.message }
    } finally {
      loading.value = false
    }
  }

  // Inicialização
  const inicializar = (dadosIniciais) => {
    listas.value = (dadosIniciais || []).map(lista => ({
      ...lista,
      _novoTitulo: '',
      _novaDescricao: '',
      _editando: false,
      _novoNome: lista.nome
    }))
  }

  const limpar = () => {
    listas.value = []
    error.value = null
  }

  return {
    // Estado
    listas,
    loading,
    error,
    
    // Computed
    listasOrdenadas,
    totalCards,
    cardsConcluidos,
    progresso,
    
    // Métodos
    criarLista,
    atualizarLista,
    excluirLista,
    criarCard,
    atualizarCard,
    moverCard,
    excluirCard,
    inicializar,
    limpar
  }
}
