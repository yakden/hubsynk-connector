=== HubSynk Connector ===
Contributors: hubsynk
Tags: woocommerce, integration, orders, analytics
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Компаньон интеграционной платформы ХабСинк (hubsynk.ru) для WooCommerce.

== Description ==
Плагин делает три вещи и ничего больше:
* применяет исторические даты к заказам, созданным платформой (meta `_hubsynk_date_created`, строгая проверка формата);
* сразу пересобирает строки аналитики WooCommerce по таким заказам;
* отдаёт версию плагина по адресу `/wp-json/hubsynk/v1/status` (только номера версий).

Плагин не отправляет данные наружу. Обновления доставляются штатным механизмом
WordPress с сервера hubsynk.ru (Update URI); целостность пакета — контрольная
сумма SHA-256 в манифесте.

== Changelog ==
= 1.1.0 =
* Штатное авто-обновление (Update URI + манифест), строгая валидация даты, ручка версии /wp-json/hubsynk/v1/status.
= 1.0.0 =
* Первый выпуск: исторические даты заказов и мгновенная аналитика.
