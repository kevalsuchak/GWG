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
$colour_garments_price = $wpdb->prefix . 'colour_garments_price';
$colour_range_type = $wpdb->prefix . 'colour_range_type';
$data = '';

$print_type = $_GET['print_type'];
$location_type = $_GET['location_type'];
$number_of_columns = $_GET['number_of_columns'];
$colour_type_num = $_GET['colour_type'];

$table_string = '';

if ($colour_type_num) {
    $table_string = '<thead>	
                <tr valign="top"><th scope="row" nowrap="nowrap"><label>Quantity</label></th>';

    $number = 0;
    $column_arr = array();
    for ($i = 1; $i <= $number_of_columns; $i++) {
        $range_type = "SELECT range_value FROM $colour_range_type where `print_type`='print' AND `garment_type`='coloured' AND `number_of_rows`='$i'";
        $range_types_arr = $wpdb->get_results($range_type, ARRAY_A);   
        $number = 0;
        $start_start_val = $range_types_arr[$number]['range_value'];
        $number = $number +1;
        $start_end_val = $range_types_arr[$number]['range_value'];
        $range = $start_start_val.'-'.$start_end_val;
        $table_string.='<th scope="row" nowrap="nowrap"><label>' . $range . '<input type="hidden" name="range_type[]" value="' . $range . '"></label></th>';

        $column_arr[$i] = $range;
    }

    $table_string .= '</tr>
            </thead>
            <tbody>';

    for ($i = 1; $i <= $colour_type_num; $i++) {
        $table_string .= '<tr class="trs"><td><input type="text" value="Colour ' . $i . '" class="form-control" name="colour_type_' . $i . '" readonly=""></td>';
        foreach ($column_arr as $column_key) {
            $number = 0;
            $colour_type = 'Colour ' . $i;
            $sql = "SELECT range_value FROM $colour_garments_price where `print_type`='$print_type' AND `location_type`='$location_type'  AND `colour_type`='$colour_type' AND `range_type`='$column_key'";
            $column_key = str_replace("-", "_", $column_key);
            $range_values_arr = $wpdb->get_results($sql, ARRAY_A);
            $range_value = $range_values_arr[$number]['range_value'];
            $table_string .= '<td><input type="text" value="' . $range_value . '" class="form-control" name="range_' . $column_key . '_' . $i . '"></td>';
        }
        $table_string .= '</tr>';
    }

    $table_string .= ' </tbody>';
    echo $table_string;
}
?>