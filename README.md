<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Test Task

Тестовое задание, выполненное с использованием Laravel + Jetstream.

## Используемые технологии
- PHP
- Laravel
- Jetstream
- Blade
- Vite
- TailwindCSS
- MySQL

---

## Установка проекта

Клонировать репозиторий:

```bash
git clone https://github.com/ramzan009/exercise.git
cd exercise
```

Установить зависимости:

```bash
composer install
npm install
```

Создать файл окружения:

```bash
cp .env.example .env
```

Сгенерировать APP_KEY:

```bash
php artisan key:generate
```

---

## Настройка базы данных MySQL

Создать базу данных MySQL и указать параметры подключения в файле `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=exercise
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Выполнить миграции:

```bash
php artisan migrate
```

---

## Сборка frontend

Для production:

```bash
npm run build
```

Для разработки:

```bash
npm run dev
```

---

## Запуск проекта

```bash
php artisan serve
```

Открыть в браузере:

```text
http://127.0.0.1:8000
```

---

## JavaScript файлы проекта

Весь JavaScript код находится в папке:

```text
resources/js
```

---

### file.js

```text
resources/js/file.js
```

Отвечает за основную логику работы формы:

- отслеживание изменения поля **"Тип"**
- динамическое отображение и скрытие полей формы
- фильтрация полей по атрибуту `name`
- отображаются только те поля, у которых `name` соответствует выбранному типу

---

### tracker.js

```text
resources/js/tracker.js
```

Отвечает за систему трекинга посещений:

- сбор данных о пользователе (IP, город, устройство)
- отправка данных на сервер (backend Laravel)
- используется как простой счетчик посещений страницы

---


## Автор

Проект выполнен в рамках тестового задания.
