# Лабораторная работа №11. Оповещение в реальном времени

Публикация диспатчит ArticlePublished после подтверждения транзакции. Laravel Broadcast отправляет событие article.published в публичный канал articles. Laravel Echo принимает его в браузере и передаёт данные компоненту Vue.

## Как показать

1. Создай тестовое приложение в Pusher Channels. В локальном .env установи BROADCAST_CONNECTION=pusher и заполни PUSHER_APP_ID, PUSHER_APP_KEY, PUSHER_APP_SECRET и PUSHER_APP_CLUSTER из настроек приложения. Секрет остаётся на стороне PHP.
2. Собери фронтенд, очисти кеш конфигурации и запусти сервер и очередь в отдельных терминалах.

~~~bash
composer install
yarn install --frozen-lockfile
yarn build
php artisan config:clear
php artisan serve --port=8001
php artisan queue:work
~~~

3. Открой главную во втором окне. В первом войди модератором и опубликуй новость. Во втором должно появиться уведомление со ссылкой на статью.

## Что объяснить на защите

- ShouldBroadcast ставит отправку во внешний канал в очередь. Echo подписан на публичный канал и слушает имя с ведущей точкой, чтобы не добавлять namespace.
- В браузер передаются только ID, заголовок и относительный URL. Vue выводит заголовок как текст.
- Для локальной проверки PHP без Pusher установи BROADCAST_CONNECTION=log. Этим можно проверить событие через журнал и тесты, а обмен в реальном времени требует ключи Pusher.

[Условие в СДО](https://online.mospolytech.ru/mod/assign/view.php?id=533998) · [Событие](../app/Events/ArticlePublished.php) · [Компонент](../resources/js/components/NewArticleNotice.vue)
