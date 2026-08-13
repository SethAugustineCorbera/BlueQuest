<template>
  <div :class="{ dark: isDark }" class="app-container">
    <navbar :isDark="isDark" @toggle-theme="toggleTheme" />
    <main>
      <hero />
      <About />
    </main>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, provide } from 'vue'
import navbar from '../components/navbar.vue'
import hero from '../components/hero.vue'
import About from '../components/About.vue'

const isDark = ref(false)

// Load saved theme
onMounted(() => {
  const saved = localStorage.getItem('theme')
  isDark.value = saved === 'dark'
  applyTheme()
})

// Watch for changes and apply globally
watch(isDark, (newVal) => {
  localStorage.setItem('theme', newVal ? 'dark' : 'light')
  applyTheme()
})

// Function to toggle theme
function toggleTheme() {
  isDark.value = !isDark.value
   document.body.classList.toggle('dark', isDark.value)
}

// Apply theme by toggling body class
function applyTheme() {
  document.body.classList.toggle('dark', isDark.value)
}

// 🔥 Provide the theme so child components (hero, about) can react
provide('isDark', isDark)

</script>

<style>
:root {
  --bg-color: #ffffff;
  --text-color: #111111;
  --nav-bg: #ffffff;
}

body, html {
  margin: 0;
  padding: 0;
}

.app-container {
  min-height: 100vh;
  transition: background 0.3s, color 0.3s;
}

/* Light mode colors */
body {
  --bg-color: #ffffff;
  --text-color: #111111;
  --nav-bg: #ffffff;
}

/* Dark mode colors */
body.dark {
  --bg-color: #0d1117;
  --text-color: #e6edf3;
  --nav-bg: #161b22;
}

.app-container {
  background: var(--bg-color);
  color: var(--text-color);
}
</style>
