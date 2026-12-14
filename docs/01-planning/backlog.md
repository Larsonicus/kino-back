# Бэклог ЛР1

Сценарии основаны на [видении продукта](vision.md). Для каждой истории в Confluence опубликованы формулировка от лица пользователя, два критерия приемки и проверка INVEST.

[Бэклог Confluence](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3899405), [Доска Jira KINO](https://kino-study.atlassian.net/jira/software/projects/KINO/boards/34), [Карта историй](story-map.md)

Покрытие определено статической проверкой кода. «Покрыта» означает, что изолированные критерии видны в коде. «Покрыта частично» означает наличие части пользовательского пути или API. «Предстоит» означает отсутствие реализации заявленного результата. Оценки показывают плановый остаток.

[Бэкенд e43b4a4](https://github.com/Larsonicus/kino-back/tree/e43b4a4cab1d05d04e86388902b5ca1062f97ad1), [Клиент 4010bca](https://github.com/IvanSamitin/KMP-App-Template/tree/4010bca0e4461a6c7c22cde270ebaed38a48eca1)

Четырнадцать карточек с остатком разработки находятся в To Do. US05 отмечена Done по проверке изолированного выбора мест в коде. Сквозная приемка остается в связанных историях. Плановые SP записаны в поле описания карточек.

| ID | История | Покрытие | Остаток SP | Состав | Jira |
| --- | --- | --- | ---: | --- | --- |
| [US01](#us01) | [Выбрать город](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/4030474) | Покрыта частично | 2 | MVP | [KINO-1](https://kino-study.atlassian.net/browse/KINO-1) |
| [US02](#us02) | [Выбрать кинотеатр](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3899428) | Покрыта частично | 3 | MVP | [KINO-2](https://kino-study.atlassian.net/browse/KINO-2) |
| [US03](#us03) | [Выбрать дату и сеанс](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/4128769) | Покрыта частично | 3 | MVP | [KINO-3](https://kino-study.atlassian.net/browse/KINO-3) |
| [US04](#us04) | [Увидеть свободные и занятые места](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3932404) | Покрыта частично | 5 | MVP | [KINO-4](https://kino-study.atlassian.net/browse/KINO-4) |
| [US05](#us05) | [Выбрать и снять выбор мест](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3899456) | Покрыта | 0 | MVP | [KINO-5](https://kino-study.atlassian.net/browse/KINO-5) |
| [US06](#us06) | [Войти перед бронированием](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3932421) | Покрыта частично | 5 | MVP | [KINO-6](https://kino-study.atlassian.net/browse/KINO-6) |
| [US07](#us07) | [Подтвердить бронь без оплаты](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3866629) | Покрыта частично | 5 | MVP | [KINO-7](https://kino-study.atlassian.net/browse/KINO-7) |
| [US08](#us08) | [Разрешить конфликт за одно место](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3899482) | Покрыта частично | 8 | MVP | [KINO-8](https://kino-study.atlassian.net/browse/KINO-8) |
| [US09](#us09) | [Найти бронь и прочитать детали](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3932460) | Покрыта частично | 5 | MVP | [KINO-9](https://kino-study.atlassian.net/browse/KINO-9) |
| [US10](#us10) | [Понять, что на дату нет сеансов](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/4063234) | Покрыта частично | 3 | Релиз 2 | [KINO-10](https://kino-study.atlassian.net/browse/KINO-10) |
| [US11](#us11) | [Узнать адрес кинотеатра](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3899510) | Покрыта частично | 2 | Релиз 2 | [KINO-11](https://kino-study.atlassian.net/browse/KINO-11) |
| [US12](#us12) | [Понять, что заказов пока нет](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3866657) | Покрыта частично | 2 | Релиз 1 | [KINO-12](https://kino-study.atlassian.net/browse/KINO-12) |
| [US13](#us13) | [Повторить загрузку афиши после сбоя](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/4030502) | Предстоит | 2 | Релиз 1 | [KINO-13](https://kino-study.atlassian.net/browse/KINO-13) |
| [US14](#us14) | [Показывать заказы только владельцу](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/4063262) | Покрыта частично | 5 | MVP | [KINO-14](https://kino-study.atlassian.net/browse/KINO-14) |
| [US15](#us15) | [Отменить свою бронь](https://kino-study.atlassian.net/wiki/spaces/KINO/pages/3899538) | Предстоит | 8 | Релиз 2 | [KINO-15](https://kino-study.atlassian.net/browse/KINO-15) |

## US01

**Выбрать город**. Согласовать JSON списка городов, хранить и передавать ID вместо вывода ID из имени, проверить перезапуск с двумя городами.

[Бэкенд: CityController.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Controllers/CityController.php), [Клиент: PickCityViewModel.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/feature_pick_city/PickCityViewModel.kt), [Клиент: CinemaApi.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/data/network/CinemaApi.kt)

## US02

**Выбрать кинотеатр**. Привязать выбор к ID города и кинотеатра, согласовать ответ списка, добавить явный фильтр сеансов и очистку выбора при смене города.

[Бэкенд: CinemaController.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Controllers/CinemaController.php), [Клиент: ListFilm.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/listfilm_feature/ListFilm.kt), [Клиент: CinemaRepository.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/data/repository/CinemaRepository.kt)

## US03

**Выбрать дату и сеанс**. Убрать фиксированную дату из GET /schedule, сверить вложенный DTO и прогнать смену даты в демоафише.

[Бэкенд: ScheduleController.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Controllers/ScheduleController.php), [Бэкенд: ScheduleSeeder.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/database/seeders/ScheduleSeeder.php), [Клиент: CinemaApi.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/data/network/CinemaApi.kt), [Клиент: ListFilm.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/listfilm_feature/ListFilm.kt)

## US04

**Увидеть свободные и занятые места**. Загружать состояние по ID сеанса при открытии или повторном входе вместо использования снимка из афиши, сверить статусы и недоступность на двух сеансах.

[Бэкенд: SessionResource.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Resources/SessionResource.php), [Клиент: Session.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/session_feature/Session.kt), [Клиент: SessionViewModel.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/session_feature/SessionViewModel.kt)

## US05

**Выбрать и снять выбор мест**. Остаток по изолированному выбору на загруженной схеме - 0 SP. Сквозная проверка остается в US04 и US07.

[Клиент: Session.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/session_feature/Session.kt), [Клиент: SessionViewModel.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/session_feature/SessionViewModel.kt)

## US06

**Войти перед бронированием**. Подключить реальный вход, передать токен защищенным запросам, сохранить выбор до успешного входа и обработать отказ. Для демо использовать готовый аккаунт.

[Бэкенд: AuthController.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Controllers/AuthController.php), [Клиент: LoginViewModel.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/feature_registration/login/LoginViewModel.kt), [Клиент: UserRepository.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/data/repository/UserRepository.kt)

## US07

**Подтвердить бронь без оплаты**. Убрать обязательную форму карты из пути брони, подключить авторизованный POST /order, разобрать оболочку ответа и подтвердить заказ только после успеха.

[Бэкенд: OrderController.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Controllers/OrderController.php), [Клиент: PaymentViewModel.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/feature_payment/PaymentViewModel.kt), [Клиент: CinemaApi.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/data/network/CinemaApi.kt)

## US08

**Разрешить конфликт за одно место**. Гарантировать уникальность пары сеанс-место при записи, отдавать различимый конфликт, обновлять схему у проигравшего и проверить два параллельных запроса на тестовых данных.

[Бэкенд: OrderController.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Controllers/OrderController.php), [Бэкенд: 2025_11_19_022018_create_sessions_seats_reserve_table.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/database/migrations/2025_11_19_022018_create_sessions_seats_reserve_table.php), [Клиент: CinemaApi.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/data/network/CinemaApi.kt)

## US09

**Найти бронь и прочитать детали**. Заменить локальный список на авторизованный GET /order, сверить поля фильма и сеанса, включить название кинотеатра и дату, проверить загрузку после перезапуска.

[Бэкенд: OrderController.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Controllers/OrderController.php), [Бэкенд: OrderResource.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Resources/OrderResource.php), [Клиент: OrderRepository.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/data/repository/OrderRepository.kt), [Клиент: OrderItem.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/ui/components/OrderItem.kt)

## US10

**Понять, что на дату нет сеансов**. Передать город в GET /calendar и обработать пустое расписание отдельно от ошибки и загрузки, добавить проверку смены даты.

[Бэкенд: CalendarResource.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Resources/CalendarResource.php), [Клиент: ListFilmViewModel.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/listfilm_feature/ListFilmViewModel.kt), [Клиент: CinemaApi.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/data/network/CinemaApi.kt)

## US11

**Узнать адрес кинотеатра**. Связать экран информации с выбранным кинотеатром и проверить, что адрес совпадает с серверными данными.

[Бэкенд: CinemaResource.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Resources/CinemaResource.php), [Клиент: AboutCinema.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/feature_about_cinema/AboutCinema.kt), [Клиент: AboutCinemaViewModel.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/feature_about_cinema/AboutCinemaViewModel.kt)

## US12

**Понять, что заказов пока нет**. Различить пустой ответ, загрузку и ошибку, дать переход к афише и повтор запроса.

[Бэкенд: OrderController.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Controllers/OrderController.php), [Клиент: OrdersViewModel.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/feature_orders/OrdersViewModel.kt)

## US13

**Повторить загрузку афиши после сбоя**. В обработчике ошибки загрузки афиши нет действий. Добавить состояние сбоя и повтор по последним параметрам.

[Клиент: ListFilmViewModel.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/presentation/listfilm_feature/ListFilmViewModel.kt), [Клиент: CinemaApi.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/data/network/CinemaApi.kt)

## US14

**Показывать заказы только владельцу**. Сбрасывать список при выходе и смене токена, игнорировать запоздалый ответ для прежнего аккаунта, проверять отказ без токена и изоляцию двух аккаунтов на API и на клиенте.

[Бэкенд: api.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/routes/api.php), [Бэкенд: OrderController.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Controllers/OrderController.php), [Клиент: OrderRepository.kt](https://github.com/IvanSamitin/KMP-App-Template/blob/4010bca0e4461a6c7c22cde270ebaed38a48eca1/composeApp/src/commonMain/kotlin/com/jetbrains/kmpapp/data/repository/OrderRepository.kt)

## US15

**Отменить свою бронь**. В маршрутах заказов есть только создание и список. Нужны отмена, правила перехода статуса, освобождение мест и действие в приложении.

[Бэкенд: api.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/routes/api.php), [Бэкенд: OrderController.php](https://github.com/Larsonicus/kino-back/blob/e43b4a4cab1d05d04e86388902b5ca1062f97ad1/app/Http/Controllers/OrderController.php)

## Выводы

- Все 15 историй заведены в Jira (KINO-1...KINO-15), сформулированы по шаблону «Как..., я хочу..., чтобы...» и имеют по два критерия Дано/Когда/Тогда и проверку INVEST в Confluence.
- По коду полностью покрыта только US05. Двенадцать историй покрыты частично, US13 и US15 предстоят.
- Основной остаток на клиенте: вход не обращается к API, список заказов работает на заглушке, запрос брони уходит без токена.
