<template>
  <div class="landing">

    <!-- NAVBAR -->
    <nav class="navbar">
      <div class="logo">NOVA STYLE</div>
      <div class="nav-links">
        <a href="#"></a>
        <a href="#">Ropa de caballero</a>
        <a href="#">Accesorios</a>
        <a href="#">Niños</a>
      </div>
      <RouterLink to="/login" class="btn-login">Iniciar sesión</RouterLink>
    </nav>

    <section class="hero">
      <div class="hero-left">
        <p class="hero-tag">Colección Otoño 2026</p>
        <h1>40% DE<br>DESCUENTO <br>EN TODA LA TIENDA</h1>
        <p class="hero-sub">DEL 1 DE MAYO AL 8</p>
        <div class="hero-btns">
          <button class="btn-black">Comprar ahora</button>
          <button class="btn-outline">Ver catálogo</button>
        </div>
      </div>
      <div class="hero-img-placeholder">[ ]</div>
    </section>

    <!-- CATEGORÍAS -->
    <div class="categories">
      <div class="cat-card">
        <div class="cat-img">[  ]</div>
        <p class="cat-name">NOVEDADES</p>
      </div>
      <div class="cat-card">
        <div class="cat-img">[ ]</div>
        <p class="cat-name">ZAPATOS</p>
      </div>
      <div class="cat-card">
        <div class="cat-img">[  ]</div>
        <p class="cat-name">COLLECCION</p>
      </div>
      <div class="cat-card">
        <div class="cat-img">[ ]</div>
        <p class="cat-name">EDICION ESPECIAL</p>
      </div>
    </div>

    <div class="features">
      <div class="feat">
        <strong>Envío Gratis</strong>
        <p>En pedidos mayores a $200 antes de impuestos.</p>
      </div>
      <div class="feat">
        <strong>P</strong>
        <p>.</p>
      </div>
      <div class="feat">
        <strong>Opciones de entrega</strong>
        <p>Compra en línea o recoge en tienda.</p>
      </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
      <p class="footer-logo">NOVA STYLE</p>
      <div class="footer-links">
        <a href="#"></a>
        <a href="#">Conoce mas de nostros</a>
        <a href="#">Servicio al cliente</a>
        <a href="#">Contactanos</a>
      </div>
      <p class="footer-copy">© 2025 NOVA STYLE Co. · 1-800-555-0287</p>
    </footer>

  </div>
</template>

<script setup lang="ts">
// Sin lógica por el momento
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Jost:wght@300;400;500&display=swap');

* { box-sizing: border-box; }

.landing {
  width: 100%;
  font-family: 'Jost', sans-serif;
  background: #fff;
  color: #111;
  min-height: 100vh;
}

/* NAVBAR */
.navbar {
  background: #111;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 40px;
}
.logo {
  font-family: 'Playfair Display', serif;
  font-size: 14px;
  letter-spacing: 3px;
  color: #fff;
}
.nav-links {
  display: flex;
  gap: 28px;
}
.nav-links a {
  font-size: 11px;
  letter-spacing: 2px;
  color: #aaa;
  text-decoration: none;
  text-transform: uppercase;
}
.nav-links a:hover { color: #fff; }
.btn-login {
  background: transparent;
  border: 1px solid #fff;
  color: #fff;
  padding: 8px 18px;
  font-size: 10px;
  letter-spacing: 2px;
  text-transform: uppercase;
  text-decoration: none;
  font-family: 'Jost', sans-serif;
  cursor: pointer;
  transition: all 0.2s;
}
.btn-login:hover {
  background: #fff;
  color: #111;
}

/* HERO */
.hero {
  background: #f5f3f0;
  padding: 72px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #e0dbd4;
}
.hero-tag {
  font-size: 10px;
  letter-spacing: 4px;
  color: #999;
  text-transform: uppercase;
  margin-bottom: 14px;
}
.hero-left h1 {
  font-family: 'Playfair Display', serif;
  font-size: 48px;
  line-height: 1.1;
  margin-bottom: 10px;
}
.hero-sub {
  font-size: 12px;
  color: #999;
  letter-spacing: 1px;
  margin-bottom: 30px;
}
.hero-btns { display: flex; gap: 12px; }
.btn-black {
  background: #111;
  color: #fff;
  border: none;
  padding: 13px 28px;
  font-size: 10px;
  letter-spacing: 3px;
  text-transform: uppercase;
  cursor: pointer;
  font-family: 'Jost', sans-serif;
}
.btn-outline {
  background: transparent;
  color: #111;
  border: 1px solid #ccc;
  padding: 13px 28px;
  font-size: 10px;
  letter-spacing: 3px;
  text-transform: uppercase;
  cursor: pointer;
  font-family: 'Jost', sans-serif;
}
.hero-img-placeholder {
  width: 300px;
  height: 220px;
  background: #e8e3dc;
  border: 1px dashed #ccc;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #bbb;
  font-size: 12px;
  flex-shrink: 0;
}

/* CATEGORÍAS */
.categories {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1px;
  background: #e0dbd4;
  border-bottom: 1px solid #e0dbd4;
}
.cat-card {
  background: #fff;
  padding: 24px 16px;
  text-align: center;
  cursor: pointer;
}
.cat-card:hover { background: #f9f7f4; }
.cat-img {
  width: 100%;
  height: 80px;
  background: #f0ece6;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #ccc;
  font-size: 11px;
  margin-bottom: 12px;
}
.cat-name {
  font-size: 10px;
  letter-spacing: 2px;
  text-transform: uppercase;
  font-weight: 500;
}

/* BENEFICIOS */
.features {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  background: #111;
}
.feat {
  padding: 24px 20px;
  border-right: 1px solid #2a2a2a;
}
.feat:last-child { border-right: none; }
.feat strong {
  font-size: 10px;
  letter-spacing: 2px;
  color: #fff;
  text-transform: uppercase;
  display: block;
  margin-bottom: 6px;
}
.feat p { font-size: 12px; color: #777; line-height: 1.6; }

/* FOOTER */
.footer {
  background: #111;
  padding: 32px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-top: 1px solid #222;
}
.footer-logo {
  font-family: 'Playfair Display', serif;
  letter-spacing: 4px;
  color: #fff;
  font-size: 13px;
}
.footer-links { display: flex; gap: 24px; }
.footer-links a {
  font-size: 10px;
  color: #555;
  text-decoration: none;
  letter-spacing: 1px;
}
.footer-copy {
  text-align: center;
  font-size: 10px;
  color: #333;
  letter-spacing: 1px;
  padding: 14px 40px;
  background: #0a0a0a;
}
</style>
