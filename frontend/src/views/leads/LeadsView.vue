<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/services/api'
import BaseModal  from '@/components/ui/BaseModal.vue'
import StatusBadge from '@/components/ui/StatusBadge.vue'

// ── Estado ────────────────────────────────────────────────────────
const leads   = ref([])
const loading = ref(true)
const view    = ref('kanban') // 'kanban' | 'list'
const showModal   = ref(false)
const editingLead = ref(null)
const saving      = ref(false)
const error       = ref('')

const form = ref({ company_name:'', contact_name:'', email:'', phone:'', status:'nuevo', notes:'' })

// ── Columnas Kanban ───────────────────────────────────────────────
const columns = [
  { key:'nuevo',     label:'Nuevo',     color:'bg-slate-200 text-slate-700' },
  { key:'contactar', label:'Contactar', color:'bg-blue-100 text-blue-700' },
  { key:'cotizar',   label:'Cotizar',   color:'bg-amber-100 text-amber-700' },
  { key:'ganado',    label:'Ganado',    color:'bg-green-100 text-green-700' },
]

const byStatus = (status) => leads.value.filter(l => l.status === status)

// ── API ───────────────────────────────────────────────────────────
async function fetchLeads() {
  loading.value = true
  try { leads.value = (await api.get('/leads')).data.data }
  finally { loading.value = false }
}

async function save() {
  saving.value = true; error.value = ''
  try {
    if (editingLead.value) {
      const { data } = await api.put(`/leads/${editingLead.value.id}`, form.value)
      const idx = leads.value.findIndex(l => l.id === data.data.id)
      if (idx !== -1) leads.value[idx] = data.data
    } else {
      const { data } = await api.post('/leads', form.value)
      leads.value.unshift(data.data)
    }
    closeModal()
  } catch (e) {
    error.value = e.response?.data?.message || 'Error al guardar.'
  } finally { saving.value = false }
}

async function moveStatus(lead, newStatus) {
  if (lead.status === newStatus) return
  const { data } = await api.patch(`/leads/${lead.id}`, { status: newStatus })
  const idx = leads.value.findIndex(l => l.id === lead.id)
  if (idx !== -1) leads.value[idx] = data.data
}

async function deleteLead(lead) {
  if (!confirm(`¿Eliminar el lead "${lead.company_name}"?`)) return
  await api.delete(`/leads/${lead.id}`)
  leads.value = leads.value.filter(l => l.id !== lead.id)
}

// ── Modal ─────────────────────────────────────────────────────────
function openCreate() {
  editingLead.value = null
  form.value = { company_name:'', contact_name:'', email:'', phone:'', status:'nuevo', notes:'' }
  showModal.value = true
}
function openEdit(lead) {
  editingLead.value = lead
  form.value = { company_name: lead.company_name, contact_name: lead.contact_name,
    email: lead.email||'', phone: lead.phone||'', status: lead.status, notes: lead.notes||'' }
  showModal.value = true
}
function closeModal() { showModal.value = false; editingLead.value = null; error.value = '' }

onMounted(fetchLeads)
</script>

<template>
  <div>
    <!-- Toolbar -->
    <div class="flex items-center justify-between mb-5 gap-3 flex-wrap">
      <div class="flex items-center gap-2">
        <!-- Toggle vista -->
        <div class="flex items-center bg-white border border-slate-200 rounded-lg p-0.5 shadow-sm">
          <button @click="view='kanban'" :class="['px-3 py-1.5 rounded-md text-sm font-medium transition-colors', view==='kanban' ? 'bg-slate-800 text-white' : 'text-slate-500 hover:text-slate-700']">Kanban</button>
          <button @click="view='list'"   :class="['px-3 py-1.5 rounded-md text-sm font-medium transition-colors', view==='list'   ? 'bg-slate-800 text-white' : 'text-slate-500 hover:text-slate-700']">Lista</button>
        </div>
        <span class="text-sm text-slate-500">{{ leads.length }} leads</span>
      </div>
      <button @click="openCreate"
        class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Nuevo lead
      </button>
    </div>

    <!-- Skeleton -->
    <div v-if="loading" class="grid grid-cols-4 gap-4">
      <div v-for="i in 4" :key="i" class="h-64 rounded-2xl bg-slate-200 animate-pulse"/>
    </div>

    <!-- KANBAN ──────────────────────────────────────────────────── -->
    <div v-else-if="view==='kanban'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div v-for="col in columns" :key="col.key"
        class="bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col overflow-hidden">
        <!-- Header columna -->
        <div :class="['flex items-center justify-between px-4 py-3 border-b border-slate-100']">
          <span :class="['text-xs font-semibold px-2 py-0.5 rounded-full', col.color]">{{ col.label }}</span>
          <span class="text-xs font-medium text-slate-500 bg-slate-100 rounded-full px-2 py-0.5">{{ byStatus(col.key).length }}</span>
        </div>
        <!-- Cards -->
        <div class="flex-1 p-3 space-y-2.5 overflow-y-auto min-h-[200px] max-h-[60vh]">
          <div v-if="byStatus(col.key).length === 0" class="text-center py-8 text-slate-400 text-sm">Sin leads</div>
          <div v-for="lead in byStatus(col.key)" :key="lead.id"
            class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 hover:border-blue-300 hover:shadow-sm transition-all group">
            <div class="flex items-start justify-between gap-2 mb-2">
              <p class="font-semibold text-slate-800 text-sm leading-tight">{{ lead.company_name }}</p>
              <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity shrink-0">
                <button @click="openEdit(lead)" class="p-1 rounded-lg hover:bg-blue-100 text-slate-400 hover:text-blue-600 transition-colors">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </button>
                <button @click="deleteLead(lead)" class="p-1 rounded-lg hover:bg-red-100 text-slate-400 hover:text-red-600 transition-colors">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                </button>
              </div>
            </div>
            <p class="text-xs text-slate-500 mb-1">{{ lead.contact_name }}</p>
            <p v-if="lead.email" class="text-xs text-slate-400 truncate mb-3">{{ lead.email }}</p>
            <!-- Mover de columna -->
            <div class="flex gap-1 flex-wrap">
              <button v-for="c in columns.filter(c => c.key !== col.key)" :key="c.key"
                @click="moveStatus(lead, c.key)"
                :class="['text-[10px] px-2 py-0.5 rounded-full border transition-colors', c.color, 'border-transparent hover:border-current opacity-60 hover:opacity-100']">
                → {{ c.label }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- LISTA ───────────────────────────────────────────────────── -->
    <div v-else class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200">
          <tr>
            <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Empresa</th>
            <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Contacto</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado</th>
            <th class="text-right px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Acciones</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <tr v-for="lead in leads" :key="lead.id" class="hover:bg-slate-50 transition-colors">
            <td class="px-5 py-3 font-medium text-slate-800">{{ lead.company_name }}</td>
            <td class="px-5 py-3 text-slate-500">{{ lead.contact_name }}</td>
            <td class="px-4 py-3"><StatusBadge :status="lead.status" type="lead" /></td>
            <td class="px-5 py-3 text-right">
              <div class="flex justify-end gap-2">
                <button @click="openEdit(lead)" class="text-slate-400 hover:text-blue-600 transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </button>
                <button @click="deleteLead(lead)" class="text-slate-400 hover:text-red-500 transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="leads.length === 0"><td colspan="4" class="px-5 py-12 text-center text-slate-400">Sin leads registrados</td></tr>
        </tbody>
      </table>
    </div>

    <!-- MODAL Crear/Editar ───────────────────────────────────────── -->
    <BaseModal :show="showModal" :title="editingLead ? 'Editar Lead' : 'Nuevo Lead'" @close="closeModal">
      <form id="lead-form" @submit.prevent="save" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Empresa *</label>
            <input v-model="form.company_name" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-200 transition" />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Contacto *</label>
            <input v-model="form.contact_name" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-200 transition" />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Estado</label>
            <select v-model="form.status" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition">
              <option value="nuevo">Nuevo</option>
              <option value="contactar">Contactar</option>
              <option value="cotizar">Cotizar</option>
              <option value="ganado">Ganado</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input v-model="form.email" type="email" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition" />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
            <input v-model="form.phone" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition" />
          </div>
          <div class="col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Notas</label>
            <textarea v-model="form.notes" rows="3" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition resize-none" />
          </div>
        </div>
        <transition name="slide">
          <p v-if="error" class="text-red-600 text-sm bg-red-50 border border-red-200 rounded-xl px-3 py-2">{{ error }}</p>
        </transition>
      </form>
      <template #footer>
        <button @click="closeModal" class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">Cancelar</button>
        <button form="lead-form" type="submit" :disabled="saving"
          class="px-5 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white text-sm font-medium rounded-xl transition-colors">
          {{ saving ? 'Guardando...' : (editingLead ? 'Actualizar' : 'Crear lead') }}
        </button>
      </template>
    </BaseModal>
  </div>
</template>
