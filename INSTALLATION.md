# Инструкция по установке и запуску проекта

## Требования

- Docker Desktop (Windows) или Docker + Docker Compose
- Минимум 4GB свободной RAM
- Порты: 80, 5432, 6379, 9000, 9001, 9003 должны быть свободны

## Зафиксированные версии Docker образов

Все версии закреплены в `docker-compose.yml`, чтобы обновления образов не ломали проект.

- PostgreSQL: `postgres:15.5-alpine`
- Redis: `redis:7.4.7-alpine`
- MinIO: `minio/minio:RELEASE.2025-01-20T14-49-07Z`
- Active Directory: `nowsci/samba-domain:20260101025206`
- Nginx: `nginx:1.25.4-alpine`

## Важно про структуру проекта

- Основной сайт и админка работают через **Laravel + Inertia** (папка `backend`).
- Папка `frontend` — **наследие** (старый SPA), в запуске больше **не используется**.

## Установка

### 1. Настройка окружения

Создайте `.env` для Laravel в `backend`:

```bash
copy d:\OSPanel\domains\rk-leather-portal\backend\.env.example d:\OSPanel\domains\rk-leather-portal\backend\.env
```

### 2. Запуск Docker контейнеров

```bash
docker-compose up -d
```

При первом запуске образ `laravel` будет собран по `backend/Dockerfile`. Если появляются ошибки `http2: server: error reading preface from client //./pipe/docker_engine` и `Canceled: context canceled`:

1. **Перезапустите Docker Desktop** и повторите `docker-compose up -d` или `docker-compose build laravel`.
2. **Соберите без BuildKit** — запустите скрипт в корне проекта:
   ```bash
   build-laravel.bat
   ```
   или вручную:
   ```bash
   set DOCKER_BUILDKIT=0
   docker-compose build laravel
   ```
   затем `docker-compose up -d`.
3. **Соберите из WSL** (если установлен Ubuntu/WSL2): откройте терминал WSL, перейдите в каталог проекта и выполните `docker-compose build laravel`. Часто сборка из WSL проходит без обрыва по named pipe.
4. В `backend/.dockerignore` должны быть исключены `node_modules`, `vendor`, `storage`, `tests`, `public/build` и т.п.

### 3. Установка зависимостей Laravel

```bash
docker-compose exec laravel composer install
```

### 4. Генерация ключа приложения

```bash
docker-compose exec laravel php artisan key:generate
```

### 5. Запуск миграций

```bash
docker-compose exec laravel php artisan migrate
```

### 6. Заполнение базы тестовыми данными

```bash
docker-compose exec laravel php artisan db:seed
```

### 7. Установка фронтенд-зависимостей и сборка (Inertia)

**Вариант A — на хосте (нужен Node.js):**

```bash
cd backend
npm install
npm run build
```

**Вариант B — через Docker (без Node.js на хосте, например на боевом сервере):**

```bash
docker-compose --profile build run --rm node
```

Сборка выполняется в контейнере `node` (образ `node:20.18-alpine`). Результат попадает в `backend/public/build`. Профиль `build` подключает сервис только при явном запуске.

В проекте зафиксирована версия Vue: `3.5.27` в `backend/package.json` (должна совпадать с `package-lock.json` для `npm ci` в Docker).

## Доступ к сервисам

- **Сайт**: http://localhost
- **Админка**: http://localhost/admin
- **Вход**: http://localhost/login
- **Laravel API**: http://localhost/api
- **Swagger JSON**: http://localhost/api/documentation
- **Swagger UI**: http://localhost/docs

**Использование Swagger API:** защищённые маршруты (`/api/v1/*`) требуют Bearer-токен. 1) Вызовите `POST /api/auth/login` (username, password), скопируйте `access_token` из ответа. 2) В Swagger UI нажмите «Authorize», введите `Bearer <ваш_токен>` (или только токен, если UI подставляет схему сам) и сохраните. После этого запросы к `/api/v1/*` будут проходить авторизацию.
- **MinIO Console**: http://localhost:9001 (minioadmin/minioadmin)
- **Laravel Horizon**: http://localhost/horizon (требует авторизации)
- **Log Viewer**: http://localhost/log-viewer (только для админов)

## Настройка Active Directory

После первого запуска AD контейнера подождите 1-2 минуты для автоматической инициализации домена, затем:

```bash
# Проверка готовности AD (должен вернуть список групп)
docker-compose exec ad samba-tool group list

# Создание групп для Laravel
docker-compose exec ad samba-tool group add "Laravel Administrator"
docker-compose exec ad samba-tool group add "Laravel User"

# Добавляем администратора в группу
docker-compose exec ad samba-tool group addmembers "Laravel Administrator" Administrator

# Создание тестового пользователя
docker-compose exec ad samba-tool user create testuser Test123!
docker-compose exec ad samba-tool group addmembers "Laravel User" testuser
```

Логин в админку по умолчанию:
- **Пользователь**: `Administrator`
- **Пароль**: `Admin123!`

**Откуда берётся учётная запись Administrator:** её не нужно создавать вручную. Контейнер AD (`nowsci/samba-domain`) при первом запуске сам инициализирует домен и создаёт встроенную учётную запись администратора домена. Пароль задаётся переменной окружения `DOMAINPASS` в `docker-compose.yml` (по умолчанию `Admin123!`). Чтобы изменить пароль, задайте в `.env` переменную `AD_ADMIN_PASSWORD` и пересоздайте контейнер AD (при первом запуске с новым паролем нужно подождать 1–2 минуты инициализации).

**Важно:** Если контейнер был запущен ранее с другим образом, удалите volume и пересоздайте:
```bash
docker-compose down -v
docker-compose up -d ad
```

## Git и первый пуш в GitHub

В корне проекта настроены: `.gitignore` (игнорируются `.idea/`, `.vs/`, все `.md` кроме `README.md` и `INSTALLATION.md`, папка `tempplate/`). После первого коммита для отправки в пустой репозиторий:

```bash
git remote add origin https://github.com/USER/REPO.git
git branch -M main
git push -u origin main --tags
```

Созданные теги по выполненным задачам: `task-docker-laravel-inertia-complete`, `task-admin-crud-complete`, `task-rktube-gallery-news-video-complete`, `task-documents-users-permissions-complete`, `task-docs-production-checklist-complete`.

## Полезные команды

```bash
# Просмотр логов
docker-compose logs -f laravel

# Выполнение команд в Laravel
docker-compose exec laravel php artisan [command]

# Остановка контейнеров
docker-compose down

# Пересборка контейнеров
docker-compose build --no-cache
```

## Разработка

### Запуск Vite dev сервера (Inertia)

```bash
cd d:\OSPanel\domains\rk-leather-portal\backend
npm run dev
```

### Генерация Swagger документации

```bash
docker-compose exec laravel php artisan l5-swagger:generate
```

### Запуск тестов (API + сервисный слой)

Тесты используют **отдельную БД PostgreSQL `portal_test`** (`phpunit.xml`). Основная БД `portal_db` **не затрагивается** — данные сайта в безопасности.

**Перед первым запуском** — создать БД (однократно):

```bash
docker-compose exec postgres psql -U portal_user -d portal_db -c "CREATE DATABASE portal_test;"
```

(Если БД уже есть, ошибку «already exists» можно игнорировать.)

**Важно:** В `CreatesApplication` принудительно задаётся БД `portal_test` после bootstrap — иначе .env и Docker могли бы перезаписать переменные из `phpunit.xml`, и тесты шли бы по основной БД. Дополнительно удаляется кеш конфигурации, если он есть. Если данные всё же стёрлись — см. [Восстановление доступа в админку после тестов](#восстановление-доступа-в-админку-после-тестов).

**Через Docker (рекомендуется):**

```bash
# Все тесты
docker-compose exec laravel php artisan test

# Только Unit-тесты
docker-compose exec laravel php artisan test --testsuite=Unit

# Только Feature-тесты
docker-compose exec laravel php artisan test --testsuite=Feature

# Конкретный класс
docker-compose exec laravel php artisan test --filter=LdapServiceTest

# Конкретный метод
docker-compose exec laravel php artisan test --filter=test_sync_user_assigns_admin_role
```

**Локально (PHP на хосте):**

```bash
cd backend
php artisan test
```

Требуется PHP 8.2+, PostgreSQL, extensions: pdo_pgsql, dom, mbstring и др. Переменные из `phpunit.xml` подставляются автоматически (testing env, БД `portal_test`).

**Если данные уже потеряны** (тесты ранее шли по основной БД): выполните `db:seed`, восстановите роли и заново войдите — см. [Восстановление доступа в админку после тестов](#восстановление-доступа-в-админку-после-тестов).

---

### Файловый менеджер в редакторе новостей (TinyMCE)

По умолчанию при нажатии «Вставить изображение» открывается выбор файла с диска. Можно включить **UniSharp Laravel File Manager**: в диалоге открывается файловый менеджер с загрузкой, просмотром и выбором изображений/файлов/видео.

**Установка (опционально):**

```bash
docker-compose exec laravel composer require unisharp/laravel-filemanager
docker-compose exec laravel php artisan vendor:publish --tag=lfm_config
docker-compose exec laravel php artisan vendor:publish --tag=lfm_public
```

В `backend/.env` задать:

```
LFM_ENABLED=true
```

Маршруты LFM уже добавлены в `routes/web.php` (при наличии пакета). Доступ только у администраторов.

После включения при нажатии «Обзор» в диалоге изображения/ссылки/медиа в TinyMCE открывается файловый менеджер вместо выбора файла.

**Папки «Картинки» и «Файлы»:** LFM использует две отдельные корневые папки: «Картинки» (`photos`) — только изображения; «Файлы» (`files`) — документы, видео, аудио. Папки и файлы из одного режима в другом не видны. Видео загружают и выбирают в режиме «Файлы». В `config/lfm.php` для «Файлов» разрешены видео (mp4, webm, ogg и др.) и аудио; лимит размера по умолчанию 200 MB.

**Лимит «размер файла превышает разрешённый сервером»:** ограничения задаются в трёх местах (все должны быть не меньше нужного размера):

| Где | Файл | Параметр |
|-----|------|----------|
| LFM | `backend/config/lfm.php` | `folder_categories.file.max_size` (KB) |
| PHP | `backend/Dockerfile` | `upload_max_filesize`, `post_max_size` в `99-uploads.ini` |
| Nginx | `docker/nginx/nginx.conf` | `client_max_body_size` |

По умолчанию везде 200–256 MB. После смены — пересобрать образ Laravel (`docker-compose build laravel`) и перезапустить nginx (`docker-compose restart nginx`).

---

### 413 Request Entity Too Large (при создании новости, загрузке фото/видео)

Ошибка возникает, когда размер запроса превышает лимит веб-сервера или PHP.

**В проекте уже настроено:**

| Где | Файл | Значение |
|-----|------|----------|
| PHP | `backend/public/.user.ini` | `upload_max_filesize=256M`, `post_max_size=256M` |
| Apache | `backend/public/.htaccess` | `LimitRequestBody 268435456` (256 MB), `php_value` для mod_php |

**Если 413 всё ещё появляется (OSPanel, XAMPP, свой Nginx):**

1. **PHP (php.ini):** найдите `php.ini` (OSPanel: Дополнительно → Конфигурация → PHP) и выставьте:
   ```
   upload_max_filesize = 256M
   post_max_size = 256M
   ```
   Перезапустите Apache/PHP.

2. **Nginx** (если используется): в конфиге сервера или `server {}` добавьте:
   ```
   client_max_body_size 256M;
   ```

3. **Apache (httpd.conf):** если `LimitRequestBody` в `.htaccess` не срабатывает, добавьте в конфиг виртуального хоста:
   ```
   LimitRequestBody 268435456
   ```

---

### «No JPEG support» / «No WEBP support in this PHP build» при загрузке фото (фотогалерея, новости)

Spatie MediaLibrary создаёт миниатюры (thumb, medium, large) для JPEG и WebP. PHP GD должен быть собран с поддержкой этих форматов.

**Docker:** В `backend/Dockerfile` GD настроен с `--with-jpeg`, `--with-webp` и `--with-freetype`. Пересоберите образ:
```bash
docker-compose build --no-cache laravel
docker-compose up -d
```

**OSPanel / XAMPP / локальный PHP:** Проверьте поддержку форматов:
```bash
php -r "print_r(gd_info());"
```
Если `JPEG Support` или `WebP Support` = false — включите `gd` с libjpeg и libwebp в сборке PHP или переустановите PHP с нужными опциями.

---

### Docker build: «Unable to connect to deb.debian.org», «Failed to fetch»

Сборка образа `laravel` таймаутит при `apt-get install` (ffmpeg и зависимости — сотни пакетов).

**Что уже сделано в Dockerfile:** `--no-install-recommends` сокращает число пакетов.

**Если ошибка повторяется:**

1. **Проверьте сеть:** `ping deb.debian.org` — доступен ли хост.
2. **Повторите сборку:** временные сбои часто проходят при повторном запуске.
   ```bash
   docker-compose build --no-cache laravel
   ```
3. **Соберите без ffmpeg** (если не нужен для видео): в `backend/Dockerfile` закомментируйте строку `ffmpeg \` в блоке apt-get install. RkTube и видео в новостях тогда могут не работать.
4. **Соберите в WSL** (если на Windows): часто сеть в WSL стабильнее для длительных загрузок.
5. **VPN/прокси:** если за корпоративным файрволом — попробуйте другую сеть или проверьте доступность deb.debian.org:80.

---

### Redis: «Can't handle RDB format version 12»

Volume `redis_data` мог быть создан Redis 7.4+, тогда как в проекте стоял 7.2. Образ Redis обновлён до `7.4.7-alpine`, он умеет читать формат 12. Выполни `docker-compose up -d` заново. Если ошибка осталась — удали volume и подними контейнеры с нуля (кеш/сессии Laravel пропадут):

```bash
docker-compose down
docker volume rm rk-leather-portal_redis_data
docker-compose up -d
```

---

### Восстановление доступа в админку после тестов

Тесты используют БД `portal_test`; основная БД не должна затрагиваться. Если после `php artisan test` при входе в админку появляется «Недостаточно прав доступа» или пропал контент — тесты по какой-то причине шли по основной БД (например, старый код до исправления).

> **См. также:** [Экстренная ситуация: нет доступа в админку](#экстренная-ситуация-нет-доступа-в-админку) — общий порядок действий при 403.

**1. Восстановить роли и сидеры:**

```bash
docker-compose exec laravel php artisan db:seed --class=RoleSeeder
```

Либо полный сид:

```bash
docker-compose exec laravel php artisan db:seed
```

**2. Очистить кеш:**

```bash
docker-compose exec laravel php artisan config:clear
docker-compose exec laravel php artisan cache:clear
```

**Медленные переходы между страницами:** лого, фон и полезные ссылки кешируются в `HandleInertiaRequests`. Основные ссылки (навигация, админка) используют Inertia `prefetch` — при наведении мыши страница подгружается заранее, клик открывает её почти мгновенно.

**3. Войти снова.** Если вы входите через LDAP (AD), пользователь должен быть в группе «Laravel Administrator». После входа синхронизация заново выдаст роль.

**4. Если роль не выдаётся через LDAP** — назначить вручную:

```bash
# Список пользователей
docker-compose exec laravel php artisan portal:ensure-admin --list

# Выдать админа по email (подставьте свой)
docker-compose exec laravel php artisan portal:ensure-admin administrator@portal.local
```

Команда `portal:ensure-admin` создаёт роли при отсутствии и выдаёт роль `laravel-administrator` указанному пользователю.

После этого снова зайдите в админку.

---

## LDAP и роли пользователей

### Как это устроено

При каждом входе через LDAP сервис `LdapService::syncUserRoles` синхронизирует роли из групп AD. Роль администратора выдаётся, если пользователь входит в одну из групп из `LDAP_ADMIN_GROUP` (по умолчанию: `Laravel Administrator`, `Domain Admins`, `Administrators`).

**Важно:** Роль, выданная вручную через `portal:ensure-admin`, **сохраняется** при синхронизации — не затирается.

### Почему может пропасть доступ

1. **Синхронизация сбрасывала роли** (исправлено): раньше при каждом входе все роли удалялись и назначались заново только по группам AD. Ручная роль админа затиралась.
2. **AD не возвращает группы**: атрибут `memberof` может быть пустым или группы называются иначе.
3. **Учётная запись не в нужной группе**: Administrator может быть только в `Domain Admins`/`Administrators` — они включены по умолчанию. Если в домене другие имена групп — добавьте их в `.env`.

### Настройка групп AD

В `backend/.env`:

```env
# Одна или несколько групп через запятую (дающие роль администратора)
LDAP_ADMIN_GROUP="Laravel Administrator, Domain Admins, Administrators"

# Группа обычного пользователя
LDAP_USER_GROUP="Laravel User"

# Fallback при проблемах с AD — email через запятую; всегда выдавать админа при входе
LDAP_ADMIN_FALLBACK_EMAILS="administrator@portal.local"
```

### Рекомендации для production

1. **При деплое выдавать роли ключевым админам:**
   ```bash
   php artisan portal:ensure-admin administrator@portal.local
   # и другие админ-почты
   ```
2. **Добавить команду в скрипт деплоя** — чтобы при каждом развёртывании гарантировать доступ.
3. **Проверить `LDAP_ADMIN_GROUP`** — названия должны совпадать с группами в AD.

---

## Авторизация на production

Чек-лист для настройки авторизации без проблем на проде.

### Конфигурация LDAP

- **LDAP_HOST**, **LDAP_PORT**, **LDAP_BASE_DN** — указать для prod-окружения (часто другой хост/порт, чем в dev)
- **LDAP_ADMIN_GROUP** — группы AD для роли администратора (через запятую), например: `"Laravel Administrator, Domain Admins, Administrators"`
- **LDAP_ADMIN_FALLBACK_EMAILS** — email через запятую; этим пользователям всегда выдаётся админ при проблемах с AD (пустой memberof, сбой LDAP)

### Команда при деплое

Добавить в deploy-скрипт:

```bash
php artisan portal:ensure-admin admin@company.local
```

(Подставить реальные email администраторов.)

### Резервный доступ

- `portal:ensure-admin` выдаёт роль и **сохраняет её** при последующих LDAP sync — не затирается
- Fallback по email срабатывает, если AD не возвращает группы (memberof пустой или недоступен)

### Чего избегать

- **Не запускать** `php artisan test` против prod-БД. Тесты должны идти по `portal_test` (см. раздел «Запуск тестов» выше)
- **Не использовать** `config:cache` до завершения настройки окружения; перед тестами — `config:clear`

### Экстренное восстановление

См. [Экстренная ситуация: нет доступа в админку](#экстренная-ситуация-нет-доступа-в-админку): `db:seed --class=RoleSeeder`, `portal:ensure-admin`, `config:clear`, `cache:clear`.

---

## Чек-лист выката на продуктив

Перед выкатом портала на production проверьте:

| Категория | Действие |
|-----------|----------|
| **Окружение** | `APP_ENV=production`, `APP_DEBUG=false`, уникальный `APP_KEY`, надёжные пароли в `.env`. |
| **LDAP/AD** | Задать продовые `LDAP_HOST`, `LDAP_PORT`, `LDAP_BASE_DN`, учётные данные для привязки; в `LDAP_ADMIN_GROUP` перечислить реальные группы AD для роли администратора. |
| **Права доступа** | После деплоя выполнить `php artisan portal:ensure-admin admin@ваш-домен` (и при необходимости другим админам); при необходимости добавить email в `LDAP_ADMIN_FALLBACK_EMAILS`. |
| **Безопасность** | Включить HTTPS, корректные `APP_URL` и настройки сессий/куки (secure, same-site). |
| **Файлы и лимиты** | Проверить лимиты загрузки (PHP `upload_max_filesize`/`post_max_size`, веб-сервер), путь к `storage` и права на запись. |
| **БД** | Выполнить миграции: `php artisan migrate --force`; настроить регулярные бэкапы БД. |
| **Очереди** | Запустить воркеры очередей (например, Horizon) для фоновых задач. |
| **Фронт** | Собрать assets: `npm ci && npm run build` в `backend` (или через CI/CD). |
| **Хранилище** | При необходимости настроить MinIO/S3 для production (если не тот же контур, что в dev). |

---

## Экстренная ситуация: нет доступа в админку

Если при входе появляется **403 «Недостаточно прав доступа»**, действуйте по шагам.

### Порядок действий

**Шаг 1.** Восстановить роли (если тесты или миграции могли их затронуть):

```bash
docker-compose exec laravel php artisan db:seed --class=RoleSeeder
```

**Шаг 2.** Выдать роль администратора нужному пользователю:

```bash
# Посмотреть список пользователей
docker-compose exec laravel php artisan portal:ensure-admin --list

# Выдать админа по email
docker-compose exec laravel php artisan portal:ensure-admin administrator@portal.local
```

**Шаг 3.** Очистить кеш:

```bash
docker-compose exec laravel php artisan config:clear
docker-compose exec laravel php artisan cache:clear
```

**Шаг 4.** Войти снова.

---

**Если ошибка «duplicate key» при входе** (пользователь уже есть в БД с другим ldap_guid) — это исправлено: при синхронизации ищется пользователь по email и обновляется, новый не создаётся.

---

### RkTube: воспроизводится только звук, без видео

Если при клике на видео в плейлисте слышен звук, но изображения нет — скорее всего файл записан в кодеке **HEVC (H.265)**, который плохо поддерживается в Chrome. Решение: перекодировать в H.264:

```bash
ffmpeg -i исходный.mp4 -c:v libx264 -c:a aac -strict experimental выходной.mp4
```

Используйте выходной файл для загрузки в RkTube.
