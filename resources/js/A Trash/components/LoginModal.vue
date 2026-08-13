<template>
  <div v-if="show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg w-80 text-center">
      <h2 class="text-xl font-bold mb-3">Login Modal</h2>
      <p>This is a Vue modal triggered from Blade!</p>
      <button @click="close" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded">Close</button>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const show = ref(false)

function open() {
  show.value = true
}

function close() {
  show.value = false
}

// Listen for event from Blade
window.addEventListener('open-login-modal', open)
</script>

<style scoped>
.fixed { position: fixed; }
</style>
