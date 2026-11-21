# Лабораторная работа №15. REST API

Маршруты API находятся в routes/api.php, контроллеры — в app/Http/Controllers/Api. Все маршруты API имеют префикс /api/v1. Статьи сериализует ArticleResource. Веб-страницы используют те же правила валидации, политики и логику публикации.

## Как показать в Postman или Insomnia

На ветке lab15 выполни composer install, php artisan migrate --seed и php artisan serve --port=8001. Для писем и ссылок в фоновых задачах задай APP_URL=http://127.0.0.1:8001 в .env.

1. Добавь ко всем запросам Accept: application/json. Для тел POST и PATCH используй Content-Type: application/json.
2. На POST /api/v1/register передай name, email, password и password_confirmation. Новый аккаунт получает роль читателя.
3. На POST /api/v1/login передай email и password. Скопируй поле token в Bearer Token. Токен действует сутки.
4. Проверь чтение статей читателем и ответ 403 на создание. Войди модератором, чтобы показать CRUD. При записи передавай JSON с полями title и body.
5. Выполни POST /api/v1/logout с токеном. Повторное чтение с этим же токеном вернёт 401.

| Запрос | Успешный ответ |
|---|---|
| GET /api/v1/articles?page=1 | 200, статьи и метаданные пагинации |
| POST /api/v1/articles | 201, созданная статья |
| GET /api/v1/articles/{id} | 200, статья и одобренные комментарии |
| PATCH /api/v1/articles/{id} | 200, обновлённая статья |
| DELETE /api/v1/articles/{id} | 204, пустое тело |

## Что объяснить на защите

- API использует Bearer-токены Sanctum. В БД хранится хеш токена, а исходное значение возвращается только при входе.
- Список возвращается с пагинацией. URL и HTTP-метод определяют операцию, Laravel подставляет модель по ID.
- 401 означает отсутствие действующего токена, 403 — недостаточно прав, 422 — ошибка валидации.
- Публикация через API запускает те же уведомления, а обновление и удаление инвалидируют общий кеш через Observer.

[Условие в СДО](https://online.mospolytech.ru/mod/assign/view.php?id=389159) · [Маршруты](../routes/api.php) · [Тесты API](../tests/Feature/NewsApiTest.php)
