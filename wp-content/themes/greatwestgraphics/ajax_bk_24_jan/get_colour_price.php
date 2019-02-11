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

$table_name = $wpdb->prefix . 'colour_garments_price';
$print_type = $_GET['print_type'];
$location_type = $_GET['location_type'];
$colour_type = $_GET['colour_type'];
$tcpq = $_GET['tcpq'];
$ttl_clt_pre= 0;
if($tcpq<=11)
    $tcpq =$tcpq+11;


if ($tcpq) {
    $colour_type = 'Colour '.$colour_type;
    $location_type_arr = explode(',',$location_type);
    if(count($location_type_arr)){
        foreach($location_type_arr as $location_type){
            $sql = "SELECT DISTINCT range_value FROM $table_name where `print_type`='$print_type' AND `location_type`='$location_type' AND `colour_type`='$colour_type' AND $tcpq >= `range_min` AND $tcpq <= `range_max`";
            $number_of_colour_arr = $wpdb->get_results($sql, ARRAY_A);
            if ($number_of_colour_arr[0]['range_value']) {
               $ttl_clt_pre = $ttl_clt_pre+ $number_of_colour_arr[0]['range_value'];     
            } 
        }
    }
    echo $ttl_clt_pre;
}
?>