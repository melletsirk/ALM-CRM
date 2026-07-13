<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '@/services/api'
import StatusBadge from '@/components/ui/StatusBadge.vue'
import BaseModal   from '@/components/ui/BaseModal.vue'

const route   = useRoute()
const router  = useRouter()
const op      = ref(null)
const loading = ref(true)
const saving  = ref(false)
const uploading = ref(false)
const showEditModal = ref(false)
const fileInput     = ref(null)
const uploadError   = ref('')
const apiBaseUrl    = import.meta.env.VITE_API_URL || ''

const form = ref({ shipping_company:'', international_agent:'', bl_number:'', dam_number:'', status:'', notes:'' })

const statusFlow = ['preparacion','en_transito','aduanas','entregado','finalizado']
const statusLabel = { preparacion:'Preparación', en_transito:'En tránsito', aduanas:'Aduanas', entregado:'Entregado', finalizado:'Finalizado' }

async function fetchOp() {
  loading.value = true
  try {
    const { data } = await api.get(`/operations/${route.params.id}`)
    op.value = data.data
  } finally { loading.value = false }
}

function openEdit() {
  form.value = {
    shipping_company:    op.value.shipping_company    || '',
    international_agent: op.value.international_agent || '',
    bl_number:           op.value.bl_number           || '',
    dam_number:          op.value.dam_number          || '',
    status:              op.value.status,
    notes:               op.value.notes               || '',
  }
  showEditModal.value = true
}

async function saveOp() {
  saving.value = true
  try {
    const { data } = await api.put(`/operations/${op.value.id}`, form.value)
    op.value = data.data
    showEditModal.value = false
  } finally { saving.value = false }
}

async function uploadDocument() {
  const file = fileInput.value?.files?.[0]
  if (!file) return
  uploadError.value = ''

  if (file.type !== 'application/pdf') { uploadError.value = 'Solo se permiten archivos PDF.'; return }
  if (file.size > 10 * 1024 * 1024)   { uploadError.value = 'El archivo supera los 10 MB.'; return }

  uploading.value = true
  try {
    const fd = new FormData()
    fd.append('file', file)
    await api.post(`/operations/${op.value.id}/documents`, fd, { headers: { 'Content-Type': 'multipart/form-data' } })
    fileInput.value.value = ''
    await fetchOp() // recarga con el documento nuevo
  } catch(e) {
    uploadError.value = e.response?.data?.message || 'Error al subir el archivo.'
  } finally { uploading.value = false }
}

async function deleteDoc(doc) {
  if (!confirm(`¿Eliminar "${doc.original_name}"?`)) return
  await api.delete(`/operations/${op.value.id}/documents/${doc.id}`)
  op.value.documents = op.value.documents.filter(d => d.id !== doc.id)
}

function formatSize(bytes) {
  if (bytes < 1024) return bytes + ' B'
  if (bytes < 1024*1024) return (bytes/1024).toFixed(1) + ' KB'
  return (bytes/(1024*1024)).toFixed(1) + ' MB'
}

onMounted(fetchOp)
</script>

<template>
  <div>
    <button @click="router.back()" class="flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 mb-5 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Volver a Operaciones
    </button>

    <div v-if="loading" class="grid grid-cols-3 gap-4">
      <div class="col-span-2 h-80 rounded-2xl bg-slate-200 animate-pulse"/>
      <div class="h-80 rounded-2xl bg-slate-200 animate-pulse"/>
    </div>

    <template v-else-if="op">
      <!-- Header -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-5">
        <div class="flex items-start justify-between flex-wrap gap-4">
          <div>
            <div class="flex items-center gap-3 mb-1">
              <h2 class="text-xl font-bold text-slate-800 font-mono">{{ op.operation_code }}</h2>
              <StatusBadge :status="op.status" type="operation"/>
            </div>
            <p class="text-slate-500 text-sm">{{ op.client?.company_name }}</p>
          </div>
          <button @click="openEdit" class="flex items-center gap-2 px-4 py-2 border border-slate-300 hover:border-blue-400 text-slate-600 hover:text-blue-600 text-sm rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Editar operación
          </button>
        </div>

        <!-- Pipeline visual -->
        <div class="flex items-center gap-1 mt-5 overflow-x-auto pb-1">
          <template v-for="(s, idx) in statusFlow" :key="s">
            <div :class="['flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition-all',
              op.status === s ? 'bg-blue-600 text-white shadow-sm' :
              statusFlow.indexOf(op.status) > idx ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-400']">
              <svg v-if="statusFlow.indexOf(op.status) > idx" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
              {{ statusLabel[s] }}
            </div>
            <div v-if="idx < statusFlow.length - 1" class="w-4 h-px bg-slate-200 shrink-0"/>
          </template>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Columna izquierda: info + documentos -->
        <div class="lg:col-span-2 space-y-5">
          <!-- Datos logísticos -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-4">Datos logísticos</h3>
            <div class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
              <template v-for="(label, key) in { shipping_company:'Naviera', international_agent:'Agente internacional', bl_number:'BL Number', dam_number:'DAM', 'quotation.incoterm':'Incoterm', 'quotation.cargo_type':'Tipo carga' }" :key="key">
                <span class="text-slate-500">{{ label }}</span>
                <span class="font-medium text-slate-800">
                  {{ key.includes('.') ? (op.quotation?.[key.split('.')[1]] || '—') : (op[key] || '—') }}
                </span>
              </template>
            </div>
          </div>

          <!-- Documentos -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-4">Documentos</h3>

            <!-- Upload -->
            <div class="border-2 border-dashed border-slate-200 hover:border-blue-300 rounded-xl p-4 text-center transition-colors mb-4">
              <input ref="fileInput" type="file" accept=".pdf" class="hidden" @change="uploadDocument"/>
              <button @click="fileInput.click()" :disabled="uploading"
                class="flex flex-col items-center gap-2 w-full text-slate-400 hover:text-blue-600 transition-colors disabled:opacity-60">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m5 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z"/>
                </svg>
                <span class="text-sm">{{ uploading ? 'Subiendo...' : 'Clic para subir PDF (máx. 10 MB)' }}</span>
              </button>
            </div>
            <transition name="slide">
              <p v-if="uploadError" class="text-red-500 text-xs bg-red-50 border border-red-200 rounded-xl px-3 py-2 mb-3">{{ uploadError }}</p>
            </transition>

            <!-- Lista documentos -->
            <div class="space-y-2">
              <div v-if="!op.documents?.length" class="text-sm text-slate-400 text-center py-4">Sin documentos adjuntos</div>
              <div v-for="doc in op.documents" :key="doc.id"
                class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 hover:border-blue-200 transition-colors group">
                <div class="flex items-center gap-2.5 min-w-0">
                  <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m5 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z"/>
                  </svg>
                  <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-700 truncate">{{ doc.original_name }}</p>
                    <p class="text-xs text-slate-400">{{ formatSize(doc.file_size) }} · {{ doc.uploaded_by?.name }}</p>
                  </div>
                </div>
                <div class="flex gap-1 shrink-0">
                  <a :href="`${apiBaseUrl}/storage/${doc.url?.split('/storage/')[1] || ''}`" target="_blank"
                    class="p-1.5 rounded-lg hover:bg-blue-100 text-slate-400 hover:text-blue-600 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                  </a>
                  <button @click="deleteDoc(doc)" class="p-1.5 rounded-lg hover:bg-red-100 text-slate-400 hover:text-red-500 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Timeline -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 h-fit">
          <h3 class="text-sm font-semibold text-slate-700 mb-4">Historial de eventos</h3>
          <div class="space-y-4">
            <div v-if="!op.timeline_events?.length" class="text-sm text-slate-400 text-center py-4">Sin eventos</div>
            <div v-for="evt in op.timeline_events" :key="evt.id" class="flex gap-3">
              <div class="flex flex-col items-center">
                <div class="w-2.5 h-2.5 rounded-full bg-blue-500 mt-0.5 shrink-0"/>
                <div class="w-px flex-1 bg-slate-200 mt-1"/>
              </div>
              <div class="pb-4 min-w-0">
                <p class="text-sm font-semibold text-slate-800">{{ evt.title }}</p>
                <p v-if="evt.description" class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ evt.description }}</p>
                <div class="flex items-center gap-2 mt-1.5">
                  <span class="text-xs text-slate-400">{{ evt.user?.name }}</span>
                  <span class="text-slate-200">·</span>
                  <span class="text-xs text-slate-400">{{ new Date(evt.created_at).toLocaleDateString('es-PE', { day:'2-digit', month:'short', hour:'2-digit', minute:'2-digit' }) }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>

    <!-- Modal editar operación -->
    <BaseModal :show="showEditModal" title="Editar Operación" @close="showEditModal=false">
      <form id="op-form" @submit.prevent="saveOp" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Estado</label>
            <select v-model="form.status" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition">
              <option v-for="s in statusFlow" :key="s" :value="s">{{ statusLabel[s] }}</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Naviera</label>
            <input v-model="form.shipping_company" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Agente internacional</label>
            <input v-model="form.international_agent" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">BL Number</label>
            <input v-model="form.bl_number" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition font-mono"/>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">DAM</label>
            <input v-model="form.dam_number" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition font-mono"/>
          </div>
          <div class="col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Notas</label>
            <textarea v-model="form.notes" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-500 transition resize-none"/>
          </div>
        </div>
      </form>
      <template #footer>
        <button @click="showEditModal=false" class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">Cancelar</button>
        <button form="op-form" type="submit" :disabled="saving" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white text-sm font-medium rounded-xl transition-colors">
          {{ saving ? 'Guardando...' : 'Actualizar' }}
        </button>
      </template>
    </BaseModal>
  </div>
</template>
