# Сервис бронирования мест в кинотеатрах

Учебный проект по дисциплине «Методы оптимизации в разработке программных решений». Дата начала - 16 ноября 2026 года.

Зритель выбирает город, кинотеатр и сеанс, смотрит доступные места, бронирует их и просматривает свои заказы. Мобильное приложение для Android и iOS обращается к REST API на Laravel.

## Команда

- Павел Федорин ([`Larsonicus`](https://github.com/Larsonicus))
- Иван Самитин ([`IvanSamitin`](https://github.com/IvanSamitin))

## Репозитории

- [Серверная часть `kino-back`](https://github.com/Larsonicus/kino-back) - REST API, модели, миграции и демонстрационные данные.
- [Мобильный клиент `KMP-App-Template`](https://github.com/IvanSamitin/KMP-App-Template) - приложение на Kotlin Multiplatform.

## Документация и задачи

- [Видение продукта](docs/01-planning/vision.md)
- [Доска Jira `KINO`](https://kino-study.atlassian.net/jira/software/projects/KINO/boards/34)
- [Пространство Confluence `KINO`](https://kino-study.atlassian.net/wiki/spaces/KINO/overview)
- [Паспорт проекта](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/4030465)
- [Карта историй](docs/01-planning/story-map.md)
- [Бэклог и ссылки на истории](docs/01-planning/backlog.md)
- [Истории и критерии приемки в Confluence](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3899405)
- [Оценки трудоемкости](docs/01-planning/estimates.md)
- [Приоритизация и состав MVP](docs/01-planning/prioritization.md)
- [План выпуска и прогноз](docs/01-planning/release-plan.md)
- [Процесс команды](docs/01-planning/process.md)
- [Рабочее соглашение](docs/01-planning/team-agreement.md)

## Локальный запуск

Конфигурация приложения описана в `.env.example`. Целевой способ локального запуска сервера - `docker compose up`. Для запуска из чистого клона предстоит исправить конфигурацию БД в `docker-compose.yml` и согласовать версию PHP в Dockerfile с зависимостями из `composer.lock`. После запуска состояние приложения можно проверить по маршруту `/up`.
