<script setup>
import { onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    echo: { type: Object, required: true },
});

const article = ref(null);
const channelName = 'articles';

onMounted(() => {
    props.echo.channel(channelName).listen('.article.published', (published) => {
        article.value = published;
    });
});

onUnmounted(() => {
    props.echo.leave(channelName);
});
</script>

<template>
    <div aria-live="polite">
        <aside v-if="article" class="live-news-notice">
            <span>Новая статья <a :href="article.url">{{ article.title }}</a></span>
            <button type="button" @click="article = null" aria-label="Закрыть уведомление">×</button>
        </aside>
    </div>
</template>

<style scoped>
.live-news-notice {
    position: fixed;
    z-index: 10;
    right: 1rem;
    bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    max-width: calc(100% - 2rem);
    box-sizing: border-box;
    padding: 0.8rem 1rem;
    background: #fff;
    border: 1px solid #64748b;
    border-radius: 0.5rem;
    box-shadow: 0 2px 12px #0f172a29;
}
</style>
