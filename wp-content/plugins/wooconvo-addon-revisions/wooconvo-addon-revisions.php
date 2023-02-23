<?php 
/*
Plugin Name: Wooconvo Addon: Revisions
Plugin URI: http://www.najeebmedia.com
Description: Description: WooConvo Revision Addon allows a client to request revisions for the order. For example, a printing company may want his clients to request a revision for a design being send by the vendor until the client approves it. The number of revisions can also set. Once the file is accepted by a client a message is sent back to the client. Please watch the video for more details.
Version: 1.0
Author: N-Media
WC requires at least: 3.0.0
WC tested up to: 3.6.3
Text Domain: wooconvo_rev
Author URI: http://www.najeebmedia.com/
*/

if( !defined("ABSPATH") ) die("Not Allowed");

// Authencation checking
if( ! class_exists('NM_Auth') ) {
	$_auth_class = dirname(__FILE__).'/Auth/auth.php';
	if( file_exists($_auth_class))
		include_once($_auth_class);
	else
		die('Reen, Reen, BUMP! not found '.$_auth_class);
}

/**
 * Plugin API Validation
 * *** DO NOT REMOVE These Lines
 * */
define('WOOCONVO_REV_PLUGIN_PATH', "wooconvo-addon-revisions/wooconvo-addon-revisions.php");
define('WOOCONVO_REV_REDIRECT_URL', admin_url( 'admin.php?page=wooconvo-settings' ));
define('WOOCONVO_REV_PLUGIN_ID', 2251);
define('WOOCONVO_VERSION_REV', '1.0');
define('WOOCONVO_REV_PATH_PRO', untrailingslashit(plugin_dir_path( __FILE__ )) );

NM_AUTH(WOOCONVO_REV_PLUGIN_PATH, WOOCONVO_REV_REDIRECT_URL, WOOCONVO_REV_PLUGIN_ID);

// include_once( WOOCONVO_REV_PATH_PRO.'/auto-update.php');

class WOOCONVO_REV {
    
    
    private static $ins = null;
    
    function __construct() {
        
        if( ! $this->is_pro_validated() ) {
            add_action( 'admin_notices', array($this, 'notice_not_validated') );
            return '';
        }
        
        add_action( 'init', array($this, 'wooconvo_rev_language_setup'));
        
        // PRO options
        add_filter('wooconvo_pro_options', array($this, 'pro_options') );
     
        
    }

    function wooconvo_rev_language_setup() {
        
        $locale_dir = dirname( plugin_basename( dirname(__FILE__) ) ) . '/languages';
		load_plugin_textdomain('wooconvo_rev', false, $locale_dir);
    }  
    
    
    
    function pro_options( $options ) {
    	
		$option = array('name' => __('Revisions', 'wooconvo_rev'),
													'type'	=> 'tab',
													'meat'	=> array('revision'	=>  array(
													'label' => __('Enable Revisions', 
													'wooconvo_rev'),
													'desc' => __('Revisions feature will be enabled on frontend', 'wooconvo_rev'),
													'id' => WOOCONVO_SHORTNAME.'_enable_revision',
													'type'			=> 'checkbox',
													'options'		=> array('yes' => 'Yes'),
													'default'		=> '',
													'help'			=> __('', 'wooconvo_rev')
													),
								'no-of-revision' =>  array('label'	=> __('No. of Revisions', 'wooconvo_rev'),
														'desc'		=> __('Set Number of Revisions e.g: 3', 'wooconvo_rev'),
					            						'id'		=> WOOCONVO_SHORTNAME.'_no_revision',
					            						'type'		=> 'text',
					            						'default'	=> __('3', 'wooconvo_rev'),
					            						'help'		=> __('', 'wooconvo_rev')
					            					),
								'rev-btn-text' =>  array('label'	=> __('Revisions Button Label', 'wooconvo_rev'),
														'desc'		=> __('Change revision button label', 'wooconvo_rev'),
					            						'id'		=> WOOCONVO_SHORTNAME.'_rev_button_text',
					            						'type'		=> 'text',
					            						'default'	=> __('Revision', 'wooconvo_rev'),
					            						'help'		=> __('', 'wooconvo_rev')
					            					),
					            'app-btn-text' =>  array('label'	=> __('Approve Button Label', 'wooconvo_rev'),
														'desc'		=> __('Change approve button label', 'wooconvo_rev'),
					            						'id'		=> WOOCONVO_SHORTNAME.'_app_button_text',
					            						'type'		=> 'text',
					            						'default'	=> __('Approve', 'wooconvo_rev'),
					            						'help'		=> __('', 'wooconvo_rev')
					            					),
					            'cancel-btn-text' =>  array('label'	=> __('Cancel Revision Button Label', 'wooconvo_rev'),
														'desc'		=> __('Change Cancel button label', 'wooconvo_rev'),
					            						'id'		=> WOOCONVO_SHORTNAME.'_cancel_button_text',
					            						'type'		=> 'text',
					            						'default'	=> __('Cancel Revision', 'wooconvo_rev'),
					            						'help'		=> __('', 'wooconvo_rev')
					            					),
					            'app-text' =>  array('label'	=> __('Approve Text', 'wooconvo_rev'),
														'desc'		=> __('Text message sent to admin when approved', 'wooconvo_rev'),
					            						'id'		=> WOOCONVO_SHORTNAME.'_app_text',
					            						'type'		=> 'text',
					            						'default'	=> __('Approved', 'wooconvo_rev'),
					            						'help'		=> __('', 'wooconvo_rev')
					            					),
					            'app-text-alert' =>  array('label'	=> __('Approve Alert Text', 'wooconvo_rev'),
														'desc'		=> __('Message alert when approved', 'wooconvo_rev'),
					            						'id'		=> WOOCONVO_SHORTNAME.'_app_alert_text',
					            						'type'		=> 'text',
					            						'default'	=> __('Your image is approved now', 'wooconvo_rev'),
					            						'help'		=> __('', 'wooconvo_rev')
					            					),
			          	),

			         );
			         
			         array_push($options,$option);

			         return $options;			
        
    }
    
    public static function get_instance()
	{
		// create a new object if it doesn't exist.
		is_null(self::$ins) && self::$ins = new self;
		return self::$ins;
	}
	

    // Admin notices if NMCONVO is not validated
	function notice_not_validated() {
	    
	    $woo_install_url = admin_url( 'admin.php?page=wooconvo_rev_auth' );
        ?>
        <div class="notice notice-error is-dismissible">
            <p><?php _e( 'WooConvo Addon Revisions version does not found any License Key, please provide valid api key to unlock all fields.', 'wooconvo_rev' ); ?>
            <a class="button" href="<?php echo esc_url($woo_install_url)?>"><?php _e('Add API Key','wooconvo_rev')?></a></p>
        </div>
        <?php
    }
    
	// Checking if not validated
	function is_pro_validated() {
	    
	    $return = false;
	   
	   if( NM_AUTH(WOOCONVO_REV_PLUGIN_PATH, WOOCONVO_REV_REDIRECT_URL, WOOCONVO_REV_PLUGIN_ID) -> api_key_found() ) 
	        $return = true;
	    
	    return $return;
	}

}

add_action('plugins_loaded', 'WOOCONVO_REV');
function WOOCONVO_REV(){
	return WOOCONVO_REV::get_instance();
}