import { createRouter, createWebHistory } from 'vue-router'
import Bienvenida from '../pages/Bienvenida.vue'
import Calendario from '../pages/Calendario.vue'
import Login from '../pages/Login.vue'
import Mentor from '../pages/Mentor.vue'

const routes = [
  { path: '/login', component: Login },
  { path: '/',           component: Bienvenida },
  { path: '/calendario', component: Calendario },
  { path: '/mentor',     component: Mentor },
]

export default createRouter({
  history: createWebHistory(),
  routes
})