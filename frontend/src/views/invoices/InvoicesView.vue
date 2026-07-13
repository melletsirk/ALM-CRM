<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'
import BaseModal   from '@/components/ui/BaseModal.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'

const invoices = ref([])
const loading  = ref(true)
const showModal     = ref(false)
const editingInvoice = ref(null)
const saving = ref(false)
const error  = ref('')

const form = ref({ invoice_number:'', status:'pendiente', issued_at:'', paid_at:'', notes:'' })

const totals = ref({ total:0, pendiente:0, facturado:0, cobrado:0 })

async function fetchInvoices() {
  loading.value = true
  try {
    const { data } = await api.get('/invoices')
    invoices.value = data.data
    totals.value = {
      total:    invoices.value.reduce((s,i) => s + Number(i.amount), 0),
      pendiente: invoices.value.filter(i=>i.status==='pendiente').reduce((s,i)=>s+Number(i.amount),0),
      facturado: invoices.value.filter(i=>i.status==='facturado').reduce((s,i)=>s+Number(i.amount),0),
      cobrado:   invoices.value.filter(i=>i.status==='cobrado').reduce((s,i)=>s+Number(i.amount),0),
    }
  } finally { loading.value = false }
}

async function save() {
  saving.value = true; error.value = ''
  try {
    const { data } = await api.patch(`/invoices/${editingInvoice.value.id}`, form.value)
    const idx = invoices.value.findIndex(i => i.id === data.data.id)
    if (idx !== -1) invoices.value[idx] = data.data
    closeModal()
    await fetchInvoices() // recalcular totales
  } catch(e) {
    error.value = e.response?.data?.message || 'Error al guardar.'
  } finally { saving.value = false }
}

function openEdit(inv) {
  editingInvoice.value = inv
  form.value = {
    invoice_number: inv.invoice_number || '',
    status:         inv.status,
    issued_at:      inv.issued_at || '',
    paid_at:        inv.paid_at   || '',
    notes:          inv.notes     || '',
  }
  showModal.value = true
}
function closeModal() { showModal.value = false; editingInvoice.value = null; error.value = '' }

const fmt = (n) => '$' + Number(n).toLocaleString('es-PE', { minimumFractionDigits:2 })

onMounted(fetchInvoices)
</script>

<template>
  <div>
    <!-- KPIs de facturación -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      <div v-for="kpi in [
        { label:'Total', value: totals.total,     color:'bg-slate-100 text-slate-700' },
        { label:'Pendiente', value: totals.pendiente, color:'bg-amber-100 text-amber-700' },
        { label:'Facturado', value: totals.facturado, color:'bg-blue-100 text-blue-700' },
        { label:'Cobrado',   value: totals.cobrado,   color:'bg-green-100 text-green-700' },
      ]" :key="kpi.label" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <p class="text-xs text-slate-500 mb-1">{{ kpi.label }}</p>
        <p :class="['text-lg font-bold', kpi.color.split(' ')[1]]">{{ fmt(kpi.value) }}</p>
      </div>
    </div>

    <!-- Skeleton -->
    <div v-if="loading" class="space-y-2">
      <div v-for="i in 4" :key="i" class="h-14 rounded-2xl bg-slate-200 animate-pulse"/>
    </div>

    <!-- Tabla -->
    <div v-else class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
      <table class="w-full text-sm min-w-[600px]">
        <thead class="bg-slate-50 border-b border-slate-200">
          <tr>
            <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Operación</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Cliente</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">N° Factura</th>
            <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Monto</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">F. Emisión</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado</th>
            <th class="text-right px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Acciones</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <tr v-for="inv in invoices" :key="inv.id" class="hover:bg-slate-50 transition-colors group">
            <td class="px-5 py-3 font-mono text-blue-700 text-xs font-semibold">{{ inv.operation?.operation_code }}</td>
            <td class="px-4 py-3 font-medium text-slate-800">{{ inv.client?.company_name }}</td>
            <td class="px-4 py-3 text-slate-600 font-mono text-xs">{{ inv.invoice_number || '—' }}</td>
            <td class="px-4 py-3 text-right font-semibold text-slate-800">{{ fmt(inv.amount) }}</td>
            <td class="px-4 py-3 text-slate-500 text-xs">{{ inv.issued_at || '—' }}</td>
            <td class="px-4 py-3"><StatusBadge :status="inv.status" type="invoice"/></td>
            <td class="px-5 py-3 text-right">
              <button @click="openEdit(inv)"
                class="opacity-0 group-hover:opacity-100 transition-opacity text-xs px-3 py-1.5 border border-slate-300 hover:border-blue-400 text-slate-600 hover:text-blue-600 rounded-lg">
                Registrar / Actualizar
              </button>
            </td>
          </tr>
          <tr v-if="invoices.length===0"><td colspan="7" class="py-12 text-center text-slate-400">Sin facturas</td></tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <BaseModal :show="showModal" title="Registrar / Actualizar Factura" @close="closeModal">
      <form id="inv-form" @submit.prevent="save" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">N° de Factura</label>
            <input v-model="form.invoice_number" placeholder="Ej: F001-00001234" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition font-mono"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Estado de cobranza</label>
            <select v-model="form.status" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition">
              <option value="pendiente">Pendiente</option>
              <option value="facturado">Facturado</option>
              <option value="cobrado">Cobrado</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Fecha de emisión</label>
            <input v-model="form.issued_at" type="date" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Fecha de cobro</label>
            <input v-model="form.paid_at" type="date" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <div class="col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Notas</label>
            <textarea v-model="form.notes" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition resize-none"/>
          </div>
        </div>
        <transition name="slide">
          <p v-if="error" class="text-red-600 text-sm bg-red-50 border border-red-200 rounded-xl px-3 py-2">{{ error }}</p>
        </transition>
      </form>
      <template #footer>
        <button @click="closeModal" class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">Cancelar</button>
        <button form="inv-form" type="submit" :disabled="saving" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white text-sm font-medium rounded-xl transition-colors">
          {{ saving ? 'Guardando...' : 'Actualizar factura' }}
        </button>
      </template>
    </BaseModal>
  </div>
</template>
