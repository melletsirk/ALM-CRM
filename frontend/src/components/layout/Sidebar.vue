<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const props = defineProps({
  open: { type: Boolean, default: true },
})
defineEmits(['toggle'])

const route   = useRoute()
const auth    = useAuthStore()

const navItems = [
  { name: 'Dashboard',    to: '/dashboard',  icon: 'grid' },
  { name: 'Leads',        to: '/leads',      icon: 'users' },
  { name: 'Clientes',     to: '/clients',    icon: 'building' },
  { name: 'Cotizaciones', to: '/quotations', icon: 'file-text' },
  { name: 'Operaciones',  to: '/operations', icon: 'anchor' },
  { name: 'Facturación',  to: '/invoices',   icon: 'receipt' },
]

const isActive = (path) => route.path.startsWith(path)
</script>

<template>
  <!-- Sidebar con ancho dinámico -->
  <aside
    :class="[
      'flex flex-col transition-all duration-300 ease-in-out bg-slate-900 text-white shrink-0 z-20',
      open ? 'w-60' : 'w-16',
    ]"
  >
    <!-- Logo -->
    <div class="flex items-center gap-3 h-16 px-4 border-b border-slate-700/60 shrink-0">
      <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 shrink-0">
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M12 3L2 7.5l10 4.5 10-4.5L12 3zM2 12l10 4.5L22 12M2 16.5l10 4.5 10-4.5" />
        </svg>
      </div>
      <transition name="fade">
        <span v-if="open" class="font-semibold text-sm leading-tight tracking-wide whitespace-nowrap">
          ALM Logistic<br />
          <span class="text-blue-400 text-xs font-normal">CRM</span>
        </span>
      </transition>
    </div>

    <!-- Navegación -->
    <nav class="flex-1 py-4 space-y-0.5 px-2 overflow-hidden">
      <router-link
        v-for="item in navItems"
        :key="item.to"
        :to="item.to"
        :title="!open ? item.name : ''"
        :class="[
          'flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 group',
          isActive(item.to)
            ? 'bg-blue-600 text-white shadow-sm'
            : 'text-slate-400 hover:bg-slate-800 hover:text-white',
        ]"
      >
        <!-- Íconos SVG inline -->
        <span class="shrink-0 w-5 h-5 flex items-center justify-center">
          <!-- Dashboard -->
          <svg v-if="item.icon === 'grid'" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
          </svg>
          <!-- Leads (users) -->
          <svg v-else-if="item.icon === 'users'" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm8 4a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm4 2v-1a3 3 0 0 0-3-3" />
          </svg>
          <!-- Clientes (building) -->
          <svg v-else-if="item.icon === 'building'" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M3 21h18M6 21V7l6-4 6 4v14M9 21v-4h6v4M9 11h.01M15 11h.01M9 15h.01M15 15h.01" />
          </svg>
          <!-- Cotizaciones (file-text) -->
          <svg v-else-if="item.icon === 'file-text'" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M16 13H8M16 17H8M10 9H8" />
          </svg>
          <!-- Operaciones (anchor) -->
          <svg v-else-if="item.icon === 'anchor'" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/>
            <path stroke-linecap="round" d="M5 12H2a10 10 0 0 0 20 0h-3"/>
          </svg>
          <!-- Facturación (receipt) -->
          <svg v-else-if="item.icon === 'receipt'" class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 1 4 0M9 5h6M9 12h6M9 16h4" />
          </svg>
        </span>

        <transition name="fade">
          <span v-if="open" class="truncate">{{ item.name }}</span>
        </transition>
      </router-link>
    </nav>

    <!-- Footer: info de usuario -->
    <div class="border-t border-slate-700/60 p-3 shrink-0">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-full bg-blue-500/20 border border-blue-500/40 flex items-center justify-center shrink-0">
          <span class="text-blue-300 text-xs font-semibold uppercase">
            {{ auth.user?.name?.charAt(0) || '?' }}
          </span>
        </div>
        <transition name="fade">
          <div v-if="open" class="min-w-0">
            <p class="text-sm font-medium text-white truncate">{{ auth.user?.name }}</p>
            <p class="text-xs text-slate-400 capitalize">{{ auth.user?.role }}</p>
          </div>
        </transition>
      </div>
    </div>
  </aside>
</template>
