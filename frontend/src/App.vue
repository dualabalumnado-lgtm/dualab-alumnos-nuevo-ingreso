<template>
  <div class="min-h-screen text-white">
    <Navbar />
    <main class="flex-1">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import Navbar from './components/layout/Navbar.vue'
</script>