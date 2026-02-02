<?php

/**
 * Classe principal do plugin SED Wordpress Latest Posts
 *
 * @package SED_Latest_Posts
 */

// Prevenir acesso direto
if (! defined('ABSPATH')) {
    exit;
}

/**
 * Classe SED_Latest_Posts_Main
 */
class SED_Latest_Posts_Main
{

    /**
     * Instancia unica da classe (Singleton)
     *
     * @var SED_Latest_Posts_Main
     */
    private static $instance = null;

    /**
     * Instancia da classe de shortcodes
     *
     * @var SED_Latest_Posts_Shortcodes
     */
    public $shortcodes;

    /**
     * Instancia da classe de template loader
     *
     * @var SED_Latest_Posts_Template_Loader
     */
    public $template_loader;

    /**
     * Obter instancia unica da classe
     *
     * @return SED_Latest_Posts_Main
     */
    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Construtor privado para implementar Singleton
     */
    private function __construct()
    {
        $this->init_hooks();
        $this->init_components();
    }

    /**
     * Inicializar hooks do WordPress
     */
    private function init_hooks()
    {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('init', array($this, 'load_textdomain'));
    }

    /**
     * Inicializar componentes do plugin
     */
    private function init_components()
    {
        $this->template_loader = new SED_Latest_Posts_Template_Loader();
        $this->shortcodes = new SED_Latest_Posts_Shortcodes($this->template_loader);
    }

    /**
     * Enfileirar estilos CSS
     */
    public function enqueue_styles()
    {
        // Swiper CSS
        wp_enqueue_style(
            'sed-latest-posts-swiper',
            SED_LATEST_POSTS_PLUGIN_URL . 'assets/css/swiper-bundle.min.css',
            array(),
            '11.0.0',
            'all'
        );

        // CSS base do slider
        wp_enqueue_style(
            'sed-latest-posts-base',
            SED_LATEST_POSTS_PLUGIN_URL . 'assets/css/slider-base.css',
            array('sed-latest-posts-swiper'),
            SED_LATEST_POSTS_VERSION,
            'all'
        );

        // CSS do slider de posts
        wp_enqueue_style(
            'sed-latest-posts-slider',
            SED_LATEST_POSTS_PLUGIN_URL . 'assets/css/slider-latest-posts.css',
            array('sed-latest-posts-base'),
            SED_LATEST_POSTS_VERSION,
            'all'
        );
    }

    /**
     * Enfileirar scripts JavaScript
     */
    public function enqueue_scripts()
    {
        // Swiper JS
        wp_enqueue_script(
            'sed-latest-posts-swiper',
            SED_LATEST_POSTS_PLUGIN_URL . 'assets/js/swiper-bundle.min.js',
            array(),
            '11.0.0',
            true
        );

        // Inicializacao dos Sliders
        wp_enqueue_script(
            'sed-latest-posts-init',
            SED_LATEST_POSTS_PLUGIN_URL . 'assets/js/sed-latest-posts-init.js',
            array('sed-latest-posts-swiper'),
            SED_LATEST_POSTS_VERSION,
            true
        );
    }

    /**
     * Carregar arquivos de traducao
     */
    public function load_textdomain()
    {
        load_plugin_textdomain(
            'sed-latest-posts',
            false,
            dirname(SED_LATEST_POSTS_PLUGIN_BASENAME) . '/languages'
        );
    }
}
