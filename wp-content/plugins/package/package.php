<?php

/*
  Plugin name: Package
  Description: This can be use for Package Form.
  Author: <a href="https://www.nirvanacanada.com/">Nirvana Canada</a>
  Version: 1.1.0
 */

if (!class_exists('WPPackage')) {

    class WPPackage {
        /* The Plugin name */

        const pluginName = 'Package';

        /* The Plugin version */
        const VERSION = '1.1.0';

        /* The url to the plugin */

        static $plugin_url;

        /* The path to the plugin */
        static $plugin_dir;

        /* The path to the plugin templates files  */
        static $template_dir;
        static $settings;

        function WPPackage() {



            // Define static values
            $dir_name = dirname(plugin_basename(__FILE__));
            self::$plugin_url = trailingslashit(plugins_url() . '/' . $dir_name);
            self::$plugin_dir = trailingslashit(WP_PLUGIN_DIR . '/' . $dir_name);

            self::$template_dir = self::$plugin_dir . 'templates';






            // language file
            load_plugin_textdomain('package-form', 'wp-content/plugins/' . self::$plugin_dir);
            if (is_admin()) {
                add_action('admin_init', array($this, 'init_settings'));
            }

            // integrate additional options menu
            add_action('admin_menu', array($this, 'additional_options_menu'));

            add_action('admin_head', array($this, 'admin_header'));

            add_action('admin_enqueue_scripts', array(&$this, 'admin_enqueue_scripts'));
        }

        // Plugin options
        function init_settings() {
            if (function_exists('register_setting')) {
                
            }
        }

        function admin_enqueue_scripts() {


            global $pagenow;
            wp_enqueue_style('onpageoptimizer-global', self::$plugin_url . 'templates/css/global.css');
        }

        // add pages for plugins additional options
        function additional_options_menu() {

            add_menu_page(__('Package Form', 'package-form'), __('Package Form', 'package-form'), 'administrator', 'opo-additional-menu', array(&$this, 'additional_options_package_form_terminal'), self::$plugin_url . 'templates/images/icons/favicon.ico');

            add_submenu_page('opo-additional-menu', __('Home Calculator', 'home-calculator'), __('Price Calculator', 'home-calculator'), 'administrator', 'opo-additional-menu', array($this, 'additional_options_package_form_terminal'));

            add_submenu_page('opo-additional-menu', 'Price Range Type', __('Price Range Type', 'plan-price-range-type'), 'administrator', 'plan-price-range-type', array($this, 'additional_options_package_form_price_range_type'));

            add_submenu_page('opo-additional-menu', 'Markup Range Type', __('Markup Range Type', 'plan-category-form-terminal'), 'administrator', 'plan-category-form-terminal', array($this, 'additional_options_package_form_plan_category'));
			
			add_submenu_page('opo-additional-menu', 'Location Type', __('Location Type', 'plan-category-location-type'), 'administrator', 'plan-category-location-type', array($this, 'additional_options_package_form_plan_location_type'));
			
        }

        function additional_options_package_form_terminal() {
            include(self::$plugin_dir . '/includes/admin/form/handle_settings.php');
        }

        function additional_options_package_form_price_range_type() {
            include(self::$plugin_dir . '/includes/admin/form/plan_price_range_type.php');
        }

        function additional_options_package_form_plan_category() {
            include(self::$plugin_dir . '/includes/admin/form/plan_markup_range_type.php');
        }
		
		
		function additional_options_package_form_plan_location_type() {
            include(self::$plugin_dir . '/includes/admin/form/plan_location_type.php');
        }
		

        // Header for stylesheets and scripts
        function admin_header() {
            global $wp;
        }

        /**
         *
         * Execute code in activation
         *
         * @return 	void
         * @access 	public
         */
        function install() {
            require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
            global $wpdb, $your_db_name1, $your_db_name2, $your_db_name3;
            $your_db_name1 = $wpdb->prefix . 'markup_range_type';
            if ($wpdb->get_var("show tables like '$your_db_name1'") != $your_db_name1) {
                $sql = "CREATE TABLE " . $your_db_name1 . " (
                 `id` INT( 11 ) NOT NULL  AUTO_INCREMENT ,
                 `print_type` VARCHAR( 100 ) NOT NULL ,
                 `garment_type` VARCHAR( 100 ) NOT NULL ,
                 `number_of_rows` INT( 3 ) NOT NULL ,
                 `range_type` VARCHAR( 100 ) NOT NULL ,
                 `range_value` FLOAT( 9,2 ) NOT NULL ,
                 PRIMARY KEY (  `id` )
                );";

                $wpdb->query($sql);
            }


            $your_db_name2 = $wpdb->prefix . 'colour_range_type';
            if ($wpdb->get_var("show tables like '$your_db_name2'") != $your_db_name2) {
                $sql = "CREATE TABLE " . $your_db_name2 . " (
                 `id` INT( 11 ) NOT NULL  AUTO_INCREMENT ,
                 `print_type` VARCHAR( 100 ) NOT NULL ,
                 `garment_type` VARCHAR( 100 ) NOT NULL ,
                 `number_of_rows` INT( 3 ) NOT NULL ,
                 `range_type` VARCHAR( 100 ) NOT NULL ,
                 `range_value` INT(9 ) NOT NULL ,
                 PRIMARY KEY (  `id` )
                );";

                $wpdb->query($sql);
            }



            $your_db_name3 = $wpdb->prefix . 'colour_garments_price';
            if ($wpdb->get_var("show tables like '$your_db_name3'") != $your_db_name3) {
                $sql = "CREATE TABLE " . $your_db_name3 . " (
                 `id` INT( 11 ) NOT NULL  AUTO_INCREMENT ,
                 `print_type` VARCHAR( 100 ) NOT NULL ,
                 `location_type` VARCHAR( 100 ) NOT NULL ,
                 `colour_type` VARCHAR( 255 ) NOT NULL ,
                 `number_of_colour` INT( 3 ) NOT NULL ,
                 `number_of_columns` INT( 3 ) NOT NULL ,
                 `range_type` VARCHAR( 255 ) NOT NULL ,
                 `range_min` INT( 5 ) NOT NULL ,
                 `range_max` INT( 5 ) NOT NULL ,
                 `range_value` FLOAT( 10,2 ) NOT NULL,                  
                 PRIMARY KEY (  `id` )
                );";

                $wpdb->query($sql);
            }
        }

        // deactivate plugin	
        function uninstall() {
            global $wpdb, $your_db_name1, $your_db_name2, $your_db_name3;


            $your_db_name1 = $wpdb->prefix . 'markup_range_type';
            $wpdb->query("DROP TABLE IF EXISTS $your_db_name1");

            $your_db_name2 = $wpdb->prefix . 'colour_range_type';
            $wpdb->query("DROP TABLE IF EXISTS $your_db_name2");

            $your_db_name3 = $wpdb->prefix . 'colour_garments_price';
            $wpdb->query("DROP TABLE IF EXISTS $your_db_name3");
        }

    }

}
$WPPackage = new WPPackage ();
if (isset($WPPackage)) {
    // register the activation function by passing the reference to our instance
    register_activation_hook(__FILE__, array(&$WPPackage, 'install'));
    register_uninstall_hook(__FILE__, array(&$WPPackage, 'uninstall'));
}
?>