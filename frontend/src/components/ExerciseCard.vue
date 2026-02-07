import { useAuthStore } from '../stores/auth'
const auth = useAuthStore()
auth.setUser({ name: 'Test' })
