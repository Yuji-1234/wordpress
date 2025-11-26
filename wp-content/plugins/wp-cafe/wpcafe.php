<?php
/**
 * Plugin Name:        WP Cafe
 * Plugin URI:         https://product.themewinter.com/wpcafe
 * Description:        WordPress Restaurant solution plugin to launch Restaurant Websites.
 * Version:            2.2.42
 * Author:             Themewinter
 * Author URI:         http://themewinter.com/
 * License:            GPL-2.0+
 * License URI:        http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:        wpcafe
 * Domain Path:       /languages
 * Requires at least: 6.2
 * Requires PHP:      7.4
 */

defined('ABSPATH') || exit;

final class Wpcafe {

    /**
     * Plugin Version
     *
     * @since 1.3.9
     *
     * @var string The plugin version.
     */
    static function version() {
        return '2.2.42';
    }

    /**
     * Instance of self
     *
     * @since 1.3.9
     *
     * @var Wpcafe
     */
    private static $instance = null;

    /**
     * Initializes the Wpcafe() class
     *
     * Checks for an existing Wpcafe() instance
     * and if it doesn't find one, creates it.
     */
    public static function init() {

        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Instance of Wpcafe
     */
    private function __construct() {
        // Load translation
        add_action('init', [$this, 'i18n']);

        // Instantiate Base Class after plugins loaded
        add_action('plugins_loaded', [$this, 'initialize_modules']);

        add_action('wp', [$this, 'locad_package']);

        define('WPCAFE_DEFAULT_DATE_FORMAT', 'Y-m-d');
        define('WPCAFE_DEFAULT_TIME_FORMAT', 'H:i:s');

        add_action('admin_enqueue_scripts', function ($hook) {
            if ($hook === 'plugins.php') {
                wp_enqueue_script('wpcafe-app', plugin_dir_url(__FILE__) . 'assets/build/plugin-deactivate.js', ['react', 'react-dom', 'wp-element','wp-i18n'], '1.01', true);
                wp_enqueue_style('wpcafe-feedback-style', plugin_dir_url(__FILE__) . 'assets/build/feedback-modal-style.css', [], '1.01');

                $data = ['wpc_site_url' => site_url()];
                wp_localize_script('wpcafe-app', 'wpc_site_data', $data);

            }
        });
    }

    /**
     * Load Textdomain
     *
     * Load plugin localization files.
     * Fired by `init` action hook.
     *
     */
    public function i18n() {
        load_plugin_textdomain('wpcafe', false, dirname(self::plugins_basename()) . '/languages/');
        $this->locad_package();
    }

    /**
     * Initialize Modules
     *
     * @since 1.3.9
     */
    public function initialize_modules() {

        do_action('wpcafe/before_load');

        require_once self::plugin_dir() . 'bootstrap.php';
        require_once self::plugin_dir() . 'utils/notice/notice.php';
        require_once self::plugin_dir() . 'utils/banner/banner.php';
        require_once self::plugin_dir() . 'utils/pro-awareness/pro-awareness.php';

        \Oxaim\Libs\Notice::init();
        \Wpmet\Libs\Pro_Awareness::init();

        // action plugin instance class
        \WpCafe\Bootstrap::instance()->init();

        do_action('wpcafe/after_load');
    }

    public function locad_package() {
        if (file_exists(plugin_dir_path(__FILE__) . '/vendor/autoload.php')) {
            require_once plugin_dir_path(__FILE__) . '/vendor/autoload.php';
        }

        if (class_exists('UninstallerForm\UninstallerForm') && is_callable(['\UninstallerForm\UninstallerForm', 'init'])) {

            $reflection = new ReflectionMethod('\UninstallerForm\UninstallerForm', 'init');

            // Maximum number of parameters allowed
            $totalParams = $reflection->getNumberOfParameters();

            if($totalParams === 6) {
                add_filter( 'rest_request_before_callbacks', function( $response, $handler, $request ) {
                    if ( $request->get_route() === '/wp-cafe/v1/feedback' ) {
                        $params = $request->get_json_params();

                        if ( empty( $params['email'] ) ) {
                            $params['email'] = get_option( 'admin_email' );
                            $request->set_body( wp_json_encode( $params ) );
                        }
                    }
                    return $response;
                }, 10, 3 );

                UninstallerForm\UninstallerForm::init(
                    'WP Cafe',
                    'wp-cafe',
                    __FILE__,
                    'wpcafe',
                    'wpc-admin',
                    'https://themewinter.com/?fluentcrm=1&route=contact&hash=eb90d4fe-dcda-4457-b8b4-86f121d2cb16'
                );
            } else {
                add_filter( 'rest_request_before_callbacks', function( $response, $handler, $request ) {
                    if ( $request->get_route() === '/wp-cafe/v1/feedback' ) {
                        $params = $request->get_json_params();

                        if ( empty( $params['email'] ) ) {
                            $params['email'] = get_option( 'admin_email' );
                            $request->set_body( wp_json_encode( $params ) );
                        }
                    }
                    return $response;
                }, 10, 3 );

                UninstallerForm\UninstallerForm::init(
                    'WP Cafe',
                    'wp-cafe',
                    __FILE__,
                    'wpcafe',
                    'wpc-admin'
                );
            }
        }
    }

    /**
     * Assets Directory Url
     *
     * @return void
     */
    public static function assets_url() {
        return trailingslashit(self::plugin_url() . 'assets');
    }

    /**
     * Assets Folder Directory Path
     *
     * @since 1.3.9
     *
     * @return void
     */
    public static function assets_dir() {
        return trailingslashit(self::plugin_dir() . 'assets');
    }

    /**
     * Plugin Core File Directory Url
     *
     * @since 1.3.9
     *
     * @return void
     */
    public static function core_url() {
        return trailingslashit(self::plugin_url() . 'core');
    }

    /**
     * Plugin Core File Directory Path
     *
     * @since 1.3.9
     *
     * @return void
     */
    public static function core_dir() {
        return trailingslashit(self::plugin_dir() . 'core');
    }

    /**
     * Plugin Url
     *
     * @since 1.3.9
     *
     * @return void
     */
    public static function plugin_url() {
        return trailingslashit(plugin_dir_url(self::plugin_file()));
    }

    /**
     * Plugin Directory Path
     *
     * @since 1.3.9
     *
     * @return void
     */
    public static function plugin_dir() {
        return trailingslashit(plugin_dir_path(self::plugin_file()));
    }

    /**
     * Plugins Basename
     *
     * @since 1.3.9
     */
    public static function plugins_basename() {
        return plugin_basename(self::plugin_file());
    }

    /**
     * Plugin File
     *
     * @since 1.3.9
     *
     * @return void
     */
    public static function plugin_file() {
        return __FILE__;
    }
}

/**
 * Load Wpcafe Addon when all plugins are loaded
 *
 * @return Wpcafe
 */
function wpcafe() {
    return Wpcafe::init();
}

// Let's Go...
wpcafe();
