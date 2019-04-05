<!--Footer-->
<?php

 global $wpdb;
 $sql = "CREATE TABLE `gwg_cat_location_type`(
`id` INT( 11 ) NOT NULL  AUTO_INCREMENT ,
`category_type` INT( 10 ) NOT NULL ,
`location_type` VARCHAR( 100 ) NOT NULL ,                                 
PRIMARY KEY (  `id` )
);";

$wpdb->query($sql);

if (isset($_POST['hiddenval']) == "go") {
    $mailEmaill = $_POST['EMAIL'];
    $apiKey = '2857ba5a7b0182f854e526975410e72a-us17-test';
    $listId = 'a7876bd163-test';

    $memberId = md5(strtolower($mailEmaill));
    $dataCenter = substr($apiKey, strpos($apiKey, '-') + 1);
    $url = 'https://' . $dataCenter . '.api.mailchimp.com/3.0/lists/' . $listId . '/members/' . $memberId;

    $json = json_encode([
        'email_address' => $mailEmaill,
        'status' => 'pending'
    ]);

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_USERPWD, 'user:' . $apiKey);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json);

    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $success = "Thank you for subscribing to our 
    newsletter. Please check your email to confirm your subscription.";
}
?>
<footer>
    <div class="container">
        <div class="newsletter-wrap">
            <div class="row">
                <div class="col-md-7">
                    <h3>Newsletter</h3>
                    <p>Get the latest news on new arrivals, gifts, special offers and other discount information.</p>
                </div>
                <div class="col-md-5">
                    <div class="newsletter-field">
                        <form action="<?php global $wp;
echo home_url(add_query_arg(array(), $wp->request));
?>/#success" method="post" name="mc">                
                            <input type="email" value="" name="EMAIL" class="required email" placeholder="Enter your email" id="mce-EMAIL" required>

                            <div id="mce-responses" class="clear">
                                <div class="response" id="mce-error-response" style="display:none"></div>
                                <div class="response" id="mce-success-response">
<?php echo (isset($success) ? $success : ''); ?></div>
                            </div>    
                            <input type="hidden" name="hiddenval" value="go">
                            <input type="submit" value="Submit" name="subscribe" class="btn button" id="mc-embedded-subscribe">               
                        </form>

                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <h3>Information</h3>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'information',
                    'items_wrap' => '<ul>%3$s</ul>'
                ));
                ?>
            </div>
            <div class="col-md-3">
                <h3>Why buy from us</h3>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'why_buy',
                    'items_wrap' => '<ul>%3$s</ul>'
                ));
                ?>
            </div>
            <div class="col-md-3">
                <h3>My account</h3>
                <ul>
                    <?php if (is_user_logged_in()) { ?>
                        <li> <a href="<?php bloginfo('url') ?>/my-account" >My Account</a> </li>
                    <?php } else { ?>
                        <li> <a href="<?php bloginfo('url') ?>/my-account">Sign In</a> </li>
<?php } ?>    
                    <li><a href="<?php bloginfo('url') ?>/cart">View Cart</a></li>
                    <li><a href="<?php bloginfo('url') ?>/my-wishlist">My Wishlist</a></li>
                    <li><a href="<?php bloginfo('url') ?>/frequently-asked-questions/">FAQ</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h3>Contact us</h3>
                <address>
                    <p><i class="fa fa-map-marker-alt"></i><?php echo get_option('address'); ?></p>
                    <?php
                    $phone = str_replace("-", "", get_option('phoneno'));
                    $phone = str_replace(" ", "", $phone);
                    $phone = str_replace("(", "", $phone);
                    $phone = str_replace(")", "", $phone);
                    ?>
                    <p><i class="fa fa-phone"></i>Ph.: <a href="tel:<?php echo $phone; ?>">+1 <?php echo get_option('phoneno'); ?> </a></p>
                    <?php
                    $fax = str_replace("-", "", get_option('fax'));
                    $fax = str_replace(" ", "", $fax);
                    $fax = str_replace("(", "", $fax);
                    $fax = str_replace(")", "", $fax);
                    ?>
                    <p><i class="fa fa-print"></i>Fax:<a href="tel:<?php echo $fax; ?>"> <?php echo get_option('fax'); ?></a></p>
                    <p><i class="fa fa-envelope"></i>Email: <a href="mailto:<?php echo get_option('emailid'); ?>"><?php echo get_option('emailid'); ?></a></p>
                </address>
            </div>
        </div>
        <div class="copyright">
          <p>Copyright &copy; <?php echo date('Y');?> <span>Great West Graphics</span> . All Rights Reserved <br>Web Design by Nirvana Canada</p>
            <p class="social-icon"><a href="<?php echo get_option('facebookid'); ?>" class="fab fa-facebook-f"></a> <a href="<?php echo get_option('twitterid'); ?>" class="fab fa-twitter"></a> <a href="<?php echo get_option('linkedinid'); ?>" class="fab fa-linkedin-in"></a> <a href="<?php echo get_option('gplusid'); ?>" class="fab fa-google-plus-g"></a> </p>
        </div>
    </div>
</footer>
<a href="#" title="scroll up" class="scrollup"></a> 
<script src="<?php bloginfo('template_directory'); ?>/js/jquery.min.js"></script> 
<script src="<?php bloginfo('template_directory'); ?>/js/bootstrap.min.js"></script> 
<script src="<?php bloginfo('template_directory'); ?>/js/bootstrap-filestyle.min.js"></script> 
<script src="<?php bloginfo('template_directory'); ?>/js/jquery.flexslider.min.js"></script> 
<script src="<?php bloginfo('template_directory'); ?>/js/jquery.owl.js"></script> 
<script src="<?php bloginfo('template_directory'); ?>/js/jquery.magnific.popup.min.js"></script> 
<?php if (!is_single()) { ?>
    <script src="<?php bloginfo('template_directory'); ?>/js/jquery.selectric.min.js"></script> 
<?php } ?>
<script src="<?php bloginfo('template_directory'); ?>/js/jquery.combine.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/js/masonry.pkgd.min.js"></script>
<?php if (is_single()) { ?>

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
<?php } 

if(is_product_category() || is_shop() || is_single() || is_front_page()){?>
 <script type="text/javascript">
 jQuery(".swatch-color").click(function () {
        jQuery(".swatch-color").removeClass("active");
        jQuery(this).addClass("active");
		
	jQuery(".trss").removeClass("active-tr");
        jQuery(this).parent().parent().parent().addClass("active-tr");
		
		
     
        <?php if(is_single()){?> 
            var product_id= <?= get_the_ID()?>;  
            jQuery(".product-detail .shop_page_loader").show();
        <?php } else {?>
            var product_id= jQuery(this).attr("product-id"); 
            jQuery("#product-"+product_id+" .shop_page_loader").show();
           
        <?php } ?>
            
            
         
         
        var auto_refresh = setInterval(
        function ()
        {
            
            <?php if(is_single()){?>            
                jQuery(".product-detail .shop_page_loader").hide(); 
            <?php } else {?>                
                jQuery("#product-"+product_id+" .shop_page_loader").hide();
            <?php } ?>
       
        }, 2000);
        
         <?php if(is_single()){?> 
            jQuery(".product-detail .lazy-image .lazyFade").attr('data-src', jQuery(this).closest("tr").find(".qty_input").attr("data-src"));
            jQuery(".product-detail .lazy-image .lazyFade").attr('src', jQuery(this).closest("tr").find(".qty_input").attr("data-src")); 
            jQuery(".product-detail .lazy-image .lazyFade").attr('data-src', jQuery(this).attr("data-src"));
            jQuery(".product-detail .lazy-image .lazyFade").attr('src', jQuery(this).attr("data-src")); 
         <?php } else {?>
             
             var color_value= jQuery(this).attr("data-value"); 
			jQuery.ajax({
                url: '<?php echo get_bloginfo("template_directory"); ?>/ajax/get_color_img.php?product_id='+product_id+'&color_type='+color_value,
                method: 'GET',
                timeout: 80000,
                success: function (response) {					
                    if (response) {
                         jQuery("#product-"+product_id+" .lazy-image .lazyFade").attr('data-src', response);
						 jQuery("#product-"+product_id+" .lazy-image .lazyFade").attr('src', response);
                    }
                }
            });             
             
            //jQuery("#product-"+product_id+" .lazy-image .lazyFade").attr('data-src', jQuery(this).attr("data-src"));
           // jQuery("#product-"+product_id+" .lazy-image .lazyFade").attr('src', jQuery(this).attr("data-src"));
         <?php }?>    
      
    });
    
     <?php if(is_single()){?> 
        jQuery(".related-styles .swatch-color").click(function () {
            var product_id= jQuery(this).attr("product-id"); 
            jQuery("#product-single-"+product_id+" .shop_page_loader").show();

            var auto_refresh = setInterval(
            function ()
            {             
              jQuery("#product-single-"+product_id+" .shop_page_loader").hide();
            }, 2000);  
              
             var color_value= jQuery(this).attr("data-value"); 
            jQuery.ajax({
                url: '<?php echo get_bloginfo("template_directory"); ?>/ajax/get_color_img.php?product_id='+product_id+'&color_type='+color_value,
                method: 'GET',
                timeout: 80000,
                success: function (response) {					
                    if (response) {
                         jQuery("#product-single-"+product_id+" .lazy-image .lazyFade").attr('data-src', response);
			 jQuery("#product-single-"+product_id+" .lazy-image .lazyFade").attr('src', response);
                    }
                }
            });   
        });
     <?php }?> 
    
 </script>	
	
<?php 
}

?>
<?php wp_footer(); ?>
</body>
</html>
