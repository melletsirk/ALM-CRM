<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/services/api'
import BaseModal  from '@/components/ui/BaseModal.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'

const quotations = ref([])
const clients    = ref([])
const loading    = ref(true)
const showModal  = ref(false)
const editingQ   = ref(null)
const saving     = ref(false)
const error      = ref('')

const blank = () => ({ client_id:'', incoterm:'FOB', port_origin:'', port_destination:'', cargo_type:'FCL', weight:'', volume:'', price_supplier:'', price_client:'', notes:'' })
const form  = ref(blank())

const previewMargin = computed(() => {
  const margin = Number(form.value.price_client) - Number(form.value.price_supplier)
  return isNaN(margin) ? null : margin
})

const incoterms = ['EXW','FCA','FAS','FOB','CFR','CIF','CPT','CIP','DAP','DPU','DDP']

async function fetchAll() {
  loading.value = true
  try {
    const [q, c] = await Promise.all([api.get('/quotations'), api.get('/clients')])
    quotations.value = q.data.data
    clients.value    = c.data.data
  } finally { loading.value = false }
}

async function save() {
  saving.value = true; error.value = ''
  try {
    if (editingQ.value) {
      const { data } = await api.put(`/quotations/${editingQ.value.id}`, form.value)
      const idx = quotations.value.findIndex(q => q.id === data.data.id)
      if (idx !== -1) quotations.value[idx] = data.data
    } else {
      const { data } = await api.post('/quotations', form.value)
      quotations.value.unshift(data.data)
    }
    closeModal()
  } catch(e) {
    error.value = e.response?.data?.message || Object.values(e.response?.data?.errors||{})[0]?.[0] || 'Error al guardar.'
  } finally { saving.value = false }
}

async function approve(q) {
  if (!confirm(`¿Aprobar la cotización para ${q.client?.company_name}? Se creará la operación automáticamente.`)) return
  const { data } = await api.patch(`/quotations/${q.id}`, { status:'aprobada' })
  const idx = quotations.value.findIndex(x => x.id === q.id)
  if (idx !== -1) quotations.value[idx] = data.data
}

async function deleteQ(q) {
  if (!confirm('¿Eliminar esta cotización?')) return
  await api.delete(`/quotations/${q.id}`)
  quotations.value = quotations.value.filter(x => x.id !== q.id)
}

function openCreate() { editingQ.value = null; form.value = blank(); showModal.value = true }
function openEdit(q)  {
  editingQ.value = q
  form.value = { client_id: q.client_id, incoterm: q.incoterm, port_origin: q.port_origin,
    port_destination: q.port_destination, cargo_type: q.cargo_type, weight: q.weight,
    volume: q.volume, price_supplier: q.price_supplier, price_client: q.price_client, notes: q.notes||'' }
  showModal.value = true
}
function closeModal() { showModal.value = false; editingQ.value = null; error.value = '' }

onMounted(fetchAll)
</script>

<template>
  <div>
    <!-- Toolbar -->
    <div class="flex items-center justify-between mb-5">
      <span class="text-sm text-slate-500">{{ quotations.length }} cotizaciones</span>
      <button @click="openCreate" class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Nueva cotización
      </button>
    </div>

    <div v-if="loading" class="space-y-2">
      <div v-for="i in 5" :key="i" class="h-14 rounded-2xl bg-slate-200 animate-pulse"/>
    </div>

    <div v-else class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
      <table class="w-full text-sm min-w-[700px]">
        <thead class="bg-slate-50 border-b border-slate-200">
          <tr>
            <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Cliente</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Ruta</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tipo</th>
            <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">P. Cliente</th>
            <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Margen</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado</th>
            <th class="text-right px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Acciones</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <tr v-for="q in quotations" :key="q.id" class="hover:bg-slate-50 transition-colors group">
            <td class="px-5 py-3 font-medium text-slate-800">{{ q.client?.company_name }}</td>
            <td class="px-4 py-3 text-slate-500 text-xs">
              <span class="font-mono bg-slate-100 px-1.5 py-0.5 rounded mr-1">{{ q.incoterm }}</span>
              {{ q.port_origin }} → {{ q.port_destination }}
            </td>
            <td class="px-4 py-3">
              <span :class="['text-xs font-semibold px-2 py-0.5 rounded-full', q.cargo_type==='FCL' ? 'bg-indigo-100 text-indigo-700' : 'bg-orange-100 text-orange-700']">{{ q.cargo_type }}</span>
            </td>
            <td class="px-4 py-3 text-right font-medium text-slate-800">${{ Number(q.price_client).toLocaleString() }}</td>
            <td class="px-4 py-3 text-right font-semibold" :class="q.margin >= 0 ? 'text-green-600':'text-red-500'">
              ${{ Number(q.margin).toLocaleString() }}
            </td>
            <td class="px-4 py-3"><StatusBadge :status="q.status" type="quotation"/></td>
            <td class="px-5 py-3 text-right">
              <div class="flex justify-end gap-2 items-center opacity-0 group-hover:opacity-100 transition-opacity">
                <button v-if="q.status !== 'aprobada'" @click="approve(q)"
                  class="text-xs px-2.5 py-1 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                  Aprobar
                </button>
                <button @click="openEdit(q)" class="text-slate-400 hover:text-blue-600 transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </button>
                <button v-if="q.status !== 'aprobada'" @click="deleteQ(q)" class="text-slate-400 hover:text-red-500 transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="quotations.length===0"><td colspan="7" class="py-12 text-center text-slate-400">Sin cotizaciones</td></tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <BaseModal :show="showModal" :title="editingQ ? 'Editar Cotización':'Nueva Cotización'" size="lg" @close="closeModal">
      <form id="q-form" @submit.prevent="save" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <!-- Cliente -->
          <div class="col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Cliente *</label>
            <select v-model="form.client_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition">
              <option value="">Seleccionar cliente...</option>
              <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.company_name }}</option>
            </select>
          </div>
          <!-- Incoterm + Tipo -->
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Incoterm *</label>
            <select v-model="form.incoterm" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition">
              <option v-for="i in incoterms" :key="i" :value="i">{{ i }}</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tipo de carga *</label>
            <select v-model="form.cargo_type" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition">
              <option value="FCL">FCL — Contenedor completo</option>
              <option value="LCL">LCL — Carga consolidada</option>
            </select>
          </div>
          <!-- Puertos -->
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Puerto de origen *</label>
            <input v-model="form.port_origin" required placeholder="Ej: Callao, Perú" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Puerto de destino *</label>
            <input v-model="form.port_destination" required placeholder="Ej: Rotterdam, Países Bajos" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <!-- Peso + Volumen -->
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Peso (kg) *</label>
            <input v-model="form.weight" type="number" step="0.01" required min="0.01" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Volumen (m³) *</label>
            <input v-model="form.volume" type="number" step="0.01" required min="0.01" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <!-- Precios -->
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Costo proveedor (USD) *</label>
            <input v-model="form.price_supplier" type="number" step="0.01" required min="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Precio cliente (USD) *</label>
            <input v-model="form.price_client" type="number" step="0.01" required min="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <!-- Margen preview -->
          <div class="col-span-2" v-if="previewMargin !== null">
            <div :class="['flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold', previewMargin >= 0 ? 'bg-green-50 border border-green-200 text-green-700' : 'bg-red-50 border border-red-200 text-red-600']">
              <span>Margen comercial (calculado)</span>
              <span>{{ previewMargin >= 0 ? '+' : '' }}${{ previewMargin.toLocaleString('es-PE', {minimumFractionDigits:2}) }}</span>
            </div>
          </div>
          <!-- Notas -->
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
        <button form="q-form" type="submit" :disabled="saving" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white text-sm font-medium rounded-xl transition-colors">
          {{ saving ? 'Guardando...' : (editingQ ? 'Actualizar':'Crear cotización') }}
        </button>
      </template>
    </BaseModal>
  </div>
</template>
