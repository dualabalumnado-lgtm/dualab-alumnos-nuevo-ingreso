<template>
  <div id="scene" :class="{ on: isOn }" @click="toggleLamp">
    <div id="glow"></div>

    <div id="lamp-wrap">
      <div style="display:flex; align-items:flex-start; position:relative;">
        <div style="display:flex; flex-direction:column; align-items:center;">
          <div id="lamp-shade"></div>
          <div id="lamp-neck"></div>
          <div id="lamp-base"></div>
        </div>
        <div id="pull-string">
          <div id="pull-ball"></div>
        </div>
      </div>
      <div id="lamp-hint">{{ isOn ? 'clic para apagar' : 'haz clic para encender' }}</div>
    </div>

    <transition name="fade">
      <div v-show="isOn" id="login-box" @click.stop>
        <h2>Bienvenida</h2>
        <div class="field-group">
          <div class="field-label">Email</div>
          <input
            v-model="email"
            type="email"
            class="login-input"
            placeholder="test@test.com"
            @keyup.enter="login"
          />
        </div>
        <div class="field-group">
          <div class="field-label">Contraseña</div>
          <input
            v-model="password"
            type="password"
            class="login-input"
            placeholder="••••••••"
            @keyup.enter="login"
          />
        </div>
        <p v-if="error" class="error-msg">{{ error }}</p>
        <button id="login-btn" @click.stop="login" :disabled="loading">
          {{ loading ? 'Entrando...' : 'Entrar' }}
        </button>
      </div>
    </transition>

  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router     = useRouter()
const isOn       = ref(false)
const email      = ref('')
const password   = ref('')
const error      = ref('')
const loading    = ref(false)

const toggleLamp = () => { isOn.value = !isOn.value }

const login = async () => {
  error.value   = ''
  loading.value = true
  try {
    const res = await fetch('http://localhost:8000/api/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({ email: email.value, password: password.value })
    })
    const data = await res.json()
    if (!res.ok) {
      error.value = data.message || 'Credenciales incorrectas'
      return
    }
    localStorage.setItem('token', data.token)
    localStorage.setItem('user', JSON.stringify(data.user))
    router.push('/')
  } catch (e) {
    error.value = 'Error de conexión'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
#scene {
  min-height: 100vh;
  background: #0d1a12;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 60px;
  padding: 40px;
  position: relative;
  overflow: hidden;
  transition: background 0.8s ease;
  cursor: pointer;
}
#scene.on { background: #1e3d20; }

#glow {
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: radial-gradient(ellipse 320px 220px at 30% 38%, rgba(89,191,56,0) 0%, transparent 80%);
  transition: background 0.8s ease;
  pointer-events: none;
}
#scene.on #glow {
  background: radial-gradient(ellipse 380px 280px at 30% 38%, rgba(140,220,80,0.28) 0%, rgba(89,191,56,0.08) 60%, transparent 85%);
}
#lamp-wrap { display: flex; flex-direction: column; align-items: flex-start; user-select: none; }
#lamp-shade {
  width: 100px; height: 60px;
  background: #c8c0b0;
  border-radius: 50% 50% 10% 10% / 80% 80% 20% 20%;
  transition: background 0.5s, box-shadow 0.5s;
}
#scene.on #lamp-shade {
  background: #fff8e7;
  box-shadow: 0 0 40px 12px rgba(255,230,120,0.45), 0 0 80px 30px rgba(180,220,80,0.18);
}
#lamp-neck { width: 6px; height: 90px; background: #9aab8e; border-radius: 3px; }
#lamp-base { width: 70px; height: 14px; background: #9aab8e; border-radius: 7px; }
#pull-string {
  width: 2px;
  height: 60px;
  background: #6b7c60;
  border-radius: 1px;
  position: absolute;
  top: 70px;
  right: 55px;
}
#pull-ball {
  width: 10px; height: 10px; border-radius: 50%;
  background: #c8a84b; position: absolute; bottom: -5px; left: -4px;
  transition: background 0.4s;
}
#scene.on #pull-ball { background: #f5c842; }
#lamp-hint { font-size: 11px; color: #4a6040; margin-top: 12px; transition: color 0.5s; }
#scene.on #lamp-hint { color: #9ad878; }

#login-box {
  background: #1a2e1c;
  border: 0.5px solid #3a5a32;
  border-radius: 14px;
  padding: 32px 28px;
  width: 260px;
  cursor: default;
}
#login-box h2 { color: #e8f0e4; font-size: 18px; font-weight: 500; margin-bottom: 22px; text-align: center; }
.field-label { font-size: 11px; color: #5a7a52; letter-spacing: 0.06em; text-transform: uppercase; margin-bottom: 5px; }
.field-group { margin-bottom: 16px; }
.login-input {
  width: 100%; background: #0d1a10; border: 0.5px solid #2e4428;
  border-radius: 8px; padding: 9px 12px; color: #c8dfc0; font-size: 13px; outline: none;
  transition: border-color 0.2s;
}
.login-input:focus { border-color: #59BF38; }
#login-btn {
  width: 100%; padding: 10px; background: #59BF38; color: #0d1a10;
  border: none; border-radius: 8px; font-size: 14px; font-weight: 500;
  cursor: pointer; margin-top: 6px; transition: background 0.2s;
}
#login-btn:hover:not(:disabled) { background: #70d44e; }
#login-btn:disabled { opacity: 0.6; cursor: not-allowed; }
.error-msg { color: #ff6b6b; font-size: 12px; margin-bottom: 8px; text-align: center; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.5s, transform 0.5s; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(12px); }
</style>