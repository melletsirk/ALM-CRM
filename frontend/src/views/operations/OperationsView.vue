<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/services/api'
import StatusBadge from '@/components/ui/StatusBadge.vue'

const router     = useRouter()
const operations = ref([])
const loading    = ref(true)

onMounted(async () => {
  try { operations.value = (await api.get('/operations')).data.data }
  finally { loading.value = false }
})
</script>

<template>
  <div>
    <div class="flex items-center justify-between mb-5">
      <p class="text-sm text-slate-500">Las operaciones se generan automáticamente al aprobar una cotización</p>
    </div>

    <div v-if="loading" class="space-y-2">
      <div v-for="i in 4" :key="i" class="h-14 rounded-2xl bg-slate-200 animate-pulse"/>
    </div>

    <div v-else class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
      <table class="w-full text-sm min-w-[600px]">
        <thead class="bg-slate-50 border-b border-slate-200">
          <tr>
            <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Código</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Cliente</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Naviera</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Factura</th>
            <th class="text-right px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Ver</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <tr v-for="op in operations" :key="op.id" class="hover:bg-slate-50 transition-colors cursor-pointer" @click="router.push(`/operations/${op.id}`)">
            <td class="px-5 py-3 font-mono text-blue-700 font-semibold">{{ op.operation_code }}</td>
            <td class="px-4 py-3 font-medium text-slate-800">{{ op.client?.company_name }}</td>
            <td class="px-4 py-3 text-slate-500">{{ op.shipping_company || '—' }}</td>
            <td class="px-4 py-3"><StatusBadge :status="op.status" type="operation"/></td>
            <td class="px-4 py-3"><StatusBadge v-if="op.invoice" :status="op.invoice.status" type="invoice"/></td>
            <td class="px-5 py-3 text-right">
              <span class="text-blue-600 text-xs hover:underline">Detalle →</span>
            </td>
          </tr>
          <tr v-if="operations.length===0"><td colspan="6" class="py-12 text-center text-slate-400">Sin operaciones</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
