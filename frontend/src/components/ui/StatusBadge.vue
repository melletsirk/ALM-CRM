<script setup>
defineProps({ status: String, type: { type: String, default: 'lead' } })

const configs = {
  lead: {
    nuevo:     { text: 'Nuevo',     cls: 'bg-slate-100 text-slate-600' },
    contactar: { text: 'Contactar', cls: 'bg-blue-100 text-blue-700' },
    cotizar:   { text: 'Cotizar',   cls: 'bg-amber-100 text-amber-700' },
    ganado:    { text: 'Ganado',    cls: 'bg-green-100 text-green-700' },
  },
  quotation: {
    nueva:     { text: 'Nueva',     cls: 'bg-slate-100 text-slate-600' },
    pendiente: { text: 'Pendiente', cls: 'bg-amber-100 text-amber-700' },
    aprobada:  { text: 'Aprobada',  cls: 'bg-green-100 text-green-700' },
  },
  operation: {
    preparacion: { text: 'Preparación', cls: 'bg-slate-100 text-slate-600' },
    en_transito: { text: 'En tránsito', cls: 'bg-blue-100 text-blue-700' },
    aduanas:     { text: 'Aduanas',     cls: 'bg-purple-100 text-purple-700' },
    entregado:   { text: 'Entregado',   cls: 'bg-cyan-100 text-cyan-700' },
    finalizado:  { text: 'Finalizado',  cls: 'bg-green-100 text-green-700' },
  },
  invoice: {
    pendiente:  { text: 'Pendiente',  cls: 'bg-amber-100 text-amber-700' },
    facturado:  { text: 'Facturado',  cls: 'bg-blue-100 text-blue-700' },
    cobrado:    { text: 'Cobrado',    cls: 'bg-green-100 text-green-700' },
  },
}

const badge = (type, status) => configs[type]?.[status] ?? { text: status, cls: 'bg-slate-100 text-slate-500' }
</script>

<template>
  <span :class="['inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium', badge(type, status).cls]">
    {{ badge(type, status).text }}
  </span>
</template>
