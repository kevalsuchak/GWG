<?php
/*
 * This template is use to send/reply convo
 */


global $wooconvo;

//echo 'the pass var is '.$user_name
wp_nonce_field('doing_wooconvo','wooconvo_nonce');
wp_enqueue_style( 'dashicons' );
wp_enqueue_style( 'jquery-blockui' );

$file_attachment = $wooconvo->get_option('_file_attachment');
$file_attach = false;
if (isset($file_attachment[0]) && $file_attachment[0] == 'yes') {
    $file_attach = true;
}


$enable_editor = $wooconvo->get_option('_enable_editor');

$rich_editor = false;
$enable_class = '';
if (isset($enable_editor[0]) && $enable_editor[0] == 'enable') {
    $rich_editor = true;
    $enable_class = 'margin-top: 8px !important; margin-bottom: 8px !important;position: unset !important;';
}


// Labels
$button_label = $wooconvo->get_option('_button_text');
$button_label = $button_label != '' ? $button_label : 'Send';
$placehoder_label = $wooconvo->get_option('_message_placeholder');
$placehoder_label = $placehoder_label != '' ? $placehoder_label : 'Type Message';

$textarea_class = 'wooconvo-textarea';
if( !$file_attach ) {
    $textarea_class .= ' wooconvo-nofile';
}

$disable_file_attach = $wooconvo->get_option('_disable_file_attach');

if (isset($disable_file_attach[0]) && $disable_file_attach[0] == 'yes' && !is_admin()) {
    
     $file_attach = false;
}


$class="";
$textbox = '';
$enable_revision = 'no';
if(class_exists('WOOCONVO_REV')){
    $enable_revision = $wooconvo->get_option('_enable_revision') != '' ? $wooconvo->get_option('_enable_revision')[0] : 'no' ;  
    $no_revision = $wooconvo->get_option('_no_revision');  
    $no_revision = $no_revision != '' ? $no_revision : 3;  

    $rev_button_text = $wooconvo->get_option('_rev_button_text');  
    $rev_button_text = $rev_button_text != '' ? $rev_button_text : 'Revision';

    $app_button_text = $wooconvo->get_option('_app_button_text');  
    $app_button_text = $app_button_text != '' ? $app_button_text : 'Approve'; 

    $cancel_button_text = $wooconvo->get_option('_cancel_button_text');  
    $cancel_button_text = $cancel_button_text != '' ? $cancel_button_text : 'Cancel Revision';

    
    if($enable_revision == 'yes' && !is_admin()){
        $textbox = 'woo-cus-box-hide';
        $class="cus-upload";
    }              
}


$class="";
$textbox = '';
$enable_livechat = 'no';
if(class_exists('WOOCONVO_CHAT')){
    $enable_livechat = $wooconvo->get_option('_enable_livechat') != '' ? $wooconvo->get_option('_enable_livechat')[0] : 'no' ;  

    $chatlimit = $wooconvo->get_option('_chatlimit');  
    $chatlimit = $chatlimit != '' ? $chatlimit : '15';
    
}

?>
<div id="wooconvo-send" class="wooconvo-send">
<input type="hidden" name="order_id" value="<?php echo $wooconvo->order_id; ?>" />

<?php if ($convo_order_admin == 'yes'){?>
<input type="hidden" name="is_admin" value="yes" />
<?php }?>

        <div class="bottom-bottons"><?php
        if($rich_editor){
        	$wp_editor_setting = array('media_buttons'=> false,
								'textarea_rows'=> 5,
								'editor_class' => $textarea_class,
								'teeny'			=> true,
								'textarea_name'	=> 'message'	);
								
	
            wp_editor($default_valu='', 'editor_message', $wp_editor_setting);
        }else{ ?>
            <textarea class="<?php echo esc_attr($textarea_class); echo ' '.$textbox;?>" name="message" placeholder="<?php printf(__('%s', 'wooconvo'), $placehoder_label)?>"></textarea>
        <?php }
   
        ?>
            
            <input type="submit" name="nm-wooconvo-send"
                class="nm-wooconvo-send <?php echo $textbox; ?>"
                style="<?php echo $enable_class; ?>"
                value="<?php printf(__('%s', 'wooconvo'), $button_label)?>"
                onclick="return send_order_message()">
                
            <span class="editor_resp"></span>
            
            <?php
            
            if( $file_attach ) :
            
                $name = 'wooconvo_file';
                $upload_label = $wooconvo->get_option('_upload_text');
                $upload_label = $upload_label != '' ? $upload_label : 'Select file';
                $label_select     = sprintf(__('%s', 'wooconvo'), $upload_label);
                $files_allowed    = ($this->get_option('_files_allowed') ? 5   : $this->get_option('_files_allowed'));
                $file_types       = ($this->get_option('_types_allowed') == '' ? 'jpg,png,gif,zip,pdf' : $this->get_option('_types_allowed'));
                $file_size        = ($this->get_option('_size_limit') == '' ? '5mb' : $this->get_option('_size_limit'));
                $chunk_size       = '1mb';
                
                $args = array(  
                    'name'                  => $name,
                    'id'                    => $name,
                    'data-type'             => 'file',
                    'button-label-select'   => $label_select,
                    'button-label-upload'   => $label_select,
                    'files-allowed'         => $files_allowed,
                    'file-types'            => $file_types,
                    'file-size'             => $file_size,
                    'chunk-size'            => $chunk_size
                );
                    
                 echo '<div id="nm-uploader-area-'. $name.'" class="nm-uploader-area '.$class.'"  style="diaplay:none;margin-bottom:15px">';
                $wooconvo -> inputs['file'] -> render_input($args);
                echo '</div>';
             endif; 

                if(!is_admin() && $enable_revision == 'yes'){   ?>
                
                <div class="wooconvo-cus-btn">
                   
                    <?php   $rev_count = get_post_meta($wooconvo->order_id, 'revision_msg', true);
                    if(empty($rev_count)) $rev_count = 0;
                   
                    if($rev_count < $no_revision || get_post_meta($wooconvo->order_id, 'image_app', true) != 1){ ?>
                
                        <input type="submit" name="nm-wooconvo-send"
    
                            class="woo-approve-btn btn"
    
                            data-val = 'Approve'
    
                            value="<?php _e($app_button_text, 'wooconvo'); ?>"
    
                            onclick="return send_order_message_onfrontend()">
    
                        
                            <Button class="woo-revise-btn"><?php _e($rev_button_text, 'wooconvo');?></Button>     
                        </div>
                        <Button class="woo-cancel-revise-btn"><?php _e($cancel_button_text, 'wooconvo');?></Button>     
                    
                        <div class="woo-header">
                            <h4><?php _e('REVISION ('.$rev_count.' of '.$no_revision.' Max)', 'wooconvo'); ?></h4>
                        </div>
                    
                    <?php 
                    }elseif(get_post_meta($wooconvo->order_id, 'image_app', true) != 1){ ?>
                        
                        
                            <input type="submit" name="nm-wooconvo-send"

                                class="woo-approve-btn btn"

                                data-val = 'Approve'

                                value="<?php _e($app_button_text, 'wooconvo'); ?>"

                                onclick="return send_order_message_onfrontend()">

                        
                        <?php
                        echo $wooconvo->get_option('_more_revision');
                        
                    }else {
                        echo $wooconvo->get_option('_more_revision');
                    }
                } 
                
                if($enable_livechat == 'yes') { ?> 
                <?php
                    wp_nonce_field('doing_wooconvo_chat','wooconvo_nonce_chat');
                
            		$switch_chat = get_post_meta($wooconvo->order_id, 'switch_chat',true );
            		
            		$value = 'no';
            		$checked = 'checked';
            		
            		if(empty($switch_chat) || $switch_chat == 'no'){
            		    $value = 'yes';
            		}
            	
                ?>
                <input type="hidden" class="chat-settings" data-id="<?php echo $wooconvo->order_id?>" data-enablechat="<?php echo $value;?>" data-timelimit="<?php echo $chatlimit; ?>">
                
                <?php if(!is_wc_endpoint_url( 'view-order' )) {?>
                
                    <input type="hidden" name="order_id" value="<?php echo $wooconvo->order_id; ?>" />
                    <input type="checkbox" value="<?php echo $value;?>" id="woo_switch_chat" name="woo_switch_chat" checked data-toggle="toggle" data-on="Live Chat On" data-off="Live Chat Off" data-onstyle="success" data-offstyle="danger" onchange="live_chat_setting()" >
                    <?php if($value == 'no'){ ?>
                    <div class="led-box">
                        <div class="led-green"></div>
                    </div>
                    <?php }?>
                    
                    
                <?php }} ?>
                <input type="hidden" id="_order_file_name" name="_order_file_name">
                <span id="sending-order-message"></span>
        </div>
</div>