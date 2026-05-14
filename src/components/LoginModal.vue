<template>
  <Teleport to="body">
    
    <div v-if="mostrar" class="modal-overlay" @click.self="$emit('close')">
      
      <div class="modal-card">
        <button class="close-btn" @click="$emit('close')">&times;</button>

        <header class="modal-header">
          <div class="logo-placeholder">Nova Style</div>
          <h2 class="brand-title">BIENVENIDO</h2>
          <p class="subtitle">Inicia sesión para continuar</p>
        </header>

        <form @submit.prevent="handleLogin" class="login-form">
          <div class="input-group">
            <label>Correo Electrónico</label>
            <input 
              type="email" 
              v-model="form.email" 
              placeholder="usuario@ejemplo.com" 
              required
            >
          </div>

          <div class="input-group">
            <label>Contraseña</label>
            <div class="password-wrapper">
              <input 
                :type="showPass ? 'text' : 'password'" 
                v-model="form.password" 
                placeholder="••••••" 
                required
              >
              <span class="show-link" @click="showPass = !showPass">
                {{ showPass ? 'Ocultar' : 'Mostrar' }}
              </span>
            </div>
              <p v-if="errorMsg" class="error-msg-login">
                {{ errorMsg }}
              </p>

              <a href="#" class="forgot-link">¿Olvidó su contraseña?</a>
            </div>

          <button type="submit" class="btn-continue" :disabled="loading || bloqueado">
            {{ bloqueado ? 'BLOQUEADO' : (loading ? 'CARGANDO...' : 'CONTINUAR') }}
          </button>
        </form>

        <div class="register-footer">
          <p>
            ¿No tienes cuenta? 
            <RouterLink to="/registro" class="link-subrayado" @click="$emit('close')">
              Crear cuenta
            </RouterLink>
          </p>
        </div>

        <footer class="legal-footer">
          Al continuar, aceptas nuestros <span>Términos de servicio</span> y <span>Política de privacidad</span>.
        </footer>
      </div> </div> 
  </Teleport> 
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';

// 1. DEFINIR COMUNICACIÓN CON EL PADRE (LANDING)
// 'mostrar' reemplaza a tu antiguo 'isOpen'
defineProps(['mostrar']); 
// 'close' es el evento que le avisará a la Landing que oculte el modal
const emit = defineEmits(['close']);

const router = useRouter();
const showPass = ref(false);
const loading = ref(false);

const intentos = ref(0);
const bloqueado = ref(false);

const errorMsg = ref(''); // Nueva variable para el texto en rojo

const handleLogin = async () => {
  errorMsg.value = ''; // Limpiamos el error al iniciar

  if (bloqueado.value) {
    errorMsg.value = "Cuenta bloqueada temporalmente.";
    return;
  }

  loading.value = true;

  // Simulación de validación
  const usuarioValido = "admin@novastyle.com";
  const passValida = "12345";

  setTimeout(() => {
    if (form.email === usuarioValido && form.password === passValida) {
      intentos.value = 0;
      emit('close'); 
      router.push('/perfil'); 
    } else {
      // AQUÍ CALCULAMOS EL MENSAJE DINÁMICO
      intentos.value++;
      
      if (intentos.value >= 3) {
        bloqueado.value = true;
        errorMsg.value = "Has superado los 3 intentos. Acceso bloqueado.";
      } else {
        // Esto pondrá el texto "Intento número 1", "Intento número 2", etc.
        errorMsg.value = `Credenciales incorrectas. Intento número ${intentos.value} de 3.`;
      }
    }
    loading.value = false;
  }, 800);
};


const form = reactive({
  email: '',
  password: ''
});

const irARegistro = () => {
  emit('close');           // Cierra el modal
  router.push('/registro'); // Te manda a la página de RegistrarUsuario.vue
};
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.75);
  display: flex; align-items: center; justify-content: center;
  z-index: 1000;
  font-family: 'Jost', sans-serif;
  backdrop-filter: blur(5px);
}

.modal-card {
  background: white;
  width: 90%;
  max-width: 450px;
  padding: 50px 40px;
  border-radius: 12px;
  position: relative;
  text-align: center;
  box-shadow: 0 20px 50px rgba(0,0,0,0.5);
}

.close-btn {
  position: absolute;
  top: 15px; right: 20px;
  background: none; border: none;
  font-size: 28px; cursor: pointer; color: #999;
}

.logo-placeholder {
  font-family: 'Playfair Display', serif;
  font-size: 26px;
  letter-spacing: 4px;
  text-transform: uppercase;
  margin-bottom: 5px;
}

.brand-title {
  font-size: 16px;
  font-weight: 700;
  letter-spacing: 1px;
  margin-bottom: 5px;
}

.subtitle {
  color: #666;
  font-size: 14px;
  margin-bottom: 35px;
}

.login-form {
  width: 100%;
}

.input-group {
  margin-bottom: 20px;
  text-align: left;
}
.link-subrayado {
  color: #000000 !important; 
  font-weight: 800;           
  text-decoration: underline; 
  text-decoration-thickness: 2px; 
  text-underline-offset: 3px;     
  cursor: pointer;
}

.link-subrayado:hover {
  color: #000000;
  opacity: 0.8; 
}

.input-group label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 8px;
  color: #111;
}

input {
  width: 100%;
  padding: 14px;
  border: 1px solid #e0e0e0;
  border-radius: 4px;
  font-size: 15px;
  transition: border 0.3s;
}

input:focus {
  outline: none;
  border-color: #000;
}

.password-wrapper {
  position: relative;
}

.show-link {
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 12px;
  text-decoration: underline;
  cursor: pointer;
  color: #111;
}

.forgot-link {
  display: block;
  font-size: 12px;
  color: #666;
  margin-top: 8px;
  text-decoration: none;
}

.btn-continue {
  width: 100%;
  padding: 16px;
  background: #000;
  color: #fff;
  border: none;
  border-radius: 30px;
  font-size: 14px;
  font-weight: 700;
  letter-spacing: 2px;
  cursor: pointer;
  margin-top: 20px;
}

.register-footer {
  margin-top: 25px;
  font-size: 14px;
}

.bold-link {
  color: #000;
  font-weight: 700;
  text-decoration: underline;
}

.legal-footer {
  margin-top: 30px;
  font-size: 11px;
  color: #888;
  line-height: 1.5;
}

.legal-footer span {
  text-decoration: underline;
  color: #000;
  cursor: pointer;
}
</style>