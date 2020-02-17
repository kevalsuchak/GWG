<!DOCTYPE html>

<?php if((is_product() || is_cart())) {?>
<html <?php language_attributes(); ?> oncontextmenu="return false" class="no-js no-svg">
<?php } else {?>
<html <?php language_attributes(); ?> class="no-js no-svg">
<?php } ?>


<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0" />
    <link rel="shortcut icon" href="<?php bloginfo('template_directory');?>/images/favicon.ico" type="image/x-icon">
    <!--Fonts-->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,400i,500,600,700,700i,900" rel="stylesheet">
    <link rel="stylesheet" href="<?php bloginfo('template_directory');?>/css/style.css" />

    <?php if((is_product() || is_cart())) {?>
    <script language="JavaScript">
    window.onload = function() {
        document.addEventListener("contextmenu", function(e) {
            e.preventDefault();
        }, false);
        document.addEventListener("keydown", function(e) {
            //document.onkeydown = function(e) {
            // "I" key
            if (e.ctrlKey && e.shiftKey && e.keyCode == 73) {
                disabledEvent(e);
            }
            // "J" key
            if (e.ctrlKey && e.shiftKey && e.keyCode == 74) {
                disabledEvent(e);
            }
            // "S" key + macOS
            if (e.keyCode == 83 && (navigator.platform.match("Mac") ? e.metaKey : e.ctrlKey)) {
                disabledEvent(e);
            }
            // "U" key
            if (e.ctrlKey && e.keyCode == 85) {
                disabledEvent(e);
            }
            // "F12" key
            if (event.keyCode == 123) {
                disabledEvent(e);
            }
        }, false);

        function disabledEvent(e) {
            if (e.stopPropagation) {
                e.stopPropagation();
            } else if (window.event) {
                window.event.cancelBubble = true;
            }
            e.preventDefault();
            return false;
        }
    }
    //edit: removed ";" from last "}" because of javascript error
    </script>
    <?php } ?>



    <?php wp_head(); ?>
    <!--Css-->
    <link rel="stylesheet" href="<?php bloginfo('template_directory');?>/css/custom-woocommerce.css" />
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-144591706-1"></script>
    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'UA-144591706-1');
    </script>

    <!-- Global site tag (gtag.js) - Google Ads: 1036648786 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-1036648786"></script>
    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'AW-1036648786');
    </script>
    <?php if(is_page('thank-you')) {?>
    <!-- Event snippet for Sales conversion page -->
    <script>
    gtag('event', 'conversion', {
        'send_to': 'AW-1036648786/M2ILCKD8mJUBENKCqO4D',
        'transaction_id': ''
    });
    </script>

    <!-- Facebook Pixel Code -->
    <script>
    ! function(f, b, e, v, n, t, s) {
        if (f.fbq) return;
        n = f.fbq = function() {
            n.callMethod ?
                n.callMethod.apply(n, arguments) : n.queue.push(arguments)
        };
        if (!f._fbq) f._fbq = n;
        n.push = n;
        n.loaded = !0;
        n.version = '2.0';
        n.queue = [];
        t = b.createElement(e);
        t.async = !0;
        t.src = v;
        s = b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t, s)
    }(window, document, 'script',
        'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '260456221430711');
    fbq('track', 'PageView');
    fbq('track', 'Lead');
    </script>
    <noscript>
        <img height="1" width="1" src="https://www.facebook.com/tr?id=260456221430711&ev=PageView
&noscript=1" />
    </noscript>
    <!-- End Facebook Pixel Code -->

    <?php } else{?>
    <!-- Facebook Pixel Code -->
    <script>
    ! function(f, b, e, v, n, t, s) {
        if (f.fbq) return;
        n = f.fbq = function() {
            n.callMethod ?
                n.callMethod.apply(n, arguments) : n.queue.push(arguments)
        };
        if (!f._fbq) f._fbq = n;
        n.push = n;
        n.loaded = !0;
        n.version = '2.0';
        n.queue = [];
        t = b.createElement(e);
        t.async = !0;
        t.src = v;
        s = b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t, s)
    }(window, document, 'script',
        'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '260456221430711');
    fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" src="https://www.facebook.com/tr?id=260456221430711&ev=PageView
&noscript=1" />
    </noscript>
    <!-- End Facebook Pixel Code -->

    <?php }?>
    <script type="text/javascript">
    document.addEventListener('wpcf7mailsent', function(event) {
        location = '<?php echo get_bloginfo('
        url ');?>/thank-you/';
    }, false);
    </script>
    <?php if(is_front_page()) {?>
    <meta name="google-site-verification" content="RBCZJo_lUARxdHbTv9O9vd8Ri6fwrOJsrtRIBJnjwQc" />
    <?php }?>
</head>

<body <?php body_class(); ?>>
    <!--Header Start-->
    <header>
        <div class="top-head">
            <div class="container">
                <p class="free-delivery"><span><?php echo get_option('top_header_msg'); ?></span> Flat 30% Off. Use Code: <strong>GWG30</strong></p>
                <div class="top-right">
                    <div class="top-phn"><a href="tel:6043213285"><i class="fal fa-phone-volume"></i> +1 (604) 321-3285
                        </a></div>
                </div>
            </div>
        </div>
        <div class="middle-head">
            <div class="container">
                <!--Logo-->
                <div class="logo"><a href="<?php bloginfo('url');?>"><img
                            src="<?php bloginfo('template_directory');?>/images/logo.png" width="174" height="101"
                            alt="Custom Screen Printing North Vancouver"></a></div>
                <!--Logo End-->

                <!--Nav Trigger--><span class="nav-trigger"><span></span></span>
                <!--Nav Trigger End-->
                <div class="middle-right">


                    <div class="search-middle"> <span class="search-triger search-icon"><i
                                class="fal fa-search"></i></span>
                        <!--Search-->
                        <div class="searchBox search-wrap"> <?php echo do_shortcode('[yith_woocommerce_ajax_search]');?>
                        </div>
                        <!--Search End-->
                    </div>


                    <div class="cart-account">
                        <a href="<?php bloginfo('url') ?>/my-account" class="myaccount"><span class="text-label">My
                                Account</span><i class="fa fa-user-circle"></i></a>
                        <a href="<?php bloginfo('url') ?>/cart" class="cart-bag"><span class="text-label">Cart</span><i
                                class="fa fa-shopping-cart"></i> <span class="count"><?php 
ob_start();
global $woocommerce;
$cart_contents_count = $woocommerce->cart->cart_contents_count;
$cart_contents = sprintf(_n('( %d )', '( %d )', $cart_contents_count, 'your-theme-slug'), $cart_contents_count);
$cart_total = $woocommerce->cart->get_cart_total();		

echo $cart_contents_count;

?></span></a>
                    </div>


                </div>
            </div>
        </div>
        <div class="nav-wrap">
            <div class="container">

                <!--Nav Start-->
                <nav id="push_sidebar">
                    <?php
                            wp_nav_menu(array(
                                'theme_location' => 'top',
                                'items_wrap' => '<ul class="nav">%3$s</ul>'
                            ));
                            ?>
                </nav>
            </div>
            <!--Nav End-->
        </div>
    </header>
    <!--Header End-->