<template>
  <section class="hero">
    <h1>{{ isDark ? 'Dark Mode Active 🌙' : 'Light Mode Active ☀️' }}</h1>
    <p>The background and text colors update instantly.</p>
  </section>
</template>

<script setup>
import { inject } from 'vue'

// Access global dark mode state
const isDark = inject('isDark')
</script>

<style scoped>
.hero {
  padding: 100px;
  text-align: center;
  background: var(--bg-color);
  color: var(--text-color);
  transition: background 0.3s, color 0.3s;
}
</style>
