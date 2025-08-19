// Configurações do projeto Kanban
export const kanbanConfig = {
  // Configurações de drag and drop
  dragAndDrop: {
    animation: 150,
    ghostClass: 'drag-ghost',
    chosenClass: 'drag-chosen',
    group: 'kanban'
  },

  // Configurações de cards
  cards: {
    maxTitleLength: 255,
    maxDescriptionLength: 1000,
    maxChecklistItems: 50
  },

  // Configurações de listas
  listas: {
    maxNameLength: 255,
    maxListsPerProject: 20
  },

  // Configurações de anexos
  anexos: {
    maxFileSize: 10 * 1024 * 1024, // 10MB
    allowedTypes: [
      'image/jpeg', 'image/png', 'image/gif', 'image/webp',
      'application/pdf',
      'application/msword',
      'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
      'application/vnd.ms-excel',
      'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
      'text/csv',
      'application/vnd.ms-powerpoint',
      'application/vnd.openxmlformats-officedocument.presentationml.presentation',
      'text/plain'
    ]
  },

  // Configurações de mensagens
  mensagens: {
    maxLength: 1000,
    maxMessagesPerCard: 1000
  },

  // Configurações de checklist
  checklist: {
    maxItemLength: 255,
    maxItemsPerCard: 100
  },

  // Configurações de UI
  ui: {
    sidebarWidth: '20rem', // 320px
    cardMinWidth: '20rem', // 320px
    maxCardsPerList: 50,
    toastDuration: 3000,
    overlayDuration: 2000
  },

  // Configurações de performance
  performance: {
    debounceDelay: 300,
    throttleDelay: 100,
    maxConcurrentRequests: 5
  },

  // Configurações de cache
  cache: {
    enabled: true,
    ttl: 5 * 60 * 1000, // 5 minutos
    maxItems: 1000
  }
}

// Constantes do sistema
export const constants = {
  // Status dos cards
  CARD_STATUS: {
    PENDENTE: 'pendente',
    CONCLUIDO: 'concluido',
    TODOS: 'todos'
  },

  // Tipos de notificação
  NOTIFICATION_TYPES: {
    SUCCESS: 'success',
    ERROR: 'error',
    WARNING: 'warning',
    INFO: 'info'
  },

  // Eventos do sistema
  EVENTS: {
    CARD_MOVIDO: 'card-movido',
    LISTA_CRIADA: 'lista-criada',
    LISTA_ATUALIZADA: 'lista-atualizada',
    LISTA_EXCLUIDA: 'lista-excluida',
    CARD_CRIADO: 'card-criado',
    CARD_ATUALIZADO: 'card-atualizado',
    CARD_EXCLUIDO: 'card-excluido'
  }
}

// Configurações de tema
export const theme = {
  colors: {
    primary: {
      50: '#eff6ff',
      100: '#dbeafe',
      500: '#3b82f6',
      600: '#2563eb',
      700: '#1d4ed8'
    },
    success: {
      50: '#ecfdf5',
      100: '#d1fae5',
      500: '#10b981',
      600: '#059669'
    },
    warning: {
      50: '#fffbeb',
      100: '#fef3c7',
      500: '#f59e0b',
      600: '#d97706'
    },
    error: {
      50: '#fef2f2',
      100: '#fee2e2',
      500: '#ef4444',
      600: '#dc2626'
    }
  },
  
  gradients: {
    primary: 'from-blue-500 to-purple-600',
    success: 'from-emerald-400 to-blue-500',
    card: 'from-slate-50 to-blue-50'
  }
}
