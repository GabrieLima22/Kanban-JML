import axios from 'axios'

const api = axios.create({
  baseURL: '/api',
  withCredentials: false, // usando Bearer, não cookie
})

api.interceptors.request.use((config) => {
  const t = localStorage.getItem('api_token') || sessionStorage.getItem('api_token')
  if (t) config.headers.Authorization = `Bearer ${t}`
  return config
})

api.interceptors.response.use(
  (r) => r,
  (err) => {
    if (err?.response?.status === 401) {
      localStorage.removeItem('api_token')
      sessionStorage.removeItem('api_token')
      if (location.pathname !== '/login') location.href = '/login'
    }
    return Promise.reject(err)
  }
)

export default api
