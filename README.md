# ✅ Todo List API

REST API для управления списком задач (To-Do List) на Laravel с Docker.

## 🚀 Технологический стек

| Технология | Версия |
|------------|--------|
| PHP | 8.2 |
| Laravel | 10.x |
| MySQL | 8.0 |
| Nginx | latest |
| Docker | 20.10+ |
| Docker Compose | 2.x |
| phpMyAdmin | latest |

---

## 📦 Требования

- Docker (версия 20.10 или выше)
- Docker Compose (версия 2.x или выше)
- Git
- Порт 80, 3306, 8080 должны быть свободны

---

## 🔧 Установка и запуск

# Клонировать репозиторий

git clone https://github.com/bigbruhh0/testoviy.git

# Собрать и запустить контейнеры
docker-compose up -d --build
# Установить зависимости
docker-compose exec php bash
composer install
# Создать .env и сгенерировать ключ
cp .env.example .env
php artisan key:generate
# Выполнить миграцию и заполнить бд данными
php artisan migrate
php artisan db:seed --class=TaskSeeder

## 🌐 API Endpoints
**GET** `/tasks` — получить все задачи

**GET** `/tasks/{id}` — получить задачу по ID

**POST** `/tasks` — создать задачу (поля: `title`, `description?`, `status?`)

**PUT** `/tasks/{id}` — полностью обновить задачу (все поля обязательны: `title`, `description`, `status`)

**PATCH** `/tasks/{id}` — частично обновить задачу (хотя бы одно поле: `title?`, `description?`, `status?`)

**DELETE** `/tasks/{id}` — удалить задачу
