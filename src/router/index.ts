import { createRouter, createWebHistory } from 'vue-router'
import LandingView from '../views/LandingView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
<<<<<<< HEAD
      component: LandingView,
    },
    {
      path: '/login',
      name: 'login',
      // route level code-splitting
      // this generates a separate chunk (About.[hash].js) for this route
      // which is lazy-loaded when the route is visited.
      component: () => import('../views/LoginView.vue'),
=======
      component: LandingView
>>>>>>> 65804f5d8d5f26a846caa1c5a0bc4efafc0801e1
    },
    {
      path: '/registro',
      name: 'registrar-usuario',
<<<<<<< HEAD
      component: () => import('../views/RegistrarUsuario.vue'),
    },
  ],
=======
      // Verifica que el nombre del archivo sea exacto (RegistrarUsuario.vue)
      component: () => import('../views/RegistrarUsuario.vue')
    }
  ]
>>>>>>> 65804f5d8d5f26a846caa1c5a0bc4efafc0801e1
})

export default router
