<?php
/*
 Plugin Startup class
 plugin.php
 
 Copyright (c) 2017-2023 Jamez Picard
 
 */
abstract class purowebservice_plugin
{
    
    /**
     * __construct public function.
     *
     * @access public
     * @return purowebservice_plugin
     */
    public function __construct() {
        $this->load();
    }
    
    /*
     * Return resources
     */
    abstract function get_resource($id);
    
    /**
     * init public function.
     *
     * @access public
     * @return void
     */
    public function load() {
       
        // Shipping Method Init Action
        add_action('woocommerce_shipping_init', array(&$this, 'shipping_init'), 0);

        // Shipping Calculator: Require postal code option
        add_action('woocommerce_before_shipping_calculator', array(&$this,'purowebservice_init_require_postal_code'));
        
        // Hooks filter woocommerce_cart_shipping_method_full_label to allow for better formatting.
        add_filter('woocommerce_cart_shipping_method_full_label', array(&$this,'purowebservice_shipping_method_label') );

        // Database integration
        add_action('init', array(&$this, 'purowebservice_db'));

        // Wire up product shipping options
        // Admin: Product Management
        add_action( 'admin_init', array(&$this,'load_product_options')); 
        
        // Load Localisation
        add_action( 'plugins_loaded', array(&$this, 'load_localisation'));
        
        // Checkout order details
        add_action( 'woocommerce_shipping_init', 	array(&$this, 'orderdetails_init'));
        add_action( 'admin_init', 				    array(&$this, 'orderdetails_init'));
        
        // Order Shipments
        add_action( 'admin_init',          array(&$this,'shipments_init'));
        add_action( 'wp_scheduled_delete', array(&$this,'shipments_init' )); // for dbcache
        
        // Admin Ajax actions in Shipment Settings.
        if (is_admin()){
            // Ajax Validate Action
            add_action('wp_ajax_purowebservice_validate_api_credentials', array(&$this,'woocommerce_purowebservice_validate'));
            
            // Ajax Rates Log Display
            add_action('wp_ajax_purowebservice_rates_log_display', array(&$this,'purowebservice_rates_log_display'));
            
            // Ajax Shipment Log Display
            add_action('wp_ajax_purowebservice_shipment_log_display', array(&$this,'purowebservice_shipment_log_display'));
        }
       
        // Wire up tracking (admin, customer area and emails)
        add_action( 'init', array(&$this, 'purowebservice_load_tracking'));
        
        // Action hook, run update on tracked orders.
        add_action('purowebservice_tracking_schedule_update',  array(&$this,'purowebservice_schedule_update') );
        
        // Reschedule hook
        add_action('purowebservice_schedule_hook_action', array(&$this, 'purowebservice_schedule_hook'));
        
        // Check for Plugin updates (only pulls current version info).
        add_action ('admin_init', array(&$this,'purowebservice_load_update'));
        
        // Wire up plugins settings.
        add_action( 'admin_init', array(&$this,'purowebservice_load_pluginsettings'));
       
        /** Activation hook - wireup schedule to update Tracking. */
        register_activation_hook( PUROWEBSERVICE_PLUGIN_FILE, array(&$this,'purowebservice_activation') );
        
        /** On deactivation, remove public function from the scheduled action hook. */
        register_deactivation_hook( PUROWEBSERVICE_PLUGIN_FILE, array(&$this,'purowebservice_deactivation') );
    }
    
    // action: woocommerce_shipping_init
    //Shipping Method Init public function
    public function shipping_init() {
        if (class_exists('WC_Shipping_Method') && !class_exists('woocommerce_purowebservice')) {
            
            // Main Class Files
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/framework/shippingmethod.php');
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/models/woocommerce_purowebservice.php');
            
            // Add Class to woocommerce_shipping_methods filter
            add_filter('woocommerce_shipping_methods', array(&$this, 'add_method') );
            
            // Add packing class.
            if (!class_exists('purowebservice_pack')){
                require_once(PUROWEBSERVICE_PLUGIN_PATH . '/framework/pack.php');
                require_once(PUROWEBSERVICE_PLUGIN_PATH . '/framework/packservice.php');
            }
            // Add location class.
            if (!class_exists('purowebservice_location')){
                require_once(PUROWEBSERVICE_PLUGIN_PATH . '/framework/location.php');
            }
        }
        
    }
    
    // filter: woocommerce_shipping_methods
    // Add Class to woocommerce_shipping_methods filter
    public function add_method( $methods ) {
        $methods['woocommerce_purowebservice'] = 'woocommerce_purowebservice'; return $methods;
    }
    
    
    // Checkout order details
    public function orderdetails_init(){
        $this->purowebservice_db_include();
        // Add orderdetails class.
        if (!class_exists('woocommerce_purowebservice_orderdetails')){
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/framework/orderdetails.php');
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/models/woocommerce_purowebservice_orderdetails.php');
        }
        $cp = new woocommerce_purowebservice_orderdetails();
    }
    
    // Order Shipments
    public function shipments_init(){
        if ($this->get_resource('shipments_implemented')!==false) {
            $this->purowebservice_db_include();
            // Add shipments class.
            if (!class_exists('woocommerce_purowebservice_shipments')){
                require_once(PUROWEBSERVICE_PLUGIN_PATH . '/framework/shipments.php');
                require_once(PUROWEBSERVICE_PLUGIN_PATH . '/models/woocommerce_purowebservice_shipments.php');
            }
            $cp = new woocommerce_purowebservice_shipments();
        }
    }
    
    // Ajax Validate Action
    public function woocommerce_purowebservice_validate() {
        // Load up woocommerce shipping stack.
        do_action('woocommerce_shipping_init');
        $shipping = new woocommerce_purowebservice();
        $shipping->validate_api_credentials();
    }
    
    // Ajax Rates Log Display
    public function purowebservice_rates_log_display() {
        // Load up woocommerce shipping stack.
        do_action('woocommerce_shipping_init');
        $shipping = new woocommerce_purowebservice();
        $shipping->rates_log_display();
    }
    
    // Ajax Shipment Log Display
    public function purowebservice_shipment_log_display() {
        // Load up woocommerce shipping stack.
        do_action('woocommerce_shipping_init');
        $shipments = new woocommerce_purowebservice_shipments();
        $shipments->shipment_log_display();
    }
    
    
    // Wire up tracking
    public function purowebservice_load_tracking() {
        // Tracking Details, Init, Include Class.
        if (!class_exists('woocommerce_purowebservice_tracking')) {
            // Load Class
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/framework/tracking.php');
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/models/woocommerce_purowebservice_tracking.php');
        }
        
        $tracking = new woocommerce_purowebservice_tracking();
    }
    
    public function purowebservice_schedule_update() {
        if (has_action('purowebservice_scheduled_tracking')){
            do_action('purowebservice_scheduled_tracking');
        }
        else {
            throw new Exception('Cron action does not exist. purowebservice_scheduled_tracking');
        }
    }
    
    
    public function purowebservice_load_pluginsettings() {
        $plugin = plugin_basename(PUROWEBSERVICE_PLUGIN_FILE);
        add_filter((is_network_admin() ? 'network_admin_' : '')."plugin_action_links_$plugin", array(&$this, 'purowebservice_settings_link'), 10, 4 );
    }
    // Add settings link on plugin page
    public function purowebservice_settings_link($links, $plugin_file, $plugin_data, $context) {
        global $submenu;
        $settings_actions = array();
        if (isset($submenu['woocommerce']) && in_array( 'wc-settings', wp_list_pluck( $submenu['woocommerce'], 2 ) )){ // Woo 2.1
            $settings_actions['settings'] = '<a href="admin.php?page=wc-settings&tab=shipping&section=woocommerce_purowebservice">'.esc_attr__('Settings','woocommerce-purolator-webservice').'</a>';
        } else {
            $settings_actions['settings'] = '<a href="admin.php?page=woocommerce_settings&tab=shipping&section=woocommerce_purowebservice">'.esc_attr__('Settings','woocommerce-purolator-webservice').'</a>';
        }
        $settings_actions['support'] = sprintf( '<a href="%s" target="_blank">%s</a>', 'https://truemedia.ca/plugins/purowebservice/support/', esc_attr__( 'Support', 'woocommerce-purolator-webservice' ) );
        $settings_actions['review'] = sprintf( '<a href="%s" target="_blank">%s</a>', 'https://truemedia.ca/plugins/purowebservice/reviews/', esc_attr__( 'Write a Review', 'woocommerce-purolator-webservice' ) );
        
        return array_merge( $settings_actions, $links );
    }
    
    
    public function purowebservice_activation() {
        $this->purowebservice_schedule_hook('6:00pm');
        // Add a shipping class if none exist.
        $shipclasses = get_terms( 'product_shipping_class', array('hide_empty'=>0, 'fields'=>'ids') );
        if (empty($shipclasses) || count($shipclasses) == 0) {
            // Create a default shipping class 'Products'
            $term = wp_insert_term( __('Products', 'woocommerce-purolator-webservice'), 'product_shipping_class', $args = array('slug' => 'products') );
        }
        // Check for Shipping Zones.
        if (class_exists('WC_Shipping_Zone')){
            // Used on Activation hook to update the main shipping zone to include our shipping method.
            $this->load_localisation();
            global $wpdb;
            $method_id = 'woocommerce_purowebservice';
            $zone_id = 0; // Get "Rest of the World" zone.
            $exists = $wpdb->get_var( $wpdb->prepare( "SELECT method_id FROM {$wpdb->prefix}woocommerce_shipping_zone_methods WHERE zone_id = %d AND method_id = %s", $zone_id, $method_id ) );
            if (!$exists) {
                // Add to "Rest of the World" shipping zone.
                $zone = new WC_Shipping_Zone( $zone_id );
                if ($zone){
                    $zone->add_shipping_method( $method_id );
                }
            }
        }
        // Ensure db is setup
        $this->purowebservice_db_include();
        $db = new woocommerce_purowebservice_db();
        $version = get_option('purowebservice_version', '1.0');
        $db->setup($version);
    }
    
    public function purowebservice_schedule_hook($timeofday) {
        wp_clear_scheduled_hook( 'purowebservice_tracking_schedule_update' );
        // Daily schedule, local time.
        $wp_timezone = get_option( 'timezone_string' );
        $timeofday = in_array($timeofday, array('9:00pm','6:00pm','1:00pm','9:00am')) ? $timeofday : '6:00pm';
        $date = new DateTime("today $timeofday", !empty($wp_timezone) ? new DateTimeZone($wp_timezone) : null);
        // Schedule hook
        wp_schedule_event( $date->getTimestamp() , 'daily', 'purowebservice_tracking_schedule_update' );
    }

    public function purowebservice_deactivation() {
        wp_clear_scheduled_hook( 'purowebservice_tracking_schedule_update' );
    }
    
    
    public function purowebservice_init_require_postal_code() {
        add_filter('woocommerce_shipping_calculator_enable_postcode', array(&$this, 'purowebservice_require_postal_code'));
    }
    public function purowebservice_require_postal_code($enabled) {
        if ($enabled && get_option('purowebservice_require_postal', false) == 'yes'){
            wp_enqueue_script('purolator-require-postalcode', plugins_url('lib/require-postalcode.js', PUROWEBSERVICE_PLUGIN_FILE), array('jquery'), '1.0', true);
            echo '<div id="calc_shipping_postcode_required" class="hidden woocommerce-info" style="display:none">'.esc_html__('Zip / Postal Code is required to calculate shipping', 'woocommerce-purolator-webservice').'</div>';
        }
        return $enabled;
    }
    
    public function purowebservice_shipping_method_label($label) {
        if (get_option('woocommerce_shipping_method_format') != 'select' && strpos($label, '<span class="shipping-delivery">')===false) {
            // Update Label to have a <span> around the (Delivered by)
            $label = preg_replace('/(\(.+\))/','<span class="shipping-delivery">$1</span>',$label);
        }
        return $label;
    }
    
    public function load_product_options() {
        // Product shipping options
        if (is_admin() && !class_exists('woocommerce_purowebservice_products')) {
            // Load Class
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/framework/products.php');
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/models/woocommerce_purowebservice_products.php');
        }
        
        $cp = new woocommerce_purowebservice_products();
        $cp->method_title = $this->get_resource('method_title');
    } 
    
    // Check for Plugin updates (only pulls current version info).
    public function purowebservice_load_update(){
        // Check for Plugin updates (only pulls current version info).
        if (is_admin() && !class_exists('woocommerce_purowebservice_update')) {
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/framework/update.php');
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/models/woocommerce_purowebservice_update.php');
            $update = new woocommerce_purowebservice_update( 'https://truemedia.ca/plugins/purowebservice/version/', PUROWEBSERVICE_PLUGIN_FILE, array('version' => PUROWEBSERVICE_VERSION, 'upgrade_url'=>'https://truemedia.ca/envato-server', 'product'=>'purowebservice'));
        }
    }

    public function purowebservice_db_include() {
        if (!class_exists('woocommerce_purowebservice_db')){
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/framework/db.php');
            require_once(PUROWEBSERVICE_PLUGIN_PATH . '/models/woocommerce_purowebservice_db.php');
        }
    }

    public function purowebservice_db() {
        $this->purowebservice_db_include();
        // Check for Database updates.
        $version = get_option('purowebservice_version', '1.0');
        if( version_compare( $version, PUROWEBSERVICE_VERSION, '<' ) ){
            $db = new woocommerce_purowebservice_db();
            // Setup / Run Update.
            $db->setup($version);
        }
    }
    
    
    /**
     * Load Localisation
     */
    public function load_localisation() {
        load_plugin_textdomain( 'woocommerce-purolator-webservice', false, dirname(plugin_basename(PUROWEBSERVICE_PLUGIN_FILE)). '/languages' );
        // Resources
        require_once(PUROWEBSERVICE_PLUGIN_PATH . '/framework/resources.php');
        require_once(PUROWEBSERVICE_PLUGIN_PATH . '/models/woocommerce_purowebservice_resources.php');
    }
    
    
}