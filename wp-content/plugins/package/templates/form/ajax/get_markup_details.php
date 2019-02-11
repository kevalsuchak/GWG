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

$your_db_name = $wpdb->prefix . 'markup_range_type';

$data = '';

$print_type = $_GET['print_type'];
$garment_type = $_GET['garment_type'];
$number_of_rows = $_GET['number_of_rows'];


$table_string = '';

if ($number_of_rows) {
    $table_string .= '<tbody>	
                    <tr valign="top"><th scope="row" nowrap="nowrap"><label>Range start<input type="hidden" name="range_type[]" value="range_start"></label></th><th scope="row" nowrap="nowrap"><label>Range end<input type="hidden" name="range_type[]" value="range_end"></label></th><th scope="row" nowrap="nowrap"><label>Markup First<input type="hidden" name="range_type[]" value="markup_first"></label></th><th scope="row" nowrap="nowrap"><label>Markup Second<input type="hidden" name="range_type[]" value="markup_second"></label></th></tr>';
    for ($row = 1; $row <= $number_of_rows; $row++) {


        $sql = "SELECT * FROM $your_db_name where `print_type`='$print_type' AND `garment_type`='$garment_type' AND `number_of_rows`='$row'";

        $number_of_row_arr = $wpdb->get_results($sql, ARRAY_A);
        $range_0_value = $number_of_row_arr[0]['range_value'];
        $range_1_value = $number_of_row_arr[1]['range_value'];
        $range_2_value = $number_of_row_arr[2]['range_value'];
        $range_3_value = $number_of_row_arr[3]['range_value'];

        $table_string .= '<tr>
                            <td><input type="text" class="form-control"  name="range_start_' . $row . '" value="' . $range_0_value . '"/></td></td>
                            <td><input type="text" class="form-control" name="range_end_' . $row . '" value="' . $range_1_value . '"/></td>
                            <td><input type="text" class="form-control"  name="markup_first_' . $row . '" value="' . $range_2_value . '"/></td></td>
                            <td><input type="text" class="form-control" name="markup_second_' . $row . '" value="' . $range_3_value . '"/></td>			
			</tr>';
    }
    $table_string .= '</tbody>';

    echo $table_string;
}
?>