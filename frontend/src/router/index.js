import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '../views/LoginView.vue'
import CategoriesView from '../views/CategoriesView.vue'

const routes = [
  { path: '/', component: LoginView },
  { path: '/categories', component: CategoriesView },
  // agrega más rutas después
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
