# Учебный блог на Laravel

Приложение использует SQLite и простые Blade-шаблоны с минимальными стилями. Раздел управления открыт без входа. Docker публикует порт только на локальном интерфейсе.

## Запуск

Из каталога `04_blog` выполните команды в уже установленном Docker. PHP и Composer работают внутри контейнера.

```sh
docker compose run --rm --build blog sh -ec '
  composer install
  test -f .env || cp .env.example .env
  if grep -qx "APP_KEY=" .env; then php artisan key:generate; fi
  touch database/database.sqlite
  php artisan migrate
'
docker compose up -d
```

Блог доступен по адресу [http://localhost:8051](http://localhost:8051), управление записями — по адресу [http://localhost:8051/manage/posts](http://localhost:8051/manage/posts).

## Демонстрация

1. Создайте черновик в разделе «Управление». Отредактируйте его, затем нажмите «Опубликовать сейчас» и откройте запись в блоге.
2. Оставьте комментарий на странице записи. Проверьте, что он появился в разделе модерации на странице редактирования. Одобрите его, чтобы он появился в блоге, или отклоните, чтобы удалить.
3. Верните запись в черновики и запланируйте публикацию на ближайшие минуты. Время в форме указывается в UTC. Контейнер `scheduler` запускает команду `blog:publish-due` каждую минуту. Когда срок наступит, запись появится в блоге. Кнопка «Вернуть в черновики» также отменяет запланированную публикацию.
4. Удалите запись в разделе управления. Связанные комментарии тоже будут удалены.

При ручной или автоматической публикации Laravel отправляет событие `PostPublished`. Слушатель `LogPostPublication` записывает идентификатор опубликованной записи в `storage/logs/laravel.log`.

```sh
docker compose exec blog php artisan schedule:list
docker compose exec blog php artisan blog:publish-due
docker compose exec blog tail storage/logs/laravel.log
docker compose down
```
