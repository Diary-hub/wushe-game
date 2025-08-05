<template>
    <div class="grid grid-rows-6 gap-2">
        <div v-for="(row, rowIndex) in board" :key="`row-${rowIndex}`" class="grid grid-cols-5 gap-2">
            <div v-for="(tile, tileIndex) in row" :key="`tile-${tileIndex}`" class="
        grid place-items-center  /* <-- UPDATED CLASSES */
        h-16 w-16 md:h-20 md:w-20
        border border-slate-700 bg-slate-900/40 rounded-lg
        text-4xl font-bold uppercase
         transition-all duration-500 ease-in-out
    " :class="{
        'border-slate-700 shadow-[0_0_2px_#fff,inset_0_0_2px_#fff,0_0_5px_#08f,0_0_15px_#08f,0_0_30px_#08f]': tile.state === 'empty',
        'border-green-500 text-green-400 shadow-[0_0_2px_#fff,inset_0_0_2px_#fff,0_0_5px_#2f0,0_0_15px_#2f0,0_0_30px_#2f0]': tile.state === 'correct',
        'border-amber-500 text-amber-400 shadow-[0_0_2px_#fff,inset_0_0_2px_#fff,0_0_5px_#f90,0_0_15px_#f90,0_0_30px_#f90]': tile.state === 'present',
        'border-slate-600 bg-slate-800/80 text-slate-500': tile.state === 'absent'
    }">
                {{ tile.letter }}
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    board: Array,
});
</script>