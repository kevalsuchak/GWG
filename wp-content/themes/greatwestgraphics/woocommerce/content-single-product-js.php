<script type="text/javascript">
    var minimum_qty = 1;
    function AddRow() {
        var rowCount = $('#tblCustomers tbody tr.mltrow').length;

        //Get the reference of the Table's TBODY element.

        var tBody = $("#tblCustomers > TBODY")[0];

        //Add Row.

        row = tBody.insertRow(-1);
        row.className = "mltrow";

<?php
$term_list = wp_get_post_terms($post->ID, 'product_cat', array('fields' => 'ids'));
if (in_array(165, $term_list) || in_array(78, $term_list)) {
    ?>
            var cell = $(row.insertCell(-1));
            cell.html('<input type="hidden" name="add_col_val_' + rowCount + '"  id="add_col_val_' + rowCount + '"><select name="print_type" id="print_type_' + rowCount + '" class="print_type" onchange="myDecoration(this.value,' + rowCount + ')"><option value="">Choose Decoration</option><option value="Print">Print</option><option value="Embroidery">Embroidery</option> </select>');
<?php } else if (in_array(167, $term_list)) { ?>
            var cell = $(row.insertCell(-1));
            cell.html('<input type="hidden" name="add_col_val_' + rowCount + '"  id="add_col_val_' + rowCount + '"><select name="print_type" id="print_type_' + rowCount + '" class="print_type" onchange="myDecoration(this.value,' + rowCount + ')"><option value="">Choose Decoration</option><option value="Embroidery">Embroidery</option> </select>');
<?php } else { ?>
            var cell = $(row.insertCell(-1));
            cell.html('<input type="hidden" name="add_col_val_' + rowCount + '"  id="add_col_val_' + rowCount + '"><select name="print_type" id="print_type_' + rowCount + '" class="print_type" onchange="myDecoration(this.value,' + rowCount + ')"><option value="">Choose Decoration</option><option value="Print">Print</option><option value="Embroidery">Embroidery</option><option value="Name">Name</option><option value="Number">Number</option> </select>');
<?php } ?>

        //Add Location cell.

        cell = $(row.insertCell(-1));

		
		
        cell.html('<table><tr><td><select name="location_type" id="location_type_' + rowCount + '" class="location_type_mlt"><option value="">Choose Location</option><?php                                 
		global $wpdb,$post;                                         
		$cat = get_the_terms($post->ID, 'product_cat' );
		foreach ($cat as $categoria) {
		if($categoria->parent == 0){
		   $top_level_cat=$categoria->term_id;
		}
		}
		
		$sql = "SELECT `location_type` FROM `gwg_cat_location_type` where `category_type`='$top_level_cat'";
		$number_of_row_arr = $wpdb->get_results($sql, ARRAY_A);
		if(count($number_of_row_arr)){
		foreach($number_of_row_arr as $val) { ?><option value="<?php echo $val['location_type']; ?>"><?php echo $val['location_type']; ?></option><?php }} else {?><option value="left_chest">Left chest</option><option value="right_chest">Right chest</option><option value="nape">Nape</option><option value="full_front">Full front</option> <option value="full_back">Full back</option><option value="lsleeve">Lsleeve</option><option value="rsleeve">Rsleeve</option><?php }?></select></td><td class="loc_width_height_' + rowCount + '"  style="display:none"><input type="number" placeholder="width"  pattern="^\d+(?:\.\d{1,2})?$"  name="width_col_val_' + rowCount + '"   id="width_col_val_' + rowCount + '"><input type="hidden" name="add_col_val_' + rowCount + '"  id="add_col_val_' + rowCount + '"></td><td class="loc_width_height_' + rowCount + '" style="display:none"><input type="number" placeholder="height"  pattern="^\d+(?:\.\d{1,2})?$"   name="height_col_val_' + rowCount + '"  id="height_col_val_' + rowCount + '"></td></tr></table>');
		
		

        //Add Color cell.

        cell = $(row.insertCell(-1));

        cell.html('<select name="number_of_colour" id="number_of_colour_' + rowCount + '" onchange="myFunction()"><option value="">Choose Colour</option><option value="1">1 Colour</option><option value="2">2 Colour</option><option value="3">3 Colour</option><option value="4">4 Colour</option>           <option value="5">5 Colour</option><option value="6">6 Colour</option><option value="7">7 Colour</option><option value="8">8 Colour</option></select>');

        //Add Button cell.

        cell = $(row.insertCell(-1));

        var btnRemove = $("<input />");
        btnRemove.attr("type", "button");
        btnRemove.attr("class", "btn");
        btnRemove.attr("onclick", "Remove(this);");
        btnRemove.val("Remove");
        cell.append(btnRemove);

        function myDecoration(val, rowC) {
            if (val == 'Print') {
                jQuery('.loc_width_height_' + rowC).hide();
                jQuery("#number_of_colour_" + rowC).removeAttr('disabled');
                return false;
            } else {
                jQuery('.loc_width_height_' + rowC).show();
                jQuery("#number_of_colour_" + rowC).attr('disabled', 'disabled');
                return false;
            }
        }
    }

    function Remove(button) {

        //Determine the reference of the Row using the Button.

        var row = $(button).closest("TR");
        if (confirm("Do you want to delete this row.")) {
            //Get the reference of the Table.

            var table = $("#tblCustomers")[0];

            //Delete the Table row using it's Index.

            table.deleteRow(row[0].rowIndex);
        }
        myFunction();
    }

    jQuery(".qty_input").keyup(function () {
        var grand_total = 0;
        var grand_qty = 0;
        var lt = jQuery('#location_type').val();
        jQuery(".trss").each(function (i) {
            var dindex = jQuery(this).attr('data-index');
            var v = 0;
            var qty = 0;
            jQuery(".row_" + dindex).each(function (i) {
                var vals = jQuery(this).val();
                var price = jQuery(this).attr('data-price');
                if (vals)
                {
                    var t = vals * price;
                    v = parseFloat(v) + parseFloat(t);
                    qty = parseInt(qty) + parseInt(vals);
                }
            });

            grand_qty = grand_qty + qty;
            var row_total = v.toFixed(2);

            grand_total = (parseFloat(grand_total) + parseFloat(row_total)).toFixed(2);

            if (grand_qty < 1) {
                jQuery(".matrix-add-to-cart-wrap").hide();
                jQuery("#total_col_price_val").text('');
                jQuery("#total_col_printing_price_val").text('');
                if (qty > 0) {
                    jQuery("#total_price_" + dindex).html('Minimum quantity #12');
                    jQuery("#total_printing_price_" + dindex).html('Please select colour');
                }
            } else
                jQuery(".matrix-add-to-cart-wrap").show();
        });


        var total_quantity = 0;
        jQuery(".qty_input").each(function () {
            var thisval = jQuery(this).val();
            if (thisval) {
                total_quantity = parseInt(total_quantity) + parseInt(thisval);
            }
        });

        jQuery("#total_col_price_qty").val(total_quantity);
        if (grand_qty >= minimum_qty) {
            var range_type = 1;
        <?php if (in_array(84, $term_list)) { ?>
                        var range_type = 2;
        <?php } ?>

            jQuery.ajax({
                url: '<?php echo get_bloginfo("template_directory"); ?>/ajax/get_markup_price.php?print_type=Print&garment_type=coloured&tcpq=' + total_quantity + '&range_type=' + range_type,
                method: 'GET',
                timeout: 80000,
                success: function (response) {
                    if (response) {
                        jQuery("#markup_price_fixed").val(response);
                        update_color_price(response);
                    }
                }
            });
        }
    });



    function update_color_price(markup_price) {
        var total_quantity = 0;
        jQuery(".qty_input").each(function () {
            var thisval = jQuery(this).val();
            if (thisval) {
                total_quantity = parseInt(total_quantity) + parseInt(thisval);
            }
        });

        jQuery("#total_col_price_qty").val(total_quantity);

        var noc = 0;
        var mdlc = jQuery('#mlt_dlc_val').val();
        mdlc = mdlc.substring(0, mdlc.length - 1);
        var mdlc_arr = mdlc.toString().split('|');
        var lt_arr = mdlc_arr[0].toString().split(',');
        noc = lt_arr[2];
        var mdlc = jQuery('#mlt_dlc_val').val();
        var tcpq = jQuery('#total_col_price_qty').val();
        if (noc > 0 && total_quantity > 0) {
            jQuery.ajax({
                url: '<?php echo get_bloginfo("template_directory"); ?>/ajax/get_colour_price.php?mlt_dlc_val=' + mdlc + '&tcpq=' + tcpq,
                method: 'GET',
                timeout: 800000,
                success: function (colour_price) {
                    if (colour_price) {
                        jQuery('#number_of_colour_price').val(colour_price);
                        jQuery("#matrix_form_table tbody tr").each(function (i) {
                            var gp = 0;
                            var row_quantity = 0;
                            var row_index = jQuery(this).attr('data-index');
                            jQuery(".row_" + row_index).each(function () {
                                var thisval = jQuery(this).val();
                                var price = jQuery(this).attr('data-price');
                                if (thisval != "") {
                                    var new_single_price = parseFloat(price) + parseFloat(colour_price);
                                    // var new_single_price = parseFloat(price);
                                    var new_total = parseFloat(new_single_price) * parseInt(thisval);
                                    var new_markup_price = parseFloat(new_total) * parseFloat(markup_price);
                                    gp = parseFloat(gp) + parseFloat(new_markup_price);
                                    row_quantity = parseInt(row_quantity) + parseInt(thisval);
                                }
                            });

                            if (tcpq >= minimum_qty && row_quantity > 0) {
                                var noc = jQuery('#number_of_colour').val();
                                var lt = jQuery('#location_type').val();
                                var mdlc = jQuery('#mlt_dlc_val').val();
                                mdlc = mdlc.substring(0, mdlc.length - 1);
                                var mdlc_arr = mdlc.toString().split('|');

                                var lp;
                                var stp = 0;
                                for (lp = 0; lp < mdlc_arr.length; lp++) {

                                    var lt_arr = mdlc_arr[lp].toString().split(',');
                                    if (lt_arr[0] == "Print") {
                                        if (lt_arr[1])
                                            var lt = lt_arr[1];
                                        else
                                            var lt = 'left_chest';


                                        if (lt_arr[2])
                                            var noc = lt_arr[2];
                                        else
                                            var noc = 1;

                                        if (lt == 'left_chest') {
                                            var prsf = 25 / tcpq;                                           
                                            var rowsf = prsf * row_quantity;
                                            var stp = parseFloat(stp) + (parseFloat(rowsf) * parseFloat(noc));
                                        } else if (lt == 'right_chest') {
                                            var prsf = 25 / tcpq;
                                            var rowsf = prsf * row_quantity;
                                            var stp = parseFloat(stp) + (parseFloat(rowsf) * parseFloat(noc));
                                        } else if (lt == 'nape') {
                                            var prsf = 25 / tcpq;
                                            var rowsf = prsf * row_quantity;
                                            var stp = parseFloat(stp) + (parseFloat(rowsf) * parseFloat(noc));
                                        } else if (lt == 'full_front') {
                                            var prsf = 30 / tcpq;
                                            var rowsf = prsf * row_quantity;
                                            var stp = parseFloat(stp) + (parseFloat(rowsf) * parseFloat(noc));
                                        } else if (lt == 'full_back') {
                                            var prsf = 30 / tcpq;
                                            var rowsf = prsf * row_quantity;
                                            var stp = parseFloat(stp) + (parseFloat(rowsf) * parseFloat(noc));
                                        } else if (lt == 'lsleeve') {
                                            var prsf = 30 / tcpq;
                                            var rowsf = prsf * row_quantity;
                                            var stp = parseFloat(stp) + (parseFloat(rowsf) * parseFloat(noc));
                                        } else if (lt == 'rsleeve') {
                                            var prsf = 30 / tcpq;
                                            var rowsf = prsf * row_quantity;
                                            var stp = parseFloat(stp) + (parseFloat(rowsf) * parseFloat(noc));
                                        }
                                    }
                                }

                                var set_price = (parseInt(row_quantity) * parseFloat(colour_price)) + parseFloat(stp);
                                var row_total_price = jQuery("#total_price_" + row_index).text();
                                var row_printing_price = parseFloat(row_total_price) + parseFloat(set_price);
                                jQuery('#total_printing_price_' + row_index).text(row_printing_price.toFixed(2));
                            } else {
                                if (row_quantity > 0)
                                    jQuery('#total_printing_price_' + row_index).text('Please select colour');
                                else
                                    jQuery('#total_printing_price_' + row_index).text('');
                            }
                        });

                    }
                }
            });

        }

        if (markup_price) {
            updatePrice(markup_price);
            jQuery('.loader_img').show();
            setTimeout(function () {
                priceChange(total_quantity);
            }, 3000);
        }
    }

    function updatePrice(mark_up) {
        var gt = 0;
        var noc = 0;

        var mdlc = jQuery('#mlt_dlc_val').val();
        mdlc = mdlc.substring(0, mdlc.length - 1);
        var mdlc_arr = mdlc.toString().split('|');
        var lt_arr = mdlc_arr[0].toString().split(',');
        noc = lt_arr[2]

        var grand_qty = 0;

        jQuery(".trss").each(function (i) {
            var dindex = jQuery(this).attr('data-index');
            var qty = 0;
            jQuery(".row_" + dindex).each(function (i) {
                var vals = jQuery(this).val();
                if (vals)
                {
                    qty = parseInt(qty) + parseInt(vals);
                }

            });

            grand_qty = grand_qty + qty;

        });


        jQuery("#matrix_form_table tbody tr").each(function (i) {
            var gp = 0;
            var row_quantity = 0;
            var row_index = jQuery(this).attr('data-index');
            jQuery(".row_" + row_index).each(function () {
                var thisval = jQuery(this).val();
                var price = jQuery(this).attr('data-price');
                if (thisval != "") {
                    var new_single_price = parseFloat(price);
                    var new_total = parseFloat(new_single_price) * parseInt(thisval);
                    var new_markup_price = parseFloat(new_total) * parseFloat(mark_up);
                    //console.log(new_single_price+'==='+new_total+'==='+new_markup_price);

                    gp = parseFloat(gp) + parseFloat(new_markup_price);
                    row_quantity = parseInt(row_quantity) + parseInt(thisval);
                }
            });



            if (grand_qty >= minimum_qty && row_quantity > 0)
                jQuery('#total_price_' + row_index).text(gp.toFixed(2));

            else {
                if (row_quantity > 0) {
                    jQuery("#total_price_" + row_index).html('Minimum quantity #12');
                    jQuery('#total_printing_price_' + row_index).text('Please select colour');
                } else {

                    jQuery('#total_price_' + row_index).text('');
                    jQuery('#total_printing_price_' + row_index).text('');
                }
            }
        });

        var n_val = 0;
        jQuery(".calc_prices").each(function () {
            var c_val = jQuery(this).text();
            if (grand_qty >= minimum_qty) {
                if (c_val != "") {
                    var s_val = n_val.toFixed(2);
                    n_val = parseFloat(n_val) + parseFloat(c_val);
                    jQuery("#total_col_price_val").text(n_val.toFixed(2));
                    jQuery("#total_col_price_fixed_val").val(n_val.toFixed(2));

                }

            } else {
                jQuery("#total_col_price_val").text('');
                jQuery("#total_col_price_fixed_val").val('');
            }

        });


        if (noc) {
            var n_val = 0;
            jQuery(".calc_printing_prices").each(function () {
                var c_val = jQuery(this).text();
                if (grand_qty >= minimum_qty) {
                    if (c_val != "") {
                        var s_val = n_val.toFixed(2);
                        n_val = parseFloat(n_val) + parseFloat(c_val);
                        jQuery("#total_col_printing_price_val").text(n_val.toFixed(2));
                        jQuery("#print_price_hidden_val").val(n_val.toFixed(2));

                    }

                } else {
                    jQuery("#total_col_price_val").text('');
                    jQuery("#total_col_price_fixed_val").val('');
                }

            });

        } else {
            jQuery("#total_col_printing_price_val").text('');
            jQuery("#print_price_hidden_val").val('');

        }
    }



    function priceChange(total_quantity) {
      
        var noc = 0;

        var mdlc = jQuery('#mlt_dlc_val').val();

        mdlc = mdlc.substring(0, mdlc.length - 1);

        var mdlc_arr = mdlc.toString().split('|');

        var lt_arr = mdlc_arr[0].toString().split(',');

        noc = lt_arr[2]

        var n_val = 0;

        jQuery(".calc_prices").each(function () {

            var c_val = jQuery(this).text();

            if (total_quantity >= minimum_qty) {

                if (c_val != "") {

                    var s_val = n_val.toFixed(2);

                    n_val = parseFloat(n_val) + parseFloat(c_val);

                    jQuery("#total_col_price_val").text(n_val.toFixed(2));

                    jQuery("#total_col_price_fixed_val").val(n_val.toFixed(2))

                }

            } else {

                jQuery("#total_col_price_val").text('');

                jQuery("#total_col_price_fixed_val").val('')

            }

        });


        if (noc) {

            var n_val = 0;

            jQuery(".calc_printing_prices").each(function () {

                var c_val = jQuery(this).text();



                if (total_quantity >= minimum_qty) {

                    if (c_val != "") {

                        var s_val = n_val.toFixed(2);

                        n_val = parseFloat(n_val) + parseFloat(c_val);

                        jQuery("#total_col_printing_price_val").text(n_val.toFixed(2));

                        jQuery("#print_price_hidden_val").val(n_val.toFixed(2));

                    }

                } else {

                    jQuery("#total_col_price_val").text('');

                    jQuery("#total_col_price_fixed_val").val('')

                }


            });

        } else {

            jQuery("#total_col_printing_price_val").text('');
            jQuery("#print_price_hidden_val").val('');

        }
        jQuery('.loader_img').hide();

    }
    
    


</script>