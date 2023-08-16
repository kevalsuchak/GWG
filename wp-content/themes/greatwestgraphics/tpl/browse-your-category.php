<?php
/**
  Template Name: Browse your category
 */
get_header();
?>

<!--Main Banner-->
<section class="inner-banner has-search margin-top">
    <div class="bg-wrap">
        <?php if (has_post_thumbnail())
            the_post_thumbnail('full');
        else {
            ?>
            <img src="<?php bloginfo('template_directory'); ?>/images/inner-banner.jpg"  width="1349" height="174" alt="<?php the_title(); ?>">
<?php } ?>   
    </div>
    <div class="container">
        <div class="description">
            <h1 class="heading"><?php the_title(); ?></h1>
            <div class="searchBox search-wrap"><?php echo do_shortcode('[yith_woocommerce_ajax_search]');?></div>
        </div>
    </div>
</section>

<!--Content-->
<section class="content-sec text-center">
    <div class="container">

        <?php while (have_posts()) : the_post(); ?>
            <?php the_content(); ?>
            <?php
            $fields = CFS()->get('browse_your_category');
            if (count($fields)) {
                ?>
                <div class="category-row">
				<!--	//include category --->
					<?php
                    $taxonomy = 'product_cat';
                    $tax_terms = get_terms($taxonomy, array('parent' => 0, 'include' => array('77','168','249','84','670','675'), 'orderby' => 'include'));
                    if (count($tax_terms)) {
                        $count = 1;
                        foreach ($tax_terms as $tax_term) {
                            ?>
                            <div class="category-box"><a href="<?php echo esc_url(get_term_link($tax_term, $tax_term->taxonomy)); ?>">
                                    <div class="lazy-image">

                                        <?php
                                        $image_id = get_term_meta($tax_term->term_id, 'thumbnail_id', true);
                                        $image_data = wp_get_attachment_image_src($image_id, 'full');

                                        $thumbnail_id = get_woocommerce_term_meta($tax_term->term_id, 'thumbnail_id', true);                                      

                                        if(get_post_meta($thumbnail_id, '_wp_attachment_image_alt', TRUE))
                                            $alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', TRUE);
                                        else
                                            $alt = $tax_term->name;

                                        if ($image_data[0]) {
                                            ?>
                                            <img data-src="<?php echo $image_data[0]; ?>" src="<?php echo $image_data[0]; ?>" width="1" height="1" alt="<?php echo $alt;?>" class="lazyFade">
                                        <?php } else { ?>
                                            <img data-src="<?php bloginfo('template_directory'); ?>/images/Caps-thumb.jpg" src="<?php bloginfo('template_directory'); ?>/images/loader.png" width="1" height="1" alt="<?php echo $alt;?>" class="lazyFade">
                <?php } ?>



                                    </div>
                                    <div class="description">
                                        <h3><?php echo $tax_term->name; ?></h3>
                                        <p><?php echo $field['description']; ?></p>
                                    </div>
                                </a> </div>
                        <?php $count++;
                    }
                }
                ?> 
					
					<!--	----------------exclude category --->
                    <?php
                    $tax_terms = get_terms($taxonomy, array('parent' => 0, 'exclude'=> array('77','168','249','84','670','675')));
                    if (count($tax_terms)) {
                        $count = 1;
                        foreach ($tax_terms as $tax_term) {
                            ?>
                            <div class="category-box"><a href="<?php echo esc_url(get_term_link($tax_term, $tax_term->taxonomy)); ?>">
                                    <div class="lazy-image">

                                        <?php
                                        $image_id = get_term_meta($tax_term->term_id, 'thumbnail_id', true);
                                        $image_data = wp_get_attachment_image_src($image_id, 'full');

                                        $thumbnail_id = get_woocommerce_term_meta($tax_term->term_id, 'thumbnail_id', true);                                      

                                        if(get_post_meta($thumbnail_id, '_wp_attachment_image_alt', TRUE))
                                            $alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', TRUE);
                                        else
                                            $alt = $tax_term->name;

                                        if ($image_data[0]) {
                                            ?>
                                            <img data-src="<?php echo $image_data[0]; ?>" src="<?php echo $image_data[0]; ?>" width="1" height="1" alt="<?php echo $alt;?>" class="lazyFade">
                                        <?php } else { ?>
                                            <img data-src="<?php bloginfo('template_directory'); ?>/images/Caps-thumb.jpg" src="<?php bloginfo('template_directory'); ?>/images/loader.png" width="1" height="1" alt="<?php echo $alt;?>" class="lazyFade">
                <?php } ?>



                                    </div>
                                    <div class="description">
                                        <h3><?php echo $tax_term->name; ?></h3>
                                        <p><?php echo $field['description']; ?></p>
                                    </div>
                                </a> </div>
                        <?php $count++;
                    }
                }
                ?> 
                </div>
    <?php } endwhile; ?>


    </div><!-- #primary -->
</section><!-- .wrap -->

<?php
get_footer();
