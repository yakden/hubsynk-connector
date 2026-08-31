<?php
/**
 * Plugin Name: HubSynk Connector
 * Plugin URI: https://hubsynk.ru/integraciya-sistem
 * Description: Companion plugin for the HubSynk integration platform (hubsynk.ru): applies historical dates to orders created by the integration, refreshes WooCommerce analytics instantly and reports its version to the platform. Sends nothing externally.
 * Version: 1.1.0
 * Author: HubSynk
 * Author URI: https://hubsynk.ru
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Update URI: https://hubsynk.ru/pub/hubsynk-connector.json
 */

defined('ABSPATH') || exit;

define('HUBSYNK_CONNECTOR_VERSION', '1.1.0');
define('HUBSYNK_CONNECTOR_MANIFEST', 'https://hubsynk.ru/pub/hubsynk-connector.json');

/**
 * Историческая дата заказа, созданного платформой по REST.
 *
 * WooCommerce REST игнорирует поля дат при создании заказа; платформа кладёт
 * родную дату документа учёта в meta `_hubsynk_date_created`, а плагин
 * применяет её штатным CRUD и сразу пересобирает строки аналитики.
 * Хук вызывается ТОЛЬКО в REST-контексте уже авторизованного запроса
 * (ключи WooCommerce с правом записи) — собственной поверхности атаки нет.
 */
add_action('woocommerce_rest_insert_shop_order_object', function ($order) {
    if (!($order instanceof WC_Order)) {
        return;
    }
    $raw = (string) $order->get_meta('_hubsynk_date_created');
    // строгая проверка формата: ISO-8601 без смещений, разумный диапазон лет
    if (!preg_match('/^(20[0-4][0-9])-(\d{2})-(\d{2})T\d{2}:\d{2}:\d{2}$/', $raw)) {
        return;
    }
    try {
        $dt = new WC_DateTime($raw, new DateTimeZone('UTC'));
    } catch (Exception $e) {
        return;
    }
    $order->set_date_created($dt);
    if ($order->get_date_paid()) {
        $order->set_date_paid($dt);
    }
    $order->save();
    if (class_exists('\Automattic\WooCommerce\Admin\API\Reports\Orders\Stats\DataStore')) {
        \Automattic\WooCommerce\Admin\API\Reports\Orders\Stats\DataStore::sync_order($order->get_id());
    }
    if (class_exists('\Automattic\WooCommerce\Admin\API\Reports\Products\DataStore')) {
        \Automattic\WooCommerce\Admin\API\Reports\Products\DataStore::sync_order_products($order->get_id());
    }
}, 20, 1);

/**
 * Версия плагина для платформы: GET /wp-json/hubsynk/v1/status.
 * Отдаёт только номера версий (несекретно) — платформа предупреждает
 * владельца, если плагин не установлен или устарел.
 */
add_action('rest_api_init', function () {
    register_rest_route('hubsynk/v1', '/status', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => function () {
            return [
                'plugin'      => HUBSYNK_CONNECTOR_VERSION,
                'woocommerce' => defined('WC_VERSION') ? WC_VERSION : null,
                'wordpress'   => get_bloginfo('version'),
            ];
        },
    ]);
});

/**
 * Штатное авто-обновление через собственный манифест (Update URI).
 * WordPress сам показывает и ставит обновление в «Плагинах», как из каталога.
 */
add_filter('update_plugins_hubsynk.ru', function ($update, $plugin_data, $plugin_file) {
    if ($plugin_file !== plugin_basename(__FILE__)) {
        return $update;
    }
    $resp = wp_remote_get(HUBSYNK_CONNECTOR_MANIFEST, ['timeout' => 10]);
    if (is_wp_error($resp) || wp_remote_retrieve_response_code($resp) !== 200) {
        return $update;
    }
    $m = json_decode(wp_remote_retrieve_body($resp), true);
    if (!is_array($m) || empty($m['version']) || empty($m['package'])) {
        return $update;
    }
    if (!version_compare($m['version'], HUBSYNK_CONNECTOR_VERSION, '>')) {
        return $update;
    }
    return [
        'slug'    => 'hubsynk-connector',
        'version' => $m['version'],
        'url'     => $m['url'] ?? 'https://hubsynk.ru',
        'package' => $m['package'],
    ];
}, 10, 3);
