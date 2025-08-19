import axios from 'axios';

window.axios = axios;

// Aponta para sua API (fallback para mesma origem)
const apiBaseUrl = import.meta.env.VITE_API_URL || window.location.origin;
window.axios.defaults.baseURL = apiBaseUrl;

// Envia cookies da sessão (necessário para Sanctum)
window.axios.defaults.withCredentials = true;

// Para o Laravel entender que é requisição AJAX
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Garante que o cookie XSRF-TOKEN seja emitido pelo Sanctum antes de qualquer POST/PUT/DELETE
// Chamar uma única vez é suficiente
(async () => {
  try {
    await window.axios.get('/sanctum/csrf-cookie');
  } catch (e) {
    // silencioso: se já existir, segue o fluxo
  }
})();
