<?php

session_start();
ob_start();
$path = dirname(dirname(dirname(dirname(realpath($_SERVER['SCRIPT_FILENAME'])))));
$path_parts = pathinfo($path);
$p = str_replace("wp-content", "", $path_parts['dirname']);
$p = str_replace("\\\\", "", $p);
$p = str_replace("////", "", $p);
require_once( $p . '/wp-config.php' );

global $wpdb;

$table_name = $wpdb->prefix . 'markup_range_type';

$product_id = $_GET['product_id'];
$color = $_GET['color_type'];


$results = $wpdb->get_var( "
        SELECT p.ID
        FROM {$wpdb->prefix}posts as p
        JOIN {$wpdb->prefix}postmeta as pm ON p.ID = pm.post_id
        JOIN {$wpdb->prefix}postmeta as pm2 ON p.ID = pm2.post_id
        WHERE pm.meta_key = 'attribute_pa_color'
        AND pm.meta_value LIKE '$color'       
        AND p.post_parent = $product_id
    " );
if($results)
	echo wp_get_attachment_url(get_post_thumbnail_id($results, 'full'));  	
	
?>