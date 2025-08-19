// Validações para formulários do frontend
export const validations = {
  // Validação de título (obrigatório, máximo 255 caracteres)
  titulo: (value) => {
    if (!value || !value.trim()) {
      return 'Título é obrigatório'
    }
    if (value.trim().length > 255) {
      return 'Título deve ter no máximo 255 caracteres'
    }
    return null
  },

  // Validação de nome de lista
  nomeLista: (value) => {
    if (!value || !value.trim()) {
      return 'Nome da lista é obrigatório'
    }
    if (value.trim().length > 255) {
      return 'Nome deve ter no máximo 255 caracteres'
    }
    return null
  },

  // Validação de descrição (opcional, máximo 1000 caracteres)
  descricao: (value) => {
    if (value && value.trim().length > 1000) {
      return 'Descrição deve ter no máximo 1000 caracteres'
    }
    return null
  },

  // Validação de datas
  dataInicio: (value, dataFim = null) => {
    if (value && dataFim && new Date(value) > new Date(dataFim)) {
      return 'Data de início deve ser anterior à data de término'
    }
    return null
  },

  dataFim: (value, dataInicio = null) => {
    if (value && dataInicio && new Date(value) < new Date(dataInicio)) {
      return 'Data de término deve ser posterior à data de início'
    }
    return null
  },

  // Validação de arquivo
  arquivo: (file, maxSize = 10 * 1024 * 1024) => { // 10MB padrão
    if (!file) return null
    
    const allowedTypes = [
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
    
    if (!allowedTypes.includes(file.type)) {
      return 'Tipo de arquivo não suportado'
    }
    
    if (file.size > maxSize) {
      return `Arquivo deve ter no máximo ${Math.round(maxSize / (1024 * 1024))}MB`
    }
    
    return null
  },

  // Validação de mensagem
  mensagem: (value) => {
    if (!value || !value.trim()) {
      return 'Mensagem é obrigatória'
    }
    if (value.trim().length > 1000) {
      return 'Mensagem deve ter no máximo 1000 caracteres'
    }
    return null
  },

  // Validação de item de checklist
  checklistItem: (value) => {
    if (!value || !value.trim()) {
      return 'Item da checklist é obrigatório'
    }
    if (value.trim().length > 255) {
      return 'Item deve ter no máximo 255 caracteres'
    }
    return null
  }
}

// Função para validar formulário completo
export const validateForm = (form, rules) => {
  const errors = {}
  
  Object.keys(rules).forEach(field => {
    const value = form[field]
    const rule = rules[field]
    
    if (typeof rule === 'function') {
      const error = rule(value)
      if (error) {
        errors[field] = error
      }
    } else if (Array.isArray(rule)) {
      // Múltiplas validações para o mesmo campo
      for (const validation of rule) {
        const error = validation(value)
        if (error) {
          errors[field] = error
          break
        }
      }
    }
  })
  
  return {
    isValid: Object.keys(errors).length === 0,
    errors
  }
}

// Função para limpar erros
export const clearErrors = (errors) => {
  Object.keys(errors).forEach(key => {
    errors[key] = null
  })
}

// Função para mostrar primeiro erro
export const getFirstError = (errors) => {
  const firstKey = Object.keys(errors).find(key => errors[key])
  return firstKey ? errors[key] : null
}
