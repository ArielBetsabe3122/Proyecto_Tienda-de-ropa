<template>
  <div class="login-page">
    <div class="login-card">
      
      <div class="login-sidebar">
        <div class="sidebar-content">
          <h2 class="brand-name">NOVA STYLE</h2>
          
          <div class="image-placeholder accompanied-image">
            [imagen ]
            <p class="help-text">( &lt;img&gt;)</p>
          </div>

          <p class="quote">"La elegancia es la única belleza que nunca se desvanece."</p>
          <p class="footer-copy">Nova Style® Todos los derechos reservados 2026©.</p>
        </div>
      </div>

      <div class="form-section">
        <header class="form-header">
          
          <div class="image-placeholder boutique-logo-space">
            [  Logo]
          </div>
          
          <h3>NOVA STYLE</h3>
          
          <div class="tabs">
            <button 
              :class="{ active: activeTab === 'cliente' }" 
              @click="activeTab = 'cliente'">Clientes</button>
            <button 
              :class="{ active: activeTab === 'personal' }" 
              @click="activeTab = 'personal'">Personal</button>
          </div>
        </header>

        <form @submit.prevent="handleLogin" class="login-form">
          <div class="input-group">
            <label>
             {{ activeTab === 'cliente' ? 'Correo Electrónico' : 'IDEmpleado' }}
            </label>
            <input type="text" v-model="form.id" placeholder="" required>
          </div>

          <div class="input-group">
            <label>Contraseña</label>
            <input type="password" v-model="form.password" placeholder="••••••" required>
          </div>

          <p v-if="errorMsg" class="error-text">{{ errorMsg }}</p>

          <button type="submit" class="btn-login">Iniciar sesión</button>
        </form>
        
        <RouterLink to="/" class="btn-back">← Volver al inicio</RouterLink>
      </div>
    </div>
  </div>
</template>
<script setup lang="ts">
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router'; // Necesario para cambiar de ventana

const router = useRouter();
const activeTab = ref('personal'); 
const errorMsg = ref('');
const attempts = ref(0); // Contador para el RNF-03
const isBlocked = ref(false); // Estado de bloqueo

const form = reactive({
  id: '',
  password: ''
});

const handleLogin = () => {
  // 1. Verificar si la cuenta ya está bloqueada
  if (isBlocked.value) {
    errorMsg.value = "Cuenta bloqueada. Intente de nuevo en 15 minutos.";
    return;
  }

  console.log(`Validando acceso ${activeTab.value}:`, form.id);

  // 2. Simulación de validación (Esto conectará a tu backend en el futuro)
  if (form.id === '22161129' && form.password === '12345') {
    
    errorMsg.value = "";
    attempts.value = 0;
    
    alert(`Bienvenido ${activeTab.value}. Iniciando sistema...`);
    
    // RF-04: Redirección por Rol
    if (activeTab.value === 'personal') {
      // router.push('/admin-dashboard'); 
    } else {
      router.push('/'); // Al cliente lo regresamos a la tienda
    }

  } else {
    // 3. FALLO: Lógica de los 3 intentos (RNF-03)
    attempts.value++;
    
    if (attempts.value >= 3) {
      isBlocked.value = true;
      errorMsg.value = "Has superado el límite de 3 intentos. Acceso bloqueado.";
      
      // Simular desbloqueo después de un tiempo 
      setTimeout(() => {
        isBlocked.value = false;
        attempts.value = 0;
      }, 900000); // 
    } else {
      errorMsg.value = `Credenciales incorrectas. Intento ${attempts.value} de 3.`;
    }
  }
};
</script>
<style scoped>
/* ESTILOS GENERALES */
.login-page {
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #f0f2f5;
  font-family: 'Jost', sans-serif;
  margin: 0;
  padding: 0;
}

.login-card {
  display: flex;
  background: white;
  width: 1100px; 
  height: 650px;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

/* PLACEHOLDERS DE IMAGEN */
.image-placeholder {
  background-color: rgba(255, 255, 255, 0.1);
  border: 2px dashed rgba(255, 255, 255, 0.3);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: rgba(255, 255, 255, 0.7);
  font-size: 14px;
  border-radius: 8px;
}

/* LADO IZQUIERDO (Sidebar) */
.login-sidebar {
  flex: 1;
  background: linear-gradient(135deg, #1a1a1a 0%, #333333 100%);
  color: white;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 50px 40px;
  text-align: center;
}

.brand-name { font-family: 'Playfair Display', serif; letter-spacing: 4px; margin: 0; }

.accompanied-image {
  width: 100%;
  height: 300px; 
  margin: 30px 0;
}

.help-text { font-size: 10px; color: rgba(255,255,255,0.5); margin-top: 10px; }
.quote { font-style: italic; font-size: 15px; color: #ccc; max-width: 300px; margin: 0 auto; }
.footer-copy { font-size: 11px; color: rgba(255,255,255,0.4); margin: 0; }

/* LADO DERECHO (Formulario) */
.form-section {
  flex: 1.4;
  padding: 50px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.boutique-logo-space {
  width: 150px;
  height: 150px; 
  background-color: #f8f9ff;
  border: 2px dashed #dee2e6;
  color: #adb5bd;
  margin-bottom: 15px;
}

h3 { font-size: 20px; color: #333; margin: 0 0 30px 0; font-weight: 500; }

.tabs {
  background: #f1f3f9;
  padding: 5px;
  border-radius: 30px;
  display: flex;
  gap: 5px;
  margin-bottom: 35px;
}

.tabs button {
  border: none;
  background: none;
  padding: 12px 24px;
  border-radius: 25px;
  cursor: pointer;
  font-size: 14px;
  color: #6c757d;
  transition: all 0.3s ease;
  font-family: 'Jost', sans-serif;
}

.tabs button.active {
  background: #111; /* Negro de tu boutique */
  color: white;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

/* FORMULARIO E INPUTS */
.login-form { width: 100%; max-width: 400px; }
.input-group { margin-bottom: 25px; text-align: left; }
label { display: block; font-size: 15px; color: #495057; margin-bottom: 10px; font-weight: 500; }
input {
  width: 100%;
  padding: 15px;
  border-radius: 8px;
  border: 1px solid #dee2e6;
  background: #f8f9ff;
  font-size: 16px;
  font-family: 'Jost', sans-serif;
}
input:focus { outline: none; border-color: #111; box-shadow: 0 0 0 3px rgba(17,17,17,0.1); }

.btn-login {
  width: 100%;
  padding: 16px;
  background: #111;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: bold;
  cursor: pointer;
  margin-top: 15px;
  transition: background 0.3s;
}
.btn-login:hover { background: #333; }

.error-text { color: #dc3545; font-size: 14px; margin-bottom: 15px; }
.btn-back { margin-top: 25px; font-size: 13px; color: #6c757d; text-decoration: none; }
.btn-back:hover { color: #111; text-decoration: underline; }
</style>