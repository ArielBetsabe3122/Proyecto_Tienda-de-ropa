<template>
  <div class="register-page">
    <div class="register-card">
      
      <!-- Lado Izquierdo: Sidebar Estético -->
      <div class="register-sidebar">
        <div class="sidebar-content">
          <div class="main-img-container">
            <img src="https://images.pexels.com/photos/934070/pexels-photo-934070.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Moda Nova Style">
          </div>
          <p class="quote">"La elegancia es la única belleza que nunca desaparece."</p>
        </div>
      </div>

      <!-- Lado Derecho: Formulario -->
      <div class="form-section">
        <header class="form-header-custom">
          
          <!-- 1. Icono movido a la parte superior -->
          <div class="top-icon-wrapper">
             <div class="blue-icon-placeholder">Icono aquí</div>
          </div>
          
          <!-- 2. Nombre de la tienda centrado y sin recuadro -->
          <div class="brand-centered">
            <h2 class="logo-text">Nova style</h2>
          </div>
          
          <!-- 3. Fuente elegante para el título -->
          <h3 class="title-create">CREAR CUENTA</h3>
          <p class="subtitle">Únete a nuestra comunidad exclusiva</p>
        </header>

        <form @submit.prevent="handleRegister" class="register-form">
          <div class="input-group">
            <label>Nombre de Usuario *</label>
            <input type="text" v-model="form.username" placeholder="Ej. AnaStyle" required>
          </div>

          <div class="input-group">
            <label>Correo Electrónico *</label>
            <input type="email" v-model="form.email" placeholder="correo@ejemplo.com" required>
          </div>

          <div class="input-group">
            <label>Fecha de Nacimiento *</label>
            <input type="date" v-model="form.birthdate" required>
          </div>

          <div class="input-group">
            <label>Contraseña (Mínimo 8 caracteres) *</label>
            <input type="password" v-model="form.password" placeholder="Crea una contraseña segura" minlength="8" required>
          </div>

          <div class="input-group">
            <label>Confirmar Contraseña *</label>
            <input type="password" v-model="form.confirmPassword" placeholder="Repite tu contraseña" required>
          </div>

          <p v-if="errorMessage" class="error-text">{{ errorMessage }}</p>

          <button type="submit" class="btn-submit" :disabled="loading">
            {{ loading ? 'CREAR CUENTA' : 'Continuar'}}
          </button>
        </form>

        <RouterLink to="/" class="btn-back">← Volver al inicio</RouterLink>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const loading = ref(false);
const errorMessage = ref('');

const form = reactive({
  username: '',
  email: '',
  birthdate: '',
  password: '',
  confirmPassword: ''
});

const handleRegister = async () => {
  errorMessage.value = '';
  if (form.password !== form.confirmPassword) {
    errorMessage.value = "Las contraseñas no coinciden.";
    return;
  }
  loading.value = true;
  setTimeout(() => {
    loading.value = false;
    router.push('/');
  }, 1500);
};
</script>

<style scoped>
/* FUENTE PLAYFAIR PARA EL TÍTULO */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');

.register-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #f4f4f4;
  padding: 20px;
}

.register-card {
  display: flex;
  width: 950px;
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.register-sidebar {
  flex: 0.8;
  background: #111;
  color: white;
  padding: 30px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}

.main-img-container {
  width: 100%;
  max-width: 260px;
  margin-bottom: 20px;
}

.main-img-container img {
  width: 100%;
  height: auto;
  display: block;
}

.quote {
  font-size: 13px;
  text-align: center;
  font-style: italic;
  color: #ccc;
}

.form-section {
  flex: 1.2;
  padding: 30px 60px;
}

/* 1. ICONO SUPERIOR */
.top-icon-wrapper {
  display: flex;
  justify-content: center;
  margin-bottom: 15px;
}

.blue-icon-placeholder {
  background: #3b66bc;
  color: white;
  padding: 8px 25px;
  border-radius: 50px;
  font-size: 11px;
}

/* 2. NOMBRE DE TIENDA CENTRADO Y LIMPIO */
.brand-centered {
  text-align: center;
  margin-bottom: 10px;
}

.logo-text {
  font-family: 'Playfair Display', serif;
  font-size: 26px;
  font-weight: bold;
  color: #000;
  letter-spacing: 1px;
}

.profile-row {
  display: flex;
  justify-content: flex-end;
  margin-top: -30px; /* Ajuste para que quede a la par del logo */
  margin-bottom: 15px;
}

.profile-circle {
  width: 55px;
  height: 55px;
  border-radius: 50%;
  overflow: hidden;
  border: 1px solid #eee;
}

.profile-circle img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* 3. FUENTE DE CREAR CUENTA */
.title-create {
  font-family: 'Playfair Display', serif;
  font-size: 24px;
  letter-spacing: 1px;
  margin-bottom: 5px;
  font-weight: 700;
}

.subtitle {
  font-size: 13px;
  color: #666;
  margin-bottom: 20px;
}

.input-group {
  margin-bottom: 12px;
}

.input-group label {
  display: block;
  font-size: 10px;
  font-weight: bold;
  text-transform: uppercase;
  margin-bottom: 4px;
}

.input-group input {
  width: 100%;
  padding: 9px;
  border: 1px solid #ddd;
  border-radius: 4px;
}

.btn-submit {
  width: 100%;
  padding: 13px;
  background: #000;
  color: #fff;
  border: none;
  font-weight: bold;
  text-transform: uppercase;
  letter-spacing: 1px;
  cursor: pointer;
  margin-top: 10px;
}

.btn-back {
  display: block;
  margin-top: 15px;
  color: #888;
  font-size: 12px;
  text-decoration: none;
}
</style>