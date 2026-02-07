import axios from 'axios'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()

const api = axios.create({
  baseURL: 'http://localhost/api',
  headers: {
    Authorization: auth.token ? `Bearer ${auth.token}` : ''
  }
})

// Interceptor para enviar token automáticamente
api.interceptors.request.use(config => {
  if (auth.token) config.headers.Authorization = `Bearer ${auth.token}`
  return config
})

export default api
