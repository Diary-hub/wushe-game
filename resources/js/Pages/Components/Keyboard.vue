<script setup>

const props = defineProps({
    letterStates: Object, // Expects the object like { 'ک': 'correct', 'و': 'absent' }
});
// No props needed, but we need to define the event we will emit
const emit = defineEmits(['key']);

const row1 = ['چ', 'ج', 'ح', 'خ', 'ه', 'ع', 'غ', 'ف', 'ق', 'ث', 'ص', 'ض'];
const row2 = ['گ', 'ک', 'م', 'ن', 'ت', 'ا', 'ل', 'ب', 'ی', 'س', 'ش'];
const row3 = ['و', 'ڕ', 'د', 'ذ', 'ۆ', 'ر', 'ز', 'ط', 'ظ'];
</script>

<template>
    <div dir="rtl" class="flex flex-col gap-2 w-full max-w-2xl mx-auto">
        <div class="flex justify-center gap-1.5">
            <button v-for="key in row1" :key="key" class="key" :class="letterStates[key]" @click="emit('key', key)">
                {{ key }}
            </button>
        </div>
        <div class="flex justify-center gap-1.5">
            <button v-for="key in row2" :key="key" class="key" :class="letterStates[key]" @click="emit('key', key)">
                {{ key }}
            </button>
        </div>
        <div class="flex justify-center gap-1.5">
            <button class="key special" @click="emit('key', 'Enter')">بنێرە</button>
            <button v-for="key in row3" :key="key" class="key" :class="letterStates[key]" @click="emit('key', key)">
                {{ key }}
            </button>
            <button class="key special" @click="emit('key', 'Backspace')">
                <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 0 24 24" width="24" class="mx-auto">
                    <path fill="currentColor"
                        d="M22 3H7c-.69 0-1.23.35-1.59.88L0 12l5.41 8.12c.36.53.9.88 1.59.88h15c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-3 12.59L17.59 17 14 13.41 10.41 17 9 15.59 12.59 12 9 8.41 10.41 7 14 10.59 17.59 7 19 8.41 15.41 12 19 15.59z">
                    </path>
                </svg>
            </button>
        </div>
    </div>
</template>