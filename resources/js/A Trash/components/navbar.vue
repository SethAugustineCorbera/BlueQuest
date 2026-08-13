<template>
    <nav id="navbar" :class="{ scrolled: isScrolled }">
        <div class="logo">
            <a
                class="logo"
                href="/games"
                @click.prevent="navigate('/games')"
                style="text-decoration: none"
            >
                < GAMES</a
            >
        </div>
        <div class="nav-links">
            <a
                href="/quiz"
                @click.prevent="navigate('/quiz')"
                style="margin-top: 10px"
                >Quiz</a
            >
            <a
                href="/picword"
                @click.prevent="navigate('/picword')"
                style="text-align: center"
                >4 Pics 1 Word</a
            >
            <a
                href="/crossword"
                @click.prevent="navigate('/crossword')"
                style="margin-top: 10px"
                >Crossword</a
            >
            <a
                href="/cleanocean"
                @click.prevent="navigate('/cleanocean')"
                style="text-align: center"
                >Clean the ocean</a
            >
            <a
                href="/seaweed"
                @click.prevent="navigate('/seaweed')"
                style="text-align: center"
                >Seaweeds & Whirlpools</a
            >
            <a
                href="/cleanup"
                @click.prevent="navigate('/cleanup')"
                style="text-align: center"
                >Clean up</a
            >
        </div>
        <div class="settings-menu">
            <button id="settingsBtn" @click.stop="toggleSettings">
                <span>Settings</span>
                <svg
                    width="20"
                    height="20"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                >
                    <circle cx="12" cy="12" r="10" />
                    <circle cx="12" cy="10" r="3" />
                    <path
                        d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"
                    />
                </svg>
            </button>
            <button
                id="theme-toggle"
                title="Toggle Dark Mode"
                @click="toggleTheme"
            >
                @{{ themeIcon }}
            </button>
            <div id="settingsDropdown" v-show="showSettings" @click.stop>
                <a href="/Uprofile" @click.prevent="navigate('/Uprofile')"
                    >Profile</a
                >
                <a href="/logout" @click.prevent="navigate('/logout')"
                    >Logout</a
                >
            </div>
        </div>
    </nav>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from "vue";

const isScrolled = ref(false);
const showSettings = ref(false);
const themeIcon = ref("🌙");

const applyTheme = () => {
    const theme = localStorage.getItem("theme") || "light";
    const body = document.body;
    const html = document.documentElement;

    if (theme === "dark") {
        body.classList.add("dark-mode");
        html.classList.add("dark");
        themeIcon.value = "☀️";
    } else {
        body.classList.remove("dark-mode");
        html.classList.remove("dark");
        themeIcon.value = "🌙";
    }
};

const toggleTheme = () => {
    const currentTheme = localStorage.getItem("theme") || "light";
    const newTheme = currentTheme === "dark" ? "light" : "dark";
    localStorage.setItem("theme", newTheme);
    applyTheme();
};

const toggleSettings = () => {
    showSettings.value = !showSettings.value;
};

const navigate = async (url) => {
    showSettings.value = false;

    // Skip smooth navigation for logout or external links
    if (url.includes("/logout") || url.startsWith("http")) {
        window.location.href = url;
        return;
    }

    // Handle anchor-only links
    if (url.startsWith("#")) {
        const element = document.querySelector(url);
        if (element) {
            element.scrollIntoView({ behavior: "smooth" });
        }
        return;
    }

    try {
        // Add loading state
        document.body.style.opacity = "0.7";
        document.body.style.transition = "opacity 0.2s ease";

        // Fetch the new page
        const response = await fetch(url, {
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                Accept: "text/html",
            },
        });

        if (response.ok) {
            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, "text/html");

            // Update page content
            document.body.style.opacity = "0";
            setTimeout(() => {
                // Update title
                document.title = doc.title;

                // Update main content (everything except navbar)
                const bodyContent = document.body;
                const newBodyContent = doc.body;

                // Get all elements except navbar
                Array.from(bodyContent.children).forEach((child) => {
                    if (child.id !== "navbar" && child.tagName !== "SCRIPT") {
                        child.remove();
                    }
                });

                // Add new content
                Array.from(newBodyContent.children).forEach((child) => {
                    if (child.id !== "navbar" && child.tagName !== "SCRIPT") {
                        bodyContent.appendChild(child);
                    }
                });

                // Update history
                window.history.pushState({}, "", url);

                // Re-initialize any page-specific scripts
                const scripts = doc.querySelectorAll("script");
                scripts.forEach((oldScript) => {
                    const newScript = document.createElement("script");
                    if (oldScript.src) {
                        newScript.src = oldScript.src;
                    } else {
                        newScript.textContent = oldScript.textContent;
                    }
                    document.body.appendChild(newScript);
                });

                // Fade in
                document.body.style.opacity = "1";

                // Scroll to top
                window.scrollTo({ top: 0, behavior: "smooth" });
            }, 200);
        } else {
            // Fallback to normal navigation
            window.location.href = url;
        }
    } catch (error) {
        console.error("Navigation error:", error);
        // Fallback to normal navigation
        window.location.href = url;
    }
};

const handleScroll = () => {
    const navbar = document.getElementById("navbar");
    if (navbar) {
        if (window.scrollY > 30) {
            navbar.classList.add("scrolled");
            isScrolled.value = true;
        } else {
            navbar.classList.remove("scrolled");
            isScrolled.value = false;
        }
    }
};

const closeSettings = (e) => {
    if (!e.target.closest(".settings-menu")) {
        showSettings.value = false;
    }
};

// lifecycle events handled below (single onMounted/onUnmounted)

onMounted(() => {
    applyTheme();
    window.addEventListener("scroll", handleScroll);
    document.addEventListener("click", closeSettings);
    handleScroll();

    // Keep behavior consistent with server-rendered pages — reload on back/forward
    window.addEventListener("popstate", () => window.location.reload());
});

onUnmounted(() => {
    window.removeEventListener("scroll", handleScroll);
    document.removeEventListener("click", closeSettings);
});
</script>

<style scoped>
#theme-toggle {
    background: transparent;
    cursor: pointer;
    border: transparent;
    color: white;
    font-size: 20px;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

/* ======== NAVBAR ======== */
nav {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 60px;
    background: linear-gradient(90deg, #0077b6 0%, #00b4d8 100%);
    box-shadow: 0 4px 20px rgba(0, 119, 182, 0.15);
    transition: all 0.3s ease;
    z-index: 1000;
}

nav.scrolled {
    background: linear-gradient(90deg, #005f8d 0%, #0096b8 100%);
    box-shadow: 0 6px 30px rgba(0, 119, 182, 0.25);
}

.logo {
    font-size: 26px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #fff;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.nav-links {
    display: flex;
    gap: 40px;
    font-size: 16px;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-weight: 600;
    position: relative;
    padding: 6px 12px;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.nav-links a::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 3px;
    background: #ff7b54;
    border-radius: 2px;
    transition: width 0.3s ease;
}

.nav-links a:hover {
    background: rgba(255, 255, 255, 0.1);
}

.nav-links a:hover::after {
    width: 80%;
}

.settings-menu {
    position: relative;
    display: flex;
    gap: 10px;
    align-items: center;
}

#settingsBtn {
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    color: white;
    font-weight: 600;
    font-size: 15px;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    display: flex;
    align-items: center;
    gap: 6px;
}

#settingsBtn:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

#settingsDropdown {
    position: absolute;
    right: 0;
    top: 50px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    min-width: 160px;
    overflow: hidden;
    animation: slideDown 0.3s ease;
    z-index: 1001;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

#settingsDropdown a {
    display: block;
    padding: 14px 20px;
    text-decoration: none;
    transition: all 0.2s ease;
    font-weight: 500;
    font-size: 14px;
}

#settingsDropdown a:first-child {
    color: #0077b6;
    border-bottom: 1px solid #e8f4f8;
}

#settingsDropdown a:first-child:hover {
    background: #e8f4f8;
}

#settingsDropdown a:last-child {
    color: #ef4444;
}

#settingsDropdown a:last-child:hover {
    background: #fee2e2;
}
</style>
