<template>
  <div class="page">

    <div class="hero">
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <div class="hero-tag">Bienvenida al programa</div>
        <div class="hero-title">Hola, <span>alumna</span> 👋</div>
        <div class="hero-sub">Este es tu espacio de prácticas. Aquí encontrarás todo lo que necesitas para empezar.</div>
      </div>
    </div>

    <div class="content">
      <div class="video-section">
        <div class="video-placeholder">
          <div class="play-btn"></div>
          <div class="video-label">Video de bienvenida · 2 min</div>
        </div>
      </div>

      <div class="cards">
        <RouterLink to="/calendario" class="card">
          <div class="card-icon">📅</div>
          <div class="card-title">Calendario</div>
          <div class="card-sub">Tus eventos y fechas importantes</div>
          <div class="card-arrow">→</div>
        </RouterLink>
        <RouterLink to="/mentor" class="card">
          <div class="card-icon">🤖</div>
          <div class="card-title">Mentor IA</div>
          <div class="card-sub">Resuelve dudas al instante</div>
          <div class="card-arrow">→</div>
        </RouterLink>
        <div class="card">
          <div class="card-icon">📚</div>
          <div class="card-title">Recursos</div>
          <div class="card-sub">Materiales y documentación</div>
          <div class="card-arrow">→</div>
        </div>
      </div>

      <div class="steps-title">Tus primeros pasos</div>
      <div class="step-list">
        <div class="step">
          <div class="step-num done">✓</div>
          <div class="step-text">Accede a la plataforma</div>
          <div class="step-badge done">Completado</div>
        </div>
        <div class="step">
          <div class="step-num">2</div>
          <div class="step-text">Ve el video de bienvenida</div>
          <div class="step-badge pending">Pendiente</div>
        </div>
        <div class="step">
          <div class="step-num">3</div>
          <div class="step-text">Consulta tu calendario</div>
          <div class="step-badge pending">Pendiente</div>
        </div>
        <div class="step">
          <div class="step-num">4</div>
          <div class="step-text">Habla con tu mentor IA</div>
          <div class="step-badge pending">Pendiente</div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
</script>

<style scoped>
.page { background: #111d13; min-height: 100vh; }

.hero {
  position: relative;
  height: 420px;
  padding-top: 64px;
  background: url('@/assets/estudiantes.png') center/cover no-repeat;
  display: flex; align-items: flex-end;
}
.hero-overlay {
  position: absolute; inset: 0;
  background: linear-gradient(
    to bottom,
    rgba(10,20,12,0.1) 0%,
    rgba(10,20,12,0.4) 60%,
    rgba(10,20,12,0.92) 100%
  );
}
.hero-content {
  position: relative; z-index: 2;
  padding: 0 40px 48px; width: 100%;
  display: flex; flex-direction: column; gap: 8px;
}
.hero-tag {
  display: inline-block; background: rgba(89,191,56,0.15);
  color: #59BF38; font-size: 11px; padding: 4px 14px;
  border-radius: 20px; border: 0.5px solid rgba(89,191,56,0.3);
  letter-spacing: 0.06em; text-transform: uppercase;
  width: fit-content;
}
.hero-title { color: white; font-size: 36px; font-weight: 500; line-height: 1.1; }
.hero-title span { color: #59BF38; }
.hero-sub { color: rgba(255,255,255,0.55); font-size: 14px; max-width: 420px; line-height: 1.6; }

.content { padding: 0 40px 40px; }

.video-section { margin-bottom: 32px; }
.video-placeholder {
  width: 100%; max-width: 560px; margin: 0 auto;
  aspect-ratio: 16/9;
  background: #162214; border: 0.5px solid #2e4428;
  border-radius: 14px;
  display: flex; flex-direction: column; align-items: center; justify-content: center;
  gap: 10px;
}
.play-btn {
  width: 52px; height: 52px; border-radius: 50%;
  background: #59BF38;
  display: flex; align-items: center; justify-content: center;
}
.play-btn::after {
  content: ''; border-style: solid;
  border-width: 8px 0 8px 15px;
  border-color: transparent transparent transparent #0d1a10;
  margin-left: 3px;
}
.video-label { color: #4a6040; font-size: 12px; }

.cards {
  display: grid; grid-template-columns: repeat(3, 1fr);
  gap: 14px; margin-bottom: 32px;
}
.card {
  background: #162214; border: 0.5px solid #2e4428;
  border-radius: 14px; padding: 20px 16px;
  display: flex; flex-direction: column; gap: 10px;
  transition: border-color 0.2s; cursor: pointer;
  text-decoration: none;
}
.card:hover { border-color: #59BF38; }
.card-icon {
  width: 38px; height: 38px; border-radius: 10px;
  background: #1e3d20; display: flex; align-items: center; justify-content: center;
  font-size: 18px;
}
.card-title { color: #c8dfc0; font-size: 13px; font-weight: 500; }
.card-sub { color: #4a6040; font-size: 11px; line-height: 1.5; }
.card-arrow { color: #2e5a24; font-size: 14px; margin-top: auto; }

.steps-title { color: #4a6040; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; }
.step-list { display: flex; flex-direction: column; gap: 8px; }
.step {
  display: flex; align-items: center; gap: 14px; padding: 14px 16px;
  background: #162214; border: 0.5px solid #1e3d20; border-radius: 10px;
}
.step-num {
  width: 26px; height: 26px; border-radius: 50%;
  background: #1e3d20; border: 0.5px solid #2e5a24;
  color: #59BF38; font-size: 11px; font-weight: 500;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.step-num.done { background: #59BF38; color: #0d1a10; border-color: #59BF38; }
.step-text { color: #c8dfc0; font-size: 13px; flex: 1; }
.step-badge { font-size: 10px; padding: 3px 10px; border-radius: 20px; }
.step-badge.done { background: #1e3d20; color: #59BF38; border: 0.5px solid #2e5a24; }
.step-badge.pending { background: #111d13; color: #4a6040; border: 0.5px solid #1e3d20; }
</style>