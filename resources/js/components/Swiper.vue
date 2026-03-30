<script setup lang="ts">
    import { Swiper } from 'swiper/vue';
    import { Navigation, Pagination } from 'swiper/modules';
    import type { SwiperOptions } from 'swiper/types';
    import { useId } from 'vue';

    const {
        slidesPerView = 1,
        breakpoints = undefined,
        gap = 16,
        uuid = `v-swiper-${useId()}`,
    } = defineProps<{
        slidesPerView?: number;
        breakpoints?: Record<number, SwiperOptions>;
        gap?: number;
        uuid?: string;
    }>();

    const modules = [Navigation, Pagination];

    const withinSwiper = (cls: string) => `#${uuid} ${cls}`;
</script>

<template>
    <div :id="uuid" class="v-swiper">
        <Swiper
            :modules
            :slides-per-view
            :space-between="gap"
            :navigation="{
                nextEl: withinSwiper('.next'),
                prevEl: withinSwiper('.prev'),
            }"
            :breakpoints
        >
            <slot name="slides" />
            <slot name="controls" />
        </Swiper>
    </div>
</template>
