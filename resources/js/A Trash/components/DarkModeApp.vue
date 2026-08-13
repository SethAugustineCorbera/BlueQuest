<template>
  <div :class="{ dark: isDark }" class="app-container">
    
    <nav class="navbar" id="navbar" :class="{ scrolled: isScrolled }">
        <div id="mobile-nav" class="nav-links" x-bind:class="{ 'active': mobileMenu }" x-bind:aria-hidden="!mobileMenu">
        <div class="logo">SKAGTECH</div>
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#contact">Contact</a>
      <a href="/protect">Protect</a>
      <button class="toggle-btn" @click="toggleTheme">
        {{ isDark ? '☀️ Light Mode' : '🌙 Dark Mode' }}
      </button>
      </div>
    </nav>

    <main class="content">
      <h2>{{ isDark ? 'Dark Mode Active' : 'Light Mode Active' }}</h2>
      <p>
        The background and text change instantly without refreshing the page!
      </p>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'

const isDark = ref(false)

onMounted(() => {
  const saved = localStorage.getItem('theme')
  isDark.value = saved === 'dark'
  applyTheme()
})

watch(isDark, (newVal) => {
  localStorage.setItem('theme', newVal ? 'dark' : 'light')
  applyTheme()
})

function toggleTheme() {
  isDark.value = !isDark.value
}

function applyTheme() {
  document.body.classList.toggle('dark', isDark.value)
}
</script>

<style>
:root {
            --bg: #ffffff;
            --fg: #111111;
            --accent: #0b84ff;
        }

        .dark {
            --bg: #0f1720;
            --fg: #f3f4f6;
            --accent: #7dd3fc;
        }


.app-container {
  min-height: 100vh;
  transition: background 0.3s, color 0.3s;
}

.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px 32px;
  background: var(--nav-bg);
  color: var(--text-color);
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.toggle-btn {
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  background: var(--btn-bg);
  color: var(--btn-text);
}

.content {
  text-align: center;
  margin-top: 100px;
  font-size: 1.2rem;
  color: var(--text-color);
}

:root {
            --bg: #ffffff;
            --fg: #111111;
            --accent: #0b84ff;
        }

body.dark {
  --nav-bg: #121212;
  --btn-bg: #58a6ff;
  --btn-text: #0d1117;
  --text-color: #e6edf3;
  --bg-color: #0d1117;
}

.app-container {
  background: var(--bg-color);
  color: var(--text-color);
}
body, html {
  margin: 0;
  padding: 0;
}

/* Rest of your styles ... */
.app-container {
  min-height: 100vh;
  transition: background 0.3s, color 0.3s;
  margin: 0;
  padding: 0;
}

 nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px 40px;
            background: #FFFFFF;
            box-shadow: 0 2px 10px rgba(0, 119, 182, 0.08);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        nav.scrolled {
            padding: 10px 40px;
            box-shadow: 0 4px 20px rgba(0, 119, 182, 0.12);
            background: #0077B6;
            backdrop-filter: blur(10px);
        }

        nav.scrolled .logo {
            color: #FFFFFF;
        }



        .logo {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #0077B6;
        }

        .nav-toggle {
            display: none;
            cursor: pointer;
            background: none;
            border: none;
        }

        .nav-toggle svg {
            width: 28px;
            height: 28px;
            color: #1A1A1A;
        }

        nav.scrolled .nav-toggle svg {
            color: #FFFFFF;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            font-size: 16px;
        }

        .nav-links a {
            color: #0077B6;
            text-decoration: none;
            font-weight: 600;
            position: relative;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        nav.scrolled .nav-links a {
            color: #FFFFFF;

        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: #0077B6;
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            color: #005f8d;
            background: rgb(255, 255, 255);
        }

        nav.scrolled .nav-links a:hover {
            color: #000;
            background: rgba(0, 119, 182, 0.05);
        }

        .nav-links a:hover::after {
            width: 70%;
        }



        /* Nav toggle (hamburger) is handled by .nav-toggle and shown on small screens */

        /* Responsive section */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                /* Hide menu */
                position: absolute;
                top: 60px;
                left: 0;
                background-color: #1e1e1e;
                width: 100%;
                flex-direction: column;
                gap: 20px;
                padding: 20px 0;
            }

            .nav-links.active {
                display: flex;
                /* Show when active */
            }

            .hamburger {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: flex;
                flex-direction: column;
                align-items: center;
                background-color: #1e1e1e;
                width: 100%;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.4s ease-out;
            }

            .nav-links.active {
                max-height: 300px;
                /* expand */
            }
        }
</style>
