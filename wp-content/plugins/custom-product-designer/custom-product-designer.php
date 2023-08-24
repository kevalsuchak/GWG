<?php
/*
 * Plugin Name:       Custom product designer
 * Description:       Design a custom product. Place your design on the product
 * Version:           1.0.0
 * Author:            Baljot Singh
 */

 function frontend_design_page()
 {
// 	 ob_start();
//     $file_path = ;
    // $file = require_once __DIR__ . '';
//     include(plugin_dir_path(__FILE__) . '/frontend/designer.php');
//     return ob_get_clean();

    $file_path = plugin_dir_path(__FILE__) . '/frontend/designer.php';

    if (file_exists($file_path)) {
       ob_start();
        include($file_path);
        $output = ob_get_clean();
        echo $output;
    } else {
        return 'File not found.';
    }
 }

 add_shortcode('custom_product_designer_1206', 'frontend_design_page');
 
//  add_action('init', '')
 
 function custom_post_type_meta()
 {
    add_meta_box(
        "product_designer_field",
        "product designer",
        "add_image_field",
        "product",
        "normal",
        "low"
    );
 }
 
 add_action('admin_init', 'custom_post_type_meta');


function custom_image_select_enqueue_scripts() {
    wp_enqueue_script('custom-image-select-script', plugin_dir_url(__FILE__) . 'assets/custom-designer.js');
    wp_localize_script('custom-image-select-script', 'site_data', array(
        'site_url' => esc_url(home_url('/')) // Get the site URL
    ));
    wp_enqueue_style('custom-image-select-style', plugin_dir_url(__FILE__) . 'assets/custom-designer.css');
}
add_action('admin_enqueue_scripts', 'custom_image_select_enqueue_scripts');


//------------frontend product list------------
function custom_product_button_enqueue_scripts() {
    
    if (is_shop() || is_product_category() || is_product_tag()) {
        wp_enqueue_script('custom-product-button-script', plugin_dir_url(__FILE__) . 'assets/custom-product-button.js', array('jquery'), '1.0', true);
        wp_enqueue_style('custom-product-button-style', plugin_dir_url(__FILE__) . 'assets/custom-product-button.css', array(), '1.0');
    }
    
    wp_enqueue_style('custom-product-designer-style', plugin_dir_url(__FILE__) . 'assets/custom-product-designer.css');
    wp_enqueue_script('custom-product-designer-fabricscript', 'https://cdnjs.cloudflare.com/ajax/libs/fabric.js/4.4.0/fabric.min.js', array(), '4.4.0');
    wp_enqueue_script('custom-product-designer-dompdfscript', 'https://cdnjs.cloudflare.com/ajax/libs/dom-to-image/2.6.0/dom-to-image.min.js', array(), '2.6.0');
    wp_enqueue_script('custom-product-designer-script', plugin_dir_url(__FILE__) . 'assets/custom-product-designer.js');
    wp_localize_script('custom-product-designer-script', 'site_data', array(
        'site_url' => esc_url(home_url('/')), // Get the site URL
    ));
}
add_action('wp_enqueue_scripts', 'custom_product_button_enqueue_scripts');




// save settings data
function save_settings_data(){
    global $post;
    if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE){
        return;
    }
    // update_post_meta($post->ID, "_product_designer_setting", sanitize_text_field($_POST['_product_designer_setting']));
    update_post_meta($post->ID, "_is_designer", sanitize_text_field($_POST['_is_designer']));
    update_post_meta($post->ID, "_designer_front_side", sanitize_text_field($_POST['_designer_front_side']));
    update_post_meta($post->ID, "_designer_back_side", sanitize_text_field($_POST['_designer_back_side']));
}
add_action('save_post', 'save_settings_data');

 function add_image_field()
 {
    require_once plugin_dir_path(__FILE__) . '/settings-product.php';
//    do_action('media_buttons');
 }
 
 // Add custom button to specified products

function add_custom_button_to_woocommerce_products($content) {
    global $post;
    $isDesigner = 0;
    $custom = get_post_custom($post->ID);
    if($custom && array_key_exists("_is_designer", $custom)){
        $isDesigner = $custom ? $custom["_is_designer"][0]: 0;
    }
    // 
    if ($isDesigner) {
        $content .= '<a class="custom-woocommerce-button" href="'.site_url().'/custom-designer-product?designer_product='.$post->ID.'&design_name='.$post->post_name.'">Design Now</a>';
    }
    echo $content;
    // return $content;
}
add_filter('woocommerce_after_shop_loop_item', 'add_custom_button_to_woocommerce_products');
 ?>