# Лабораторная работа №14. Планировщик и дневной отчёт

RecordArticleView записывает успешные GET-просмотры статьи в article_views. Команда svr:send-daily-stats считает просмотры и новые комментарии за текущий день по часовому поясу приложения и отправляет письмо модераторам.

## Как показать

1. Выполни php artisan migrate. Войди, открой несколько статей и добавь комментарий.
2. Для локального показа оставь MAIL_MAILER=log. Чтобы отправить отчёт сразу, запусти php artisan svr:send-daily-stats и открой storage/logs/laravel.log.
3. Для проверки расписания установи в .env SVR_STATS_EVERY_MINUTE=true, выполни php artisan config:clear и php artisan schedule:list. Затем выполни php artisan schedule:run.

## Что объяснить на защите

- Middleware записывает путь после успешного ответа. Просмотр из кеша тоже учитывается, а query string не сохраняется.
- Команда агрегирует две таблицы и отправляет результат через Mailable. Для комментариев считается момент создания, включая ожидающие модерации.
- В Laravel 13 расписание зарегистрировано в routes/console.php. В обычном режиме отчёт отправляется в 23:59, а настройка everyMinute предназначена для показа на паре.

[Условие в СДО](https://online.mospolytech.ru/mod/assign/view.php?id=534028) · [Middleware](../app/Http/Middleware/RecordArticleView.php) · [Команда](../app/Console/Commands/SendDailyStats.php)
