<?php
/**
 * Plugin Name: Simple ads.txt
 * Plugin URI: https://crivo.tech/plugins/simple-ads-txt
 * Description: Um plugin leve e fácil de usar para gerenciar o arquivo ads.txt diretamente no painel do WordPress. Oferece alta performance, flexibilidade e uma interface intuitiva.
 * Version: 1.0.0
 * Requires at least: 5.5
 * Requires PHP: 7.4
 * Author: Crivo.tech
 * Author URI: https://crivo.tech
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: simple-ads-txt
 * Domain Path: /languages
 */

// Previne acesso direto ao arquivo
if (!defined('ABSPATH')) {
    exit;
}

// Define constantes do plugin
define('SIMPLE_ADS_TXT_VERSION', '1.0.0');
define('SIMPLE_ADS_TXT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SIMPLE_ADS_TXT_PLUGIN_URL', plugin_dir_url(__FILE__));

// Carrega as classes necessárias
require_once SIMPLE_ADS_TXT_PLUGIN_DIR . 'admin/class-simple-ads-txt-admin.php';
require_once SIMPLE_ADS_TXT_PLUGIN_DIR . 'public/class-simple-ads-txt-public.php';

// Inicializa o admin
function simple_ads_txt_init_admin() {
    $admin = new Simple_Ads_Txt_Admin();
    
    // Adiciona menu no painel administrativo
    add_action('admin_menu', array($admin, 'add_plugin_menu'));
    
    // Registra configurações
    add_action('admin_init', array($admin, 'register_settings'));
    
    // Adiciona links de ação no painel de plugins
    add_filter('plugin_action_links_' . plugin_basename(__FILE__), array($admin, 'add_action_links'), 10, 2);
    
    // Carrega assets do admin
    add_action('admin_enqueue_scripts', array($admin, 'enqueue_styles'));
    add_action('admin_enqueue_scripts', array($admin, 'enqueue_scripts'));
}
add_action('init', 'simple_ads_txt_init_admin');

// Inicializa o public
function simple_ads_txt_init_public() {
    $public = new Simple_Ads_Txt_Public();
}
add_action('init', 'simple_ads_txt_init_public');

// Ativação do plugin
register_activation_hook(__FILE__, 'simple_ads_txt_activate');
function simple_ads_txt_activate() {
    // Verifica requisitos mínimos
    if (version_compare(PHP_VERSION, '7.4', '<')) {
        deactivate_plugins(plugin_basename(__FILE__));
        wp_die('Simple ads.txt requer PHP 7.4 ou superior.');
    }

    if (version_compare($GLOBALS['wp_version'], '5.5', '<')) {
        deactivate_plugins(plugin_basename(__FILE__));
        wp_die('Simple ads.txt requer WordPress 5.5 ou superior.');
    }

    // Cria ou atualiza as opções padrão
    $default_options = array(
        'content' => '',
        'use_file' => false,
        'last_updated' => current_time('mysql'),
    );
    
    add_option('simple_ads_txt_options', $default_options);
    
    // Limpa o cache de transients
    delete_transient('simple_ads_txt_content');
}

// Desativação do plugin
register_deactivation_hook(__FILE__, 'simple_ads_txt_deactivate');
function simple_ads_txt_deactivate() {
    // Limpa o cache de transients
    delete_transient('simple_ads_txt_content');
}
