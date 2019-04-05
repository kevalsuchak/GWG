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
$mlt_dlc_val = rtrim($_GET['mlt_dlc_val'], "|");


$tcpq = $_GET['tcpq'];
$ttl_clt_pre= 0;
$ttl_clt_val= 0;
if($tcpq<=11)
    $tcpq =$tcpq+11;



if ($tcpq) {    
    $mlt_dlc_val_arr = explode('|',$mlt_dlc_val);   
    if(count($mlt_dlc_val_arr)){        
        foreach($mlt_dlc_val_arr as $mlt_type){
			$mlt_type = rtrim($mlt_type, ",");
			$mlt_type_arr = explode(',',$mlt_type);
                        if($mlt_type_arr[0])
                            $print_type = $mlt_type_arr[0];

                            if($print_type=='Print'){            
                                if($mlt_type_arr[1]){
                                    if(($mlt_type_arr[1]=='lsleeve') || ($mlt_type_arr[1]=='rsleeve'))
                                        $location_type = 'sleeve';
                                    else if(($mlt_type_arr[1]=='Left'))
                                        $location_type = 'left_chest';
                                    else if(($mlt_type_arr[1]=='Right'))
                                        $location_type = 'right_chest';
                                    else if(($mlt_type_arr[1]=='Front'))
                                        $location_type = 'full_front';
                                    else if(($mlt_type_arr[1]=='Back'))
                                        $location_type = 'full_back';
                                    else
                                        $location_type = $mlt_type_arr[1];
                                } else
                                    $location_type = 'left_right';

                                if($mlt_type_arr[2]){                
                                    $colour_val = trim(preg_replace('/\s+/', ' ', $mlt_type_arr[2]));
                                    $ttl_clt_val = $ttl_clt_val + $colour_val;
                                    $colour_type = 'Colour '.$colour_val;
                                } else
                                    $colour_type = 'Colour '.'1';

                                $sql = "SELECT DISTINCT range_value FROM $table_name where `print_type`='$print_type' AND `location_type`='$location_type' AND `colour_type`='$colour_type' AND $tcpq >= `range_min` AND $tcpq <= `range_max`";
                                $number_of_colour_arr = $wpdb->get_results($sql, ARRAY_A);
                                if ($number_of_colour_arr[0]['range_value']) {
                                   $ttl_clt_pre = $ttl_clt_pre+ $number_of_colour_arr[0]['range_value'];     
                                }
                            }
                            else if($print_type=='Embroidery'){
                                if($mlt_type_arr[2]!='undefined'){
                                    $sqr_root = sqrt($mlt_type_arr[2]);                                
                                    $add_price = (4/3)*($sqr_root)+(65/$tcpq);
                                    $ttl_clt_pre = $ttl_clt_pre+$add_price;
                                }
                            } else if($print_type=='Name'){                                                               
                                $add_price = 6.5*1;
                                $ttl_clt_pre = $ttl_clt_pre+$add_price;
                            } else if($print_type=='Number'){                                                               
                                $add_price = 6.5*1;
                                $ttl_clt_pre = $ttl_clt_pre+$add_price;
                            }
                            
        }
    }
    
  echo round($ttl_clt_pre,2);
}
?>