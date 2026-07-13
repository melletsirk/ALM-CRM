import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const routes = [
  // ── Auth (público) ─────────────────────────────────────────────
  {
    path: '/login',
    name: 'login',
    component: () => import('@/views/auth/LoginView.vue'),
    meta: { public: true },
  },

  // ── App (protegido) ────────────────────────────────────────────
  {
    path: '/',
    component: () => import('@/layouts/AppLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      {
        path: '',
        redirect: '/dashboard',
      },
      {
        path: 'dashboard',
        name: 'dashboard',
        component: () => import('@/views/DashboardView.vue'),
      },
      // Leads
      {
        path: 'leads',
        name: 'leads',
        component: () => import('@/views/leads/LeadsView.vue'),
      },
      // Clientes
      {
        path: 'clients',
        name: 'clients',
        component: () => import('@/views/clients/ClientsView.vue'),
      },
      {
        path: 'clients/:id',
        name: 'client-detail',
        component: () => import('@/views/clients/ClientDetailView.vue'),
      },
      // Cotizaciones
      {
        path: 'quotations',
        name: 'quotations',
        component: () => import('@/views/quotations/QuotationsView.vue'),
      },
      // Operaciones
      {
        path: 'operations',
        name: 'operations',
        component: () => import('@/views/operations/OperationsView.vue'),
      },
      {
        path: 'operations/:id',
        name: 'operation-detail',
        component: () => import('@/views/operations/OperationDetailView.vue'),
      },
      // Facturación
      {
        path: 'invoices',
        name: 'invoices',
        component: () => import('@/views/invoices/InvoicesView.vue'),
      },
    ],
  },

  // ── Catch-all ──────────────────────────────────────────────────
  {
    path: '/:pathMatch(.*)*',
    redirect: '/dashboard',
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

// ── Guard global de autenticación ──────────────────────────────────
router.beforeEach(async (to) => {
  const auth = useAuthStore()

  // Si tiene token pero no user cargado → intentar fetchMe (recarga de página)
  if (auth.token && !auth.user) {
    await auth.fetchMe()
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { name: 'login' }
  }

  if (to.meta.public && auth.isAuthenticated) {
    return { name: 'dashboard' }
  }
})

export default router
