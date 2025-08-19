import { ref } from 'vue'

export function useNotificacoes() {
  // Estado
  const toast = ref({ mostrar: false, texto: '', tipo: 'info' })
  const confirm = ref({ aberto: false, titulo: '', texto: '', onConfirm: null })
  const overlayOk = ref(false)

  // Métodos
  const mostrarToast = (texto, tipo = 'info', duracao = 3000) => {
    toast.value = {
      mostrar: true,
      texto,
      tipo
    }
    
    setTimeout(() => {
      toast.value.mostrar = false
    }, duracao)
  }

  const mostrarConfirmacao = (titulo, texto, onConfirm) => {
    confirm.value = {
      aberto: true,
      titulo,
      texto,
      onConfirm: () => {
        confirm.value.aberto = false
        if (typeof onConfirm === 'function') {
          onConfirm()
        }
      }
    }
  }

  const fecharConfirmacao = () => {
    confirm.value.aberto = false
  }

  const mostrarOverlaySucesso = (duracao = 2000) => {
    overlayOk.value = true
    setTimeout(() => {
      overlayOk.value = false
    }, duracao)
  }

  // Atalhos
  const toastSucesso = (texto) => mostrarToast(texto, 'success', 2000)
  const toastErro = (texto) => mostrarToast(texto, 'error', 4000)
  const toastInfo = (texto) => mostrarToast(texto, 'info', 3000)
  const toastAviso = (texto) => mostrarToast(texto, 'warning', 3500)

  // Retorno
  return {
    // Estado
    toast,
    confirm,
    overlayOk,
    
    // Métodos
    mostrarToast,
    mostrarConfirmacao,
    fecharConfirmacao,
    mostrarOverlaySucesso,
    
    // Atalhos
    toastSucesso,
    toastErro,
    toastInfo,
    toastAviso
  }
}

