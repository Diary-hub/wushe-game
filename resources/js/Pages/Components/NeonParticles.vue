<template>
    <div id="tsparticles-container" class="fixed inset-0 -z-10"></div>
</template>

<script setup>
import { onMounted } from 'vue';

onMounted(() => {
    // Check if the library has been loaded from the CDN
    if (window.tsParticles) {
        // Directly use the global tsParticles object
        window.tsParticles.load('tsparticles-container', {
            detectRetina: true,
            background: {
                color: 'transparent',
            },
            particles: {
                number: { value: 60, density: { enable: true, area: 800 } },
                color: { value: ["#2563eb", "#db2777", "#14b8a6"] },
                shape: { type: "circle" },
                opacity: { value: 0.6, random: true },
                size: { value: { min: 1, max: 3 }, random: true },
                move: {
                    enable: true,
                    speed: 1,
                    direction: "none",
                    random: true,
                    outModes: "out",
                },
            },
            interactivity: {
                events: {
                    onHover: {
                        enable: true,
                        mode: "trail",
                    },
                },
                modes: {
                    trail: {
                        delay: 0.05,
                        quantity: 3,
                        pauseOnStop: true,
                    },
                },
            },
        });
    }
});
</script>