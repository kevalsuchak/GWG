<?php 
/*
Plugin Name: WooCommerce Vendor and Customers Conversation PRO [WooConvo PRO]
Plugin URI: http://www.najeebmedia.com
Description: This plugin allow vendors and customers to send messages, upload files after checkout, like send message with files.
Version: 6.9
Author: N-Media
WC requires at least: 3.0.0
WC tested up to: 3.6.3
Text Domain: wooconvo_pro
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
define('WOOCONVO_PRO_PLUGIN_PATH', "nm-wooconvo-pro/nm-wooconvo-pro.php");
define('WOOCONVO_PRO_REDIRECT_URL', admin_url( 'admin.php?page=wooconvo-settings' ));
define('WOOCONVO_PRO_PLUGIN_ID', 2250);
define('WOOCONVO_VERSION_PRO', '6.9');
define('WOOCONVO_PRO_PATH_PRO', untrailingslashit(plugin_dir_path( __FILE__ )) );

NM_AUTH(WOOCONVO_PRO_PLUGIN_PATH, WOOCONVO_PRO_REDIRECT_URL, WOOCONVO_PRO_PLUGIN_ID);

define('WOOCONVO_SHORTNAME', 'wooconvo');
include_once( WOOCONVO_PRO_PATH_PRO.'/auto-update.php');

class WOOCONVO_PRO {
    
    
    private static $ins = null;
    
    function __construct() {
        
        // First thing is first.
        if( ! $this->is_basic_installed() ) {
            add_action( 'admin_notices', array($this, 'notice_not_installed') );
            return '';
        }
        
        if( ! $this->is_pro_validated() ) {
            add_action( 'admin_notices', array($this, 'notice_not_validated') );
            return '';
        }
        
        add_action( 'init', array($this, 'wooconvo_pro_language_setup'));
        
        // PRO options
        add_filter('wooconvo_pro_options', array($this, 'pro_options') );
        
        // Show Action in WooCommerce Orders
		add_filter( 'woocommerce_admin_order_actions', array( $this, 'add_action_buttons' ), 10, 2 );
		
		// column added to shop order cpt
		add_filter( 'manage_edit-shop_order_columns', 'wooconvo_admin_user_columns_cpt' );
        add_filter( 'manage_shop_order_posts_custom_column', 'wooconvo_admin_user_columns_data_cpt', 10, 3 );
        
        add_action( 'wcmp_after_suborder_details','wooconvo_after_suborder_details',10,1);
        
        
        
        
    }
    function wooconvo_pro_language_setup() {
        
        $locale_dir = dirname( plugin_basename( dirname(__FILE__) ) ) . '/languages';
		load_plugin_textdomain('wooconvo_pro', false, $locale_dir);
    }  
    
    function add_action_buttons( $actions, $object) {
		
		$actions['convo'] = array(
				'url'    => "#",
				'name'   => __( 'Conversation', 'woocommerce' ),
				'action' => 'convo-'.$object->get_id(),
			);
		echo '<div class="modal-convo" id="modal-convo-'.$object->get_id().'"></div>';
		
		return $actions;
	}
    
    function pro_options( $options ) {
    	
    	$options = array('general-settings'	=> array(	'name'		=> __('General Settings', 'wooconvo_pro'),
														'type'	=> 'tab',
														'meat'	=> array('button-text' =>  array('label'	=> __('Button Label', 'wooconvo_pro'),
            																					'desc'		=> __('Send Button Label', 'wooconvo_pro'),
															            						'id'		=> WOOCONVO_SHORTNAME.'_button_text',
															            						'type'		=> 'text',
															            						'default'	=> __('Send', 'wooconvo_pro'),
															            						'help'		=> ''
															            					),
													            		'placehoder-text' =>  array('label'	=> __('Placeholder Label', 'wooconvo_pro'),
													            							'desc'		    => __('A placeholder label for message box', 'wooconvo_pro'),
													            							'id'			=> WOOCONVO_SHORTNAME.'_message_placeholder',
													            							'type'			=> 'text',
													            							'default'		=> __('Type Message', 'wooconvo_pro'),
													            							'help'			=> ''
													            							),
													                    'thumb-size'	 => array('label'	=> __('Images thumb size', 'wooconvo_pro'),
																							'desc'		    => __('Enter integer value for thumb size for images', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_thumb_size',
																							'type'			=> 'text',
																							'default'		=> '75',
																							'help'			=> __('e.g: <strong>100</strong>', 'wooconvo_pro')
																															
																							),
																		'upload-text'	=>  array('label'	=> __('Upload Button Label', 'wooconvo_pro'),
													            							'desc'			=> __('Upload Button Label', 'wooconvo_pro'),
													            							'id'			=> WOOCONVO_SHORTNAME.'_upload_text',
													            							'type'			=> 'text',
													            							'default'		=> __('Send', 'wooconvo_pro'),
													            							'help'			=> ''
													            							),
													            		'enable-editor'	=>  array('label'	=> __('Enable Rich Editor For Text Box', 'wooconvo_pro'),
																							'desc'			=> __('Enable', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_enable_editor',
																							'type'			=> 'checkbox',
																							'options'		=> array('enable' => 'Enable'),
																							'default'		=> '',
																							'help'			=> ''
																							),
													            		'hide-gravatar'	=>  array('label'	=> __('Hide Gravatar', 'wooconvo_pro'),
																							'desc'			=> __('Check to hide gravatar user icons', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_hide_gravatar',
																							'type'			=> 'checkbox',
																							'options'		=> array('hide' => 'Hide'),
																							'default'		=> '',
																							'help'			=> ''
																							),
																		'after-order'	=>  array('label'	=> __('Hide message area', 'wooconvo_pro'),
																							'desc'			=> __('They will hide the message area on user order page', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_show_afterorder',
																							'type'			=> 'checkbox',
																							'options'		=> array('hide' => 'Hide'),
																							'default'		=> '',
																							'help'			=> ''
																							),
																		'msg-thankyou'	=>  array('label'	=> __('Show messsage box', 'wooconvo_pro'),
																							'desc'			=> __('Show messsage box after checkout on thanks page', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_show_thankuyou',
																							'type'			=> 'checkbox',
																							'options'		=> array('yes' => 'Yes'),
																							'default'		=> '',
																							'help'			=> ''
																							),
																	'chat-box-hide'	=>  array('label'	=> __('Chat box hide on parent order', 'wooconvo_pro'),
																							'desc'			=> __('Message box hide for parent order when WCMP installed just show on suborder', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_chat_box_hide',
																							'type'			=> 'checkbox',
																							'options'		=> array('yes' => 'Yes'),
																							'default'		=> 'yes',
																							'help'			=> ''
																							),
																	'chat-reverse'	=>  array('label'	=> __('Chat Reverse Order', 'wooconvo_pro'),
																							'desc'			=> __('Latest Message will be shown top of chat box', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_chat_reverse',
																							'type'			=> 'checkbox',
																							'options'		=> array('yes' => 'Yes'),
																							'default'		=> '',
																							'help'			=> ''
																							),
																	'msg-area-orderstatus'	=>  array('label'=> __('Visibility', 'wooconvo_pro'),
																							'desc'			=> __('Set the order status when the Message area is should display on user order page', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_msg_orderstatus',
																							'type'			=> 'select',
																							'options'		=> $this->wooconvo_order_status(),
																							'default'		=> '',
																							'help'			=> ''
																							),
																		'message-loc'	=>  array('label'	=> __('Render message area', 'wooconvo_pro'),
																							'desc'			=> __('where to render Conversation Box Location in order page', 'wooconvo_pro'),
																							'help'			=> '',
																							'id'			=> WOOCONVO_SHORTNAME.'_convo_location',
																							'type'			=> 'radio',
																							'options'		=> array('before_table'	=> __("Before Order Detail Table", 'wooconvo_pro'),
																												'after_table'	=> __("After Order Detail Table", 'wooconvo_pro'),),
																							'default'		=> 'before_table',
																							),
																		'message-sent'	=> array('label'	=> __('Message Sent', 'wooconvo_pro'),
																		            		'desc'			=> __('This message will be shown when message is sent', 'wooconvo_pro'),
																		            		'id'			=> WOOCONVO_SHORTNAME.'_message_sent',
																		            		'type'			=> 'textarea',
																		            		'default'		=> '',
																		            		'help'			=> ''
																		            		),
																	),
													),
								'file-settings'	=>		array(	'name'		=> __('File Settings', 'wooconvo_pro'),
														'type'	=> 'tab',
														'meat'	=> array('allow-file'	=>  array('label'	=> __('Allow File Attachment', 'wooconvo_pro'),
																							'desc'			=> __('File attachment with message', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_file_attachment',
																							'type'			=> 'checkbox',
																							'options'		=> array('yes' => 'Yes'),
																							'default'		=> '',
																							'help'			=> ''
																							),
																		'file-rquired'	=>  array('label'	=> __('File Field Required', 'wooconvo_pro'),
																							'desc'			=> __('File must attched with message', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_file_field_required',
																							'type'			=> 'checkbox',
																							'options'		=> array('yes' => 'Yes'),
																							'default'		=> '',
																							'help'			=> ''
																							),
																		'down-open'	=>  array('label'	=> __('Images Open', 'wooconvo_pro'),
																						'desc'			=> __('Open images files in new tab instead download.', 'wooconvo_pro'),
																						'id'			=> WOOCONVO_SHORTNAME.'_download_open',
																						'type'			=> 'checkbox',
																						'options'		=> array('yes' => 'Yes'),
																						'default'		=> '',
																						'help'			=> ''
																						),
																		'file-link-email'	=>  array('label'	=> __('File sent in email', 'wooconvo_pro'),
																							'desc'			=> __('File download link send in email', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_file_link_email',
																							'type'			=> 'checkbox',
																							'options'		=> array('yes' => 'Yes'),
																							'default'		=> '',
																							'help'			=> ''
																							),
																		'size-limit'	=>  array('label'	=> __('Maximum File Size Limit Upload', 'wooconvo_pro'),
																							'desc'			=> __('File size like 2mb', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_size_limit',
																							'type'			=> 'text',
																							'default'		=> '2mb',
																							'help'			=> ''
																							),
																		'types-allowed'	=>  array('label'	=> __('File types', 'wooconvo_pro'),
																								'desc'		=> __('Specify which file types you want to allow, seperated by comma', 'wooconvo_pro'),
																								'id'		=> WOOCONVO_SHORTNAME.'_types_allowed',
																								'type'		=> 'text',
																								'default'	=> '',
																								'help'		=> __('jpg,png,gif,pdf', 'wooconvo_pro')
																							),
																								
																		'files-allowed'	=>  array('label'	=> __('Files Allowed', 'wooconvo_pro'),
																								'desc'		=> __('Specify how many files types you want to allow', 'wooconvo_pro'),
																								'id'		=> WOOCONVO_SHORTNAME.'_files_allowed',
																								'type'		=> 'text',
																								'default'	=> '',
																								'help'		=> ''
																							),						
														
																	),
													),
							'email-settings'	=>		array(  'name'		=> __('Email Settings', 'wooconvo_pro'),
														'type'		=> 'tab',
														'meat'		=> array('email-notify'	=>  array('label' => __('Email Notifications', 'wooconvo_pro'),
																							'desc'			=> __('It will send email notification to recipient', 'wooconvo_pro'),
																							'id'			=> WOOCONVO_SHORTNAME.'_email_notifications',
																							'type'			=> 'checkbox',
																							'options'		=> array('yes' => 'Yes'),
																							'default'		=> '',
																							'link'			=> 'Vendor Email Template',
																							'help'			=> ''
																							),
																			'email-message'	=> array('label' => __('Email Message', 'wooconvo_pro'),
																		            		'desc'			=> __('This will be sent as email text ,make sure %message_text% must be written in textarea.', 'wooconvo_pro'),
																		            		'id'			=> WOOCONVO_SHORTNAME.'_email_message',
																		            		'type'			=> 'textarea',
																		            		'default'		=> '%message_text%',
																		            		'help'			=> 'Shortcodes:<br>
																		            		Sender Name: %sender_name%<br>
																		            		Sender Email: %sender_email%<br>
																		            		Message Text: %message_text%'
																		            		),
																		     
																	),
														),
						);
						
					return $options;
														
        
    }
    
    public static function get_instance()
	{
		// create a new object if it doesn't exist.
		is_null(self::$ins) && self::$ins = new self;
		return self::$ins;
	}
	
	
	// Admin notices if NMCONVO is not installed
	function notice_not_installed() {
	    
	    $wpfm_install_url = admin_url( 'plugin-install.php?s=wooconvo&tab=search&type=term' );
        ?>
        <div class="notice notice-error is-dismissible">
            <p><?php _e( 'WooCommerce Vendor and Customers Conversation is NOT installed, please download it first.', 'wooconvo_pro' ); ?>
            <a class="button" href="<?php echo esc_url($wpfm_install_url)?>"><?php _e('Install Plugin','wooconvo_pro')?></a></p>
        </div>
        <?php
    }
    
    // Admin notices if NMCONVO is not validated
	function notice_not_validated() {
	    
	    $wpfm_install_url = admin_url( 'admin.php?page=wooconvo_pro_auth' );
        ?>
        <div class="notice notice-error is-dismissible">
            <p><?php _e( 'WooConvo PRO version does not found any License Key, please provide valid api key to unlock all fields.', 'wooconvo_pro' ); ?>
            <a class="button" href="<?php echo esc_url($wpfm_install_url)?>"><?php _e('Add API Key','wooconvo_pro')?></a></p>
        </div>
        <?php
    }
    
    function wooconvo_order_status(){
    	 $order_status = array(    
           'all' 				=> __('Any One', 'wooconvo_pro'),
           'processing' 		=> __('Processing', 'wooconvo_pro'),
           'completed'  		=> __('Completed', 'wooconvo_pro'),
           'on-hold'    		=> __('On Hold', 'wooconvo_pro'),
           'refunded'   		=> __('Refunded', 'wooconvo_pro'),
           'cancelled'  		=> __('Cancelled', 'wooconvo_pro'),
           'failed' 			=> __('Failed', 'wooconvo_pro'),
           'pending'    		=> __('Pending payment', 'wooconvo_pro'),
           );

       return $order_status;
    }
    
    // Checking if Basic version is installed
	function is_basic_installed() {
	    
	    $return = false;
	    
	    if( class_exists('NM_PLUGIN_WooConvo') ) 
	        $return = true;
	   
	   return $return;
	}
	
	// Checking if not validated
	function is_pro_validated() {
	    
	    $return = false;
	   
	   if( NM_AUTH(WOOCONVO_PRO_PLUGIN_PATH, WOOCONVO_PRO_REDIRECT_URL, WOOCONVO_PRO_PLUGIN_ID) -> api_key_found() ) 
	        $return = true;
	    
	    return $return;
	}
	
	// ghfjgh
    
}

add_action('plugins_loaded', 'WOOCONVO_PRO');
function WOOCONVO_PRO(){
	return WOOCONVO_PRO::get_instance();
}