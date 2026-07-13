<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

defineProps({ sidebarOpen: Boolean })
defineEmits(['toggleSidebar'])

const route = useRoute()
const auth  = useAuthStore()

const pageTitle = computed(() => {
  const titles = {
    dashboard:        'Dashboard',
    leads:            'Leads & Pipeline',
    clients:          'Clientes',
    'client-detail':  'Ficha de Cliente',
    quotations:       'Cotizaciones',
    operations:       'Operaciones',
    'operation-detail':'Detalle de Operación',
    invoices:         'Facturación',
  }
  return titles[route.name] || 'ALM CRM'
})

const roleLabel = {
  gerente:        'Gerente',
  operaciones:    'Operaciones',
  administracion: 'Administración',
}
</script>

<template>
  <header class="h-16 bg-white border-b border-slate-200 flex items-center gap-4 px-6 shrink-0 shadow-sm">
    <!-- Toggle sidebar -->
    <button
      @click="$emit('toggleSidebar')"
      class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition-colors"
      title="Colapsar menú"
    >
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <line x1="3" y1="6"  x2="21" y2="6" />
        <line x1="3" y1="12" x2="21" y2="12" />
        <line x1="3" y1="18" x2="21" y2="18" />
      </svg>
    </button>

    <!-- Título de página -->
    <h1 class="text-base font-semibold text-slate-800 flex-1">{{ pageTitle }}</h1>

    <!-- Rol del usuario -->
    <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
      {{ roleLabel[auth.user?.role] || auth.user?.role }}
    </span>

    <!-- Botón logout -->
    <button
      @click="auth.logout()"
      class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm text-slate-600 hover:bg-red-50 hover:text-red-600 transition-colors"
      title="Cerrar sesión"
    >
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1" />
      </svg>
      <span class="hidden sm:inline">Salir</span>
    </button>
  </header>
</template>
