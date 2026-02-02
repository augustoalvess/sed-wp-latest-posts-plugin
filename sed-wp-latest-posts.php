<?php
/**
 * Plugin Name: SED Wordpress Latest Posts
 * Plugin URI: https://github.com/your-username/sed-wp-latest-posts
 * Description: Shortcode para exibir os posts mais recentes do WordPress com layout responsivo e slider no mobile
 * Version: 1.0.0
 * Author: SED
 * Author URI: https://seusite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sed-latest-posts
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 */

// Prevenir acesso direto
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Definir constantes do plugin
define( 'SED_LATEST_POSTS_VERSION', '1.0.0' );
define( 'SED_LATEST_POSTS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SED_LATEST_POSTS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'SED_LATEST_POSTS_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Autoloader simples para classes do plugin
 */
spl_autoload_register( function( $class ) {
    $prefix = 'SED_Latest_Posts_';
    $base_dir = SED_LATEST_POSTS_PLUGIN_DIR . 'includes/';

    $len = strlen( $prefix );
    if ( strncmp( $prefix, $class, $len ) !== 0 ) {
        return;
    }

    // Converter o nome completo da classe para o formato de arquivo
    $file = $base_dir . 'class-' . strtolower( str_replace( '_', '-', $class ) ) . '.php';

    if ( file_exists( $file ) ) {
        require $file;
    }
});

/**
 * Inicializar o plugin
 */
function sed_latest_posts_init() {
    // Inicializar a classe principal
    SED_Latest_Posts_Main::get_instance();
}
add_action( 'plugins_loaded', 'sed_latest_posts_init' );

/**
 * Hook de ativacao do plugin
 */
function sed_latest_posts_activate() {
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'sed_latest_posts_activate' );

/**
 * Hook de desativacao do plugin
 */
function sed_latest_posts_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'sed_latest_posts_deactivate' );
