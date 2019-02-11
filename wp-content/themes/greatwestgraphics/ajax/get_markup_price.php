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

$print_type = $_GET['print_type'];
$garment_type = $_GET['garment_type'];
$tcpq = $_GET['tcpq'];

if($tcpq<=11)
    $tcpq =$tcpq+11;


$number_of_rows = "SELECT number_of_rows  FROM $table_name where `print_type`='$print_type' AND `garment_type`='$garment_type' AND `range_type`='range_start' AND $tcpq >= `range_value`";
$range_start = $wpdb->get_results($number_of_rows, ARRAY_A);

$arr_start = array();
$i=0;
foreach($range_start as $val)
    $arr_start[$i++]=$val['number_of_rows'];

$number_of_rows = "SELECT number_of_rows  FROM $table_name where `print_type`='$print_type' AND `garment_type`='$garment_type' AND `range_type`='range_end' AND $tcpq <= `range_value`";
$range_end = $wpdb->get_results($number_of_rows, ARRAY_A);

$arr_end = array();
$i=0;
foreach($range_end as $val)
    $arr_end[$i++]=$val['number_of_rows'];



$result=array_intersect($arr_start,$arr_end);
foreach($result as $val)
        $row =$val;


if ($tcpq) {
    if($_GET['range_type']==1)
        $range_type='markup_first';
    else
        $range_type='markup_second';
    $sql = "SELECT range_value FROM $table_name where `print_type`='$print_type' AND `garment_type`='$garment_type' AND `range_type`='$range_type' AND `number_of_rows`='$row'";
   
    $number_of_colour_arr = $wpdb->get_results($sql, ARRAY_A);
  
    if ($number_of_colour_arr[0]['range_value']) {
       echo $number_of_colour_arr[0]['range_value'];     
    } 
}
?>