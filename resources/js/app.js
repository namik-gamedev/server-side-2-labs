import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import { createApp } from 'vue';
import NewArticleNotice from './components/NewArticleNotice.vue';

const notice = document.getElementById('new-article-notice');

if (notice) {
    const { key, cluster } = notice.dataset;
    const client = new Pusher(key, { cluster, forceTLS: true });
    const echo = new Echo({ broadcaster: 'pusher', key, cluster, client });

    createApp(NewArticleNotice, { echo }).mount(notice);
}
