<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '@/services/api'
import StatusBadge from '@/components/ui/StatusBadge.vue'

const route  = useRoute()
const router = useRouter()
const client  = ref(null)
const loading = ref(true)
const activeTab = ref('quotations') // 'quotations' | 'operations'

onMounted(async () => {
  try {
    const { data } = await api.get(`/clients/${route.params.id}`)
    client.value = data.data
  } finally { loading.value = false }
})
</script>

<template>
  <div>
    <button @click="router.back()" class="flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 mb-5 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Volver a Clientes
    </button>

    <!-- Skeleton -->
    <div v-if="loading" class="space-y-4">
      <div class="h-32 rounded-2xl bg-slate-200 animate-pulse"/>
      <div class="h-64 rounded-2xl bg-slate-200 animate-pulse"/>
    </div>

    <template v-else-if="client">
      <!-- Header ficha -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-5">
        <div class="flex items-start justify-between gap-4 flex-wrap">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center shrink-0">
              <span class="text-blue-700 font-bold text-xl">{{ client.company_name.charAt(0) }}</span>
            </div>
            <div>
              <h2 class="text-xl font-bold text-slate-800">{{ client.company_name }}</h2>
              <p v-if="client.ruc" class="text-sm text-slate-500 font-mono">RUC: {{ client.ruc }}</p>
            </div>
          </div>
          <div class="grid grid-cols-2 gap-x-8 gap-y-1 text-sm">
            <span class="text-slate-500">Contacto</span>
            <span class="font-medium text-slate-700">{{ client.contact_name || '—' }}</span>
            <span class="text-slate-500">Email</span>
            <span class="font-medium text-slate-700">{{ client.email || '—' }}</span>
            <span class="text-slate-500">Teléfono</span>
            <span class="font-medium text-slate-700">{{ client.phone || '—' }}</span>
            <span class="text-slate-500">Dirección</span>
            <span class="font-medium text-slate-700">{{ client.address || '—' }}</span>
          </div>
        </div>
      </div>

      <!-- Tabs -->
      <div class="flex gap-1 mb-4">
        <button v-for="tab in [{ key:'quotations', label:'Cotizaciones', count: client.quotations?.length }, { key:'operations', label:'Operaciones', count: client.operations?.length }]" :key="tab.key"
          @click="activeTab = tab.key"
          :class="['flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-colors', activeTab === tab.key ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-blue-300']">
          {{ tab.label }}
          <span :class="['text-xs px-1.5 py-0.5 rounded-full', activeTab === tab.key ? 'bg-blue-500' : 'bg-slate-100 text-slate-500']">{{ tab.count ?? 0 }}</span>
        </button>
      </div>

      <!-- Cotizaciones -->
      <div v-if="activeTab === 'quotations'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
          <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
              <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Ruta</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Incoterm</th>
              <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Precio cliente</th>
              <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Margen</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="q in client.quotations" :key="q.id" class="hover:bg-slate-50">
              <td class="px-5 py-3 text-slate-700">{{ q.port_origin }} → {{ q.port_destination }}</td>
              <td class="px-4 py-3"><span class="font-mono text-xs bg-slate-100 px-2 py-0.5 rounded">{{ q.incoterm }}</span></td>
              <td class="px-4 py-3 text-right font-medium">${{ Number(q.price_client).toLocaleString() }}</td>
              <td class="px-4 py-3 text-right font-semibold" :class="q.margin >= 0 ? 'text-green-600' : 'text-red-500'">${{ Number(q.margin).toLocaleString() }}</td>
              <td class="px-4 py-3"><StatusBadge :status="q.status" type="quotation"/></td>
            </tr>
            <tr v-if="!client.quotations?.length"><td colspan="5" class="py-10 text-center text-slate-400">Sin cotizaciones</td></tr>
          </tbody>
        </table>
      </div>

      <!-- Operaciones -->
      <div v-if="activeTab === 'operations'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
          <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
              <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Código</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Naviera</th>
              <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado</th>
              <th class="text-right px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Ver</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="op in client.operations" :key="op.id" class="hover:bg-slate-50">
              <td class="px-5 py-3 font-mono text-blue-700 font-semibold">{{ op.operation_code }}</td>
              <td class="px-4 py-3 text-slate-600">{{ op.shipping_company || '—' }}</td>
              <td class="px-4 py-3"><StatusBadge :status="op.status" type="operation"/></td>
              <td class="px-5 py-3 text-right">
                <button @click="router.push(`/operations/${op.id}`)" class="text-xs text-blue-600 hover:underline">Detalle →</button>
              </td>
            </tr>
            <tr v-if="!client.operations?.length"><td colspan="4" class="py-10 text-center text-slate-400">Sin operaciones</td></tr>
          </tbody>
        </table>
      </div>
    </template>
  </div>
</template>
