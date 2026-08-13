<template>
  <div :class="{ 'dark': isDark }" class="min-h-screen transition-colors duration-500 bg-white dark:bg-gray-900 text-black dark:text-white flex flex-col items-center justify-center">
    <h1 class="text-3xl font-bold mb-6">🌞 Dark / 🌚 Light Mode Toggle</h1>
    
    <button 
      @click="toggleDarkMode" 
      class="px-4 py-2 rounded-lg border border-gray-400 dark:border-gray-600 bg-gray-200 dark:bg-gray-800">
      {{ isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode' }}
    </button>
  </div>
</template>

<script>
export default {
  name: "App",
  data() {
    return {
      // Check if user has dark mode saved before
      isDark: localStorage.getItem('theme') === 'dark'
    }
  },
  methods: {
    toggleDarkMode() {
      this.isDark = !this.isDark
      // Save to localStorage so theme stays after refresh
      localStorage.setItem('theme', this.isDark ? 'dark' : 'light')
    }
  },
}
</script>

<style>
html.dark {
  color-scheme: dark;
}
</style>
