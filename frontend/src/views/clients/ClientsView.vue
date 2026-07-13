<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/services/api'
import BaseModal from '@/components/ui/BaseModal.vue'

const router  = useRouter()
const clients = ref([])
const loading = ref(true)
const showModal    = ref(false)
const editingClient = ref(null)
const saving = ref(false)
const error  = ref('')

const blank = () => ({ company_name:'', ruc:'', contact_name:'', email:'', phone:'', address:'' })
const form  = ref(blank())

async function fetchClients() {
  loading.value = true
  try { clients.value = (await api.get('/clients')).data.data }
  finally { loading.value = false }
}

async function save() {
  saving.value = true; error.value = ''
  try {
    if (editingClient.value) {
      const { data } = await api.put(`/clients/${editingClient.value.id}`, form.value)
      const idx = clients.value.findIndex(c => c.id === data.data.id)
      if (idx !== -1) clients.value[idx] = data.data
    } else {
      const { data } = await api.post('/clients', form.value)
      clients.value.unshift(data.data)
    }
    closeModal()
  } catch (e) {
    error.value = e.response?.data?.message || Object.values(e.response?.data?.errors || {})[0]?.[0] || 'Error al guardar.'
  } finally { saving.value = false }
}

async function deleteClient(client) {
  if (!confirm(`¿Eliminar a "${client.company_name}"?`)) return
  await api.delete(`/clients/${client.id}`)
  clients.value = clients.value.filter(c => c.id !== client.id)
}

function openCreate() { editingClient.value = null; form.value = blank(); showModal.value = true }
function openEdit(c)  { editingClient.value = c; form.value = { company_name:c.company_name, ruc:c.ruc||'', contact_name:c.contact_name||'', email:c.email||'', phone:c.phone||'', address:c.address||'' }; showModal.value = true }
function closeModal() { showModal.value = false; editingClient.value = null; error.value = '' }

onMounted(fetchClients)
</script>

<template>
  <div>
    <!-- Toolbar -->
    <div class="flex items-center justify-between mb-5">
      <span class="text-sm text-slate-500">{{ clients.length }} clientes registrados</span>
      <button @click="openCreate" class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Nuevo cliente
      </button>
    </div>

    <!-- Skeleton -->
    <div v-if="loading" class="space-y-2">
      <div v-for="i in 5" :key="i" class="h-14 rounded-2xl bg-slate-200 animate-pulse"/>
    </div>

    <!-- Tabla -->
    <div v-else class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200">
          <tr>
            <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Empresa</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">RUC</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Contacto</th>
            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
            <th class="text-right px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Acciones</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <tr v-for="c in clients" :key="c.id" class="hover:bg-slate-50 transition-colors group">
            <td class="px-5 py-3">
              <button @click="router.push(`/clients/${c.id}`)" class="font-semibold text-blue-600 hover:underline text-left">{{ c.company_name }}</button>
            </td>
            <td class="px-4 py-3 text-slate-500 font-mono text-xs">{{ c.ruc || '—' }}</td>
            <td class="px-4 py-3 text-slate-600">{{ c.contact_name || '—' }}</td>
            <td class="px-4 py-3 text-slate-500 truncate max-w-[180px]">{{ c.email || '—' }}</td>
            <td class="px-5 py-3 text-right">
              <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <button @click="router.push(`/clients/${c.id}`)" class="text-xs text-slate-500 hover:text-blue-600 transition-colors px-2 py-1 rounded-lg hover:bg-blue-50">Ver ficha</button>
                <button @click="openEdit(c)" class="text-slate-400 hover:text-blue-600 transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </button>
                <button @click="deleteClient(c)" class="text-slate-400 hover:text-red-500 transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="clients.length === 0">
            <td colspan="5" class="px-5 py-12 text-center text-slate-400">Sin clientes registrados</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <BaseModal :show="showModal" :title="editingClient ? 'Editar Cliente' : 'Nuevo Cliente'" @close="closeModal">
      <form id="client-form" @submit.prevent="save" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Razón social *</label>
            <input v-model="form.company_name" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-200 transition"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">RUC</label>
            <input v-model="form.ruc" maxlength="11" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition font-mono"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nombre de contacto</label>
            <input v-model="form.contact_name" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input v-model="form.email" type="email" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
            <input v-model="form.phone" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <div class="col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Dirección</label>
            <input v-model="form.address" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
        </div>
        <transition name="slide">
          <p v-if="error" class="text-red-600 text-sm bg-red-50 border border-red-200 rounded-xl px-3 py-2">{{ error }}</p>
        </transition>
      </form>
      <template #footer>
        <button @click="closeModal" class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">Cancelar</button>
        <button form="client-form" type="submit" :disabled="saving" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white text-sm font-medium rounded-xl transition-colors">
          {{ saving ? 'Guardando...' : (editingClient ? 'Actualizar' : 'Crear cliente') }}
        </button>
      </template>
    </BaseModal>
  </div>
</template>
