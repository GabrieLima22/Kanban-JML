import { ref, onBeforeUnmount } from 'vue'
import Sortable from 'sortablejs'

export function useDragAndDrop() {
  // Estado
  const listaRefs = ref({})
  const sortableInstances = ref({})

  // Métodos
  const setListaRef = (el, listaId) => {
    if (!el) return
    
    const node = el.$el ? el.$el : el
    if (!node || node.nodeType !== 1) return

    // Evita loops de atualização: só altera o ref se mudou
    if (listaRefs.value[listaId] === node) {
      return
    }

    node.dataset.listaId = listaId
    listaRefs.value[listaId] = node

    // Destrói instância anterior se existir
    if (sortableInstances.value[listaId]) {
      try {
        sortableInstances.value[listaId].destroy()
      } catch {}
    }

    // Cria nova instância do Sortable
    sortableInstances.value[listaId] = new Sortable(node, {
      group: 'kanban',
      animation: 150,
      draggable: '[data-id]',
      ghostClass: 'drag-ghost',
      chosenClass: 'drag-chosen',
      forceFallback: false,
      onEnd: (evt) => {
        const cardId = Number(evt.item?.dataset?.id)
        const novaListaId = Number(evt.to?.dataset?.listaId)
        
        // Ignora nós do transition-group, considera só elementos com data-id
        const filhos = Array.from(evt.to.children)
          .filter(n => n.nodeType === 1 && n.hasAttribute('data-id'))
        
        const novaOrdem = filhos.indexOf(evt.item)
        
        if (!cardId || !novaListaId || novaOrdem < 0) return
        
        // Emite evento para o componente pai
        const evento = {
          cardId,
          novaListaId,
          novaOrdem,
          evt
        }
        
        // Dispara evento customizado
        node.dispatchEvent(new CustomEvent('card-movido', { detail: evento, bubbles: true, composed: true }))
      }
    })
  }

  const inicializarDragAndDrop = () => {
    // Reata o Sortable nos nós já montados
    Object.entries(listaRefs.value).forEach(([id, node]) => {
      const el = node?.$el ? node.$el : node
      if (!el || el.nodeType !== 1) return
      
      el.dataset.listaId = id
      if (!sortableInstances.value[id]) {
        setListaRef(el, Number(id))
      }
    })
  }

  const destruirInstancias = () => {
    Object.values(sortableInstances.value).forEach(instance => {
      if (instance && typeof instance.destroy === 'function') {
        try {
          instance.destroy()
        } catch {}
      }
    })
    sortableInstances.value = {}
  }

  const limparRefs = () => {
    listaRefs.value = {}
  }

  // Cleanup automático
  onBeforeUnmount(() => {
    destruirInstancias()
    limparRefs()
  })

  // Retorno
  return {
    // Estado
    listaRefs,
    sortableInstances,
    
    // Métodos
    setListaRef,
    inicializarDragAndDrop,
    destruirInstancias,
    limparRefs
  }
}
