import { createRouter, createWebHistory } from 'vue-router'
import LandingView from '../views/LandingView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: LandingView
    },
    {
      path: '/registro',
      name: 'registrar-usuario',
      // Verifica que el nombre del archivo sea exacto (RegistrarUsuario.vue)
      component: () => import('../views/RegistrarUsuario.vue')
    }
  ]
})

export default router
