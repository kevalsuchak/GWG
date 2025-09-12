<!DOCTYPE html>

<?php if((is_product() || is_cart())) {?>
<html <?php language_attributes(); ?>   >
<?php } else {?>
<html <?php language_attributes(); ?> >
<?php } ?>


<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0" />
    <link rel="shortcut icon" href="<?php bloginfo('template_directory');?>/images/favicon.ico" type="image/x-icon">
    <!--Fonts-->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,400i,500,600,700,700i,900" rel="stylesheet">
    <link rel="stylesheet" href="<?php bloginfo('template_directory');?>/css/style.css" />
	
	<span itemprop="reviewRating" itemscope itemtype="http://schema.org/Rating">
	<meta itemprop="ratingValue" content="4" />
	<meta itemprop="bestRating" content="5" />
</span>
<style>


/* accordion css */
.custom_accordion{
    border: 1px solid #e1e1e1;
    border-radius: 5px;
}
.custom_accordion .accordion_title {
	    background-color: #e1e1e1;
    color: #000000;
    border-radius: 5px;
    padding: 10px 15px;
    font-weight: bold;
}

.custom_accordion .accordion_dis {
    padding-left: 5px;
}
    </style>
<?php if(is_product()) { /*?>
<script>
//////////F12 disable code////////////////////////
document.onkeypress = function (event) {
event = (event || window.event);
if (event.keyCode == 123) {
//alert('No F-12');
return false;
}
}
document.onmousedown = function (event) {
event = (event || window.event);
if (event.keyCode == 123) {
//alert('No F-keys');
return false;
}
}
document.onkeydown = function (event) {
event = (event || window.event);
if (event.keyCode == 123) {
//alert('No F-keys');
return false;
}
}
/////////////////////end///////////////////////
//Disable right click script
//visit http://www.rainbow.arch.scriptmania.com/scripts/
var message="Sorry, right-click has been disabled";
///////////////////////////////////
function clickIE() {if (document.all) {(message);return false;}}
function clickNS(e) {if
(document.layers||(document.getElementById&&!document.all)) {
if (e.which==2||e.which==3) {(message);return false;}}}
if (document.layers)
{document.captureEvents(Event.MOUSEDOWN);document.onmousedown=clickNS;}
else{document.onmouseup=clickNS;document.oncontextmenu=clickIE;}
document.oncontextmenu=new Function("return false")
//
function disableCtrlKeyCombination(e)
{
//list all CTRL + key combinations you want to disable
var forbiddenKeys = new Array('a', 'n', 'c', 'x', 'v', 'j' , 'w');
var key;
var isCtrl;
if(window.event)
{
key = window.event.keyCode;     //IE
if(window.event.ctrlKey)
isCtrl = true;
else
isCtrl = false;
}
else
{
key = e.which;     //firefox
if(e.ctrlKey)
isCtrl = true;
else
isCtrl = false;
}
//if ctrl is pressed check if other key is in forbidenKeys array
if(isCtrl)
{
for(i=0; i<forbiddenKeys.length; i++)
{
//case-insensitive comparation
if(forbiddenKeys[i].toLowerCase() == String.fromCharCode(key).toLowerCase())
{
alert('Key combination CTRL + '+String.fromCharCode(key) +' has been disabled.');
return false;
}
}
}
return true;
}
</script>
<?php */ }?>
  

    <?php wp_head(); ?>
	
	<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-0M446YCNS9"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-0M446YCNS9');
</script>
	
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
                <p class="free-delivery"><span><?php echo get_option('top_header_msg'); ?></span></p>
                <div class="top-right">
                    <div class="top-phn"><a href="tel:6043213285"><i class="fal fa-phone-volume"></i> +1 (604) 321-3285
                        </a></div>
                </div>
            </div>
        </div>
        <div class="middle-head">
            <div class="container">
                <!--Logo-->
				<?php // echo esc_url( wp_get_attachment_image_src( get_theme_mod( 'custom_logo' ), 'full' )[0] );  ?>
                <div class="logo"><a href="<?php bloginfo('url');?>"><img
                            src="<?php bloginfo('template_directory');?>/images/logo.png" width="104" height="99"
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
					
					<?php if ( is_user_logged_in() )
			{
			$current_user = wp_get_current_user(); 
			echo '<a class="myaccount" href="https://www.greatwestgraphics.com/my-account/customer-logout/"> <span class="text-label">Welcome! <br/>' . $current_user->user_firstname .'&nbsp;'.$current_user->user_lastname.' </span><em class="customized"><i class="fa fa-sign-out"></i><br/>Logout</em></a>';
					} else { ?>
          <a href="<?php bloginfo('url') ?>/my-account/" class="myaccount"><span class="text-label">My
                                Account</span><i class="fa fa-user-circle"></i></a>
			<?php } ?>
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
<!-- 					<ul class="nav">
					<li><a href="#"><img src="https://www.greatwestgraphics.com/wp-content/uploads/2021/03/images1-19x19.jpg" class="menu-image menu-image-title-after" alt="" width="21" height="19"><span class="menu-image-title-after menu-image-title">My account</span></a>
<?php if(is_user_logged_in()) { echo '<ul class="">'?>
                               <?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
                                            <li class="<?php echo wc_get_account_menu_item_classes( $endpoint ); ?>">
                                                <a
                                                    href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>"><?php echo esc_html( $label ); ?></a>
                                            </li>
                                            <?php endforeach; ?>
<?php echo "</ul>"; }?>					
					</li>						
                    </ul> 					 -->
                </nav>
            </div>
            <!--Nav End-->
        </div>
    </header>
    <!--Header End-->