<script src="<?php bloginfo('template_directory'); ?>/js/xzoom.min.js"></script>
<script type="text/javascript">    


        function myDecoration(val,rowCount) {
                
                if (val=='Print'){                                    
                    jQuery('.loc_width_height_'+rowCount).hide(); 
                    jQuery("#number_of_colour_"+rowCount).removeAttr('disabled');
                    return false;
                }else {
                    jQuery('.loc_width_height_'+rowCount).show();   
                    jQuery("#number_of_colour_"+rowCount).attr('disabled','disabled');
                    return false;
                }
        }
       
       
        function myFunction(){ 
           
         
                var mlt_dec = '';
                var mlt_loc = '';
                var mlt_clr = '';
                var mlt_dlc = '';               
               jQuery(".mltrow").each(function (i) {                   
                    mlt_dec = jQuery("#print_type_"+i).val() + ',';                    
                    jQuery('#print_type_multiple').val(mlt_dec);
                    
                    mlt_loc = jQuery("#location_type_"+i).val() + ',';                    
                    jQuery('#location_type_multiple').val(mlt_loc);
                    
                    mlt_clr = jQuery("#number_of_colour_"+i).val() + ',';                    
                    jQuery('#number_of_colour_multiple').val(mlt_clr);
                    
                    mlt_dlc= mlt_dec + mlt_loc + mlt_clr; 
                    
                   jQuery('#add_col_val_'+i).val(mlt_dlc);
                    
                });
                
                var row_add_val = '';
                var row_sigle_val = '';
                jQuery(".mltrow").each(function (i) {                   
                    row_sigle_val = jQuery('#add_col_val_'+i).val();
                    row_add_val = row_add_val + row_sigle_val + "|";                    
                });
                 jQuery('#mlt_dlc_val').val(row_add_val);  
                 
                var markup_price = jQuery("#markup_price_fixed").val();
                if(markup_price>0)
                update_color_price(markup_price); 
        };
        
        
        
        jQuery(".qty_input").keyup(function () {

            var mlt_dec = '';
            var mlt_loc = '';
            var mlt_wcl = '';
            var mlt_clr = '';
            var mlt_hcv = '';
            var mlt_dlc = '';
            jQuery(".mltrow").each(function (i) {
                
                mlt_dec = jQuery("#print_type_" + i).val() + ',';               
                jQuery('#print_type_multiple').val(mlt_dec);

                
                mlt_loc = jQuery("#location_type_" + i).val() + ',';

                if (mlt_loc != 'undefined')
                    jQuery('#location_type_multiple').val(mlt_loc);

                mlt_wcl = jQuery("#width_col_val_" + i).val() + ',';

                if (mlt_wcl != 'undefined')
                    jQuery('#location_type_multiple').val(mlt_wcl);

                mlt_clr = jQuery("#number_of_colour_" + i).val() + ',';
                if (mlt_clr != 'undefined')
                    jQuery('#number_of_colour_multiple').val(mlt_clr);


                mlt_hcv = jQuery("#height_col_val_" + i).val() + ',';
                if (mlt_hcv != 'undefined')
                    jQuery('#location_type_multiple').val(mlt_hcv);

                if(jQuery("#location_type_" + i).val()){ 
                    if (mlt_dec == 'Print,')
                        mlt_dlc = mlt_dec + mlt_loc + mlt_clr;
                    else {                  

                        if(mlt_wcl && mlt_hcv){
                        var sqr_val = parseFloat(mlt_wcl) * parseFloat(mlt_hcv);

                        if(sqr_val<6){
                             jQuery("#width_col_val_" + i).css({"background-color" : "red!important"});   
                             jQuery("#width_col_val_" + i).focus();                                                      
                              return false;
                        }
                            mlt_dlc = mlt_dec + mlt_loc + sqr_val;
                        }

                    }
                }
             
               
               

                jQuery('#add_col_val_' + i).val(mlt_dlc);

            });

            var row_add_val = '';
            var row_sigle_val = '';
            jQuery(".mltrow").each(function (i) {
                row_sigle_val = jQuery('#add_col_val_' + i).val();
                row_add_val = row_add_val + row_sigle_val + "|";
            });
            jQuery('#mlt_dlc_val').val(row_add_val);

            var markup_price = jQuery("#markup_price_fixed").val();
            if (markup_price > 0)
                update_color_price(markup_price);
        });


          // validation for number and decimal only
                jQuery(document).on('keypress', 'input[pattern]', function (event) {
                    return isNumber(event, this)
                });
                

                function isNumber(evt, element) {
                 
                    var charCode = (evt.which) ? evt.which : event.keyCode;
                   
                        if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode != 46)
                            return false;
                        else {  
                            var len = jQuery('input[pattern]').val().length;
                            var index = jQuery('input[pattern]').val().indexOf('.');                            
                            if (index > 0 && charCode == 46) {                             
                              return false;
                            }
                            if (index > 0) {
                                var charAfterdot = (len + 1) - index;
                                if (charAfterdot > 3) {
                                    return false;
                                }
                            }
                        }

                    var mlt_dec = '';
                    var mlt_loc = '';
                    var mlt_wcl = '';
                    var mlt_clr = '';
                    var mlt_hcv = '';
                    var mlt_dlc = '';
                    
                    
                    jQuery(".mltrow").each(function (i) {
                      
                        mlt_dec = jQuery("#print_type_" + i).val() + ',';
                        jQuery('#print_type_multiple').val(mlt_dec);


                        mlt_loc = jQuery("#location_type_" + i).val() + ',';

                        if(mlt_loc != 'undefined')
                            jQuery('#location_type_multiple').val(mlt_loc);
                             
                            
                        if(jQuery("#width_col_val_" + i).val() && jQuery("#height_col_val_" + i).val()){
                             var sqr_val = parseFloat(jQuery("#width_col_val_" + i).val()) * parseFloat(jQuery("#height_col_val_" + i).val());
                           
                             if(sqr_val<6){
                                  jQuery('#tblCustomers').find('tr:last td:first').html('<p style="color:red">Minimum area should be 6 sq inches.</p>');                       
                                  jQuery("#height_col_val_" + i).focus();                                                      
                                   return false;
                             } else
                                   jQuery('#tblCustomers').find('tr:last td:first').html('');

                         }

                    

                        mlt_wcl = jQuery("#width_col_val_" + i).val() + ',';                       
                        if (mlt_wcl != 'undefined')
                            jQuery('#location_type_multiple').val(mlt_wcl);

                        mlt_clr = jQuery("#number_of_colour_" + i).val() + ',';
                        if (mlt_clr)
                            jQuery('#number_of_colour_multiple').val(mlt_clr);


                        mlt_hcv = jQuery("#height_col_val_" + i).val() + ',';
                        if (mlt_hcv)
                            jQuery('#location_type_multiple').val(mlt_hcv);


                       

                        if (mlt_dec == 'Print,')
                            mlt_dlc = mlt_dec + mlt_loc + mlt_clr;
                        else                             
                            mlt_dlc = mlt_dec + mlt_loc + sqr_val;
                          

                        jQuery('#add_col_val_' + i).val(mlt_dlc);

                    });

                    var row_add_val = '';
                    var row_sigle_val = '';
                    jQuery(".mltrow").each(function (i) {
                        row_sigle_val = jQuery('#add_col_val_' + i).val();
                        row_add_val = row_add_val + row_sigle_val + "|";
                    });
                    jQuery('#mlt_dlc_val').val(row_add_val);

                    var markup_price = jQuery("#markup_price_fixed").val();
                    if (markup_price > 0)
                        update_color_price(markup_price);
                    
                    
                }

               


</script>
