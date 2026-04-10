### Установка

1. Склонировать репозиторий
```
git clone git@github.com:yuriytaranov/qrurlshorterer.git
```
2. Зайти в папку
```
cd qrurlshorterer
```
3. Создать конфиг
```
cp .env-dist .env
```
4. Собрать проект
```
docker compose build
```
5. Запустить
```
docker compose up -d
```
6. Установить зависимости
```
docker-compose exec php-dev composer install
```
7. Применить миграции
```
docker-compose exec php-dev php yii migrate
```
8. Открыть в браузере http://localhost:8202/