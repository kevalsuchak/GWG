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
                        <form action="<?php
global $wp;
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
                        <li><a href="<?php bloginfo('url') ?>/my-account" >My Account</a> </li>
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
            <p>Copyright &copy; <?php echo date('Y'); ?> <span>Great West Graphics</span> . All Rights Reserved <br>Web Design by Nirvana Canada</p>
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
<?php
if (is_single()) {
    require_once 'single-js.php';
}

if (is_product_category() || is_shop() || is_single() || is_front_page()) {
    ?>
    <script type="text/javascript">
        jQuery(".swatch-color").click(function () {
            jQuery(".swatch-color").removeClass("active");
            jQuery(this).addClass("active");

            jQuery(".trss").removeClass("active-tr");
            jQuery(this).parent().parent().parent().addClass("active-tr");

            <?php if (is_single()) { ?>
                var product_id = <?= get_the_ID() ?>;
                jQuery(".product-detail .shop_page_loader").show();
            <?php } else { ?>
                var product_id = jQuery(this).attr("product-id");
                jQuery("#product-" + product_id + " .shop_page_loader").show();

            <?php } ?>

            var auto_refresh = setInterval(
                function ()
                {

                <?php if (is_single()) { ?>
                    jQuery(".product-detail .shop_page_loader").hide();
                <?php } else { ?>
                    jQuery("#product-" + product_id + " .shop_page_loader").hide();
                <?php } ?>

                }, 2000);

            <?php if (is_single()) { ?>
                        jQuery(".product-detail .lazy-image .lazyFade").attr('data-src', jQuery(this).closest("tr").find(".qty_input").attr("data-src"));
                        jQuery(".product-detail .lazy-image .lazyFade").attr('src', jQuery(this).closest("tr").find(".qty_input").attr("data-src"));
                       
                       
                       var color_value = jQuery(this).attr("data-value");
                        jQuery.ajax({
                            url: '<?php echo get_bloginfo("template_directory"); ?>/ajax/get_color_img.php?product_id=' + product_id + '&color_type=' + color_value,
                            method: 'GET',
                            timeout: 80000,
                            success: function (response) {
                                if (response) {
                                    jQuery(".product-detail .lazy-image .lazyFade").attr('xoriginal', response);
                                    jQuery(".product-detail .lazy-image .lazyFade").attr('src', response);
                                }
                            }
                        });
                       
            <?php } else { ?>

                var color_value = jQuery(this).attr("data-value");
                jQuery.ajax({
                    url: '<?php echo get_bloginfo("template_directory"); ?>/ajax/get_color_img.php?product_id=' + product_id + '&color_type=' + color_value,
                    method: 'GET',
                    timeout: 80000,
                    success: function (response) {
                        if (response) {
                            jQuery("#product-" + product_id + " .lazy-image .lazyFade").attr('data-src', response);
                            jQuery("#product-" + product_id + " .lazy-image .lazyFade").attr('src', response);
                        }
                    }
                });

               
    <?php } ?>

        });

    <?php if (is_single()) { ?>
            jQuery(".related-styles .swatch-color").click(function () {
                var product_id = jQuery(this).attr("product-id");
                jQuery("#product-single-" + product_id + " .shop_page_loader").show();

                var auto_refresh = setInterval(
                        function ()
                        {
                            jQuery("#product-single-" + product_id + " .shop_page_loader").hide();
                        }, 2000);

                var color_value = jQuery(this).attr("data-value");
                jQuery.ajax({
                    url: '<?php echo get_bloginfo("template_directory"); ?>/ajax/get_color_img.php?product_id=' + product_id + '&color_type=' + color_value,
                    method: 'GET',
                    timeout: 80000,
                    success: function (response) {
                        if (response) {
                            jQuery("#product-single-" + product_id + " .lazy-image .lazyFade").attr('data-src', response);
                            jQuery("#product-single-" + product_id + " .lazy-image .lazyFade").attr('src', response);
                        }
                    }
                });
            });
    <?php } ?>

    </script>	

    <?php
}
?>
<?php wp_footer(); ?>
</body>
</html>