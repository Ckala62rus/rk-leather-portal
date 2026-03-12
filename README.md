# Корпоративный портал ГК "Русская кожа"

Корпоративный портал для внутреннего использования компании.

## Технологический стек

### Backend
- Laravel 11
- PostgreSQL
- Redis (кеширование и очереди)
- Laravel Horizon (управление очередями)
- Active Directory (LDAP) для авторизации
- MinIO для хранения файлов
- Spatie Media Library для работы с медиа
- l5-swagger для API документации

### Frontend
- Vue.js 3
- Inertia.js
- Vuex для управления состоянием
- Element Plus для UI компонентов
- Tailwind CSS для стилей

## Структура проекта

```
.
├── backend/          # Laravel приложение
│   ├── app/
│   │   ├── Contracts/      # Интерфейсы
│   │   ├── DTOs/           # Data Transfer Objects
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Api/    # API контроллеры
│   │   │   │   ├── Admin/  # Админка контроллеры
│   │   │   │   └── Inertia/ # Inertia контроллеры
│   │   │   └── Requests/   # Валидация
│   │   ├── Models/         # Eloquent модели
│   │   ├── Repositories/   # Репозитории
│   │   └── Services/       # Бизнес-логика
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   └── tests/
├── frontend/         # Vue.js приложение
│   ├── src/
│   │   ├── api/            # API клиенты
│   │   ├── components/    # Vue компоненты
│   │   ├── pages/         # Inertia страницы
│   │   ├── store/         # Vuex store
│   │   └── router/        # Vue Router
│   └── package.json
├── docker-compose.yml
└── README.md
```

## Быстрый старт

См. [INSTALLATION.md](INSTALLATION.md) для подробных инструкций по установке.

## Архитектура

Проект следует принципам Clean Architecture:

1. **Contracts (Интерфейсы)** - определяют контракты для репозиториев
2. **Repositories** - работа с базой данных, наследуются от BaseRepository
3. **DTOs** - Data Transfer Objects для передачи данных между слоями
4. **Services** - бизнес-логика приложения
5. **Controllers** - обработка HTTP запросов, валидация через Request классы
6. **Models** - Eloquent модели

## API Документация

После запуска проекта доступна по адресу: http://localhost/api/documentation

## Разработка

Для разработки используйте:

```bash
# Backend
docker-compose exec laravel php artisan [command]

# Frontend
cd frontend && npm run dev
```

## Тестирование

```bash
docker-compose exec laravel php artisan test
```

## Лицензия

MIT
