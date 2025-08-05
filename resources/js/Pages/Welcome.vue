<script setup>
import { Head } from '@inertiajs/vue3';
import { ref, reactive, onMounted, onUnmounted, watch } from 'vue';
import GameBoard from '@/Components/GameBoard.vue';
import Keyboard from '@/Components/Keyboard.vue';
import { useToast } from 'vue-toastification';
import ConfettiExplosion from 'vue-confetti-explosion';
import NeonParticles from '@/Components/NeonParticles.vue';

const toast = useToast(); // Initialize toast
const showConfetti = ref(false); // Add state for confetti


const props = defineProps({
    solution: String,
});

const wait = (ms) => new Promise(resolve => setTimeout(resolve, ms));



// --- Game State ---
// THIS IS THE CORRECTED LINE:
const board = ref(
    Array.from({ length: 6 }, () =>
        Array.from({ length: 5 }, () => ({ letter: '', state: 'empty' }))
    )
);
const currentRowIndex = ref(0);
const currentGuess = ref('');
const keyboardLetterStates = reactive({});
const isGameOver = ref(false);

// --- Watcher for Live Typing ---
watch(currentGuess, (newGuess) => {
    const guessLetters = newGuess.split('');
    const currentRow = board.value[currentRowIndex.value];
    for (let i = 0; i < 5; i++) {
        // This places the first letter typed into the last cell (index 4)
        currentRow[4 - i].letter = guessLetters[i] || '';
    }
});

// --- Game Logic ---
// Replace your OLD submitGuess function with this NEW one
const submitGuess = async () => {
    if (!props.solution) return toast.error('Error: Solution not loaded!');

    const guess = currentGuess.value;
    const solution = props.solution;

    let solutionLetters = solution.split(''); // A temporary copy of the solution to "use up" letters
    let results = Array(5).fill('absent'); // Start by assuming all letters are absent

    // --- 1st PASS: Check for CORRECT letters (green) ---
    // We loop RTL to match the visual display
    for (let i = 4; i >= 0; i--) {
        if (guess[i] === solution[i]) {
            results[i] = 'correct';
            solutionLetters[i] = null; // Mark this letter as used so it can't be matched again
        }
    }

    // --- 2nd PASS: Check for PRESENT letters (yellow) ---
    // We loop RTL again
    for (let i = 4; i >= 0; i--) {
        if (results[i] === 'correct') continue; // Skip letters that are already perfect matches

        // Check if the guessed letter exists in the remaining solution letters
        const foundIndex = solutionLetters.indexOf(guess[i]);
        if (foundIndex !== -1) {
            results[i] = 'present';
            solutionLetters[foundIndex] = null; // Mark this letter as used for the yellow pass
        }
    }

    // --- Animate the results onto the board (RTL) ---
    const currentRow = board.value[currentRowIndex.value];
    for (let i = 0; i < 5; i++) {
        const boardIndex = 4 - i; // This controls the animation order: 4, 3, 2, 1, 0
        const stringIndex = 4 - boardIndex; // This maps the visual tile to the correct letter result

        currentRow[boardIndex].state = results[stringIndex];
        await wait(250);
    }

    // --- Update keyboard state accurately ---
    for (let i = 0; i < 5; i++) {
        const letter = guess[i];
        const state = results[i];
        const currentKeyState = keyboardLetterStates[letter];

        // A key's color can only be upgraded (e.g., from present to correct), never downgraded.
        if (state === 'correct') {
            keyboardLetterStates[letter] = 'correct';
        } else if (state === 'present' && currentKeyState !== 'correct') {
            keyboardLetterStates[letter] = 'present';
        } else if (state === 'absent' && !currentKeyState) {
            keyboardLetterStates[letter] = 'absent';
        }
    }

    // --- Check for Win or Loss ---
    if (guess === solution) {
        toast.success('پیرۆزە! تۆ برتەوە!', { timeout: 5000 });
        showConfetti.value = true;
        isGameOver.value = true;
        return;
    }
    if (currentRowIndex.value === 5) {
        toast.error(`دۆڕایت! ووشەکە بریتی بوو لە: ${solution}`, { timeout: 5000 });
        isGameOver.value = true;
        return;
    }

    // --- Move to next row ---
    currentRowIndex.value++;
    currentGuess.value = '';
};


// --- Input Handling Logic ---
const handleKeyPress = (key) => {
    if (isGameOver.value) return;

    if (key === 'Enter') {
        if (currentGuess.value.length === 5) {
            submitGuess();
        }
        return;
    }
    if (key === 'Backspace') {
        currentGuess.value = currentGuess.value.slice(0, -1);
        return;
    }
    const validLetters = 'چجحخهعغفقثصضگکمنتالبییسشوڕدذۆرزطظ';
    if (validLetters.includes(key) && currentGuess.value.length < 5) {
        currentGuess.value += key;
    }
};

// --- Physical Keyboard Listener ---
const onKeyDown = (e) => handleKeyPress(e.key);
onMounted(() => window.addEventListener('keydown', onKeyDown));
onUnmounted(() => window.removeEventListener('keydown', onKeyDown));



// --- Particle Configuration ---
const particlesInit = async engine => {
    await loadFull(engine);
};
const particlesOptions = {
    fullScreen: { enable: true, zIndex: -1 },
    particles: {
        number: { value: 60, density: { enable: true, area: 800 } },
        color: { value: ["#08f", "#f0f", "#0ff"] },
        shape: { type: "circle" },
        opacity: { value: 0.5, random: true },
        size: { value: { min: 1, max: 3 }, random: true },
        move: {
            enable: true,
            speed: 1,
            direction: "none",
            random: true,
            straight: false,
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
                quantity: 4,
                pauseOnStop: true,
            }
        },
    },
    detectRetina: true,
};


</script>

<template>

    <Head title="Wuşe - یاریی ووشە" />

    <NeonParticles />

    <div class="flex flex-col h-screen bg-transparent text-white font-['Tajawal'] relative z-10">
        <header class="border-b border-slate-700 p-4 shadow-lg">
            <h1 class="text-4xl font-bold text-center uppercase tracking-widest">ووشە</h1>
        </header>

        <main class="flex-grow flex flex-col items-center justify-between p-4 md:p-8">
            <ConfettiExplosion v-if="showConfetti" :particleCount="200" :force="0.3" class="absolute inset-0" />
            <GameBoard :board="board" />
            <Keyboard @key="handleKeyPress" :letter-states="keyboardLetterStates" />
        </main>
    </div>
</template>