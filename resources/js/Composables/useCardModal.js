import { ref, computed } from 'vue'
import axios from 'axios'

export function useCardModal() {
  const modal = ref({
    aberto: false,
    listaId: null,
    cardId: null,
    form: {
      titulo: '',
      descricao: '',
      data_inicio: null,
      data_fim: null,
      concluido: false
    },
    checklist: [],
    mensagens: [],
    anexos: []
  })

  const progressAnim = ref(0)
  const novoChecklist = ref('')
  const chatTexto = ref('')

  // Computed properties
  const checklistPercent = computed(() => {
    const total = modal.value.checklist.length
    if (!total) return 0
    const feitos = modal.value.checklist.filter(i => i.feito).length
    return Math.round((feitos / total) * 100)
  })

  const feitos = computed(() => 
    modal.value.checklist.filter(i => i.feito).length
  )

  const totalChecklist = computed(() => 
    modal.value.checklist.length
  )

  // Métodos
  const abrirModal = (lista, card) => {
    modal.value.aberto = true
    modal.value.listaId = lista.id
    modal.value.cardId = card.id
    modal.value.form = {
      titulo: card.titulo,
      descricao: card.descricao || '',
      data_inicio: card.data_inicio || null,
      data_fim: card.data_fim || null,
      concluido: !!card.concluido
    }
    
    // Limpa dados
    modal.value.checklist = []
    modal.value.mensagens = []
    modal.value.anexos = []
    novoChecklist.value = ''
    chatTexto.value = ''
    
    // Carrega dados relacionados
    carregarChecklist()
    carregarMensagens()
    carregarAnexos()
    
    // Atualiza progresso
    setTimeout(() => {
      progressAnim.value = checklistPercent.value
    }, 100)
  }

  const fecharModal = () => {
    modal.value.aberto = false
    modal.value.listaId = null
    modal.value.cardId = null
  }

  const salvarCard = async () => {
    try {
      const { data } = await axios.put(`/api/cards/${modal.value.cardId}`, {
        titulo: modal.value.form.titulo?.trim(),
        descricao: modal.value.form.descricao?.trim() || null,
        data_inicio: modal.value.form.data_inicio || null,
        data_fim: modal.value.form.data_fim || null,
        concluido: modal.value.form.concluido ? 1 : 0
      })
      
      return { success: true, data }
    } catch (err) {
      console.error(err)
      return { success: false, error: err.message }
    }
  }

  const salvarEFechar = async () => {
    const resultado = await salvarCard()
    if (resultado.success) {
      fecharModal()
    }
    return resultado
  }

  // Checklist
  const carregarChecklist = async () => {
    try {
      const { data } = await axios.get(`/api/cards/${modal.value.cardId}/checklist`)
      modal.value.checklist = (data || []).map(i => ({
        id: i.id,
        texto: i.texto,
        feito: !!i.feito
      }))
      progressAnim.value = checklistPercent.value
    } catch (err) {
      console.error(err)
    }
  }

  const adicionarChecklist = async () => {
    const texto = (novoChecklist.value || '').trim()
    if (!texto) return
    
    try {
      const { data } = await axios.post(`/api/cards/${modal.value.cardId}/checklist`, { texto })
      modal.value.checklist.push({
        id: data.id,
        texto: data.texto,
        feito: !!data.feito
      })
      novoChecklist.value = ''
      progressAnim.value = checklistPercent.value
      return { success: true, data }
    } catch (err) {
      console.error(err)
      return { success: false, error: err.message }
    }
  }

  const salvarChecklist = async (item) => {
    if (!item.id) return
    
    try {
      await axios.put(`/api/checklist/${item.id}`, {
        texto: item.texto?.trim() || '',
        feito: item.feito ? 1 : 0
      })
      progressAnim.value = checklistPercent.value
      return { success: true }
    } catch (err) {
      console.error(err)
      return { success: false, error: err.message }
    }
  }

  const removerChecklist = async (item) => {
    if (!item.id) {
      modal.value.checklist = modal.value.checklist.filter(i => i !== item)
      progressAnim.value = checklistPercent.value
      return { success: true }
    }
    
    try {
      await axios.delete(`/api/checklist/${item.id}`)
      modal.value.checklist = modal.value.checklist.filter(i => i.id !== item.id)
      progressAnim.value = checklistPercent.value
      return { success: true }
    } catch (err) {
      console.error(err)
      return { success: false, error: err.message }
    }
  }

  // Mensagens
  const carregarMensagens = async () => {
    try {
      const { data } = await axios.get(`/api/cards/${modal.value.cardId}/mensagens`)
      modal.value.mensagens = Array.isArray(data) ? data : []
    } catch (err) {
      console.error(err)
    }
  }

  const enviarMensagem = async () => {
    const texto = (chatTexto.value || '').trim()
    if (!texto) return
    
    try {
      await axios.post(`/api/cards/${modal.value.cardId}/mensagens`, { conteudo: texto })
      chatTexto.value = ''
      await carregarMensagens()
      return { success: true }
    } catch (err) {
      console.error(err)
      return { success: false, error: err.message }
    }
  }

  // Anexos
  const carregarAnexos = async () => {
    try {
      const { data } = await axios.get(`/api/cards/${modal.value.cardId}/anexos`)
      modal.value.anexos = Array.isArray(data) ? data : []
    } catch (err) {
      console.error(err)
    }
  }

  const uploadAnexos = async (files) => {
    if (!files.length) return
    
    const formData = new FormData()
    files.forEach(file => formData.append('arquivos[]', file))
    
    try {
      const { data } = await axios.post(`/api/cards/${modal.value.cardId}/anexos`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      })
      
      const novos = Array.isArray(data) ? data : [data]
      modal.value.anexos = [...modal.value.anexos, ...novos]
      
      return { success: true, data: novos }
    } catch (err) {
      console.error(err)
      return { success: false, error: err.message }
    }
  }

  const removerAnexo = async (anexo) => {
    try {
      await axios.delete(`/api/anexos/${anexo.id}`)
      modal.value.anexos = modal.value.anexos.filter(a => a.id !== anexo.id)
      return { success: true }
    } catch (err) {
      console.error(err)
      return { success: false, error: err.message }
    }
  }

  const baixarAnexo = (anexo) => {
    const url = anexo.url || anexo.link || anexo.download_url
    if (url) {
      window.open(url, '_blank')
      return { success: true }
    } else {
      return { success: false, error: 'URL de download indisponível' }
    }
  }

  // Utils
  const formatBytes = (bytes) => {
    if (bytes === undefined || bytes === null) return ''
    const sizes = ['B', 'KB', 'MB', 'GB', 'TB']
    const i = Math.max(0, Math.floor(Math.log(bytes || 1) / Math.log(1024)))
    return `${(bytes / Math.pow(1024, i)).toFixed(i ? 1 : 0)} ${sizes[i]}`
  }

  const formatDate = (date) => {
    if (!date) return ''
    try {
      return new Date(date).toLocaleString()
    } catch {
      return date
    }
  }

  return {
    // Estado
    modal,
    progressAnim,
    novoChecklist,
    chatTexto,
    
    // Computed
    checklistPercent,
    feitos,
    totalChecklist,
    
    // Métodos principais
    abrirModal,
    fecharModal,
    salvarCard,
    salvarEFechar,
    
    // Checklist
    carregarChecklist,
    adicionarChecklist,
    salvarChecklist,
    removerChecklist,
    
    // Mensagens
    carregarMensagens,
    enviarMensagem,
    
    // Anexos
    carregarAnexos,
    uploadAnexos,
    removerAnexo,
    baixarAnexo,
    
    // Utils
    formatBytes,
    formatDate
  }
}
