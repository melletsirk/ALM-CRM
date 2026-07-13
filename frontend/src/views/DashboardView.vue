<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'

const metrics  = ref(null)
const loading  = ref(true)

onMounted(async () => {
  try {
    const { data } = await api.get('/dashboard')
    metrics.value = data
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div>
    <p class="text-slate-500 text-sm mb-6">Resumen general del estado del negocio</p>

    <!-- Skeleton loader -->
    <div v-if="loading" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div v-for="i in 4" :key="i" class="h-28 rounded-2xl bg-slate-200 animate-pulse" />
    </div>

    <template v-else-if="metrics">
      <!-- KPI Cards -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

        <!-- Leads -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Leads</span>
            <span class="w-8 h-8 rounded-xl bg-purple-100 flex items-center justify-center">
              <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
              </svg>
            </span>
          </div>
          <p class="text-3xl font-bold text-slate-800">{{ metrics.leads.total }}</p>
          <p class="text-xs text-slate-500 mt-1">
            <span class="text-green-600 font-medium">{{ metrics.leads.ganado }}</span> ganados
          </p>
        </div>

        <!-- Clientes -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Clientes</span>
            <span class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center">
              <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M6 21V7l6-4 6 4v14"/>
              </svg>
            </span>
          </div>
          <p class="text-3xl font-bold text-slate-800">{{ metrics.clients.total }}</p>
          <p class="text-xs text-slate-500 mt-1">empresas registradas</p>
        </div>

        <!-- Cotizaciones -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Cotizaciones</span>
            <span class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center">
              <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M16 13H8M16 17H8"/>
              </svg>
            </span>
          </div>
          <p class="text-3xl font-bold text-slate-800">{{ metrics.quotations.total }}</p>
          <p class="text-xs text-slate-500 mt-1">
            <span class="text-green-600 font-medium">{{ metrics.quotations.aprobada }}</span> aprobadas
          </p>
        </div>

        <!-- Operaciones activas -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Operaciones</span>
            <span class="w-8 h-8 rounded-xl bg-cyan-100 flex items-center justify-center">
              <svg class="w-4 h-4 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/>
                <path stroke-linecap="round" d="M5 12H2a10 10 0 0 0 20 0h-3"/>
              </svg>
            </span>
          </div>
          <p class="text-3xl font-bold text-slate-800">{{ metrics.operations.active }}</p>
          <p class="text-xs text-slate-500 mt-1">activas de {{ metrics.operations.total }}</p>
        </div>
      </div>

      <!-- Segunda fila: Facturación + Operaciones por estado -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <!-- Facturación -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
          <h2 class="text-sm font-semibold text-slate-700 mb-4">Facturación</h2>
          <div class="grid grid-cols-3 gap-4 text-center">
            <div>
              <p class="text-2xl font-bold text-slate-800">{{ metrics.invoices.pendiente }}</p>
              <p class="text-xs text-slate-500 mt-0.5">Pendiente</p>
            </div>
            <div>
              <p class="text-2xl font-bold text-amber-600">{{ metrics.invoices.facturado }}</p>
              <p class="text-xs text-slate-500 mt-0.5">Facturado</p>
            </div>
            <div>
              <p class="text-2xl font-bold text-green-600">{{ metrics.invoices.cobrado }}</p>
              <p class="text-xs text-slate-500 mt-0.5">Cobrado</p>
            </div>
          </div>
          <div class="mt-4 pt-4 border-t border-slate-100 flex justify-between text-sm">
            <span class="text-slate-500">Total facturado</span>
            <span class="font-semibold text-slate-800">
              ${{ metrics.invoices.total_amount.toLocaleString('es-PE') }}
            </span>
          </div>
          <div class="flex justify-between text-sm mt-1.5">
            <span class="text-slate-500">Total cobrado</span>
            <span class="font-semibold text-green-600">
              ${{ metrics.invoices.collected_amount.toLocaleString('es-PE') }}
            </span>
          </div>
        </div>

        <!-- Pipeline de operaciones -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
          <h2 class="text-sm font-semibold text-slate-700 mb-4">Pipeline operativo</h2>
          <div class="space-y-2.5">
            <div v-for="(label, key) in {
              preparacion: 'Preparación',
              en_transito: 'En tránsito',
              aduanas:     'Aduanas',
              entregado:   'Entregado',
              finalizado:  'Finalizado',
            }" :key="key" class="flex items-center gap-3">
              <span class="text-xs text-slate-500 w-24 shrink-0">{{ label }}</span>
              <div class="flex-1 bg-slate-100 rounded-full h-2">
                <div
                  class="h-2 rounded-full bg-blue-500 transition-all duration-500"
                  :style="{
                    width: metrics.operations.total > 0
                      ? (metrics.operations[key] / metrics.operations.total * 100) + '%'
                      : '0%'
                  }"
                />
              </div>
              <span class="text-sm font-medium text-slate-700 w-5 text-right">
                {{ metrics.operations[key] }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>
