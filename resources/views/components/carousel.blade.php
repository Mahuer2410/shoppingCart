<div
    x-data="{
        activeIndex: 0,
        images: @json($images ?? []),
        prev() { this.activeIndex = (this.activeIndex === 0) ? this.images.length - 1 : this.activeIndex - 1 },
        next() { this.activeIndex = (this.activeIndex === this.images.length - 1) ? 0 : this.activeIndex + 1 },
        goTo(idx) { this.activeIndex = idx },
    }"
    class="relative w-full max-w-2xl mx-auto my-8"
>
    <!-- Indicadores -->
    <div class="absolute left-1/2 -translate-x-1/2 bottom-4 z-20 flex space-x-2">
        <template x-for="(img, idx) in images" :key="idx">
            <button
                @click="goTo(idx)"
                :class="{'bg-blue-600': activeIndex === idx, 'bg-gray-300': activeIndex !== idx}"
                class="w-3 h-3 rounded-full focus:outline-none"
            ></button>
        </template>
    </div>
    <!-- Slides -->
    <div class="overflow-hidden rounded-lg">
        <template x-for="(img, idx) in images" :key="idx">
            <div x-show="activeIndex === idx" class="transition-all duration-500">
                <img :src="img.src" :alt="img.alt ?? ''" class="w-full h-64 object-cover" />
            </div>
        </template>
    </div>
    <!-- Controles -->
    <button
        @click="prev"
        class="absolute left-2 top-1/2 -translate-y-1/2 bg-gray-800/50 text-white rounded-full p-2 hover:bg-gray-800 z-10"
        type="button"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
    </button>
    <button
        @click="next"
        class="absolute right-2 top-1/2 -translate-y-1/2 bg-gray-800/50 text-white rounded-full p-2 hover:bg-gray-800 z-10"
        type="button"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
    </button>
</div> 