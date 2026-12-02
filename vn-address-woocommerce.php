<?php
/**
 * Plugin Name: OneStudio Vietnam Address for WooCommerce
 * Plugin URI: https://wordpress.org/plugins/onestudio-vietnam-address-for-woocommerce/
 * Description: Integrates the latest Vietnamese administrative addresses into WooCommerce. Supports converting old addresses to new addresses.
 * Version: 1.1.7
 * Author: OneStudio
 * Author URI: https://github.com/onestudiovn
 * Text Domain: onestudio-vietnam-address-for-woocommerce
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 * WC tested up to: 11.0.1
 * Requires Plugins: woocommerce
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define plugin constants
define('VN_ADDRESS_WC_VERSION', '1.1.7');
define('VN_ADDRESS_WC_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('VN_ADDRESS_WC_PLUGIN_URL', plugin_dir_url(__FILE__));
define('VN_ADDRESS_WC_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Check if WooCommerce is active. 'active_plugins' here is WordPress core's
// own filter (not one this plugin defines), read this way so network-active
// and filter-modified plugin lists are accounted for correctly.
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
if (!in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
    add_action('admin_notices', 'vn_address_wc_woocommerce_missing_notice');
    return;
}

/**
 * Limited to users who can actually act on it (install/activate plugins),
 * rather than every wp-admin user, per WordPress.org guidance that admin
 * notices must be scoped and used with moderation.
 */
function vn_address_wc_woocommerce_missing_notice() {
    if (!current_user_can('activate_plugins')) {
        return;
    }
    ?>
    <div class="error">
        <p><?php esc_html_e('Vietnam Address for WooCommerce requires WooCommerce to be installed and activated.', 'onestudio-vietnam-address-for-woocommerce'); ?></p>
    </div>
    <?php
}

// Declare HPOS compatibility
add_action('before_woocommerce_init', function() {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});

// Include required files
require_once VN_ADDRESS_WC_PLUGIN_DIR . 'includes/class-vn-address-data.php';
require_once VN_ADDRESS_WC_PLUGIN_DIR . 'includes/class-vn-address-admin.php';
require_once VN_ADDRESS_WC_PLUGIN_DIR . 'includes/class-vn-address-checkout.php';
require_once VN_ADDRESS_WC_PLUGIN_DIR . 'includes/class-vn-address-blocks.php';
require_once VN_ADDRESS_WC_PLUGIN_DIR . 'includes/class-vn-address-converter.php';

/**
 * Main plugin class
 */
class VN_Address_WooCommerce {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->init_hooks();
    }
    
    private function init_hooks() {
        // Loaded on 'init' (not 'plugins_loaded') per WordPress 6.7+ guidance:
        // translation functions called before 'init' now trigger a
        // _doing_it_wrong() notice. Priority 5 so it runs before this
        // class's own init() below, in case anything there needs strings.
        add_action('init', array($this, 'maybe_upgrade'), 1);
        add_action('init', array($this, 'load_textdomain'), 5);
        add_action('init', array($this, 'init'));
        add_filter('plugin_action_links_' . VN_ADDRESS_WC_PLUGIN_BASENAME, array($this, 'plugin_action_links'));
        add_action('update_option_vn_address_wc_server_url', array($this, 'schedule_cache_warmup'));
        add_action('vn_address_wc_warm_cache', array($this, 'warm_cache'));

        // Admin hooks
        if (is_admin()) {
            VN_Address_Admin::get_instance();
        }

        // Frontend hooks
        VN_Address_Checkout::get_instance();
        VN_Address_Blocks::get_instance();

        // Converter
        VN_Address_Converter::get_instance();
    }

    /**
     * One-time changes for a site updating from an older version, run once
     * per version. Plugin updates don't fire the activation hook, so this is
     * how they reach existing installs.
     *
     * 1.1.7: older versions saved a data server address on activation
     * (api.onestudio.vn, before that api.jungdev.com). The onestudio.vn domain
     * no longer exists and the plugin now ships with no default server, so
     * that saved default is cleared and the site uses the bundled data, like a
     * fresh install. Any other address is the administrator's own and stays.
     */
    public function maybe_upgrade() {
        $installed = (string) get_option('vn_address_wc_version', '');
        if (VN_ADDRESS_WC_VERSION === $installed) {
            return;
        }

        if ('' === $installed || version_compare($installed, '1.1.7', '<')) {
            $saved = untrailingslashit(trim((string) get_option('vn_address_wc_server_url', '')));
            if (in_array($saved, VN_Address_Data::LEGACY_DEFAULT_SERVER_URLS, true)) {
                update_option('vn_address_wc_server_url', '');
                VN_Address_Data::get_instance()->clear_server_cache();
                wp_clear_scheduled_hook('vn_address_wc_warm_cache');
            }
        }

        update_option('vn_address_wc_version', VN_ADDRESS_WC_VERSION);
    }

    /**
     * Adds a "Settings" link to the plugin's row on the Plugins screen.
     */
    public function plugin_action_links($links) {
        $settings_link = '<a href="' . esc_url(admin_url('admin.php?page=vn-address-settings')) . '">' . esc_html__('Settings', 'onestudio-vietnam-address-for-woocommerce') . '</a>';
        array_unshift($links, $settings_link);
        return $links;
    }

    /**
     * Defer the actual cache warm-up to a background cron tick rather than
     * blocking whatever request changed the setting (activation, or saving
     * the settings page).
     */
    public function schedule_cache_warmup() {
        if (!wp_next_scheduled('vn_address_wc_warm_cache')) {
            wp_schedule_single_event(time() + 10, 'vn_address_wc_warm_cache');
        }
    }

    public function warm_cache() {
        VN_Address_Data::get_instance()->warm_server_cache();
    }
    
    /**
     * load_plugin_textdomain() is unnecessary once hosted on WordPress.org
     * (translations load automatically there), but this plugin is also
     * distributed directly via GitHub, where that auto-loading doesn't
     * apply - and the bundled .mo files are what default_to_vietnamese_mofile()
     * below falls back to. Both need this call to keep working outside
     * WordPress.org, so it's kept intentionally rather than dropped.
     */
    public function load_textdomain() {
        add_filter('load_textdomain_mofile', array($this, 'default_to_vietnamese_mofile'), 10, 2);
        load_plugin_textdomain('onestudio-vietnam-address-for-woocommerce', false, dirname(VN_ADDRESS_WC_PLUGIN_BASENAME) . '/languages');
    }

    /**
     * Most customers run Vietnamese-language sites, so fall back to the
     * Vietnamese translation (instead of the English source strings) when
     * the site's locale has no dedicated translation of its own. Sites
     * explicitly set to a locale we do ship (fr_FR, de_DE, ja) keep using
     * that translation as normal.
     */
    public function default_to_vietnamese_mofile($mofile, $domain) {
        if ('onestudio-vietnam-address-for-woocommerce' !== $domain || file_exists($mofile)) {
            return $mofile;
        }

        $vi_mofile = VN_ADDRESS_WC_PLUGIN_DIR . 'languages/onestudio-vietnam-address-for-woocommerce-vi.mo';

        return file_exists($vi_mofile) ? $vi_mofile : $mofile;
    }
    
    public function init() {
        // Register AJAX actions
        add_action('wp_ajax_vn_address_get_provinces', array($this, 'ajax_get_provinces'));
        add_action('wp_ajax_nopriv_vn_address_get_provinces', array($this, 'ajax_get_provinces'));
        
        add_action('wp_ajax_vn_address_get_districts', array($this, 'ajax_get_districts'));
        add_action('wp_ajax_nopriv_vn_address_get_districts', array($this, 'ajax_get_districts'));
        
        add_action('wp_ajax_vn_address_get_wards', array($this, 'ajax_get_wards'));
        add_action('wp_ajax_nopriv_vn_address_get_wards', array($this, 'ajax_get_wards'));
    }
    
    public function ajax_get_provinces() {
        check_ajax_referer('vn_address_nonce', 'nonce');

        $structure = isset($_POST['structure']) ? sanitize_text_field(wp_unslash($_POST['structure'])) : 'new';
        $provinces = VN_Address_Data::get_instance()->get_provinces($structure);

        wp_send_json_success($provinces);
    }

    public function ajax_get_districts() {
        check_ajax_referer('vn_address_nonce', 'nonce');

        $province_code = isset($_POST['province_code']) ? sanitize_text_field(wp_unslash($_POST['province_code'])) : '';

        if (empty($province_code)) {
            wp_send_json_error(array('message' => __('Province code is required', 'onestudio-vietnam-address-for-woocommerce')));
        }

        $districts = VN_Address_Data::get_instance()->get_districts_old($province_code);

        wp_send_json_success($districts);
    }

    public function ajax_get_wards() {
        check_ajax_referer('vn_address_nonce', 'nonce');

        $structure = isset($_POST['structure']) ? sanitize_text_field(wp_unslash($_POST['structure'])) : 'new';
        $parent_code = isset($_POST['parent_code']) ? sanitize_text_field(wp_unslash($_POST['parent_code'])) : '';

        if (empty($parent_code)) {
            wp_send_json_error(array('message' => __('Parent code is required', 'onestudio-vietnam-address-for-woocommerce')));
        }

        $wards = VN_Address_Data::get_instance()->get_wards($parent_code, $structure);

        wp_send_json_success($wards);
    }
}

// Initialize the plugin
function vn_address_woocommerce() {
    return VN_Address_WooCommerce::get_instance();
}

vn_address_woocommerce();

// Activation hook
register_activation_hook(__FILE__, 'vn_address_wc_activate');
function vn_address_wc_activate() {
    // Create default options
    if (!get_option('vn_address_wc_structure')) {
        add_option('vn_address_wc_structure', 'new');
    }
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'vn_address_wc_deactivate');
function vn_address_wc_deactivate() {
    // Cleanup if needed
}
