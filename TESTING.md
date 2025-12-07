# Руководство по тестированию

## Быстрый старт

1. Убедитесь, что установлены зависимости:
```bash
composer install
```

2. Запустите все тесты:
```bash
vendor/bin/phpunit
```

## Что было протестировано

### ✅ Модели (Models)

- **User** - 15 тестов
  - Поиск пользователей
  - Создание и валидация
  - Управление ролями
  - Remember me токены

- **Mod** - 20+ тестов
  - CRUD операции
  - Фильтрация и поиск
  - Рейтинги и комментарии
  - Теги и скриншоты
  - Модерация

- **Game** - 6 тестов
  - CRUD операции

- **Tag** - 6 тестов
  - CRUD операции
  - Обработка дубликатов

### ✅ Контроллеры (Controllers)

- **AuthController** - 10+ тестов
  - Вход и регистрация
  - Валидация данных
  - Remember me
  - Выход

- **ModController** - 15+ тестов
  - Просмотр модов
  - Создание/редактирование/удаление
  - Комментарии и рейтинги
  - Скачивание файлов
  - Проверка прав доступа

- **AdminController** - 15+ тестов
  - Доступ к админ-панели
  - Модерация модов
  - Управление тегами, играми, пользователями

## Структура тестов

```
tests/
├── TestCase.php              # Базовый класс с настройкой тестовой БД
├── Models/
│   ├── UserTest.php
│   ├── ModTest.php
│   ├── GameTest.php
│   └── TagTest.php
├── Controllers/
│   ├── AuthControllerTest.php
│   ├── ModControllerTest.php
│   └── AdminControllerTest.php
└── README.md                 # Подробная документация
```

## Команды для запуска

```bash
# Все тесты
vendor/bin/phpunit

# Только модели
vendor/bin/phpunit tests/Models

# Только контроллеры
vendor/bin/phpunit tests/Controllers

# Конкретный тест
vendor/bin/phpunit tests/Models/UserTest.php

# С покрытием кода
vendor/bin/phpunit --coverage-html coverage
```

## Особенности

- Тесты используют отдельную тестовую БД `mods_db_test`
- БД автоматически создается и удаляется
- Данные очищаются перед каждым тестом
- Основная БД не затрагивается

## Требования

- PHP 8.2+
- MySQL/MariaDB
- PHPUnit 9.6 (установлен через Composer)

## Переменные окружения (опционально)

```bash
export DB_HOST=localhost
export DB_USER=root
export DB_PASS=your_password
```

По умолчанию используются значения из `config.php`.


## Быстрый старт

1. Убедитесь, что установлены зависимости:
```bash
composer install
```

2. Запустите все тесты:
```bash
vendor/bin/phpunit
```

## Что было протестировано

### ✅ Модели (Models)

- **User** - 15 тестов
  - Поиск пользователей
  - Создание и валидация
  - Управление ролями
  - Remember me токены

- **Mod** - 20+ тестов
  - CRUD операции
  - Фильтрация и поиск
  - Рейтинги и комментарии
  - Теги и скриншоты
  - Модерация

- **Game** - 6 тестов
  - CRUD операции

- **Tag** - 6 тестов
  - CRUD операции
  - Обработка дубликатов

### ✅ Контроллеры (Controllers)

- **AuthController** - 10+ тестов
  - Вход и регистрация
  - Валидация данных
  - Remember me
  - Выход

- **ModController** - 15+ тестов
  - Просмотр модов
  - Создание/редактирование/удаление
  - Комментарии и рейтинги
  - Скачивание файлов
  - Проверка прав доступа

- **AdminController** - 15+ тестов
  - Доступ к админ-панели
  - Модерация модов
  - Управление тегами, играми, пользователями

## Структура тестов

```
tests/
├── TestCase.php              # Базовый класс с настройкой тестовой БД
├── Models/
│   ├── UserTest.php
│   ├── ModTest.php
│   ├── GameTest.php
│   └── TagTest.php
├── Controllers/
│   ├── AuthControllerTest.php
│   ├── ModControllerTest.php
│   └── AdminControllerTest.php
└── README.md                 # Подробная документация
```

## Команды для запуска

```bash
# Все тесты
vendor/bin/phpunit

# Только модели
vendor/bin/phpunit tests/Models

# Только контроллеры
vendor/bin/phpunit tests/Controllers

# Конкретный тест
vendor/bin/phpunit tests/Models/UserTest.php

# С покрытием кода
vendor/bin/phpunit --coverage-html coverage
```

## Особенности

- Тесты используют отдельную тестовую БД `mods_db_test`
- БД автоматически создается и удаляется
- Данные очищаются перед каждым тестом
- Основная БД не затрагивается

## Требования

- PHP 8.2+
- MySQL/MariaDB
- PHPUnit 9.6 (установлен через Composer)

## Переменные окружения (опционально)

```bash
export DB_HOST=localhost
export DB_USER=root
export DB_PASS=your_password
```

По умолчанию используются значения из `config.php`.


