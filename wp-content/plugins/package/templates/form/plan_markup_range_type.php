<?php
/* To show the Settings page. */

global $wpdb;
$dir_name = dirname(plugin_basename(__FILE__));
$your_db_name = $wpdb->prefix . 'markup_range_type';
if (isset($_REQUEST['packageFormSubmit']) == 'Submit for new value') {

    $print_type = $_POST['print_type'];
    $garment_type = $_POST['garment_type'];
    $sql = "DELETE FROM $your_db_name WHERE `print_type`='$print_type' AND `garment_type`='$garment_type'";
    $wpdb->query($sql);

    $posted = array();

    foreach ($_POST['range_type'] as $ranges => $vals) {
        for ($i = 1; $i <= $_POST['number_of_rows']; $i++) {
            $keys = $vals . "_" . $i;
            $number_of_rows = $i;
            $print_type = $_POST['print_type'];
            $garment_type = $_POST['garment_type'];
            $range_type = $vals;
            $range_value = $_POST[$keys];

            $sql = "INSERT INTO $your_db_name (`print_type`, `garment_type`,`number_of_rows`, `range_type`, `range_value`) VALUES ('$print_type', '$garment_type','$number_of_rows', '$range_type', '$range_value')";

            $wpdb->get_results($sql);
        }
    }
}
?>

<div class="wrap airportForm-page">
    <div class="icon32" id="icon-options-general"><br /></div>
    <h2 class="airportForm-page-header">
        Markup details<br />
        <span class="description">This page shows you the management for the markup range type details.</span>
        <img id="img3" src="<?php echo get_bloginfo("template_directory"); ?>/images/preloader.gif" style="display:none;width:10%" />
    </h2>
    <form action="" method="post">
        <div>
            <span><select name="print_type" id="print_type">			
                    <option value="">Choose an printing type	</option>
                    <option value="Print" selected>Print</option>
                    <option value="Embroidery">Embroidery</option>
                </select>							

            </span>
            <span><select name="garment_type" id="garment_type">			
                    <option value="">Choose an garments type</option>
                    <option value="coloured" selected>Coloured garments</option>
                    <option value="white">White garments</option>
                </select>							

            </span>	

<?php
$number_of_rows = "SELECT DISTINCT number_of_rows FROM $your_db_name where `print_type`='print' AND `garment_type`='coloured'";
$number_of_colour_arr = $wpdb->get_results($number_of_rows, ARRAY_A);
if (count($number_of_colour_arr))
    $count_rows = count($number_of_colour_arr);
?>     

            <span>
                <select name="number_of_rows" id="number_of_rows">			
                    <option value="">Choose range row</option>
            <?php for ($row = 1; $row <= 8; $row++) { ?>
                        <option value="<?php echo $row; ?>" <?php if ($row == $count_rows) echo 'selected' ?>>Row <?php echo $row; ?></option>
            <?php } ?>
                </select>		
            </span>
             <span><a href="<?php bloginfo('url');?>/wp-admin/admin.php?page=plan-category-form-terminal">Refresh page for current value<a></span>
        </div>
        <table id="myTable" class=" table order-list">
            <tbody>	
                <tr valign="top"><th scope="row" nowrap="nowrap"><label>Range start<input type="hidden" name="range_type[]" value="range_start"></label></th><th scope="row" nowrap="nowrap"><label>Range end<input type="hidden" name="range_type[]" value="range_end"></label></th><th scope="row" nowrap="nowrap"><label>Markup First<input type="hidden" name="range_type[]" value="markup_first"></label></th><th scope="row" nowrap="nowrap"><label>Markup Second<input type="hidden" name="range_type[]" value="markup_second"></label></th></tr>
                    <?php
                    for ($row = 1; $row <= $count_rows; $row++) {
                        $sql = "SELECT * FROM $your_db_name where `print_type`='print' AND `garment_type`='coloured' AND `number_of_rows`='$row'";

                        $number_of_row_arr = $wpdb->get_results($sql, ARRAY_A);
                        ?>
                    <tr>
                        <td><input type="text" class="form-control"  name="range_start_<?php echo $row; ?>" value="<?php echo $number_of_row_arr[0]['range_value']; ?>"/></td></td>
                        <td><input type="text" class="form-control" name="range_end_<?php echo $row; ?>" value="<?php echo $number_of_row_arr[1]['range_value']; ?>"/></td>
                        <td><input type="text" class="form-control"  name="markup_first_<?php echo $row; ?>" value="<?php echo $number_of_row_arr[2]['range_value']; ?>"/></td></td>
                        <td><input type="text" class="form-control" name="markup_second_<?php echo $row; ?>" value="<?php echo $number_of_row_arr[3]['range_value']; ?>"/></td>			
                    </tr>
                <?php } ?>    
            </tbody>
        </table>	
        <input type="submit" id="packageFormSubmit" name="packageFormSubmit" value="Submit for new value"  />
    </form>



</div>	
<script type="text/javascript">
    jQuery(document).ready(function () {


        jQuery("#number_of_rows").on('change', function () {
            jQuery("#myTable").html('');
            jQuery('#img3').show();
            var lt = jQuery('#garment_type').val();
            var pt = jQuery('#print_type').val();
            var nor = jQuery('#number_of_rows').val();
            jQuery.ajax({
                url: '<?php echo get_bloginfo("url").'/wp-content/plugins/'.$dir_name; ?>/ajax/get_markup_details.php?garment_type=' + lt + '&print_type=' + pt + '&number_of_rows=' + nor,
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




// jQuery("#number_of_rows").on('change', function() {
//	  var counter = 1;
//	  jQuery("table.order-list").html('');
//	  jQuery("table.order-list").html('<tr valign="top"><th scope="row" nowrap="nowrap"><label>Range start<input type="hidden" name="range_type[]" value="range_start"></label></th><th scope="row" nowrap="nowrap"><label>Range end<input type="hidden" name="range_type[]" value="range_end"></label></th><th scope="row" nowrap="nowrap"><label>Markup First<input type="hidden" name="range_type[]" value="markup_first"></label></th><th scope="row" nowrap="nowrap"><label>Markup Second<input type="hidden" name="range_type[]" value="markup_second"></label></th></tr>');
//	  var cols = "";
//		for(var i=1; i<=this.value;i++){		
//			cols = '<tr>';
//			cols+='<td><input type="text" class="form-control"  name="range_start_' + counter + '"/></td></td>';
//			cols+='<td><input type="text" class="form-control" name="range_end_' + counter + '"/></td>';
//                        cols+='<td><input type="text" class="form-control"  name="markup_first_' + counter + '"/></td></td>';
//			cols+='<td><input type="text" class="form-control" name="markup_second_' + counter + '"/></td>';			
//			cols+='</tr>';
//			
//			
//			jQuery("table.order-list").append(cols);
//			counter++;
//			
//		}
//	 
//	
// });
//    





    });

</script>