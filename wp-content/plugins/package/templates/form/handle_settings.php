<?php
/* To show the Settings page. */
global $wpdb;

//$table_name = 'gwg_markup_range_type';
//$print_type ='Print';
//$garment_type = 'coloured';
//
//$tcpq = 45;
//
//
//$number_of_rows = "SELECT number_of_rows  FROM $table_name where `print_type`='$print_type' AND `garment_type`='$garment_type' AND `range_type`='range_start' AND $tcpq >= `range_value`";
//$range_start = $wpdb->get_results($number_of_rows, ARRAY_A);
//
//$arr_start = array();
//$i=0;
//foreach($range_start as $val)
//    $arr_start[$i++]=$val['number_of_rows'];
//
//$number_of_rows = "SELECT number_of_rows  FROM $table_name where `print_type`='$print_type' AND `garment_type`='$garment_type' AND `range_type`='range_end' AND $tcpq <= `range_value`";
//$range_end = $wpdb->get_results($number_of_rows, ARRAY_A);
//
//$arr_end = array();
//$i=0;
//foreach($range_end as $val)
//    $arr_end[$i++]=$val['number_of_rows'];
//
//
//
//
//$result=array_intersect($arr_start,$arr_end);
//foreach($result as $val)
//        $row =$val;
//    
//   echo  $row;


global $wpdb;
$dir_name = dirname(plugin_basename(__FILE__));
$colour_garments_price = $wpdb->prefix . 'colour_garments_price';
$colour_range_type = $wpdb->prefix . 'colour_range_type';
if (isset($_REQUEST['packageFormSubmit']) == 'Submit for new value') {

    $print_type = $_POST['print_type'];
    $location_type = $_POST['location_type'];
    $sql = "DELETE FROM $colour_garments_price WHERE `print_type`='$print_type' AND `location_type`='$location_type'";
    $wpdb->query($sql);
    $posted = array();

    foreach ($_POST['range_type'] as $ranges => $vals) {
        $nvals = str_replace("-", "_", $vals);
        for ($i = 1; $i <= $_POST['number_of_colour']; $i++) {
            $keys = "range_" . $nvals . "_" . $i;
            $print_type = $_POST['print_type'];
            $location_type = $_POST['location_type'];
            $number_of_colour = $_POST['number_of_colour'];
            $number_of_columns = $_POST['number_of_columns'];
            $colour_type = $_POST['colour_type_' . $i];
            $range_type = $vals;
            $min_max_arr = explode("-", $range_type);
            $range_value = $_POST[$keys];

            $sql = "INSERT INTO $colour_garments_price (`print_type`, `location_type`, `colour_type`, `number_of_colour`, `number_of_columns`, `range_type`, `range_min`, `range_max`, `range_value`) VALUES ('$print_type', '$location_type', '$colour_type', '$number_of_colour','$number_of_columns', '$range_type', '$min_max_arr[0]', '$min_max_arr[1]', '$range_value')";

            $wpdb->get_results($sql);
        }
    }
}
?>

<div class="wrap airportForm-page">
    <div class="icon32" id="icon-options-general"><br /></div>
    <h2 class="airportForm-page-header">
        Colour Garments Details <br />
        <span class="description">This page shows you the management for the price.</span>	
         <img id="img3" src="<?php echo get_bloginfo("template_directory"); ?>/images/preloader.gif" style="display:none;width:10%" />
    </h2>




    <form action="" method="post">
        <div><span><select name="print_type" id="print_type">			
                    <option value="">Choose an printing type	</option>
                    <option value="Print" selected>Print</option>
                    <option value="Embroidery">Embroidery</option>
                </select>							

            </span>
           <span><select name="location_type" id="location_type">			
                    <option value="">Choose an printing location	</option>
                    <option value="left_chest">Left chest</option>
                    <option value="right_chest">Right chest</option>
                    <option value="nape">Nape</option>
                    <option value="full_front">Full front</option>
                    <option value="full_back" >Full back</option>
                    <option value="sleeve">Sleeve</option>
                </select>							

            </span>

<?php
$number_of_columns = "SELECT DISTINCT number_of_columns FROM $colour_garments_price where `print_type`='print' AND `location_type`='left_right'";
$number_of_columns_arr = $wpdb->get_results($number_of_columns, ARRAY_A);

$num_of_col_sel = $number_of_columns_arr[0]['number_of_columns'];
?>
            <span><select name="number_of_columns" id="number_of_columns">			
                    <option value="">Choose an Number of columns	</option>
            <?php for ($column = 1; $column <= 8; $column++) { ?>
                        <option value="<?php echo $column; ?>" <?php if ($num_of_col_sel == $column) echo 'selected' ?>>
                            Column <?php echo $column; ?></option>
            <?php } ?>
                </select>							

            </span>

                    <?php
                    $number_of_colour = "SELECT DISTINCT number_of_colour FROM $colour_garments_price where `print_type`='Print' AND `location_type`='left_right'";
                    $number_of_colour_arr = $wpdb->get_results($number_of_colour, ARRAY_A);

                    $number_of_colour_selected = $number_of_colour_arr[0]['number_of_colour'];
                    ?>
            <span><select name="number_of_colour" id="number_of_colour">			
                    <option value="">Choose an Number of colours</option>
            <?php for ($colour = 1; $colour <= 8; $colour++) { ?>
                        <option value="<?php echo $colour; ?>" <?php if ($number_of_colour_selected == $colour) echo 'selected' ?>>
                            <?php echo $colour; ?> Colour</option>
            <?php } ?>
                </select>							

            </span>
            <span><a href="<?php bloginfo('url');?>/wp-admin/admin.php?page=opo-additional-menu">Refresh page for current value<a></span>

        </div>
        <table id="myTable" class=" table order-list">
            <thead>	
                <tr valign="top"><th scope="row" nowrap="nowrap"><label>Quantity</label></th>
<?php
$number = 0;
$column_arr = array();

if(!$num_of_col_sel)
        $num_of_col_sel=8;

for ($i = 1; $i <= $num_of_col_sel; $i++) { 
   
    $range_type = "SELECT range_value FROM $colour_range_type where `print_type`='print' AND `garment_type`='coloured' AND `number_of_rows`='$i'";
    $range_types_arr = $wpdb->get_results($range_type, ARRAY_A);   
    $number = 0;
    $start_start_val = $range_types_arr[$number]['range_value'];
    $number = $number +1;
    $start_end_val = $range_types_arr[$number]['range_value'];
    $range = $start_start_val.'-'.$start_end_val;
    echo '<th scope="row" nowrap="nowrap"><label>' . $range . '<input type="hidden" name="range_type[]" value="' . $range . '"></label></th>';

    $column_arr[$i] = $range;

}
?>
                </tr>
            </thead>
            <tbody>
                    <?php
                    for ($i = 1; $i <= $number_of_colour_selected; $i++) {
                        echo '<tr class="trs"><td><input type="text" value="Colour ' . $i . '" class="form-control" name="colour_type_' . $i . '" readonly=""></td>';
                        foreach ($column_arr as $column_key) {
                            $number = 0;
                            $colour_type = 'Colour ' . $i;
                            $sql = "SELECT range_value FROM $colour_garments_price where `print_type`='print' AND `location_type`='left_right' AND `number_of_colour`='$number_of_colour_selected' AND `colour_type`='$colour_type' AND `range_type`='$column_key'";
                            $column_key = str_replace("-", "_", $column_key);
                            $range_values_arr = $wpdb->get_results($sql, ARRAY_A);
                            $range_value = $range_values_arr[$number]['range_value'];
                            echo '<td><input type="text" value="' . $range_value . '" class="form-control" name="range_' . $column_key . '_' . $i . '"></td>';
                        }
                        echo '</tr>';
                    }
                    ?>
            </tbody>
        </table>

        <input type="submit" id="packageFormSubmit" name="packageFormSubmit" value="Submit for new value"  />
    </form>



</div>


<script type="text/javascript">
    jQuery(document).ready(function () {

        jQuery("#number_of_colour").on('change', function () {
                            jQuery("#myTable").html(''); 
                            jQuery('#img3').show();                            
                            var lt = jQuery('#location_type').val();
                            var pt = jQuery('#print_type').val();
                            var nocls = jQuery('#number_of_columns').val();
                            var noc = jQuery('#number_of_colour').val();
                          
                            //jQuery('.someBlock').preloader();
                            jQuery.ajax({
                                url: '<?php echo get_bloginfo("url").'/wp-content/plugins/'.$dir_name; ?>/ajax/get_colour_details.php?location_type=' + lt + '&print_type=' + pt + '&number_of_columns=' + nocls +'&colour_type=' + noc,
                                method: 'GET',
                                timeout: 8000000,
                                success: function (response) {
                                    if (response) {                                        
                                        jQuery("#myTable").append(response); 
                                        jQuery('#img3').hide();    
                                       
                                    }
                                }
                            });
                            
                         

        });
    });

</script>