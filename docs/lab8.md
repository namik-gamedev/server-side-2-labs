# Лабораторная работа №8. Письмо о новой статье

После сохранения статьи PublishArticle отправляет письмо каждому модератору. NewArticleMail выставляет тему и передаёт статью в Blade-шаблон. Письмо содержит заголовок и ссылку на статью.

## Как показать

1. При MAIL_MAILER=log войди модератором и опубликуй статью. Открой storage/logs/laravel.log и найди письмо по заголовку.
2. Для проверки SMTP задай локально почтовые реквизиты. Для Mail.ru команда использует SMTP поверх TLS на порте 465. Используй пароль приложения и адрес отправителя, разрешённый почтовым провайдером.

~~~dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=smtp.mail.ru
MAIL_PORT=465
MAIL_USERNAME=your-test-mailbox@mail.ru
MAIL_FROM_ADDRESS=your-test-mailbox@mail.ru
~~~

MAIL_PASSWORD положи только в локальный .env. После изменения конфигурации выполни php artisan config:clear. Фильтрацию получателей можно проверить через php artisan test --filter=ArticlePublicationTest.

## Что объяснить на защите

- Laravel Mail отвечает за отправку, класс Mailable формирует письмо, Blade рендерит его HTML.
- Получатели выбираются из users по связанной роли moderator. У каждого письма один получатель.
- При MAIL_MAILER=log Laravel формирует письмо и записывает его в журнал вместо SMTP-соединения.

[Условие в СДО](https://online.mospolytech.ru/mod/assign/view.php?id=389155) · [Отправка](../app/Actions/PublishArticle.php) · [Письмо](../app/Mail/NewArticleMail.php)
