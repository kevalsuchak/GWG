<?php
/* To show the Settings page. */

global $wpdb;
$dir_name = dirname(plugin_basename(__FILE__));
$your_db_name = $wpdb->prefix . 'cat_location_type';
if (isset($_REQUEST['packageFormSubmit']) == 'Submit for new value') {

    $category_type = $_POST['category_type'];
    $location_type = $_POST['location_type'];
    $sql = "DELETE FROM $your_db_name WHERE `category_type`='$category_type'";
    $wpdb->query($sql);

    $posted = array();

    foreach ($_POST['location_type'] as $vals) {
		$sql = "INSERT INTO $your_db_name (`category_type`, `location_type`) VALUES ('$category_type', '$vals')";
        $wpdb->get_results($sql);
        
    }
}
?>

<div class="wrap airportForm-page">
    <div class="icon32" id="icon-options-general"><br /></div>
    <h2 class="airportForm-page-header">
        Location type details<br />
        <span class="description">This page shows you the management for the location type on the basis of category.</span>
        <img id="img3" src="<?php echo get_bloginfo("template_directory"); ?>/images/preloader.gif" style="display:none;width:10%" />
    </h2>
    <form action="" method="post">
        <div>
		<?php
		$terms = get_terms(['taxonomy' => 'product_cat','hide_empty' => false, 'parent' => 0]);
		?>
            <span><select name="category_type" id="category_type">			
                    <option value="">Choose a Category type</option>
					<?php foreach($terms as $term){?>
                    <option value="<?php echo $term->term_id;?>"><?php echo $term->name;?></option>
					<?php }?>
                   
                </select>							

            </span>
			<?php
			$location_types = array('Left', 'Left chest', 'Right', 'Right chest', 'Front', 'Full front', 'Back',  'Full back', 'Nape', 'Lsleeve', 'RSleeve');
			?>
            <span><select name="location_type[]" id="location_type" multiple >			
                    <option value="">Choose an location type</option>
					<?php foreach($location_types as $location_type){?>
                    <option value="<?php echo $location_type;?>"><?php echo $location_type;?></option>
                    <?php }?>
                </select>							

            </span>	
            <span><a href="<?php bloginfo('url');?>/wp-admin/admin.php?page=plan-price-range-type">Refresh page for current value<a></span>
        </div>
       	
        <input type="submit" id="packageFormSubmit" name="packageFormSubmit" value="Submit for new value"  />
    </form>



</div>	
<script type="text/javascript">
    jQuery(document).ready(function () {


        jQuery("#category_type").on('change', function () {            
            jQuery('#img3').show();
            var lt = jQuery(this).val();
           if(lt){ 
			   jQuery("#location_type").html('');
				jQuery.ajax({
					url: '<?php echo get_bloginfo("url").'/wp-content/plugins/'.$dir_name; ?>/ajax/get_category_location_type.php?category_type=' + lt,
					method: 'GET',
					timeout: 8000000,
					success: function (response) {						
						if (response) {
							jQuery("#location_type").append(response);
							jQuery('#img3').hide();

						}
					}
				});
		   }


        });



    });

</script>