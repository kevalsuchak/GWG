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
<?php wp_head();?>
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
					<ul class="nav">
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
                    </ul> 					
                </nav>
            </div>
            <!--Nav End-->
        </div>
    </header>
    <!--Header End-->