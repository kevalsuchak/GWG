<?php

session_start();
ob_start();
$path = dirname(dirname(dirname(dirname(dirname(realpath($_SERVER['SCRIPT_FILENAME']))))));
$path_parts = pathinfo($path);
$p = str_replace("wp-content", "", $path_parts['dirname']);
$p = str_replace("\\\\", "", $p);
$p = str_replace("////", "", $p);
require_once( $p . '/wp-config.php' );

global $wpdb;

$your_db_name = $wpdb->prefix . 'cat_location_type';

$data = '';

$category_type = $_GET['category_type'];



$table_string = '';
$location_arr = array();
if ($category_type) {
	
        $sql = "SELECT `location_type` FROM $your_db_name where `category_type`='$category_type'";

        $number_of_row_arr = $wpdb->get_results($sql, ARRAY_A);
       
		foreach($number_of_row_arr as $val)
				$location_arr[]=$val['location_type'];
	  
			$location_types = array('Left', 'Left chest', 'Right', 'Right chest', 'Front', 'Full front', 'Back',  'Full back', 'Nape', 'Lsleeve', 'RSleeve');
		
		 
		 $table_string .= '<option value="">Choose an location type</option>';
		foreach($location_types as $location_type){
			if(in_array($location_type, $location_arr))
				$table_string .= '<option value="'.$location_type.'" selected>'.$location_type.'</option>';
			else
				$table_string .= '<option value="'.$location_type.'">'.$location_type.'</option>';
					
		}

       
			
    }
    
	
  echo $table_string;

?>