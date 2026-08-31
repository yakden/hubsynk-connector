# HubSynk Connector

Companion-плагин WooCommerce для интеграционной платформы [ХабСинк](https://hubsynk.ru).

Делает три вещи и ничего больше:
- применяет **исторические даты** к заказам, созданным платформой (meta `_hubsynk_date_created`, строгая валидация ISO-8601);
- сразу пересобирает **аналитику WooCommerce** по таким заказам;
- отдаёт версию по `GET /wp-json/hubsynk/v1/status` (только номера версий, без данных).

Наружу плагин ничего не отправляет. Обновления — штатным механизмом WordPress
(`Update URI` → манифест `https://hubsynk.ru/pub/hubsynk-connector.json`);
целостность пакета — SHA-256 в манифесте и в файле релиза.

## Установка
Скачайте [hubsynk-connector.zip](https://hubsynk.ru/pub/hubsynk-connector.zip) и загрузите в
«Плагины → Добавить → Загрузить плагин». Требуется WooCommerce.

## Лицензия
GPLv2 or later.
