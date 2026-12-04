<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

## СВР, 2-й курс, 3-й семестр

Для группы 251-321 действует следующий порядок сдачи.

- ДЗ №1 и №2 — задания по Python из временного инфоблока. [Временный инфоблок СДО](https://online.mospolytech.ru/course/view.php?id=12516&section=4)
- ДЗ №3 и №4 — задания по Laravel из основного раздела курса. [Основной раздел СДО](https://online.mospolytech.ru/course/view.php?id=12516&section=1)
- Все четыре домашние работы и лабораторные сдаются на паре. Факт сдачи сверяй с отметками преподавателя или уточняй у пользователя. [Ведомость группы](https://online.mospolytech.ru/mod/url/view.php?id=578130)

### Требования к сайту в последующих лабораторных

- Оставляй на главной исходные статьи из `public/data/articles.json` в таблице. Сохраняй данные, превью фотографий и переход в исходную галерею `/gallery/{index}`.
- Размещай новости из базы отдельной вкладкой `/news`. Сохраняй пагинацию, CRUD и возможности соответствующей лабораторной.
- В списке и на странице новости показывай уменьшенное превью с переходом к полноразмерному изображению и ссылкой на оригинал. Сохраняй загрузку, замену и стандартную обложку.
- Используй сдержанное адаптивное оформление. Проверяй навигацию, формы и обе галереи на широком и узком экране.
