<?php
/*
  Template Name: Home
 *  */
?>
<!--Main Banner-->
<?php get_header(); ?>


<section class="main-banner margin-top">
    <ul class="slides">
        <?php
        $args = array('post_type' => 'slider', 'posts_per_page' => 10, 'order' => 'ASC');
        $banner = new WP_Query($args);
        $count = 1;
        while ($banner->have_posts()) : $banner->the_post();
            $image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'full');
            if(get_the_excerpt())
                $url = get_the_excerpt();
            else
                $url = get_bloginfo('url').'/browse-your-category/';    
            ?>
        <li><a href="<?php echo $url?>"> <img src="<?php echo $image[0]; ?>" width="1349"
                    height="534"
                    alt="<?php if(get_post_meta(get_post_thumbnail_id($post->ID), '_wp_attachment_image_alt', true)) echo get_post_meta(get_post_thumbnail_id($post->ID), '_wp_attachment_image_alt', true); else the_title(); ?>">
            </a>
            <!-- 
                <div class="vertical">
                  <div class="vertical-in">
                    <div class="vertical-text">
                      <div class="container">
                        <div class="description">
                        
                <?php if ($count == 1) { ?>
                                                      <h1 class="heading"><?php the_title(); ?></h1>
                <?php } else { ?>
                                                      <div class="small-heading"><?php the_title(); ?></div>
                <?php } ?>	
                        
                          <a href="#" class="btn">See our Products</a> </div>
                      </div>
                    </div>
                  </div>
                </div>  -->
        </li>
        <?php $count++;
        endwhile;
        wp_reset_query(); ?>
    </ul>
</section>

<section class="category-wrap">
    <div class="container">
        <h2>Top Category <br>
            for <strong>Custom Printing</strong></h2>
        <div class="col-5-slider owl-carousel">
            <?php
        $taxonomy = 'product_cat';
        $tax_terms = get_terms($taxonomy, array( 'parent' => 0, 'include' => array(77,84, 167,1051, 1053,1063,1064), 'orderby'=>'ID', 'order'=>'ASC' ) );        
            foreach ($tax_terms as $tax_term) { ?>
            <div class="category-box"> <a
                    href="<?php echo esc_url( get_term_link( $tax_term, $tax_term->taxonomy ) );?>">
                    <div class="lazy-image">
                        <?php              
                        $image_id = get_term_meta( $tax_term->term_id, 'thumbnail_id', true );
                        $image_data = wp_get_attachment_image_src( $image_id, 'full' );

                        $thumbnail_id = get_woocommerce_term_meta($tax_term->term_id, 'thumbnail_id', true); 

                        if(get_post_meta($thumbnail_id, '_wp_attachment_image_alt', TRUE))
                            $alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', TRUE);
                        else
                            $alt = $tax_term->name;


                        if($image_data[0]){
                        ?>
                        <img data-src="<?php echo $image_data[0]; ?>"
                            src="<?php bloginfo('template_directory')?>/images/loader.png" width="1" height="1"
                            alt="<?php echo $alt;?>" class="owl-lazy">
                        <?php } else {?>
                        <img data-src="<?php bloginfo('template_directory'); ?>/images/T-Shirts.jpg"
                            src="<?php bloginfo('template_directory'); ?>/images/loader.png" width="1" height="1"
                            alt="<?php echo $alt;?>" class="owl-lazy">
                        <?php }?>

                    </div>
                    <div class="description">
                        <h3><?php echo $tax_term->name; ?></h3>
                    </div>
                </a> </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php
$fields = CFS()->get('promotion_banner');
if (count($fields)) {
    ?>
<!--Offers-->
<section class="offers-wrap">
    <div class="container">
        <div class="offers-slider owl-carousel">
            <?php
                $count = 0;
                foreach ($fields as $field) {  
                                 
                    if ($field['title']) {
                        ?>
            <div class="offers-box"> <a href="<?php echo $field['url']; ?>">
            <?php 
                    
                    $img_id = $field['image'];
                    $imgurl = wp_get_attachment_image_src($img_id,'full');                   
                    if(get_post_meta($img_id, '_wp_attachment_image_alt', TRUE))
                        $alt = get_post_meta($img_id, '_wp_attachment_image_alt', TRUE);
                    else
                        $alt = $field['title'];

                    ?>
                    <?php if ($count % 2 == 0) { ?>
                    <div class="description">
                        <h3><?php echo $field['title']; ?></h3>
                        <p><?php echo $field['description']; ?></p>
                    </div>
                    
                    <div class="lazy-image"> <img data-src="<?php echo $imgurl[0]; ?>"
                            src="<?php bloginfo('template_directory'); ?>/images/loader.png" width="1" height="1"
                            alt="<?php echo $alt;?>" class="owl-lazy"> </div>

                    <?php 
                
                    } else { ?>
                    <div class="lazy-image"> <img data-src="<?php echo $imgurl[0]; ?>"
                            src="<?php bloginfo('template_directory'); ?>/images/loader.png" width="1" height="1"
                            alt="<?php echo $alt;?>" class="owl-lazy"> </div>
                    <div class="description">
                        <h3><?php echo $field['title']; ?></h3>
                        <p><?php echo $field['description']; ?></p>
                    </div>

                    <?php } ?>
                </a> </div>
            <?php } $count++;
    } ?>

        </div>
    </div>
</section>
<!--Offers End-->
<?php } ?>
<!--Category-->


<!--Addition info-->

<?php
$fields = CFS()->get('services');
if (count($fields)) {
    ?>

<section class="addition-info">
    <div class="container">
        <div class="allbox">
            <?php
                $count = 0;
                foreach ($fields as $field) {
                if ($field['title']) {
                    ?>
            <div class="box">
                <?php if ($field['image']) { 
                     $img_id = $field['image'];
                     $imgurl = wp_get_attachment_image_src($img_id,'full');                   
                         if(get_post_meta($img_id, '_wp_attachment_image_alt', TRUE))
                             $alt = get_post_meta($img_id, '_wp_attachment_image_alt', TRUE);
                         else
                             $alt = $field['title'];
                    
                    
                    ?>
                <p class="icon"><img src="<?php echo $imgurl[0]; ?>" width="60" height="58"
                        alt="<?php echo $alt; ?>"></p> <?php } ?>
                <h3><?php echo $field['title']; ?></h3>
                <p><?php echo $field['description']; ?></p>
            </div>
            <?php }
                } ?>
        </div>
    </div>
</section>
<?php } ?>

<div class="related-styles Featured text-center">
    <div class="container">
        <h2>Featured <strong>Products</strong></h2>

        <div class="col-4-slider owl-carousel">

            <?php
        $args = array(
           'post_type' => 'product',
           'posts_per_page' => 6,
           'tax_query' => array(
              array(
                'taxonomy' => 'product_visibility',
                'field' => 'name',
                'terms' => 'featured',
                   ),
           ),
        );
        $loop = new WP_Query( $args );
        if ( $loop->have_posts() ) {
           while ( $loop->have_posts() ) : $loop->the_post();
              wc_get_template_part( 'content', 'product' );
           endwhile;
        } else {
        echo __( 'No products found' );
        }
        wp_reset_postdata();

        ?>

        </div>
    </div>
</div>

<!--Custom Printing -->
<?php if(CFS()->get('custom_printing_title')) {?>
<section class="custom-printing">
    <div class="container">
        <h3> <?php echo CFS()->get('custom_printing_title'); ?></h3>
        <?php if(CFS()->get('custom_printing_image')) {
             $img_id = CFS()->get('custom_printing_image');
             $imgurl = wp_get_attachment_image_src($img_id,'full');                   
                 if(get_post_meta($img_id, '_wp_attachment_image_alt', TRUE))
                     $alt = get_post_meta($img_id, '_wp_attachment_image_alt', TRUE);
                 else
                     $alt = CFS()->get('custom_printing_title');
            
            ?>
        <img src="<?php echo $imgurl[0]; ?>" width="356" height="234"
            alt="<?php echo $alt; ?>" />
        <?php }?>
        <?php echo CFS()->get('custom_printing_description'); ?>
        <p><a href="<?php echo CFS()->get('custom_printing_url'); ?>" class="btn">Get A Quote</a></p>

        <div class="clearfix"> </div>
        <?php the_content();?>

    </div>
</section>
<?php } ?>

<!--Customers Testimonials-->
<section class="testimonials">
    <div class="container">
        <h3>Our Customers <strong>Love Us</strong></h3>
        <div class="reviews-slider owl-carousel">
            <div class="reviews-box">
                <div class="equal-box">

                    <p>Good fast turnover and good quality product</p>
                </div>
                <p class="name">Nabil Khan, 2 years ago</p>
            </div>
            <div class="reviews-box">
                <div class="equal-box">


                    <p>Good quality of work, better services and main thing is that they done work in given time period
                    </p>
                </div>
                <p class="name">Singh saini, a year ago</p>
            </div>
            <div class="reviews-box">
                <div class="equal-box">

                    <p>Great customer service, ordered custom merchandise with no hassle, and received quickly.</p>
                </div>
                <p class="name">Ahuja, 3 months ago</p>
            </div>
        </div>
    </div>
</section>

<!--Our clients-->
<?php
$fields = CFS()->get('our_clients');
if (count($fields)) {
    ?>
<section class="our-clients">
    <div class="container">
        <div class="client-wrap">
            <h3>Our clients.</h3>
            <div class="client-slider owl-carousel">
                <?php
                $count = 0;
                foreach ($fields as $field) {
                if ($field['image']) {

                    $img_id = $field['image'];
                    $imgurl = wp_get_attachment_image_src($img_id,'full');                   
                    if(get_post_meta($img_id, '_wp_attachment_image_alt', TRUE))
                        $alt = get_post_meta($img_id, '_wp_attachment_image_alt', TRUE);
                    

                    ?>

                <div class="client-box">
                    <div class="lazy-image"> <img data-src="<?php echo $imgurl[0];?>"
                            src="<?php bloginfo('template_directory'); ?>/images/loader.png" width="1" height="1"
                            alt="<?php echo $alt;?>" class="owl-lazy"> </div>
                </div>
                <?php }} ?>
            </div>
        </div>
    </div>
</section>
<?php } ?>

<?php get_footer(); ?>