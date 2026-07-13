<script setup>
import { reactive } from 'vue'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()

const form = reactive({
  email:    '',
  password: '',
})

async function handleLogin() {
  await auth.login(form)
}
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-blue-950 flex items-center justify-center p-4">
    <!-- Card de login -->
    <div class="w-full max-w-md">
      <!-- Header -->
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-blue-600 shadow-xl mb-4">
          <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M12 3L2 7.5l10 4.5 10-4.5L12 3zM2 12l10 4.5L22 12M2 16.5l10 4.5 10-4.5" />
          </svg>
        </div>
        <h1 class="text-2xl font-bold text-white">ALM Logistic CRM</h1>
        <p class="text-slate-400 text-sm mt-1">Inicia sesión para continuar</p>
      </div>

      <!-- Formulario -->
      <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 shadow-2xl">
        <form @submit.prevent="handleLogin" class="space-y-5">
          <!-- Email -->
          <div>
            <label class="block text-sm font-medium text-slate-300 mb-1.5">
              Correo electrónico
            </label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              autocomplete="email"
              required
              placeholder="usuario@almlogistic.pe"
              class="w-full px-4 py-2.5 rounded-xl bg-slate-800/60 border border-slate-600 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 transition"
            />
          </div>

          <!-- Password -->
          <div>
            <label class="block text-sm font-medium text-slate-300 mb-1.5">
              Contraseña
            </label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              autocomplete="current-password"
              required
              placeholder="••••••••"
              class="w-full px-4 py-2.5 rounded-xl bg-slate-800/60 border border-slate-600 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 transition"
            />
          </div>

          <!-- Error -->
          <transition name="slide">
            <div v-if="auth.error"
              class="flex items-center gap-2 px-4 py-3 rounded-xl bg-red-500/15 border border-red-500/30 text-red-300 text-sm">
              <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
              {{ auth.error }}
            </div>
          </transition>

          <!-- Submit -->
          <button
            id="btn-login"
            type="submit"
            :disabled="auth.loading"
            class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-60 disabled:cursor-not-allowed text-white font-semibold text-sm transition-all duration-150 flex items-center justify-center gap-2 shadow-lg shadow-blue-900/40"
          >
            <svg v-if="auth.loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
            </svg>
            {{ auth.loading ? 'Iniciando sesión...' : 'Iniciar sesión' }}
          </button>
        </form>

        <!-- Credenciales de prueba -->
        <div class="mt-6 pt-5 border-t border-white/10">
          <p class="text-xs text-slate-500 text-center mb-3">Usuarios de prueba</p>
          <div class="space-y-1.5 text-xs text-slate-400">
            <div class="flex justify-between px-3 py-1.5 rounded-lg bg-slate-800/40">
              <span>gerente@almlogistic.pe</span>
              <span class="text-blue-400">Gerente</span>
            </div>
            <div class="flex justify-between px-3 py-1.5 rounded-lg bg-slate-800/40">
              <span>operaciones@almlogistic.pe</span>
              <span class="text-blue-400">Operaciones</span>
            </div>
            <div class="flex justify-between px-3 py-1.5 rounded-lg bg-slate-800/40">
              <span>administracion@almlogistic.pe</span>
              <span class="text-blue-400">Admin</span>
            </div>
            <p class="text-center text-slate-600 pt-1">Contraseña: <span class="text-slate-400">password</span></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
